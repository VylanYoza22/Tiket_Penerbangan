<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';
$title = 'Dashboard User';
include '../includes/header.php';

// Ambil data flights beserta sisa bangku
$stmt = $pdo->query("SELECT f.*, COALESCE(SUM(o.jumlah_tiket), 0) AS used_seats, f.jumlah_bangku - COALESCE(SUM(o.jumlah_tiket), 0) AS remaining_seats FROM flights f LEFT JOIN orders o ON o.flight_id = f.id AND o.status = 'approved' WHERE f.tanggal_berangkat >= CURDATE() GROUP BY f.id ORDER BY f.tanggal_berangkat ASC");
$flights = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT COUNT(*) AS total_orders FROM orders WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$orderCount = $stmt->fetchColumn();
?>
<section class="card card-pad">
    <div class="section-title">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Dashboard User</h2>
            <p class="mt-1 text-sm text-slate-600">Halo <?php echo htmlspecialchars($_SESSION['nama']); ?>, lihat jadwal penerbangan terbaru dan riwayat pemesanan Anda.</p>
        </div>
        <a href="history.php" class="btn btn-outline no-underline">Lihat Riwayat</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-900/5">
            <div class="text-xs font-semibold text-slate-600">Tiket dipesan</div>
            <div class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900"><?php echo $orderCount; ?></div>
        </div>
        <div class="rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-900/5">
            <div class="text-xs font-semibold text-slate-600">Penerbangan tersedia</div>
            <div class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900"><?php echo count($flights); ?></div>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="mt-6 alert alert-info">Pesanan berhasil dibuat dan menunggu persetujuan admin.</div>
    <?php endif; ?>
</section>

<section class="mt-6 card card-pad">
    <div class="section-title">
        <div>
            <h3 class="text-lg font-extrabold tracking-tight text-slate-900">Jadwal Penerbangan Tersedia</h3>
            <p class="mt-1 text-sm text-slate-600">Pilih penerbangan dan pesan tiket sekarang.</p>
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
                        <td colspan="6" class="py-8 text-center text-sm text-slate-500">Tidak ada jadwal penerbangan tersedia saat ini.</td>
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
                        <a href="book_ticket.php?id=<?php echo $flight['id']; ?>" class="btn btn-primary no-underline">Pesan</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
