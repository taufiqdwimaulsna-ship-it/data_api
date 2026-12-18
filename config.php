<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'data_api';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if (basename($scriptDirectory) === 'api') {
    $scriptDirectory = dirname($scriptDirectory);
}
define('APP_BASE_URL', rtrim($scriptDirectory, '/'));

function sendJson(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function readJsonBody(): array
{
    $body = json_decode(file_get_contents('php://input'));
    if (!$body instanceof stdClass) {
        sendJson(['success' => false, 'message' => 'Body harus berupa JSON yang valid.'], 400);
    }
    return get_object_vars($body);
}

function validateUserPayload(array $payload): array
{
    $fields = ['name' => 100, 'username' => 100, 'email' => 150];
    $user = [];

    foreach ($fields as $field => $maxLength) {
        $value = $payload[$field] ?? null;
        if (!is_string($value)) {
            sendJson(['success' => false, 'message' => ucfirst($field) . ' harus berupa teks.'], 422);
        }
        $value = trim($value);
        $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
        if ($value === '' || $length > $maxLength) {
            sendJson(['success' => false, 'message' => ucfirst($field) . ' wajib diisi dan maksimal ' . $maxLength . ' karakter.'], 422);
        }
        $user[$field] = $value;
    }

    if (!filter_var($user['email'], FILTER_VALIDATE_EMAIL)) {
        sendJson(['success' => false, 'message' => 'Format email tidak valid.'], 422);
    }

    $address = $payload['address'] ?? null;
    if (!$address instanceof stdClass) {
        sendJson(['success' => false, 'message' => 'Alamat harus berupa objek JSON.'], 422);
    }

    foreach (['street', 'suite', 'city', 'zipcode'] as $field) {
        $value = $address->{$field} ?? null;
        if (!is_string($value)) {
            sendJson(['success' => false, 'message' => 'Semua bagian alamat harus berupa teks.'], 422);
        }
        $value = trim($value);
        $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
        if ($value === '' || $length > 255) {
            sendJson(['success' => false, 'message' => 'Semua bagian alamat wajib diisi (maksimal 255 karakter).'], 422);
        }
        $user['address'][$field] = $value;
    }

    return $user;
}