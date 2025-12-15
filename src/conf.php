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