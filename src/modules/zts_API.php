<?php
function ztsRequest(string $req, string $fileName) {
    $filesInteraction = [
        "sendDocument", "getPercent", "fetchDone"
    ];
    if (in_array($req, $filesInteraction)) {
        $client = new TdClient("172.20.0.5", 777);
        $client->connect();
        $req = $req."|zts|".$fileName;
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