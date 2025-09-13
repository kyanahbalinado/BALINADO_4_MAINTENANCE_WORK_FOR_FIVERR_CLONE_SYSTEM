<?php
session_start();
require_once "config.php";

// Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];
$role = $user['role'];

// If user is a client → show offers they submitted
// If user is a freelancer → show offers received on their proposals
if ($role === 'client') {
    $stmt = $pdo->prepare("
        SELECT o.id, o.amount, o.message, o.created_at,
               p.title AS proposal_title,
               u.name AS freelancer_name
        FROM offers o
        JOIN proposals p ON o.proposal_id = p.id
        JOIN users u ON p.freelancer_id = u.id
        WHERE o.client_id = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($role === 'freelancer') {
    $stmt = $pdo->prepare("
        SELECT o.id, o.amount, o.message, o.created_at,
               p.title AS proposal_title,
               u.name AS client_name
        FROM offers o
        JOIN proposals p ON o.proposal_id = p.id
        JOIN users u ON o.client_id = u.id
        WHERE p.freelancer_id = ?
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $offers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $offers = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Offer Inbox</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Offer Inbox</h1>
    <p><strong>Logged in as:</strong> <?= htmlspecialchars($user['name']); ?> (<?= $role; ?>) | 
       <a href="index.php">Back to Proposals</a> | 
       <a href="logout.php">Logout</a></p>

    <?php if (empty($offers)): ?>
        <p>No offers found.</p>
    <?php else: ?>
        <?php foreach ($offers as $offer): ?>
            <div class="card">
                <h2><?= htmlspecialchars($offer['proposal_title']); ?></h2>
                <p><strong>Amount:</strong> $<?= number_format($offer['amount'], 2); ?></p>
                <p><strong>Message:</strong> <?= htmlspecialchars($offer['message']); ?></p>
                <p><em>Submitted on <?= $offer['created_at']; ?></em></p>

                <?php if ($role === 'client'): ?>
                    <p><strong>Freelancer:</strong> <?= htmlspecialchars($offer['freelancer_name']); ?></p>
                <?php elseif ($role === 'freelancer'): ?>
                    <p><strong>Client:</strong> <?= htmlspecialchars($offer['client_name']); ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>
