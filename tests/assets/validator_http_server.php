<?php

declare(strict_types=1);

$responses = json_decode($argv[1], true, 512, JSON_THROW_ON_ERROR);
$server = stream_socket_server('tcp://127.0.0.1:0');

if (false === $server) {
    exit(1);
}

echo stream_socket_get_name($server, false) . PHP_EOL;

foreach ($responses as $response) {
    $client = stream_socket_accept($server, 10);

    if (false === $client) {
        break;
    }

    stream_set_timeout($client, 5);

    if (isset($response['certificate'])) {
        stream_context_set_option($client, 'ssl', 'local_cert', $response['certificate']);

        if (true !== @stream_socket_enable_crypto($client, true, STREAM_CRYPTO_METHOD_TLS_SERVER)) {
            fclose($client);

            continue;
        }
    }

    $request = fgets($client);

    if (false === $request) {
        fclose($client);

        continue;
    }

    $length = 0;

    while (true) {
        $header = fgets($client);

        if (false === $header || '' === trim($header)) {
            break;
        }

        if (0 === stripos($header, 'Content-Length:')) {
            $length = (int) substr($header, 15);
        }

        if (0 === stripos($header, 'Expect: 100-continue')) {
            fwrite($client, "HTTP/1.1 100 Continue\r\n\r\n");
        }
    }

    while ($length > 0 && !feof($client)) {
        $chunk = fread($client, min($length, 8192));

        if (false === $chunk || '' === $chunk) {
            break;
        }

        $length -= strlen($chunk);
    }

    echo trim($request) . PHP_EOL;

    $body = $response['body'] ?? '';
    $headers = $response['headers'] ?? '';

    fwrite($client, "HTTP/1.1 {$response['status']} Test\r\nConnection: close\r\nContent-Length: " . strlen($body) . "\r\n" . $headers . "\r\n" . $body);
    fclose($client);
}

fclose($server);
