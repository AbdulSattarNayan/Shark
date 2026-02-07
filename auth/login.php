<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error'=>'Invalid method']);

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (!$email || !$password) json_response(['error'=>'Missing fields']);

$stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    json_response(['error'=>'Invalid credentials']);
}

// login
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['username'] = $user['username'];
json_response(['success'=>true, 'user_id'=>$_SESSION['user_id'], 'username'=>$_SESSION['username']]);
