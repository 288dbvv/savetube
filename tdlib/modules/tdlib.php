<?php
    declare(strict_types=1);

    namespace Thisismzm\TdlibPhpFfi;

    use FFI;
    use InvalidArgumentException;

    class TDLib
    {
        private const TDLIB_HEADER_FILE = 
        <<<HEADER
        int td_create_client_id();
        void td_send(int client_id, const char *request);
        const char* td_receive(double timeout);
        const char* td_execute(const char *request);
        HEADER;

        private FFI $ffi;

        /**
         * @param string|null $tdlibFilePath A file path/name to `libtdjson.so` library
         */
        public function __construct(string $tdlibFilePath)
        {
            try {
                $this->ffi = FFI::cdef(static::TDLIB_HEADER_FILE, $tdlibFilePath);
            } catch (FFI\Exception $exception) {
                echo $exception->getMessage();
                throw new InvalidArgumentException(sprintf('Failed loading TdLib library "%s"', $tdlibFilePath));
            }
        }
        function __get($prop)
        { return $this->ffi->$prop; }
    }
?>