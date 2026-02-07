<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error'=>'Invalid method']);
$trip_id = intval($_POST['trip_id'] ?? 0);
if (!$trip_id) json_response(['error'=>'Missing trip_id']);

// Verify ownership
$stmt = $pdo->prepare("DELETE FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$trip_id, $_SESSION['user_id']]);
if ($stmt->rowCount() === 0) json_response(['error'=>'Trip not found or not allowed']);

json_response(['success'=>true]);
