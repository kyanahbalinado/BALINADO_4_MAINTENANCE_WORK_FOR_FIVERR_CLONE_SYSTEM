<?php
// DEV: show errors (remove or disable on production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// DB connection
$host = "localhost";
$dbname = "fiverr_clone";
$username = "root";   // change if different
$password = "";       // change if different

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    // Show friendly message for local debugging
    die("DB Connection failed: " . $e->getMessage());
}
