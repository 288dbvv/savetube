<?php

$allowsTDLib = [
    "setAuthenticationPhoneNumber",     "getOption",
    "setAuthenticationEmailAddress",    "setTdlibParameters",
    "checkAuthenticationCode",          "getClientState",
    "checkAuthenticationEmailCode",     "loadChats",
    "checkAuthenticationPassword",      "sendDocument",
    "logout",                           "getPercent",
                                        "fetchDone"
];

function ztsRequest(string $req, ?string $val = Null) {
    global $allowsTDLib;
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