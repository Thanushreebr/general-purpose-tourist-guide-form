<?php
session_start();
require_once __DIR__ . '/config/db.php';

$registration = $_SESSION['last_registration'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Submitted - Tourist Guide Registry</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-inner">
            <a href="index.php" class="brand">Tourist Guide Registry</a>
            <div class="nav-links">
                <a href="index.php">Register</a>
                <a href="guides.php">Find a Guide</a>
                <a href="admin.php">Admin Panel</a>
            </div>
        </div>
    </nav>

    <main class="form-container">
        <div class="form-header-card">
            <div class="accent-bar"></div>
            <h1>Registration Recorded</h1>
            <?php if ($registration): ?>
                <p class="subtitle">
                    Thank you, <strong><?= e($registration['name']) ?></strong>. Your tourist guide application has been saved.
                </p>
                <div class="receipt-box">
                    <div><span>Registration Code:</span> <strong><?= e($registration['code']) ?></strong></div>
                    <div><span>Email:</span> <?= e($registration['email']) ?></div>
                    <div><span>Location:</span> <?= e($registration['city'] . ', ' . $registration['country']) ?></div>
                    <div><span>Status:</span> <span class="badge badge-pending">Pending Review</span></div>
                </div>
            <?php else: ?>
                <p class="subtitle">Your response has been recorded.</p>
            <?php endif; ?>

            <div class="form-actions mt-md">
                <a href="index.php" class="btn-primary">Submit another response</a>
                <a href="guides.php" class="btn-secondary">Browse Approved Guides</a>
            </div>
        </div>
    </main>
</body>
</html>
