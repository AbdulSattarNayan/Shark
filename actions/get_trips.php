<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM trips WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$trips = $stmt->fetchAll();

json_response(['success'=>true, 'trips'=>$trips]);
