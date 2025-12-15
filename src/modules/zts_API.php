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
$allowsTDLib = [
    "setAuthenticationPhoneNumber",     "getOption",
    "setAuthenticationEmailAddress",    "setTdlibParameters",
    "checkAuthenticationCode",          "loadChats",
    "checkAuthenticationEmailCode",     "getChats",
    "checkAuthenticationPassword",      "sendDocument", 
    "getClientState",                   "getPercent",
    "getClientZTSChat",                 "fetchDone",
    "getClientZTSsearch",
    "getClientZTSChatFName",
    "logout",
];

function ztsSecret(string $val) {
    $secret = [
        "q" => "7", "w" => "8", "e" => "9",
        "a" => "4", "s" => "5", "d" => "6",
        "z" => "1", "x" => "2", "c" => "3", "v" => "0"
    ];
    foreach ($secret as $key => $value) {
        $val = str_replace($key, $value, $val); 
    }
    return $val;
}

function ztsRequest(string $req, ?string $val = Null) {
    global $allowsTDLib;
    if ($val && $req === "checkAuthenticationCode") {
        $val = ztsSecret($val);
    }
    if (in_array($req, $allowsTDLib)) {
        $client = new TdClient("172.20.0.5", 777);
        $client->connect();
        $req = $val ? $req."|zts|".$val : $req;
        $client->send($req);
        $res = $client->read();
        $client->close();
        return $res;
    }
    return false;
}

function ztsSendVideo(&$TG, string $fileName) {
    $vSPid = $TG->sendMessage("Preparing(4 of 4): 0%");
    ztsRequest("sendDocument", $fileName);
    while($msg = ztsRequest("getPercent", $fileName))
    {
        if (str_contains($msg, "ZTSDone")){ 
            $TG->deleteMessage($vSPid['result']['message_id']);
            break; 
        }
        $TG->editMessage($vSPid['result']['message_id'],  "Preparing(4 of 4): {$msg}");
    }
    $fileId = ztsRequest("fetchDone", $fileName);
    if (!str_contains($msg, "Not found!"))
    {
        $TG->sendDocument($fileId);
    } else {
        $TG->sendMessage("ZTS Error!");
    }
}

?>