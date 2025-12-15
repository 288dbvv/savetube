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
class Telegram {
    private $token, $inputData;
	private $uploaded = 0;
	private const API_URL = "https://api.telegram.org/bot";
	function __construct($inputData, $token)
	{
		$this->token = $token;
		$this->inputData = array_key_exists("callback_query", $inputData) ? 
		$inputData["callback_query"] : $inputData;
	}
    private function sendRequest($api_method ,$post = Null, &$arrayQuery = Null, $d = false)
	{
        if ($post === Null)
		{ throw new undefinedSendMethodError(); }
        $url = Telegram::API_URL.$this->token.'/'.$api_method;
        if (!$post) { $url .= '?'.http_build_query($arrayQuery); }
        $ch = curl_init($url);
		if ($post)
		{
			curl_setopt_array($ch, [
				CURLOPT_POST => 1,
				CURLOPT_POSTFIELDS => $arrayQuery,
			]);
		}
		curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_HEADER => false,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_NOPROGRESS => !$d,
				CURLOPT_PROGRESSFUNCTION => 
				$d ? fn($frs, $scd, $thd, $fth, $fih) => 
				$this->videoSendProgress($frs, $scd, $thd, $fth, $fih, $d) : Null
		]);
		$result = json_decode(curl_exec($ch), true);
        curl_close($ch);
		return $result;
	}
	private function buttonTable($id, $resArr)
	{
		[$row, $table] = [[],[]];
		foreach ($resArr as $key => $value) {
			array_push($row, [
				'text' => $value." ⬇",
				'callback_data' => "download/v=".$id."/".$value
			]);
			if (count($row) == 3 or $key == array_key_last($resArr))
			{
				array_push($table, $row);
				$row = [];
			}
		}
		return $table;
	}
    function sendMessage($text)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'text' => $text,
		];	
		return $this->sendRequest("sendMessage", FALSE, $arrayQuery);
	}
	function sendDocument($fileId)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'document' => $fileId
		];
		return $this->sendRequest("sendDocument", TRUE, $arrayQuery);
	}
    function editMessage($message_id, $text)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'message_id' => $message_id,
		    'text' => $text,
		];	
		return $this->sendRequest("editMessageText", TRUE, $arrayQuery);

	}
	function deleteMessage($message_id)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'message_id' => $message_id
		];	
		return $this->sendRequest("deleteMessage", TRUE, $arrayQuery);
	}
	function sendDownloadButton(&$YT)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'caption' => $YT->title,
		    'photo' => curl_file_create($YT->thumbnail, 'image/jpg' , 'img.jpg'),
		    'protect_content' => true,
		    'reply_markup' => json_encode([
		    'inline_keyboard' =>
			    [
			    	[
			    		[
			    			"text" => "Download ✅",
			    			"callback_data" => "get/v=".$YT->video_id
			    		]
			    	]
			    ]
			])
		];
		return $this->sendRequest("sendPhoto", TRUE, $arrayQuery);	
		
	}
	function editToResolutionTable(&$YT)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'message_id' => $this->message_id,
		    'reply_markup' => json_encode([
		    'inline_keyboard' => $this->buttonTable($YT->video_id, $YT->resolution)
		])
		];
		return $this->sendRequest("editMessageReplyMarkup", TRUE, $arrayQuery);	
	}
	function removeCurrentTable()
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'message_id' => $this->message_id,
		    'reply_markup' => json_encode([
		    'inline_keyboard' => []
		])
		];
		return $this->sendRequest("editMessageReplyMarkup", TRUE, $arrayQuery);	
	}
	function sendVideo(&$YT)
	{
		$arrayQuery = [
		    'chat_id' => $this->chat_id,
		    'document' => curl_file_create('tmp/'.$YT->out, 'video/mp4' , $YT->title.'.mp4')
		];
		if (filesize('tmp/'.$YT->out)/1024**2 >= 50)
		{ throw new overflowFileSizeError($this, $YT); }
		$vSPid = $this->sendMessage("Preparing(4 of 4): 0%");
		return $this->sendRequest("sendDocument", TRUE, $arrayQuery, $vSPid);
	}
	function videoSendProgress($resource, $download_size = 0, $downloaded = 0, $upload_size = 0, $uploaded = 0, $vSPid = 0)
	{
		if ($vSPid === 0) { throw new videoSendProgressIDError(); }
		if (!$upload_size) { return 0; }
		if ((int)($this->uploaded/1024**2) !== (int)($uploaded/1024**2))
		{
			$msg = (int)(($this->uploaded/$upload_size)*100);
			$this->editMessage($vSPid['result']['message_id'],  "Preparing(4 of 4): {$msg}%");
		}
		$this->uploaded = $uploaded;
		if ($uploaded === $upload_size) { 
			$this->deleteMessage($vSPid['result']['message_id']);
			return 1; 
		}
	}
    function __get($prop)
	{
		switch ($prop) {
			case 'token':
				return $this->token;
				break;
			case 'chat_id':
				return $this->inputData['message']['chat']['id'];
				break;
			case 'message_id':
				return $this->inputData['message']['message_id'];
				break;
			case 'text':
				return isset($this->inputData['message']['text']) ? 
				$this->inputData['message']['text'] : NULL;
				break;
			case 'data':
				return isset($this->inputData['data']) ? 
				$this->inputData['data'] : NULL;
				break;
		}
	}
}

?>