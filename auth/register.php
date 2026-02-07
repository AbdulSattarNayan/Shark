<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Invalid method']);
}

// Collect posted fields
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$password   = $_POST['password'] ?? '';
$confirm    = $_POST['confirm_password'] ?? '';

// Basic validation
if (
    $first_name === '' ||
    $last_name === '' ||
    $email === '' ||
    $password === '' ||
    $confirm === ''
) {
    json_response(['error' => 'All fields are required']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['error' => 'Invalid email address']);
}

if ($password !== $confirm) {
    json_response(['error' => 'Password and Confirm Password do not match']);
}

if (strlen($password) < 4) {
    json_response(['error' => 'Password must be at least 4 characters']);
}

// Build username from first + last name
$username = $first_name . ' ' . $last_name;

// Handle NID document upload (PDF or image)
$nidPath = null;

if (isset($_FILES['nid']) && $_FILES['nid']['error'] === UPLOAD_ERR_OK) {
    $tmpName  = $_FILES['nid']['tmp_name'];
    $origName = $_FILES['nid']['name'];
    $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    $allowedNidExt = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowedNidExt, true)) {
        json_response(['error' => 'NID must be a PDF or image (jpg, jpeg, png)']);
    }

    $nidUploadDir = __DIR__ . '/../uploads/nid/';
    if (!is_dir($nidUploadDir)) {
        mkdir($nidUploadDir, 0777, true);
    }

    $newNidName = 'nid_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $nidDestPath = $nidUploadDir . $newNidName;

    if (!move_uploaded_file($tmpName, $nidDestPath)) {
        json_response(['error' => 'Failed to upload NID document']);
    }

    $nidPath = 'uploads/nid/' . $newNidName;
} else {
    json_response(['error' => 'NID file is required']);
}

// Handle profile photo upload (image only)
$photoPath = null;

if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $tmpName  = $_FILES['photo']['tmp_name'];
    $origName = $_FILES['photo']['name'];
    $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    $allowedPhotoExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowedPhotoExt, true)) {
        json_response(['error' => 'Photo must be an image (jpg, jpeg, png, gif, webp)']);
    }

    $photoUploadDir = __DIR__ . '/../uploads/users/';
    if (!is_dir($photoUploadDir)) {
        mkdir($photoUploadDir, 0777, true);
    }

    $newPhotoName = 'user_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $photoDestPath = $photoUploadDir . $newPhotoName;

    if (!move_uploaded_file($tmpName, $photoDestPath)) {
        json_response(['error' => 'Failed to upload profile photo']);
    }

    $photoPath = 'uploads/users/' . $newPhotoName;
} else {
    json_response(['error' => 'Profile photo is required']);
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Insert user into database (users table must have these columns)
    $stmt = $pdo->prepare("
        INSERT INTO users (first_name, last_name, nid_file, photo_path, username, email, password)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $first_name,
        $last_name,
        $nidPath,
        $photoPath,
        $username,
        $email,
        $hash
    ]);

    $userId = (int)$pdo->lastInsertId();

    // Auto-login after registration
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;

    json_response([
        'success' => true,
        'user_id' => $userId,
        'username' => $username
    ]);

} catch (PDOException $e) {
    // Handle duplicate email or nid_file (if you keep a unique index)
    if (!empty($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
        json_response(['error' => 'Email or NID already exists']);
    }

    json_response(['error' => 'Database error: ' . $e->getMessage()]);
}
