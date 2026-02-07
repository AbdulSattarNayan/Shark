<?php
// auth/check.php
require_once __DIR__ . '/../init.php';

// If you want to re-use config or PDO later, include config.php too.
// require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

if (!empty($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'user_id'   => $_SESSION['user_id'],
        'username'  => $_SESSION['username'] ?? null
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
exit;
