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
    class TdClient
    {
        private $host;
        private $port;
        private $socket;

        public function __construct(string $host = "127.0.0.1", int $port = 8080)
        {
            $this->host = $host;
            $this->port = $port;
        }

        public function connect()
        {
            $this->socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            if (!$this->socket) {
                die("Ошибка создания сокета: " . socket_strerror(socket_last_error()) . "\n");
            }

            if (!@socket_connect($this->socket, $this->host, $this->port)) {
                die("Ошибка подключения: " . socket_strerror(socket_last_error($this->socket)) . "\n");
            }

            //echo "Подключено к серверу {$this->host}:{$this->port}\n";

            // Читаем приветствие
            //$response = $this->read();
            //echo $response;
        }

        public function send(string $message)
        {
            $message = trim($message) . "\n";
            socket_write($this->socket, $message, strlen($message));
        }

        public function read(): string
        {
            $response = socket_read($this->socket, 4096, PHP_NORMAL_READ);
            return $response ? trim($response) : '';
        }

        public function close()
        {
            socket_close($this->socket);
            //echo "Соединение закрыто.\n";
        }
    }
?>