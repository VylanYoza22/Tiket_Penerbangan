<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';
$title = 'Riwayat Pembelian';
include '../includes/header.php';

// Ambil data orders user
$stmt = $pdo->prepare("SELECT o.*, f.nama_maskapai, f.asal, f.tujuan FROM orders o JOIN flights f ON o.flight_id = f.id WHERE o.user_id = ? ORDER BY o.tanggal_pemesanan DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

function renderPassengerNames($order) {
    $names = [htmlspecialchars($order['nama_penumpang'])];
    if (!empty($order['passenger_list'])) {
        $extra = json_decode($order['passenger_list'], true);
        if (is_array($extra)) {
            foreach ($extra as $item) {
                $names[] = htmlspecialchars($item);
            }
        }
    }
    return implode(', ', $names);
}

function renderStatusBadge($status) {
    if ($status === 'approved') {
        return '<span class="badge border-emerald-200 bg-emerald-50 text-emerald-700">Disetujui</span>';
    }
    if ($status === 'rejected') {
        return '<span class="badge border-red-200 bg-red-50 text-red-700">Ditolak</span>';
    }
    return '<span class="badge border-amber-200 bg-amber-50 text-amber-800">Pending</span>';
}
?>
<section class="card card-pad">
    <div class="section-title">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Riwayat Pembelian Tiket</h2>
            <p class="mt-1 text-sm text-slate-600">Semua pesanan Anda ditampilkan di sini beserta status persetujuan dari admin.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline no-underline">Kembali ke Dashboard</a>
    </div>

    <div class="mt-6 table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Penerbangan</th>
                    <th>Penumpang</th>
                    <th>Jumlah Tiket</th>
                    <th>Total Harga</th>
                    <th>Metode Bayar</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Tanggal Pemesanan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="font-semibold text-slate-900"><?php echo htmlspecialchars($order['nama_maskapai'] . ' (' . $order['asal'] . '-' . $order['tujuan'] . ')'); ?></td>
                            <td><?php echo renderPassengerNames($order); ?></td>
                            <td><?php echo intval($order['jumlah_tiket']); ?></td>
                            <td>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $order['payment_method'] ? htmlspecialchars($order['payment_method']) : '<span class="text-slate-500">Belum bayar</span>'; ?></td>
                            <td>
                                <?php if (!empty($order['payment_proof'])): ?>
                                    <a href="../uploads/payment_proofs/<?php echo htmlspecialchars($order['payment_proof']); ?>" target="_blank" class="font-semibold text-blue-700 no-underline hover:text-blue-800">Lihat</a>
                                <?php else: ?>
                                    <span class="text-slate-500">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo renderStatusBadge($order['status']); ?></td>
                            <td><?php echo htmlspecialchars($order['tanggal_pemesanan']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="py-8 text-center text-sm text-slate-500">Belum ada riwayat pembelian.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
