

<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../init.php';
//require_auth();
file_put_contents("debug.log", print_r($_POST, true), FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'error' => 'Invalid method']);
}

$user_id    = $_SESSION['user_id'];
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$new_pass   = $_POST['new_password'] ?? '';
$confirm    = $_POST['confirm_password'] ?? '';

if ($first_name === '' || $last_name === '' || $email === '') {
    json_response(['success' => false, 'error' => 'First name, last name and email are required']);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'error' => 'Invalid email address']);
}

// check if email already used by another user
$check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id <> ?");
$check->execute([$email, $user_id]);
if ($check->fetch()) {
    json_response(['success' => false, 'error' => 'This email is already used by another account']);
}

// handle optional new photo upload
$photoPath = null;
$hasNewPhoto = isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK;

if ($hasNewPhoto) {
    $tmpName  = $_FILES['photo']['tmp_name'];
    $origName = $_FILES['photo']['name'];
    $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

    $allowedPhotoExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowedPhotoExt, true)) {
        json_response(['success' => false, 'error' => 'Photo must be an image (jpg, jpeg, png, gif, webp)']);
    }

    $photoUploadDir = __DIR__ . '/../uploads/users/';
    if (!is_dir($photoUploadDir)) {
        mkdir($photoUploadDir, 0777, true);
    }

    $newPhotoName = 'user_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
    $photoDestPath = $photoUploadDir . $newPhotoName;

    if (!move_uploaded_file($tmpName, $photoDestPath)) {
        json_response(['success' => false, 'error' => 'Failed to upload profile photo']);
    }

    $photoPath = 'uploads/users/' . $newPhotoName;
}

// handle optional password change
$setPassword = false;
$hash = null;

if ($new_pass !== '' || $confirm !== '') {
    if ($new_pass !== $confirm) {
        json_response(['success' => false, 'error' => 'New password and confirm password do not match']);
    }
    if (strlen($new_pass) < 4) {
        json_response(['success' => false, 'error' => 'New password must be at least 4 characters']);
    }
    $hash = password_hash($new_pass, PASSWORD_DEFAULT);
    $setPassword = true;
}

// build dynamic update query
$fields = ['first_name = ?', 'last_name = ?', 'email = ?'];
$params = [$first_name, $last_name, $email];

if ($photoPath !== null) {
    $fields[] = 'photo_path = ?';
    $params[] = $photoPath;
}

if ($setPassword) {
    $fields[] = 'password = ?';
    $params[] = $hash;
}

$params[] = $user_id;

$sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// update session username
$_SESSION['username'] = $first_name . ' ' . $last_name;

json_response([
    'success' => true
]);
