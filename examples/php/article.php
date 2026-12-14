<?php
// La Croix Article API – PHP example (ext-curl)
// Usage: PILOTERR_API_KEY=your-key php article.php

$params = http_build_query([
    'query' => 'https://www.la-croix.com/Monde/Ameriques/Le-Bresil-pays-secoue-affaires-corruption',
]);

$ch = curl_init('https://api.piloterr.com/v2/lacroix/article?' . $params);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 120,
    CURLOPT_HTTPHEADER => ['x-api-key: ' . getenv('PILOTERR_API_KEY')],
]);

$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200) {
    fwrite(STDERR, "Piloterr error $status: $body\n");
    exit(1);
}

$data = json_decode($body, true);
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), PHP_EOL;
