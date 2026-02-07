<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Invalid method']);
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$isDone = isset($_POST['is_done']) ? (int)$_POST['is_done'] : 0;

if (!$id) {
    json_response(['success' => false, 'error' => 'Missing id']);
}

// Ensure itinerary belongs to logged-in user
$stmt = $pdo->prepare("
    SELECT i.id
    FROM itineraries i
    JOIN trips t ON t.id = i.trip_id
    WHERE i.id = ? AND t.user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$row = $stmt->fetch();

if (!$row) {
    json_response(['success' => false, 'error' => 'Not found or not allowed']);
}

$upd = $pdo->prepare("UPDATE itineraries SET is_done = ? WHERE id = ?");
$upd->execute([$isDone ? 1 : 0, $id]);

json_response(['success' => true]);
