<?php
/**
 * UcuzDomain Public REST API v1 — PHP (cURL) Example
 * Docs: https://ucuzdomain.com.tr/developers/api
 */

function ucuzdomain_get(string $endpoint, array $params = []): array
{
    $url = 'https://ucuzdomain.com.tr/api/v1/' . ltrim($endpoint, '/');
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_HTTPHEADER     => ['X-Client-Name: github-php-example'],
    ]);

    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($body === false || $code >= 400) {
        throw new RuntimeException("UcuzDomain API error (HTTP {$code})");
    }

    return json_decode($body, true) ?: [];
}

$payload = ucuzdomain_get('tld', [
    'tld'      => 'com.tr',
    'currency' => 'TRY',
    'sort'     => 'transfer',
    'limit'    => 10,
]);

echo 'Source: ' . ($payload['data']['source_url'] ?? '') . PHP_EOL;
foreach ($payload['data']['prices'] ?? [] as $row) {
    $tra = $row['transfer'] ?? null;
    $traLabel = ($tra === 0 || $tra === 0.0) ? 'Free' : ($tra !== null ? $tra . ' TRY' : '—');
    printf("%-18s | Register: %s TRY | Transfer: %s\n", $row['registrar']['name'], $row['register'] ?? '—', $traLabel);
}

