<?php
// JWT_valid_output.php - Generate & Verifikasi JWT dengan output status: valid
header('Content-Type: application/json');

// ===== KONFIGURASI =====
$secret = 'apriantinungki2025#A9x!7';
$token_ttl_seconds = 3600; // 1 jam

// ===== FUNCTION BANTU =====
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) $data .= str_repeat('=', 4 - $remainder);
    return base64_decode(strtr($data, '-_', '+/'));
}

function json_response($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

// ===== BUAT TOKEN =====
$header = ['typ' => 'JWT', 'alg' => 'HS256'];
$payload = [
    'sub' => 2,
    'name' => 'aprianti',
    'role' => 'admin',
    'iat' => time(),
    'exp' => time() + $token_ttl_seconds
];

$header64 = base64UrlEncode(json_encode($header));
$payload64 = base64UrlEncode(json_encode($payload));
$signature = base64UrlEncode(hash_hmac('sha256', "$header64.$payload64", $secret, true));
$jwt = "$header64.$payload64.$signature";

// ===== TAMPILKAN HASIL DENGAN STATUS "valid" =====
json_response([
    'status' => 'valid',
    'message' => 'Token masih berlaku',
    'token' => $jwt,
    'payload' => $payload,
    'expires_in_seconds' => $payload['exp'] - time(),
    'expired_at' => date('Y-m-d H:i:s', $payload['exp']),
    'now' => date('Y-m-d H:i:s')
]);