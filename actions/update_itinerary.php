<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
require_auth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error'=>'Invalid method']);

$id = intval($_POST['id'] ?? 0);
if (!$id) json_response(['error'=>'Missing id']);

// fetch item + trip ownership
$stmt = $pdo->prepare("SELECT i.*, t.user_id FROM itineraries i JOIN trips t ON t.id = i.trip_id WHERE i.id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row || $row['user_id'] != $_SESSION['user_id']) json_response(['error'=>'Not found or unauthorized']);

// allowed updates
$fields = ['day_index','start_time','end_time','activity','location','notes','position'];
$sets = [];
$values = [];
foreach ($fields as $f) {
    if (isset($_POST[$f])) {
        $sets[] = "$f = ?";
        $values[] = $_POST[$f];
    }
}
if (!$sets) json_response(['error'=>'No fields to update']);

$values[] = $id;
$sql = "UPDATE itineraries SET ".implode(',',$sets)." WHERE id = ?";
$upd = $pdo->prepare($sql);
$upd->execute($values);

json_response(['success'=>true]);
