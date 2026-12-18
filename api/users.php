<?php
declare(strict_types=1);

require_once __DIR__ . '/../koneksi.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

try {
    $pdo = getConnection();

    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            if (!$id || $id < 1) {
                sendJson(['success' => false, 'message' => 'ID pengguna tidak valid.'], 400);
            }
            $statement = $pdo->prepare('SELECT id, name, username, email, address FROM users WHERE id = :id');
            $statement->execute(['id' => $id]);
            $user = $statement->fetch();
            if (!$user) {
                sendJson(['success' => false, 'message' => 'Pengguna tidak ditemukan.'], 404);
            }
            $user['id'] = (int) $user['id'];
            $user['address'] = json_decode($user['address'], true) ?: new stdClass();
            sendJson(['success' => true, 'message' => 'Data pengguna berhasil diambil.', 'data' => $user]);
        }

        $search = trim((string) ($_GET['search'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = min(15, max(1, (int) ($_GET['limit'] ?? 15)));
        $where = '';
        $parameters = [];
        if ($search !== '') {
            $where = ' WHERE name LIKE :name OR username LIKE :username OR email LIKE :email OR address LIKE :address';
            $term = '%' . $search . '%';
            $parameters = ['name' => $term, 'username' => $term, 'email' => $term, 'address' => $term];
        }

        $countStatement = $pdo->prepare('SELECT COUNT(*) FROM users' . $where);
        $countStatement->execute($parameters);
        $total = (int) $countStatement->fetchColumn();
        $pages = max(1, (int) ceil($total / $limit));
        $page = min($page, $pages);
        $offset = ($page - 1) * $limit;
        $statement = $pdo->prepare('SELECT id, name, username, email, address FROM users' . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset');
        foreach ($parameters as $key => $value) {
            $statement->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();
        $users = $statement->fetchAll();
        foreach ($users as &$user) {
            $user['id'] = (int) $user['id'];
            $user['address'] = json_decode($user['address'], true) ?: new stdClass();
        }
        unset($user);

        sendJson([
            'success' => true,
            'message' => 'Data pengguna berhasil diambil.',
            'data' => $users,
            'pagination' => ['page' => $page, 'limit' => $limit, 'total' => $total, 'pages' => $pages],
        ]);
    }

    if ($method === 'POST') {
        $user = validateUserPayload(readJsonBody());
        $statement = $pdo->prepare('INSERT INTO users (name, username, email, address) VALUES (:name, :username, :email, :address)');
        $statement->execute([
            'name' => $user['name'],
            'username' => $user['username'],
            'email' => $user['email'],
            'address' => json_encode($user['address'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        sendJson(['success' => true, 'message' => 'Pengguna berhasil ditambahkan.', 'data' => ['id' => (int) $pdo->lastInsertId()] + $user], 201);
    }

    if ($method === 'PUT') {
        if (!$id || $id < 1) {
            sendJson(['success' => false, 'message' => 'ID pengguna tidak valid.'], 400);
        }
        $user = validateUserPayload(readJsonBody());
        $exists = $pdo->prepare('SELECT id FROM users WHERE id = :id');
        $exists->execute(['id' => $id]);
        if (!$exists->fetch()) {
            sendJson(['success' => false, 'message' => 'Pengguna tidak ditemukan.'], 404);
        }
        $statement = $pdo->prepare('UPDATE users SET name = :name, username = :username, email = :email, address = :address WHERE id = :id');
        $statement->execute([
            'id' => $id,
            'name' => $user['name'],
            'username' => $user['username'],
            'email' => $user['email'],
            'address' => json_encode($user['address'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        sendJson(['success' => true, 'message' => 'Data pengguna berhasil diperbarui.', 'data' => ['id' => $id] + $user]);
    }

    if ($method === 'DELETE') {
        if (!$id || $id < 1) {
            sendJson(['success' => false, 'message' => 'ID pengguna tidak valid.'], 400);
        }
        $statement = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        if ($statement->rowCount() === 0) {
            sendJson(['success' => false, 'message' => 'Pengguna tidak ditemukan.'], 404);
        }
        sendJson(['success' => true, 'message' => 'Pengguna berhasil dihapus.']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    sendJson(['success' => false, 'message' => 'Metode HTTP tidak diizinkan.'], 405);
} catch (Throwable $error) {
    sendJson(['success' => false, 'message' => 'Terjadi kesalahan pada server. Pastikan database sudah disiapkan.'], 500);
}