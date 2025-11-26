<?php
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