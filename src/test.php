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
    include_once "modules/tdlib-client.php";

    // ======== ТЕСТ ========

    $client = new TdClient("172.20.0.5", 777);
    $client->connect();

    $file = "test4.mp4";

    $fileInteraction = [
        "sendDocument", "getPercent", "fetchDone"
    ];

    if (in_array($_GET["req"],$fileInteraction)) {
        $s = "|zts|";
        $req = $_GET["req"].$s.$file;
        echo "<br>Try: <br>" . $req . "<br>";
        $client->send($req);
    }
    else {
        $client->send($_GET["req"]);
    }
    
    $res = $client->read();

    $client->close();
    if ($_GET["req"] == "r") {
        if (ob_get_level() == 0) ob_start();
        while (True)
        {
            do {
                $res = json_decode($res, 1);
                if ($res && array_key_exists("@type",$res)) {
                    if (
                        $res["@type"] === "updateAuthorizationState" &&
                        $res["authorization_state"]["@type"] === "authorizationStateReady"
                    )
                    {
                        echo "<br>TG Client was setted!<br>";
                    }
                }
                echo "<br>Ответ: <br>" . print_r($res,1) . "<br>";
                $client->connect();
                $client->send("r");
                $res = $client->read();
                $client->close();
                echo str_pad('',4096)."\n";    
                ob_flush(); flush();
            } while ($res);
        }
        ob_end_flush();
    } else {
        echo "<br>Ответ: <br>" . print_r($res,1) . "<br>";
    }
?>