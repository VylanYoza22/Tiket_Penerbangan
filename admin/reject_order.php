<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND status = 'pending'");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    header('Location: dashboard.php?error=invalid');
    exit;
}

$stmt = $pdo->prepare("UPDATE orders SET status = 'rejected' WHERE id = ?");
$stmt->execute([$id]);
header('Location: dashboard.php?rejected=1');
exit;
