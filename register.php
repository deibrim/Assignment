<?php
require_once __DIR__ . '/config.php';

$errors = [];
$full_name = $username = $email = $gender = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $gender = $_POST['gender'] ?? '';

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

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare('INSERT INTO users (full_name, username, email, password, gender) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$full_name, $username, $email, $password_hash, $gender]);
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $errors[] = 'Username or email already exists. Please choose another.';
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>User Registration</h1>
        <?php if (!empty($errors)): ?>
            <ul class="errors">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="field">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required>
            </div>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>
            </div>
            <div class="field">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="field">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <div class="field">
                <span class="label">Gender</span>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="male" <?= $gender === 'male' ? 'checked' : '' ?>> Male</label>
                    <label><input type="radio" name="gender" value="female" <?= $gender === 'female' ? 'checked' : '' ?>> Female</label>
                    <label><input type="radio" name="gender" value="other" <?= $gender === 'other' ? 'checked' : '' ?>> Other</label>
                </div>
            </div>
            <div class="field">
                <button type="submit">Register</button>
            </div>
        </form>
        <p class="link"><a href="login.php">Already have an account? Log in</a></p>
    </div>
</body>
</html>
