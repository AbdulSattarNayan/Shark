<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

$trip_id = intval($_GET['trip_id'] ?? 0);
if (!$trip_id) json_response(['error'=>'Missing trip_id']);

// ensure belongs to user
$stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$trip_id, $_SESSION['user_id']]);
$trip = $stmt->fetch();
if (!$trip) json_response(['error'=>'Trip not found or access denied']);

// totals
$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) AS total_actual FROM trip_expenses WHERE trip_id = ?");
$stmt->execute([$trip_id]);
$total = $stmt->fetch();

json_response(['success'=>true, 'trip'=>$trip, 'total_actual'=>floatval($total['total_actual'])]);
