<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];

if ($user['role'] !== 'client') {
    $_SESSION['error'] = "Only clients can submit offers.";
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Invalid request.";
    header("Location: index.php");
    exit;
}

$proposal_id = isset($_POST['proposal_id']) ? (int)$_POST['proposal_id'] : 0;
$amount = isset($_POST['amount']) ? trim($_POST['amount']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if (!$proposal_id || $amount === '' || $message === '') {
    $_SESSION['error'] = "All fields are required.";
    header("Location: index.php");
    exit;
}

// ensure proposal exists
$stmt = $pdo->prepare("SELECT id FROM proposals WHERE id = ?");
$stmt->execute([$proposal_id]);
if ($stmt->rowCount() === 0) {
    $_SESSION['error'] = "Proposal not found.";
    header("Location: index.php");
    exit;
}

// check duplicate (defensive)
$stmt = $pdo->prepare("SELECT id FROM offers WHERE client_id = ? AND proposal_id = ?");
$stmt->execute([$user['id'], $proposal_id]);
if ($stmt->rowCount() > 0) {
    $_SESSION['error'] = "You have already submitted an offer for this proposal.";
    header("Location: index.php");
    exit;
}

// insert
try {
    $stmt = $pdo->prepare("INSERT INTO offers (client_id, proposal_id, amount, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user['id'], $proposal_id, $amount, $message]);
    $_SESSION['success'] = "Offer submitted successfully!";
} catch (PDOException $e) {
    // handle unique constraint (if race condition)
    if ($e->getCode() === '23000') {
        $_SESSION['error'] = "You have already submitted an offer for this proposal.";
    } else {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }
}

header("Location: index.php");
exit;
