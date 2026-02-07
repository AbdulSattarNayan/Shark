<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

$user_id = $_SESSION['user_id'];
$filter  = $_GET['filter'] ?? 'current';

$query  = "SELECT id, trip_name, destination, start_date, end_date, currency, target_budget 
           FROM trips WHERE user_id = ?";
$params = [$user_id];

if ($filter === 'past') {
    $query .= " AND end_date < CURDATE()";
} elseif ($filter === 'upcoming') {
    $query .= " AND start_date > CURDATE()";
} elseif ($filter === 'current') {
    $query .= " AND start_date <= CURDATE() AND end_date >= CURDATE()";
}

$query .= " ORDER BY start_date DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$trips = $stmt->fetchAll();

json_response([
    'success' => true,
    'trips'   => $trips
]);
