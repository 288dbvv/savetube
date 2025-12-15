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