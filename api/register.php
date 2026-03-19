<?php
header('Content-Type: application/json');
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
}
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'errors' => ['Method not allowed.']]);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$full_name = trim($input['full_name'] ?? '');
$username = trim($input['username'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$confirm_password = $input['confirm_password'] ?? '';
$gender = $input['gender'] ?? '';

$errors = [];

if ($full_name === '') {
    $errors[] = 'Full Name is required.';
}
if ($username === '') {
    $errors[] = 'Username is required.';
}
if ($email === '') {
    $errors[] = 'Email Address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($password === '') {
    $errors[] = 'Password is required.';
}
if ($confirm_password === '') {
    $errors[] = 'Confirm Password is required.';
} elseif ($password !== $confirm_password) {
    $errors[] = 'Password and Confirm Password must match.';
}
if ($gender === '') {
    $errors[] = 'Please select a gender.';
} elseif (!in_array($gender, ['male', 'female', 'other'], true)) {
    $errors[] = 'Invalid gender selection.';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $stmt = $pdo->prepare('INSERT INTO users (full_name, username, email, password, gender) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$full_name, $username, $email, $password_hash, $gender]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        $errors[] = 'Username or email already exists. Please choose another.';
    } else {
        $errors[] = 'Registration failed. Please try again.';
    }
    echo json_encode(['success' => false, 'errors' => $errors]);
}
