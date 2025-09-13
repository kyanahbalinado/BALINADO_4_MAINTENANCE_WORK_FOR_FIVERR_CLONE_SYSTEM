<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];

$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error'], $_SESSION['success']);

$stmt = $pdo->query("
    SELECT p.id, p.title, p.description, u.name AS freelancer_name
    FROM proposals p
    JOIN users u ON p.freelancer_id = u.id
    ORDER BY p.id DESC
");
$proposals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Proposals</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Available Proposals</h1>
  <p><strong>Logged in as:</strong> <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>) | <a href="logout.php">Logout</a></p>  | <a href="offers_inbox.php">Offer Inbox</a>


  <?php if ($error): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert success"><?=htmlspecialchars($success)?></div><?php endif; ?>

  <?php if (empty($proposals)): ?>
    <p>No proposals found.</p>
  <?php else: ?>
    <?php foreach ($proposals as $proposal): ?>
      <div id="proposal-<?= $proposal['id'] ?>" class="proposal">
        <h2><?= htmlspecialchars($proposal['title']) ?></h2>
        <p><?= nl2br(htmlspecialchars($proposal['description'])) ?></p>
        <p class="meta">By <?= htmlspecialchars($proposal['freelancer_name']) ?></p>

        <?php if ($user['role'] === 'client'): ?>
          <form action="submit_offer.php" method="POST" class="offer-form">
            <input type="hidden" name="proposal_id" value="<?= $proposal['id'] ?>">
            <label>Offer Amount ($):</label>
            <input type="number" step="0.01" name="amount" required>

            <label>Message:</label>
            <textarea name="message" required></textarea>

            <button type="submit">Submit Offer</button>
          </form>
        <?php else: ?>
          <p style="color:#ccc">Freelancers cannot submit offers here.</p>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
</body>
</html>
