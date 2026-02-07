<?php
// actions/create_trip.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Invalid method']);
}

$user_id   = $_SESSION['user_id'];
$name      = trim($_POST['trip_name'] ?? '');
$start     = $_POST['start_date'] ?? null;
$end       = $_POST['end_date'] ?? null;
$currency  = trim($_POST['currency'] ?? 'BDT');
$dest      = trim($_POST['destination'] ?? '');
$target    = isset($_POST['target_budget']) ? (float)$_POST['target_budget'] : 0;

if ($name === '' || !$start || !$end) {
    json_response(['success' => false, 'error' => 'Missing required fields']);
}

$stmt = $pdo->prepare("
    INSERT INTO trips (user_id, trip_name, destination, start_date, end_date, currency, target_budget)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->execute([
    $user_id,
    $name,
    $dest,
    $start,
    $end,
    $currency,
    $target > 0 ? $target : null
]);

$tripId = (int)$pdo->lastInsertId();

json_response([
    'success' => true,
    'trip_id' => $tripId
]);
