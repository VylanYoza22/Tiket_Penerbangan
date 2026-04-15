<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';
$title = 'Dashboard Admin';
include '../includes/header.php';

// Ambil data flights beserta sisa bangku
$stmt = $pdo->query("SELECT f.*, COALESCE(SUM(o.jumlah_tiket), 0) AS used_seats, f.jumlah_bangku - COALESCE(SUM(o.jumlah_tiket), 0) AS remaining_seats FROM flights f LEFT JOIN orders o ON o.flight_id = f.id AND o.status = 'approved' GROUP BY f.id ORDER BY f.tanggal_berangkat DESC");
$flights = $stmt->fetchAll();

$stmt = $pdo->query("SELECT COUNT(*) AS total_orders FROM orders");
$totalOrders = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) AS total_users FROM users");
$totalUsers = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) AS pending_orders FROM orders WHERE status = 'pending'");
$pendingOrders = $stmt->fetchColumn();

// Ambil data orders
$stmt = $pdo->query("SELECT o.*, f.nama_maskapai, f.asal, f.tujuan, u.nama AS nama_user FROM orders o JOIN flights f ON o.flight_id = f.id JOIN users u ON o.user_id = u.id ORDER BY o.tanggal_pemesanan DESC");
$orders = $stmt->fetchAll();
?>
<section class="space-y-6">
    <div class="card card-pad">
        <div class="section-title">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Dashboard Admin</h2>
                <p class="mt-1 text-sm text-slate-600">Kelola jadwal penerbangan, review pemesanan, dan setujui order pengguna.</p>
            </div>
            <a href="add_flight.php" class="btn btn-success no-underline">Tambah Jadwal</a>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-900/5">
                <div class="text-xs font-semibold text-slate-600">Total Pengguna</div>
                <div class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900"><?php echo intval($totalUsers); ?></div>
            </div>
            <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-900/5">
                <div class="text-xs font-semibold text-slate-600">Total Jadwal</div>
                <div class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900"><?php echo count($flights); ?></div>
            </div>
            <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-900/5">
                <div class="text-xs font-semibold text-slate-600">Pending Order</div>
                <div class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900"><?php echo intval($pendingOrders); ?></div>
            </div>
        </div>

        <div class="mt-6 space-y-3">
            <?php if (isset($_GET['approved'])): ?>
                <div class="alert alert-success">Pesanan telah disetujui dan kursi telah dikurangi.</div>
            <?php elseif (isset($_GET['rejected'])): ?>
                <div class="alert alert-warning">Pesanan telah ditolak.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'no_seat'): ?>
                <div class="alert alert-danger">Kursi tidak cukup untuk menyetujui pesanan ini.</div>
            <?php elseif (isset($_GET['error']) && $_GET['error'] === 'cannot_delete'): ?>
                <div class="alert alert-danger">Tidak dapat menghapus jadwal penerbangan karena masih ada pesanan terkait.</div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Terjadi kesalahan pada permintaan.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card card-pad">
        <div class="section-title">
            <div>
                <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Jadwal Penerbangan</h3>
                <p class="mt-1 text-sm text-slate-600">Kelola jadwal penerbangan yang tersedia untuk dipesan.</p>
            </div>
        </div>

        <div class="mt-5 table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Maskapai</th>
                        <th>Asal - Tujuan</th>
                        <th>Tanggal</th>
                        <th>Harga</th>
                        <th>Sisa Bangku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($flights) === 0): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-slate-500">Belum ada jadwal penerbangan.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($flights as $flight): ?>
                    <tr>
                        <td class="font-semibold text-slate-900"><?php echo htmlspecialchars($flight['nama_maskapai']); ?></td>
                        <td><?php echo htmlspecialchars($flight['asal'] . ' - ' . $flight['tujuan']); ?></td>
                        <td><?php echo htmlspecialchars($flight['tanggal_berangkat']); ?></td>
                        <td>Rp <?php echo number_format($flight['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo max(0, intval($flight['remaining_seats'])); ?></td>
                        <td>
                            <div class="flex flex-wrap gap-2">
                                <a href="edit_flight.php?id=<?php echo $flight['id']; ?>" class="btn btn-outline no-underline">Edit</a>
                                <a href="delete_flight.php?id=<?php echo $flight['id']; ?>" class="btn btn-danger no-underline" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-pad">
        <div class="section-title">
            <div>
                <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Data Pembelian Tiket</h3>
                <p class="mt-1 text-sm text-slate-600">Review dan konfirmasi pemesanan pengguna.</p>
            </div>
        </div>

        <div class="mt-5 table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Penerbangan</th>
                        <th>Penumpang</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Metode Bayar</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($orders) === 0): ?>
                        <tr>
                            <td colspan="9" class="py-8 text-center text-sm text-slate-500">Belum ada pembelian tiket.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($orders as $order): ?>
                        <?php
                            $passengers = [htmlspecialchars($order['nama_penumpang'])];
                            if (!empty($order['passenger_list'])) {
                                $extra = json_decode($order['passenger_list'], true);
                                if (is_array($extra)) {
                                    foreach ($extra as $item) {
                                        $passengers[] = htmlspecialchars($item);
                                    }
                                }
                            }

                            $statusBadge = '<span class="badge border-amber-200 bg-amber-50 text-amber-800">Pending</span>';
                            if ($order['status'] === 'approved') {
                                $statusBadge = '<span class="badge border-emerald-200 bg-emerald-50 text-emerald-700">Approved</span>';
                            } elseif ($order['status'] === 'rejected') {
                                $statusBadge = '<span class="badge border-red-200 bg-red-50 text-red-700">Rejected</span>';
                            }
                        ?>
                        <tr>
                            <td class="font-semibold text-slate-900"><?php echo htmlspecialchars($order['nama_user']); ?></td>
                            <td><?php echo htmlspecialchars($order['nama_maskapai'] . ' (' . $order['asal'] . '-' . $order['tujuan'] . ')'); ?></td>
                            <td><?php echo implode(', ', $passengers); ?></td>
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
                            <td><?php echo $statusBadge; ?></td>
                            <td>
                                <?php if ($order['status'] === 'pending'): ?>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="approve_order.php?id=<?php echo $order['id']; ?>" class="btn btn-success no-underline">Approve</a>
                                        <a href="reject_order.php?id=<?php echo $order['id']; ?>" class="btn btn-danger no-underline">Reject</a>
                                    </div>
                                <?php else: ?>
                                    <span class="badge badge-muted">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
