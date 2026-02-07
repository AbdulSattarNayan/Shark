<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

$trip_id = isset($_GET['trip_id']) ? (int)$_GET['trip_id'] : 0;
if (!$trip_id) {
    json_response(['success' => false, 'error' => 'Missing trip_id']);
}

$stmt = $pdo->prepare("SELECT id, trip_name, target_budget FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$trip_id, $_SESSION['user_id']]);
$trip = $stmt->fetch();

if (!$trip) {
    json_response(['success' => false, 'error' => 'Trip not found or access denied']);
}

$itStmt = $pdo->prepare("
    SELECT id, trip_id, day_index, on_date, start_time, end_time,
           activity, location, notes, is_done
    FROM itineraries
    WHERE trip_id = ?
    ORDER BY day_index, position, start_time
");
$itStmt->execute([$trip_id]);
$itinerary = $itStmt->fetchAll();

$expStmt = $pdo->prepare("
    SELECT id, trip_id, category, spot_name, amount, incurred_on,
           payer, notes, created_at
    FROM trip_expenses
    WHERE trip_id = ?
    ORDER BY incurred_on, created_at
");
$expStmt->execute([$trip_id]);
$expenses = $expStmt->fetchAll();

json_response([
    'success'   => true,
    'trip'      => $trip,
    'itinerary' => $itinerary,
    'expenses'  => $expenses
]);
