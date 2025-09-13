<?php
session_start();
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $_SESSION['user'] = $user;
        if ($user['role'] === 'client') header("Location: index.php");
        else header("Location: offers_inbox.php");
        exit;
    } else {
        $error = "Invalid user selection.";
    }
}

// fetch users
$stmt = $pdo->query("SELECT id, name, role FROM users ORDER BY role, name");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Login</h1>
  <?php if (!empty($error)): ?><div class="alert error"><?=htmlspecialchars($error)?></div><?php endif; ?>
  <form method="POST">
    <label>Select user</label>
    <select name="user_id" required>
      <option value="">-- Choose user --</option>
      <?php foreach ($users as $u): ?>
        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= $u['role'] ?>)</option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Login</button>
  </form>
</div>
</body>
</html>
