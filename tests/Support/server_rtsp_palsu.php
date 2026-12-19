<?php

// Server RTSP palsu untuk tes: php server_rtsp_palsu.php <port>. Jalur /ok dibalas 200, jalur lain 404,
// keduanya hanya setelah Digest dengan sandi "benar"; selain itu 401.
$server = stream_socket_server('tcp://127.0.0.1:'.$argv[1]);
while ($soket = @stream_socket_accept($server, 30)) {
    $nonce = 'abc123';
    $realm = 'palsu';
    while (($isi = fread($soket, 4096)) !== false && $isi !== '') {
        preg_match('#^DESCRIBE (\S+) #', $isi, $uri);
        $sah = preg_match('/response="([0-9a-f]+)"/', $isi, $r)
            && $r[1] === md5(md5("user:{$realm}:benar").":{$nonce}:".md5("DESCRIBE:{$uri[1]}"));
        if (! $sah) {
            fwrite($soket, "RTSP/1.0 401 Unauthorized\r\nCSeq: 1\r\nWWW-Authenticate: Digest realm=\"{$realm}\", nonce=\"{$nonce}\"\r\n\r\n");

            continue;
        }
        fwrite($soket, str_ends_with($uri[1], '/ok') ? "RTSP/1.0 200 OK\r\nCSeq: 2\r\n\r\n" : "RTSP/1.0 404 Not Found\r\nCSeq: 2\r\n\r\n");
    }
    fclose($soket);
}
