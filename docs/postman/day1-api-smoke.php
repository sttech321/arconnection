<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=forge_arartisan;charset=utf8mb4', 'root', '');
$client = $pdo->query('SELECT id, secret FROM oauth_clients WHERE id = 1')->fetch(PDO::FETCH_ASSOC);

$ch = curl_init('http://127.0.0.1:8000/oauth/token');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'grant_type' => 'password',
        'client_id' => $client['id'],
        'client_secret' => $client['secret'],
        'username' => 'advertiser@arartisan.com',
        'password' => 'password',
        'scope' => '',
    ]),
    CURLOPT_HTTPHEADER => ['Accept: application/json'],
]);
$tokenResponse = json_decode(curl_exec($ch), true);
$oauthCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$token = $tokenResponse['access_token'] ?? null;

$aug = $pdo->query("SELECT name FROM augmentations WHERE status='live' LIMIT 1")->fetchColumn();
$aug = $aug ?: 'test-experience';

$tests = [
    ['POST /oauth/token', 'POST', 'http://127.0.0.1:8000/oauth/token', [], null, $oauthCode],
    ['GET / (homepage)', 'GET', 'http://127.0.0.1:8000/', [], null, null],
    ['GET /login', 'GET', 'http://127.0.0.1:8000/login', [], null, null],
];

if ($token) {
    $auth = ['Authorization: Bearer ' . $token, 'Accept: application/json'];
    $tests = array_merge($tests, [
        ['GET /api/user', 'GET', 'http://127.0.0.1:8000/api/user', $auth, null, null],
        ['GET /api/search', 'GET', 'http://127.0.0.1:8000/api/search', $auth, null, null],
        ['GET /api/profile', 'GET', 'http://127.0.0.1:8000/api/profile', $auth, null, null],
        ['GET /api/key', 'GET', 'http://127.0.0.1:8000/api/key', $auth, null, null],
        ['GET /api/experience/{name}', 'GET', 'http://127.0.0.1:8000/api/experience/' . rawurlencode($aug), $auth, null, null],
        ['GET /api/logout', 'GET', 'http://127.0.0.1:8000/api/logout', $auth, null, null],
    ]);
}

$results = [];
foreach ($tests as $test) {
    [$label, $method, $url, $headers, , $presetCode] = $test;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_HEADER => true,
    ]);
    $raw = curl_exec($ch);
    $code = $presetCode ?? curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $body = substr($raw, $headerSize);
    curl_close($ch);
    $results[] = [
        'endpoint' => $label,
        'status' => $code,
        'pass' => $code >= 200 && $code < 400,
        'body_preview' => substr(trim($body), 0, 120),
    ];
}

echo json_encode(['augmentation_tested' => $aug, 'results' => $results], JSON_PRETTY_PRINT) . PHP_EOL;
