<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT o.*, f.nama_maskapai, f.asal, f.tujuan, f.tanggal_berangkat, f.tanggal_sampai FROM orders o JOIN flights f ON o.flight_id = f.id WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();
if (!$order) {
    header('Location: dashboard.php');
    exit;
}

$paymentMethods = [
    'Transfer Bank',
    'E-Wallet (OVO / GoPay)',
    'Kartu Kredit',
    'Virtual Account',
    'Bayar di Konter'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedPayment = $_POST['payment_method'] ?? '';
    if (!in_array($selectedPayment, $paymentMethods, true)) {
        $error = 'Pilih metode pembayaran yang valid.';
    } elseif (empty($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Unggah bukti pembayaran.';
    } else {
        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $fileType = mime_content_type($_FILES['payment_proof']['tmp_name']);
        if (!in_array($fileType, $allowedTypes, true)) {
            $error = 'Format bukti pembayaran harus JPEG, PNG, atau PDF.';
        } else {
            $uploadDir = dirname(__DIR__) . '/uploads/payment_proofs/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $originalName = basename($_FILES['payment_proof']['name']);
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
            $destination = $uploadDir . $safeName;

            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $destination)) {
                $stmt = $pdo->prepare("UPDATE orders SET payment_method = ?, payment_proof = ? WHERE id = ?");
                if ($stmt->execute([$selectedPayment, $safeName, $order_id])) {
                    header('Location: history.php?payment=success');
                    exit;
                }
                $error = 'Gagal menyimpan data pembayaran. Silakan coba lagi.';
            } else {
                $error = 'Unggah bukti pembayaran gagal. Silakan coba lagi.';
            }
        }
    }
}

$title = 'Pembayaran Tiket';
include '../includes/header.php';
?>
<section class="card card-pad">
    <div class="section-title">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Halaman Pembayaran</h2>
            <p class="mt-1 text-sm text-slate-600">Pilih metode pembayaran, unggah bukti, dan lanjutkan proses pemesanan Anda.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline no-underline">Kembali ke Dashboard</a>
    </div>

    <?php if (isset($error)): ?>
        <div class="mt-5 alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-5">
            <div class="rounded-2xl bg-slate-50 p-6 ring-1 ring-slate-900/5">
                <h3 class="text-base font-extrabold text-slate-900">Ringkasan Pesanan</h3>
                <p class="mt-4 text-base font-extrabold text-slate-900"><?php echo htmlspecialchars($order['nama_maskapai']); ?></p>
                <p class="mt-1 text-sm text-slate-600"><?php echo htmlspecialchars($order['asal'] . ' → ' . $order['tujuan']); ?></p>
                <p class="mt-1 text-sm text-slate-600">Tanggal: <?php echo htmlspecialchars($order['tanggal_berangkat']); ?> — <?php echo htmlspecialchars($order['tanggal_sampai']); ?></p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <div class="text-xs font-semibold text-slate-600">Jumlah Tiket</div>
                        <div class="mt-1 font-extrabold text-slate-900"><?php echo intval($order['jumlah_tiket']); ?></div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-slate-600">Total Harga</div>
                        <div class="mt-1 font-extrabold text-slate-900">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></div>
                    </div>
                </div>

                <div class="mt-6 alert alert-warning">
                    Setelah bukti pembayaran diunggah, admin akan memeriksa dan menyetujui pesanan Anda.
                </div>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="card card-pad">
                <h2 class="text-xl font-extrabold tracking-tight text-slate-900">Bayar Sekarang</h2>
                <p class="mt-1 text-sm text-slate-600">Metode pembayaran dan bukti transfer/ pembayaran.</p>

                <form method="post" enctype="multipart/form-data" class="mt-5 space-y-4">
                    <div>
                        <label for="payment_method" class="label">Pilih Metode Pembayaran</label>
                        <select id="payment_method" name="payment_method" class="select" required>
                            <option value="">Pilih metode...</option>
                            <?php foreach ($paymentMethods as $method): ?>
                                <option value="<?php echo htmlspecialchars($method); ?>" <?php echo (isset($selectedPayment) && $selectedPayment === $method) ? 'selected' : ''; ?>><?php echo htmlspecialchars($method); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="payment_proof" class="label">Unggah Bukti Pembayaran</label>
                        <input type="file" id="payment_proof" name="payment_proof" class="input" accept="image/jpeg,image/png,.pdf" required>
                        <p class="help">Terima file JPG, PNG, atau PDF.</p>
                    </div>
                    <?php if (!empty($order['payment_proof'])): ?>
                        <div class="alert alert-info">
                            Bukti pembayaran sebelumnya:
                            <a class="font-extrabold text-blue-700 no-underline hover:text-blue-800" href="../uploads/payment_proofs/<?php echo htmlspecialchars($order['payment_proof']); ?>" target="_blank">Lihat file</a>
                        </div>
                    <?php endif; ?>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="btn btn-primary">Unggah Bukti dan Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
