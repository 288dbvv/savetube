<?php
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