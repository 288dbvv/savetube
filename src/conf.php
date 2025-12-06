<?
ini_set('max_execution_time', '-1');
ini_set('log_errors', TRUE);
ini_set('error_log', 'logs/php.log');

const DEBUG = false;
const ZTSMode = false;

include_once "modules/exceptions.php";
include_once "modules/telegram_API.php";
include_once "modules/youtube_API.php";
include_once "modules/tdlib-client.php";
include_once "modules/zts_API.php";
include_once "modules/commands.php";
include_once "helper/main.php";

?>