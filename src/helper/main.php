<?php
function mhelp(...$args) {
	function help(string $tag){
		global $helper;
		$res = "HELP | {$tag} commands\n";
		foreach ($helper["help"][$tag] as $key => $value) {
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

$helper["help"] = json_decode($file("helper/main.json"), true);
$helper["exceptions"] = json_decode($file("helper/exception.json"), true);
foreach ($helper["help"]["includes"] as $value) {
	$helper[$value] = $file("helper/temps/{$value}.txt");
}
unset($file);
?>