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

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND status = 'pending' FOR UPDATE");
    $stmt->execute([$id]);
    $order = $stmt->fetch();
    if (!$order) {
        $pdo->rollBack();
        header('Location: dashboard.php?error=invalid');
        exit;
    }

    $stmt = $pdo->prepare("SELECT jumlah_bangku FROM flights WHERE id = ? FOR UPDATE");
    $stmt->execute([$order['flight_id']]);
    $flight = $stmt->fetch();
    if (!$flight) {
        $pdo->rollBack();
        header('Location: dashboard.php?error=invalid');
        exit;
    }

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(jumlah_tiket), 0) AS used_seats FROM orders WHERE flight_id = ? AND status = 'approved'");
    $stmt->execute([$order['flight_id']]);
    $usedSeats = (int)($stmt->fetchColumn() ?? 0);

    $remainingSeats = (int)$flight['jumlah_bangku'] - $usedSeats;
    if ($remainingSeats < (int)$order['jumlah_tiket']) {
        $pdo->rollBack();
        header('Location: dashboard.php?error=no_seat');
        exit;
    }

    $stmt = $pdo->prepare("UPDATE orders SET status = 'approved' WHERE id = ?");
    $stmt->execute([$id]);
    $pdo->commit();
    header('Location: dashboard.php?approved=1');
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: dashboard.php?error=failed');
}
exit;
