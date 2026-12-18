<?php
declare(strict_types=1);

require_once __DIR__ . '/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    sendJson(['success' => false, 'message' => 'Gunakan metode POST untuk mengimpor data.'], 405);
}

try {
    $url = 'https://jsonplaceholder.typicode.com/users';
    if (function_exists('curl_init')) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $response = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
    } else {
        $context = stream_context_create(['http' => ['timeout' => 20, 'header' => "Accept: application/json\r\n"]]);
        $response = @file_get_contents($url, false, $context);
        $status = 0;
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) {
            $status = (int) $matches[1];
        }
    }

    $users = is_string($response) ? json_decode($response, true) : null;
    if ($status < 200 || $status >= 300 || !is_array($users) || !array_is_list($users) || $users === []) {
        sendJson(['success' => false, 'message' => 'Data dari JSONPlaceholder gagal diambil. Periksa koneksi internet server.'], 502);
    }

    $pdo = getConnection();
    $pdo->beginTransaction();
    $statement = $pdo->prepare('INSERT IGNORE INTO users (id, name, username, email, address) VALUES (:id, :name, :username, :email, :address)');
    $imported = 0;
    foreach ($users as $user) {
        if (!is_array($user)
            || !isset($user['id'], $user['name'], $user['username'], $user['email'], $user['address'])
            || !is_int($user['id'])
            || $user['id'] < 1
            || !is_string($user['name'])
            || !is_string($user['username'])
            || !is_string($user['email'])
            || !is_array($user['address'])
            || !is_string($user['address']['street'] ?? null)
            || !is_string($user['address']['suite'] ?? null)
            || !is_string($user['address']['city'] ?? null)
            || !is_string($user['address']['zipcode'] ?? null)
        ) {
            continue;
        }
        $address = $user['address'];
        $statement->execute([
            'id' => (int) $user['id'],
            'name' => substr((string) $user['name'], 0, 100),
            'username' => substr((string) $user['username'], 0, 100),
            'email' => substr((string) $user['email'], 0, 150),
            'address' => json_encode([
                'street' => (string) ($address['street'] ?? ''),
                'suite' => (string) ($address['suite'] ?? ''),
                'city' => (string) ($address['city'] ?? ''),
                'zipcode' => (string) ($address['zipcode'] ?? ''),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        $imported += $statement->rowCount();
    }
    $pdo->commit();

    sendJson(['success' => true, 'message' => $imported . ' data baru berhasil diimpor.', 'data' => ['imported' => $imported, 'received' => count($users)]]);
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    sendJson(['success' => false, 'message' => 'Import gagal. Periksa koneksi database dan akses internet server.'], 500);
}