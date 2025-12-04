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

$file = "help/main.json";
$f = fopen($file, "r");
$r = fread($f, filesize($file));
$help = json_decode($r, true);
fclose($f);
unset($r);
?>