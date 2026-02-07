<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

$trip_id = intval($_GET['trip_id'] ?? 0);
if (!$trip_id) json_response(['error'=>'Missing trip_id']);

// verify ownership
$stmt = $pdo->prepare("SELECT id FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$trip_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) json_response(['error'=>'Trip not found or access denied']);

$stmt = $pdo->prepare("SELECT * FROM itineraries WHERE trip_id = ? ORDER BY day_index, position");
$stmt->execute([$trip_id]);
$items = $stmt->fetchAll();

json_response(['success'=>true, 'items'=>$items]);
