<?

ini_set('max_execution_time', '-1');
ini_set('log_errors', TRUE);
ini_set('error_log', 'logs/php.log');

include_once "conf.php";
include_once "modules/exceptions.php";
include_once "modules/telegram_API.php";
include_once "modules/youtube_API.php";
include_once "modules/commands.php";

$inputData = json_decode(file_get_contents("php://input", true), true);

if(!is_null($inputData))
{
	try {
		$TG = new Telegram($inputData, $_ENV['TOKEN']);
		//$TG->sendDocument("BQACAgIAAxkDAAI6nWkfRyNJ4a91RAABeb-lQ1e9meGNVgAC3IgAAoOy-EjeMimggv8oyjYE");
		if (!is_null($TG->text))
		{
			if ($TG->text[0] === "/") 
			{ 
				$func = "m".str_replace("/", "", $TG->text); 
				function_exists($func) ? $func($TG) : 
				throw new undefinedCommandError($TG); 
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