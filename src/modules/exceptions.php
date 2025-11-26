<?

class TGException extends Exception {
    public function __construct(&$obj) {
        $obj->sendMessage($this->message);
        $this->logs = $obj->chat_id." ".(new DateTime())->format('H:i:s.u')." ".$this->logs;
        parent::__construct($this->logs);
    }
}
class playabilityStatusError extends TGException {
    protected $logs = "YouTube | Playability Status : ERROR";
    protected $message = "Неверно указан адрес ссылки!";
}
class undefinedCommandError extends TGException {
    protected $logs = "Index | Undefined telegram bot command";
    protected $message = "Нету такой команды!";
}
class undefinedCallbackError extends TGException {
    protected $logs = "Index | Undefined telegram bot callback";
    protected $message = "Упс! Произошла ошибка";
}
class overflowFileSizeError extends TGException {
    protected $logs = "Telegram | File size over than 50 MB";
    protected $message = "Извините, мы не можем отправить файл, размер превышает 50 МБ🤷‍♂️";
    public function __construct(&$obj, &$YT) {
        $obj->deleteMessage($obj->message_id);
        unlink('tmp/'.$YT->out);
        parent::__construct($obj);
    }
}
class undefinedSendMethodError extends Exception {
    protected $message = "Telegram | Undefined send request method...";
}
class videoSendProgressIDError extends Exception {
    protected $message = "Telegram | videoSendProgress callback error: undefined message ID";
}
class currentClientError extends Exception {
    protected $message = "YouTube | Not Avalibable for current client";
}

?>