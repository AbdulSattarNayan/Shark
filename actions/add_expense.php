<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Invalid method']);
}

$trip_id   = intval($_POST['trip_id'] ?? 0);
$category  = trim($_POST['category'] ?? 'General');
$spot_name = trim($_POST['spot_name'] ?? ''); // NEW
$amount    = floatval($_POST['amount'] ?? 0);
$incurred_on = $_POST['incurred_on'] ?: null;
$payer     = trim($_POST['payer'] ?? '');
$notes     = trim($_POST['notes'] ?? '');

if (!$trip_id || $amount <= 0) {
    json_response(['error' => 'Missing required fields']);
}

// verify ownership
$stmt = $pdo->prepare("SELECT id FROM trips WHERE id = ? AND user_id = ?");
$stmt->execute([$trip_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    json_response(['error' => 'Trip not found or access denied']);
}

// insert with spot_name
$ins = $pdo->prepare("
    INSERT INTO trip_expenses (trip_id, category, spot_name, amount, incurred_on, payer, notes)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$ins->execute([
    $trip_id,
    $category,
    $spot_name ?: null,
    $amount,
    $incurred_on,
    $payer,
    $notes
]);

json_response([
    'success'    => true,
    'expense_id' => $pdo->lastInsertId()
]);
