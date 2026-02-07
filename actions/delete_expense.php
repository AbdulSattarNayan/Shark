<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error'=>'Invalid method']);
$id = intval($_POST['id'] ?? 0);
if (!$id) json_response(['error'=>'Missing id']);

// delete via join to enforce ownership
$stmt = $pdo->prepare("DELETE e FROM trip_expenses e JOIN trips t ON t.id = e.trip_id WHERE e.id = ? AND t.user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
if ($stmt->rowCount() === 0) json_response(['error'=>'Not found or not allowed']);

json_response(['success'=>true]);
