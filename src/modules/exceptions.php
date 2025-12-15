<?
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