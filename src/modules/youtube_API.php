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

    Inspiration: some header structures and API patterns are inspired by
    tombulled/innertube (https://github.com/tombulled/innertube) and 
    pytube (https://github.com/pytube/pytube),
    but all code has been rewritten and adapted for PHP. No original code is copied.

    You should have received a copy of the GNU General Public License
    along with this program. If not, see <https://www.gnu.org/licenses/>.
*/
class YouTube
{
    private const BASE_URL = "https://www.youtube.com/youtubei/v1/player";
    private const DEFAULT_CLIENTS = [
        'WEB'=> [
            'client_id' => '1',
            'context'=> [
                'client'=> [
                    'clientName'=> 'WEB',
                    'clientVersion'=> '2.20250626.01.00',
                ]
            ],
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/74.0.3729.157 Safari/537.36',
            'referer' => 'https://www.youtube.com/',
            'api_key'=> 'AIzaSyAO_FJ2SlqU8Q4STEHLGCilw_Y9_11qcW8'
        ],
        'ANDROID'=> [
            'client_id' => '3',
            'context'=> [
                'client'=> [
                    'clientName'=> 'ANDROID',
                    'clientVersion'=> '19.17.34',
                ]
            ],
            'user_agent' => 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/65.0.3325.181 Mobile Safari/537.36',
            'referer' => '',
            'api_key'=> 'AIzaSyA8eiZmM1FaDVjRy-df2KTyQ_vz_yYM39w'
        ],
    ];
    private $TG, $headers, $client, 
            $name, $out, $title, $thumbnail, 
            $video_id, $videoData;
    private $info = "";
    private $resolution = [];
    function __construct(&$obj, $url, $client = "ANDROID")
	{
        $this->TG = $obj;
        $this->client = $client;
        $this->headers = [
            "X-Goog-Api-Format-Version: 1",
            "X-YouTube-Client-Name:".
            YouTube::DEFAULT_CLIENTS[$this->client]['client_id'],
            "X-YouTube-Client-Version: ".
            YouTube::DEFAULT_CLIENTS[$this->client]['context']['client']['clientVersion'],
            "User-Agent: ".
            YouTube::DEFAULT_CLIENTS[$this->client]['user_agent'], 
            "Referer: ".
            YouTube::DEFAULT_CLIENTS[$this->client]['referer'],
            'Accept-language: en-US,en',
            'Content-Type: application/json'
        ];
        preg_match_all(
            "/(?:v=|\/)([0-9A-Za-z_-]{11}).*$/",
            $url, $this->video_id, PREG_PATTERN_ORDER);
        $this->video_id = isset($this->video_id[1][0])  ? 
                            $this->video_id[1][0] :   "";
        $this->name = $this->video_id."_".$this->TG->chat_id."_".time();
        $this->out = $this->name.'_out.mp4';
        $base_data = [
            'context'=> YouTube::DEFAULT_CLIENTS[$this->client]['context']];
        $query = [
            'videoId'=> $this->video_id,
            'key'=> YouTube::DEFAULT_CLIENTS[$this->client]['api_key'],
            "alt" => "json"
        ];
        $ch = curl_init(YouTube::BASE_URL."?".http_build_query($query));
        curl_setopt_array($ch, [
            CURLOPT_POST => 1,
            CURLOPT_POSTFIELDS => json_encode($base_data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => $this->headers
        ]);
        $this->videoData = json_decode(curl_exec($ch), true);

        if ($this->videoData['playabilityStatus']['status'] == 'ERROR')
        { throw new playabilityStatusError($this->TG); }
        [$this->title, $this->thumbnail] = [ $this->videoData['videoDetails']['title'],
        end($this->videoData['videoDetails']['thumbnail']['thumbnails'])['url']];
        foreach ($this->videoData['streamingData']['adaptiveFormats'] as $k => $v) {
            $this->info .= "<br>".$k."<br>";
            foreach (["mimeType", "width", "height","contentLength",
            "bitrate","audioSampleRate", "url"] as $kk) {
                if (isset($v[$kk])) {
                    $this->info .= "<br>".$kk.": ".$v[$kk]."<br>";
                    if ($kk == 'height' and !in_array($v[$kk], $this->resolution))
                    { array_push($this->resolution, $v[$kk]); }
                }   
            }
        }
        curl_close($ch);
	}
    function __toString(): string { return $this->info; }
    private function getMime($v) 
    { return explode(";", explode("/", $v['mimeType'])[1]); }
    private function search($h, $videoData) {
        [$a, $b] = [NULL, 0];
        foreach ($videoData['streamingData']['adaptiveFormats'] as $k => $v) {
            $bb = (int)$v['bitrate'];
            if (isset($v['height']) and $h) {
                if ( $v['height'] == $h and $bb > $b)
                { [$a,$b]=[$v,$bb]; continue; }
            }   
            if (isset($v['audioSampleRate']) and $bb > $b and !$h) 
            {  [$a,$b]=[$v,$bb]; }
        }
        return [$a, $this->getMime($a)];
    }
    private function download($zts, $h, $a = 0) {
        [$currentVideo, $mime] = $this->search($h, $this->videoData);
        $cc = $mime[0] === "mp4" ? "copy" : 
        [true => "h264", false => "aac"][(bool)($h)];
        [$file_size, $ct] = [$currentVideo['contentLength'], $h ? 1 : 2];
        if ((($file_size+$a)/1024**2 >= 50) && !$zts){
            $this->TG->deleteMessage($res['result']['message_id']);
			throw new overflowFileSizeError($this->TG, $this);
		};
        [$file_time, $file_name, $default_range_size , 
        $downloaded, $stop_pos , $end_pos, $res ] = [
        (int)$currentVideo['approxDurationMs'],
        ($h ? "v_" : "a_").$this->name.".".$mime[0],
        9437184, 0, 0, $file_size - 1, // 9437184 => 9MB
        $this->TG->sendMessage("Preparing({$ct} of 4): 0%")];

        $file = fopen("tmp/".$file_name, "w+");
        while ($stop_pos != $end_pos) {
            $stop_pos = min($downloaded + $default_range_size, $file_size) - 1;
            $url = $currentVideo["url"]."&range=$downloaded-$stop_pos";
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HEADER => false,
                CURLOPT_HTTPHEADER => [$this->headers[4]]
            ]);
            $chunk = curl_exec($ch);
            fwrite($file, $chunk);
            $downloaded += strlen($chunk);
            $complete = (int)($downloaded / $end_pos * 100);
            $this->TG->editMessage($res['result']['message_id'], 
            "Preparing({$ct} of 4): {$complete}%");
            curl_close($ch);
        }
        fclose($file);
        $this->TG->deleteMessage($res['result']['message_id']);
        return ['tmp/'.$file_name, $file_time, $cc, $file_size];
    }
    function getVideo($h, $zts = false)
    {
        if ($this->client != "ANDROID")
        { throw new currentClientError(); }
        [$endf, $buff, $currentSize ] = [Null,Null,Null];
        [$videoPath, $videoTime, $cv, $a] = $this->download($zts, $h);
        [$audioPath, $audioTime, $ca,   ] = $this->download($zts, NULL, $a);
        $time = max($videoTime, $audioTime);
        $log = "tmp/".$this->name.'.log';
        $command = "sh ./shell/ffmpeg.sh ".$videoPath." ".$audioPath.
        " tmp/".$this->out." ".$log." ".$cv." ".$ca." >/dev/null 2>&1 &";
        shell_exec("echo '' > ".$log);
        shell_exec($command);
        $res = $this->TG->sendMessage("Preparing(3 of 4): 0%");
        if (ob_get_level() == 0) ob_start();
        while ($endf !== "done\n")
        {
            $lines = file($log);
            $endf = end($lines);
            if ($endf === $buff) { continue; }
            $arr = explode("=", $endf);
            if (count($arr) > 4) { 
                sscanf(str_replace(" bitrate", "", $arr[count($arr)-3]), 
                                    "%d:%d:%d.%d", $h, $m, $s, $v);
                $ts = ($h*3600000)+($m*60000)+($s*1000)+($v*10);
                $msg = (fn($x) => $x > 100 ? 0 : $x)((int)(($ts/$time)*100));
                $this->TG->editMessage( $res['result']['message_id'],
                                        "Preparing(3 of 4): {$msg}%");
            }
            $buff = $endf;
            echo str_pad('',4096)."\n";    
            ob_flush(); flush();
        }
        ob_end_flush();
        $this->TG->deleteMessage($res['result']['message_id']);
        foreach ([$log, $videoPath, $audioPath] as $v){ unlink($v); }
    }
    function __get($prop)
	{
		switch ($prop) {
			case 'name':
				return $this->name;
				break;
            case 'out':
				return $this->out;
				break;
            case 'title':
				return $this->title;
				break;
            case 'thumbnail':
				return $this->thumbnail;
				break;
            case 'resolution':
				return $this->resolution;
				break;
            case 'videoData':
				return $this->videoData;
				break;
            case 'video_id':
				return $this->video_id;
				break;
		}
	}
}

?>