<?php
// init.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// helper: require JSON response header when outputting arrays
function json_response($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// simple auth helper
function require_auth() {
    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        json_response(['error' => 'Unauthorized']);
    }
}

