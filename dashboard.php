<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$full_name = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-wrapper">
        <header class="dashboard-header">
            <div class="dashboard-header-inner">
                <h1>Dashboard</h1>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
            <p class="welcome">Welcome, <?= htmlspecialchars($full_name) ?>!</p>
        </header>
        <main class="dashboard-main">
            <div class="dashboard-cards">
                <div class="card card-info">
                    <h2>Account Overview</h2>
                    <dl class="card-list">
                        <dt>Status</dt>
                        <dd>Active</dd>
                        <dt>Member since</dt>
                        <dd>January 2025</dd>
                        <dt>Plan</dt>
                        <dd>Standard</dd>
                    </dl>
                </div>
                <div class="card card-activity">
                    <h2>Recent Activity</h2>
                    <ul class="activity-list">
                        <li><span class="activity-time">Today</span> — Signed in successfully</li>
                        <li><span class="activity-time">This week</span> — Profile viewed 3 times</li>
                        <li><span class="activity-time">This month</span> — 5 logins</li>
                    </ul>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
