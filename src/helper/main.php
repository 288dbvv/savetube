<?php
function mhelp(...$args) {
	function help(string $tag){
		global $help;
		$res = "HELP | {$tag} commands\n";
		foreach ($help[$tag] as $key => $value) {
			$res .= "/{$key} - {$value}\n";
		}
		return $res;
	}
	[$TG] = $args;
	
	$res = help("User");
	$res .= isAdmin($TG) ? help("Admin") : "";
	$TG->sendMessage($res);
}

$file = function($file) {
	$f = fopen($file, "r");
	$r = fread($f, filesize($file));
	fclose($f);
	return $r;
};

$help = json_decode($file("help/main.json"), true);
$hexcept = json_decode($file("help/exception.json"), true);

unset($file);
?>