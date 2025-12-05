<?php
    include_once "modules/tdlib.php";
    include_once "modules/tdlib-worker.php";
    include_once "modules/tdlib-server.php";

    function main(&$obj, $client, $data) {
        $allowsLogin = [
            "setAuthenticationPhoneNumber", 
            "setAuthenticationEmailAddress",
            "checkAuthenticationCode",
            "checkAuthenticationEmailCode",
            "checkAuthenticationPassword"
        ];
        $allowsTDLib = [
            "getOption", "getAuthorizationState", "setTdlibParameters",
            "loadChats", "getChats", "close", "logout"
        ];
        $allowsW = [
            "getClientState", "getClientZTSChat", "getClientZTSsearch",
            "getClientZTSChatFName"
        ];
        $data = trim($data);
        if ($data) {
            $data = explode("|zts|", $data);
            $haveParams = count($data) > 1;
            if (in_array($data[0], $allowsLogin) && $haveParams){
                //  0:  method 1: value
                //
                echo "Получено: {$data[0]}  {$data[1]}\n";
                $func = $data[0];
                $obj->workers[0]->$func($data[1]);
                $obj->send($client, "{$data[0]}\n");
                return;
            }
            if ($data[0] === "sendDocument" && $haveParams){
                //  0:  method 1: fileName
                //
                echo "Получено: {$data[0]}  {$data[1]}\n";
                $func = $data[0];
                $filePath = $obj->defaultFPath.$data[1];
                $obj->filesUpdates[$filePath] = "0%";
                $obj->workers[0]->$func($data[1]);
                $obj->send($client, "{$data[0]}\n");
                return;
            }
            if ($data[0] === "getPercent" && $haveParams){
                //  0:  method 1: fileName
                //
                echo "Получено: {$data[0]}  {$data[1]}\n";
                $fileName = $obj->defaultFPath . $data[1];
                $data = isset($obj->filesUpdates[$fileName]) ?
                $obj->filesUpdates[$fileName] : "Not found!" ;
                $obj->send($client, "{$data}\n");
                return;
            }
            if ($data[0] === "fetchDone" && $haveParams){
                //  0:  method 1: fileName
                //
                echo "Получено: {$data[0]}  {$data[1]}\n";
                $data = $obj->fetchDone($data[1]);
                $obj->send($client, "{$data}\n");
                return;
            }
            $data = $data[0];
            if ($data === "switchBuffMode") {
                echo "Получено: {$data}\n";
                $obj->isBuff = !$obj->isBuff;
                if (!$obj->isBuff) { $obj->buffer = []; }
                $res = $obj->isBuff ? "The mode was turned on" :
                "The mode was turned off";
                $obj->send($client, "{$res}\n");
                return;
            }
            if (in_array($data, $allowsTDLib)) {
                echo "Получено: {$data}\n";
                $obj->workers[0]->$data();
                $obj->send($client, "{$data}\n");
                return;
            }
            if (in_array($data, $allowsW)) {
                echo "Получено: {$data}\n";
                $data = $obj->workers[0]->recv(command: $data);
                $obj->send($client, "{$data}\n");
                return;
            }
            if ($data === "r") {
                echo "Получено: {$data}\n";
                $res = array_pop($obj->buffer);
                echo "RECV: {$res}\n";
                $obj->send($client, "{$res}\n");
                return;
            }
            $obj->send($client, "Something went wrong!\n");
        }
    }

    $server = new TdServer("0.0.0.0", 777);
    $server->start('main');
?>