<?php
/*
    Savetube - PHP project
    Copyright (c) 2025 Bazhanov Volodymyr Volodymyrovych

    This program is free software: you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation, either version 3 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program. If not, see <https://www.gnu.org/licenses/>.
*/
    class TdServer
    {
        private $host;
        private $port;
        private $socket;
        private $clients = [];
        public $filesUpdates = [];
        public $workers = [];
        public $buffer = [];
        public $isBuff = false;
        public $defaultFPath = "/var/www/html/tmp/";

        public function __construct(string $host = "127.0.0.1", int $port = 8080)
        {
            $this->host = $host;
            $this->port = $port;
            $this->workers[] = new TdWorker("./lib/libtdjson-alpine-3-22.so");
        }

        public function start(callable $handler)
        {
            // Создаём TCP-сокет
            $this->socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            if (!$this->socket) {
                die("Ошибка при создании сокета: " . socket_strerror(socket_last_error()) . "\n");
            }

            // Разрешаем повторное использование порта
            socket_set_option($this->socket, SOL_SOCKET, SO_REUSEADDR, 1);

            // Привязываем к хосту и порту
            if (!socket_bind($this->socket, $this->host, $this->port)) {
                die("Ошибка привязки: " . socket_strerror(socket_last_error()) . "\n");
            }

            // Слушаем входящие соединения
            socket_listen($this->socket);
            echo "Сервер запущен на {$this->host}:{$this->port}\n";

            $this->clients[] = $this->socket;

            while (true) {

                $this->buff();

                $read = $this->clients;
                $write = $except = null;

                // Ждём активности
                if (socket_select($read, $write, $except, 0, 1000) < 0) {
                    continue;
                }

                // Проверяем новые подключения
                if (in_array($this->socket, $read)) {
                    $newClient = socket_accept($this->socket);
                    $this->clients[] = $newClient;
                    echo "Новое подключение!\n";

                    //$this->send($newClient, "Добро пожаловать на сервер!\n");
                    $key = array_search($this->socket, $read);
                    unset($read[$key]);
                }

                // Работа с уже подключёнными клиентами
                foreach ($read as $client) {

                    $data = @socket_read($client, 4096, PHP_NORMAL_READ);
                    if ($data === false) {
                        $this->disconnect($client);
                        continue;
                    }
                    $handler($this, $client, $data);
                }
            }
        }

        public function buff()
        {
            $res = $this->workers[0]->recv();
            if ($res)
            { 
                $this->event($res);
                if ($this->isBuff)
                { array_unshift($this->buffer, $res); }
            }
        }

        public function event($res)
        {
            if (
                str_contains($res, "\"@type\":\"updateFile\"") && 
                str_contains($res, "remote")
            )
            {
                $res = json_decode($res, true); 
                $fileName = $res["file"]["local"]["path"];
                $fileSize = (int)$res["file"]["size"];
                $uploadSize = (int)$res["file"]["remote"]["uploaded_size"];
                $percentUpload = (int)(($uploadSize*100)/$fileSize);
                $this->filesUpdates[$fileName] = "{$percentUpload}%";
                return;
            }
            if (
                str_contains($res, "\"@type\":\"updateMessageSendSucceeded\"") && 
                str_contains($res, "\"path\":\"{$this->defaultFPath}")
            )
            {
                $res = json_decode($res, true)["message"]["content"]["document"];
                $fileName = 
                $res["file_name"];
                $filePath = 
                $res["document"]["local"]["path"];
                $fileId = 
                $res["document"]["remote"]["id"];
                $this->filesUpdates[$filePath] = "ZTSDone";
                unlink("tmp/".$fileName);
                $f = fopen("./tmp/".$fileName.".ztsdone", "w");
                fwrite($f, $fileId);
                fclose($f);
                return;
            }
        }

        public function fetchDone(string $fileName)
        {
            $filePath = $this->defaultFPath . $fileName;
            $done = "./tmp/".$fileName.".ztsdone";
            if (
                isset($this->filesUpdates[$filePath]) &&
                $this->filesUpdates[$filePath] === "ZTSDone" &&
                file_exists($done)
            )
            {
                $f = fopen($done, "r");
                $res = fread($f, filesize($done));
                fclose($f);
                unset($this->filesUpdates[$filePath]);
                unlink($done);
                return $res;
            }
            return "Not found!";
        }

        public function send($client, string $message)
        {
            socket_write($client, $message, strlen($message));
        }

        public function disconnect($client)
        {
            $key = array_search($client, $this->clients);
            unset($this->clients[$key]);
            socket_close($client);
            echo "Клиент отключился.\n";
        }

        public function stop()
        {
            foreach ($this->clients as $client) {
                socket_close($client);
            }
            socket_close($this->socket);
            echo "Сервер остановлен.\n";
        }
    }
?>