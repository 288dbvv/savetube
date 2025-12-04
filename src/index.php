<?
include_once "conf.php";

$inputData = json_decode(file_get_contents("php://input", true), true);

if(!is_null($inputData))
{
	try {
		$TG = new Telegram($inputData, $_ENV['TOKEN']);
		if (!is_null($TG->text))
		{
			if ($TG->text[0] === "/") 
			{ 
				$func = str_replace("/", "", $TG->text); 
				$data = explode(" ",$func);
				if (isAdmin($TG) && in_array($data[0], $allowsTDLib)){
					$TG->sendMessage(ztsRequest(
						$data[0], isset($data[1]) ? $data[1] : Null
					));
				} else {
					$func = "m".$func;
					function_exists($func) ? $func($TG) : 
					throw new undefinedCommandError($TG); 
				}
			}
			else {
				$YT = new YouTube($TG, $TG->text);
				$res = $TG->sendDownloadButton($YT);
			}
		}
		else {
			$res = explode('/', $TG->data);
			$YT = new YouTube($TG, $res[1]);
			$func = "c".$res[0];
			function_exists($func) ? 
			$func($TG, $YT, $res, $inputData) : 
			throw new undefinedCallbackError($TG);
		}
	}
	catch (Exception $e)
	{ if (DEBUG) 
	  { shell_exec("echo '{$e->getMessage()}' >> logs/exception.log"); }}
}

?>