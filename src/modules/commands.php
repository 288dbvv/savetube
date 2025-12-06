<?

function isAdmin(&$TG){ return $TG->chat_id ==  $_ENV['ADMIN']; }
function cget(...$args) {
	[$TG, $YT] = $args;
	$TG->editToResolutionTable($YT);
}
function cdownload(...$args) {
	[,,$res,$inputData] = $args;
	$j = json_encode([$res, $inputData]);
	$mode = ZTSMode ? "tdlib" : "download";
	shell_exec("php async/c{$mode}.php '{$j}' >/dev/null &");
}
function mstart(...$args) {
	global $help;
	[$TG] = $args;
	$TG->sendMessage($help["Start"]);
}
function mgetid(...$args) {
	[$TG] = $args;
	$TG->sendMessage($TG->chat_id);
}
function misAdmin(...$args) {
	[$TG] = $args;
	$TG->sendMessage("IS ADMIN | ".(isAdmin($TG) ? "YES" : "NO"));
}

?>