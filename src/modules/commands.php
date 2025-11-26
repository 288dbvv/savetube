<?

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
	[$TG] = $args;
	$TG->sendMessage("Введите ссылку на видео...");
}
function mgetid(...$args) {
	[$TG] = $args;
	$TG->sendMessage($TG->chat_id);
}

?>