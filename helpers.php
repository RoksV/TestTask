<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function isApiSuccess(array $response): bool
{
    if (!array_key_exists('status', $response)) {
        return false;
    }

    return $response['status'] === true
        || $response['status'] === 'true'
        || $response['status'] === 1
        || $response['status'] === '1';
}

function getClientIp(): string
{
    $ipHeaders = [
        'HTTP_CF_CONNECTING_IP',
        'HTTP_X_REAL_IP',
        'HTTP_X_FORWARDED_FOR',
        'REMOTE_ADDR',
    ];

    foreach ($ipHeaders as $header) {
        if (empty($_SERVER[$header])) {
            continue;
        }

        $value = trim((string) $_SERVER[$header]);

        if ($header === 'HTTP_X_FORWARDED_FOR') {
            $parts = explode(',', $value);
            $value = trim($parts[0] ?? '');
        }

        if (filter_var($value, FILTER_VALIDATE_IP)) {
            return $value;
        }
    }

    return '';
}

function getLandingUrl(): string
{
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');

    return $scheme . '://' . $host;
}

function crmRequest(string $method, array $payload): array
{
    $url = CRM_API_BASE . ltrim($method, '/');
    $jsonBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($jsonBody === false) {
        return [
            'status' => false,
            'error' => 'Could not encode payload to JSON.',
        ];
    }

    $ch = curl_init($url);

    if ($ch === false) {
        return [
            'status' => false,
            'error' => 'Could not initialize cURL.',
        ];
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'token: ' . CRM_API_TOKEN,
            'Content-Type: application/json',
        ],
        CURLOPT_POSTFIELDS => $jsonBody,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
    ]);

    $rawResponse = curl_exec($ch);

    if ($rawResponse === false) {
        $error = curl_error($ch);
        curl_close($ch);

        return [
            'status' => false,
            'error' => 'cURL error: ' . $error,
        ];
    }

    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $decoded = json_decode($rawResponse, true);

    if (!is_array($decoded)) {
        return [
            'status' => false,
            'error' => 'CRM returned invalid JSON response.',
            'raw' => $rawResponse,
            'http_code' => $httpCode,
        ];
    }

    $decoded['http_code'] = $httpCode;

    return $decoded;
}

function normalizeStatusesData(array $response): array
{
    if (!isset($response['data'])) {
        return [];
    }

    $data = $response['data'];

    if (is_array($data)) {
        return $data;
    }

    if (is_string($data)) {
        $decoded = json_decode($data, true);
        return is_array($decoded) ? $decoded : [];
    }

    return [];
}
