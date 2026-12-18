<?php
declare(strict_types=1);

require_once __DIR__ . '/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    sendJson(['success' => false, 'message' => 'Metode HTTP tidak diizinkan.'], 405);
}

try {
    $pdo = getConnection();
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

    $count = $pdo->prepare('SELECT COUNT(*) FROM users' . $where);
    $count->execute($parameters);
    $total = (int) $count->fetchColumn();
    $pages = max(1, (int) ceil($total / $limit));
    $page = min($page, $pages);
    $statement = $pdo->prepare('SELECT id, name, username, email, address FROM users' . $where . ' ORDER BY id DESC LIMIT :limit OFFSET :offset');
    foreach ($parameters as $key => $value) {
        $statement->bindValue(':' . $key, $value, PDO::PARAM_STR);
    }
    $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
    $statement->bindValue(':offset', ($page - 1) * $limit, PDO::PARAM_INT);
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
} catch (Throwable $error) {
    sendJson(['success' => false, 'message' => 'Data gagal diambil. Pastikan database sudah disiapkan.'], 500);
}