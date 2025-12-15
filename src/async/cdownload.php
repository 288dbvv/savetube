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

ini_set('log_errors', TRUE);
ini_set('error_log', 'logs/php.log');

include_once "conf.php";

$res = json_decode($argv[1], true)[0];
$inputData = json_decode($argv[1], true)[1];

try {
    $TG = new Telegram($inputData, $_ENV['TOKEN']);
    $YT = new YouTube($TG, $res[1]);
    $TG->removeCurrentTable();
    $YT->getVideo($res[2]);
    $TG->sendVideo($YT);
    $TG->deleteMessage($TG->message_id);
    unlink('tmp/'.$YT->out);
}
catch (Exception $e)
{   if (DEBUG) 
    { shell_exec("echo '{$e->getMessage()}' >> logs/exception.log"); }
}

?>