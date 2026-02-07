<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error'=>'Invalid method']);

$trip_id = intval($_POST['trip_id'] ?? 0);
$day_index = intval($_POST['day_index'] ?? 0);
$start_time = $_POST['start_time'] ?: null;
$end_time = $_POST['end_time'] ?: null;
$activity = trim($_POST['activity'] ?? '');
$location = trim($_POST['location'] ?? '');
$notes = trim($_POST['notes'] ?? '');

if (!$trip_id || !$activity) json_response(['error'=>'Missing fields']);

// check trip belongs to user
$stmt = $pdo->prepare("SELECT id, start_date FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$trip_id, $_SESSION['user_id']]);
$trip = $stmt->fetch();
if (!$trip) json_response(['error'=>'Trip not found or access denied']);

// compute on_date
$on_date = null;
if ($trip['start_date']) {
    $on_date = date('Y-m-d', strtotime($trip['start_date']." + {$day_index} days"));
}

// determine next position
$pos = $pdo->prepare("SELECT COALESCE(MAX(position),0) + 1 AS nextpos FROM itineraries WHERE trip_id = ? AND day_index = ?");
$pos->execute([$trip_id, $day_index]);
$nextpos = $pos->fetchColumn();

$ins = $pdo->prepare("INSERT INTO itineraries (trip_id, day_index, on_date, start_time, end_time, activity, location, notes, position) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$ins->execute([$trip_id, $day_index, $on_date, $start_time, $end_time, $activity, $location, $notes, $nextpos]);

json_response(['success'=>true, 'itinerary_id'=>$pdo->lastInsertId()]);
