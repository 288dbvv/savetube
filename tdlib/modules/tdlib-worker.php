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
class TdWorker {
    //=====================================================================================
    // Initial settings

    private string $id;
    private string $libPath;
    private Thisismzm\TdlibPhpFfi\TDLib $tdlib;
    private int $defaultClient;
    private array $clients = [];

    public function __construct(string $libPath) {
        $this->id = uniqid('worker-');
        $this->libPath = $libPath;
        $this->tdlib = new Thisismzm\TdlibPhpFfi\TDLib($libPath);
        $this->defaultClient = $this->createClient();
    }

    //=====================================================================================
    // Client processing

    private function createClient() {
        $id = ($this->tdlib->td_create_client_id)();
        $this->clients[$id] = [
            "state" => "waitGetOption",
            "ztsSearch" => "search | @".$_ENV["ZTSChat"],
            "ztsChat" => "waitChatsList",
            "ztsChatFName" => "First Name | waitChatsList"
        ];
        return $id;
    }

    private function checkClient($data) {
        if ($data && array_key_exists("@type",$data)) {
            if (
                $data["@type"] === "updateAuthorizationState"
            )
            {
                $this->clients[$data["@client_id"]]["state"] = 
                $data["authorization_state"]["@type"];
            }
            if (
                $data["@type"] === "updateUser" &&
                $data["user"]["usernames"]["active_usernames"][0] == $_ENV["ZTSChat"]
            )
            {
                $this->clients[$data["@client_id"]]["ztsSearch"] = "search | Done";
                $this->clients[$data["@client_id"]]["ztsChat"] = 
                $data["user"]["id"]; 
                $this->clients[$data["@client_id"]]["ztsChatFName"] = 
                "First Name | ".$data["user"]["first_name"];
            }
        }
    }

    //=====================================================================================
    // Worker interface processing
    // (!) These functions must start with the letter "W"

    public function WgetClientState() {
        return $this->clients[$this->defaultClient]["state"];
    }
    public function WgetClientZTSsearch() {
        return $this->clients[$this->defaultClient]["ztsSearch"];
    }
    public function WgetClientZTSChat() {
        return $this->clients[$this->defaultClient]["ztsChat"];
    }
    public function WgetClientZTSChatFName() {
        return $this->clients[$this->defaultClient]["ztsChatFName"];
    }

    //=====================================================================================
    // TDLib processing
    
    private function send($data, $clientId = Null) {
        $clientId = $clientId ? $clientId : $this->defaultClient;
        ($this->tdlib->td_send)
        ($clientId, json_encode($data));
    }
    private function exec($data) {
        return ($this->tdlib->td_execute)
        (json_encode($data));
    }
    public function recv($command = Null) {
        if($command) {
            $command = "W".$command;
            return $this->$command();
        }
        $update = ($this->tdlib->td_receive)(0.01);
        if ($update) {
            $data = json_decode($update, true);
            $this->checkClient($data);
        }
        return $update;
    }

    //=====================================================================================
    // TDLib interface processing

    public function getOption(): void {
        $this->send([
            '@type' => 'getOption',
            'name' => 'version'
        ]);
    }

    public function getAuthorizationState(): void {
        $this->send([
            "@type" => "getAuthorizationState"
        ]);
    }

    public function setTdlibParameters(): void {
        $this->send([
            '@type' => 'setTdlibParameters',
            'api_id' => $_ENV["API_ID"],
            'api_hash' => $_ENV["API_HASH"],
            'use_test_dc' => false,
            'database_directory' => 'tdlib/db',
            'files_directory' => 'tdlib/files',
            'use_file_database' => false,
            'use_chat_info_database' => false,
            'use_message_database' => false,
            'use_secret_chats' => false,
            'system_language_code' => 'en',
            'device_model' => 'unknown',
            'system_version' => 'unknown',
            'application_version' => '1.0',
            'enable_storage_optimizer' => true,
            'ignore_file_names' => false,
        ]);
    }

    public function setAuthenticationPhoneNumber(string $phone_number): void {
        $this->send([
            "@type" => "setAuthenticationPhoneNumber",
            "phone_number" => $phone_number,
            "settings" => Null
        ]);
    }
    
    public function setAuthenticationEmailAddress(string $email_address): void {
        $this->send([
            "@type" => "setAuthenticationEmailAddress",
            "email_address" => $email_address
        ]);
    }

    public function checkAuthenticationCode(string $code): void {
        $this->send([
            "@type" => "checkAuthenticationCode",
            "code" => $code
        ]);
    }

    public function checkAuthenticationEmailCode(string $code): void {
        $this->send([
            "@type" => "checkAuthenticationEmailCode",
            "code" => $code
        ]);
    }

    public function checkAuthenticationPassword(string $password): void {
        $this->send([
            "@type" => "checkAuthenticationPassword",
            "password" => $password
        ]);
    }

    public function getChats(): void {
        $this->send([
            "@type"=> "getChats",
            "offset_order" => "0",
            "offset_chat_id"=> "0",
            "limit"=> "10"
        ]);
    }

    public function loadChats(): void {
        $this->send([
            "@type"=> "loadChats",
            "offset_order" => "0",
            "offset_chat_id"=> "0",
            "limit"=> "10"
        ]);
    }

    public function sendDocument(string $fileName): void {
        $this->send([
            "@type"=> "sendMessage",
            "chat_id"=> $this->clients[$this->defaultClient]["ztsChat"],
            "input_message_content"=> [
                "@type"=> "inputMessageDocument",
                "document" => [
                    "@type"=> "inputFileLocal",
                    "path" => "./tmp/{$fileName}",
                ]
            ]
        ]);
    }

    public function logout(): void {
        $this->send([
            "@type" => "logOut"
        ]);
    }

    public function close(): void {
        $this->send([
            "@type" => "close"
        ]);
    }

    public function destroy(): void {
        $this->send([
            "@type" => "destroy"
        ]);
    }
}

?>