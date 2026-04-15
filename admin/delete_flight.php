<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Cek apakah ada order yang terkait dengan flight ini
$stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE flight_id = ?");
$stmt->execute([$id]);
$order_count = $stmt->fetchColumn();

if ($order_count > 0) {
    // Ada order terkait, tidak bisa hapus
    header('Location: dashboard.php?error=cannot_delete');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM flights WHERE id = ?");
if ($stmt->execute([$id])) {
    header('Location: dashboard.php?deleted=1');
} else {
    header('Location: dashboard.php?error=1');
}
exit;
?>