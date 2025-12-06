<?

class TGException extends Exception {
    public function __construct(&$obj) {
        global $helper;
        $obj->sendMessage($helper["exceptions"][get_class($this)]);
        $this->message = $obj->chat_id." ".(new DateTime())->format('H:i:s.u')." ".$this->message;
        parent::__construct($this->message);
    }
}
class playabilityStatusError extends TGException {
    protected $message = "YouTube | Playability Status : ERROR";
}
class undefinedCommandError extends TGException {
    protected $message = "Index | Undefined telegram bot command";
}
class undefinedCallbackError extends TGException {
    protected $message = "Index | Undefined telegram bot callback";
}
class overflowFileSizeError extends TGException {
    protected $message = "Telegram | File size over than 50 MB";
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