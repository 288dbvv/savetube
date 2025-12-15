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
	global $helper;
	[$TG] = $args;
	$TG->sendMessage($helper["start"]);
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