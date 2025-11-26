<?

ini_set('log_errors', TRUE);
ini_set('error_log', 'logs/php.log');

include_once "conf.php";
include_once "modules/tdlib-client.php";
include_once "modules/exceptions.php";
include_once "modules/telegram_API.php";
include_once "modules/youtube_API.php";
include_once "modules/zts_API.php";

$res = json_decode($argv[1], true)[0];
$inputData = json_decode($argv[1], true)[1];

try {
    $TG = new Telegram($inputData, $_ENV['TOKEN']);
    $YT = new YouTube($TG, $res[1]);
    $TG->removeCurrentTable();
    $YT->getVideo($res[2], zts: true);
    ztsSendVideo($TG, $YT->out);
    $TG->deleteMessage($TG->message_id);
}
catch (Exception $e)
{   if (DEBUG) 
    { shell_exec("echo '{$e->getMessage()}' >> logs/exception.log"); }
}

?>