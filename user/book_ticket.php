<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        f.*,
        COALESCE(SUM(o.jumlah_tiket), 0) AS used_seats,
        f.jumlah_bangku - COALESCE(SUM(o.jumlah_tiket), 0) AS remaining_seats
    FROM flights f
    LEFT JOIN orders o ON o.flight_id = f.id AND o.status = 'approved'
    WHERE f.id = ?
    GROUP BY f.id
");
$stmt->execute([$id]);
$flight = $stmt->fetch();
if (!$flight) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_penumpang = trim($_SESSION['nama']);
    $jumlah_tiket = (int)$_POST['jumlah_tiket'];
    $passenger_list = [];

    if ($jumlah_tiket > 1 && isset($_POST['passenger_name']) && is_array($_POST['passenger_name'])) {
        foreach ($_POST['passenger_name'] as $passenger_name) {
            $trimmed = trim($passenger_name);
            if ($trimmed !== '') {
                $passenger_list[] = $trimmed;
            }
        }
    }

    $total_harga = $jumlah_tiket * $flight['harga'];

    if ($jumlah_tiket <= 0) {
        $error = 'Jumlah tiket harus diisi dan lebih dari 0!';
    } elseif ($jumlah_tiket > (int)$flight['remaining_seats']) {
        $error = 'Jumlah tiket melebihi bangku tersedia!';
    } elseif ($jumlah_tiket > 1 && count($passenger_list) !== $jumlah_tiket - 1) {
        $error = 'Lengkapi nama penumpang tambahan sesuai jumlah tiket.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, flight_id, nama_penumpang, passenger_list, jumlah_tiket, total_harga, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$_SESSION['user_id'], $id, $nama_penumpang, $passenger_list ? json_encode($passenger_list) : null, $jumlah_tiket, $total_harga])) {
            $orderId = $pdo->lastInsertId();
            header('Location: payment.php?order_id=' . $orderId);
            exit;
        } else {
            $error = 'Pemesanan gagal!';
        }
    }
}
$title = 'Pesan Tiket';
include '../includes/header.php';
?>
<section class="grid gap-6 lg:grid-cols-12 lg:items-start">
    <div class="lg:col-span-5">
        <div class="card card-pad">
            <h2 class="text-xl font-extrabold tracking-tight text-slate-900">Detail Penerbangan</h2>
            <p class="mt-4 text-base font-extrabold text-slate-900"><?php echo htmlspecialchars($flight['nama_maskapai']); ?></p>
            <p class="mt-1 text-sm text-slate-600"><?php echo htmlspecialchars($flight['asal'] . ' → ' . $flight['tujuan']); ?></p>
            <p class="mt-1 text-sm text-slate-600">Tanggal: <?php echo htmlspecialchars($flight['tanggal_berangkat']); ?> — <?php echo htmlspecialchars($flight['tanggal_sampai']); ?></p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-900/5">
                    <div class="text-xs font-semibold text-slate-600">Harga per tiket</div>
                    <div class="mt-1 font-extrabold text-slate-900">Rp <?php echo number_format($flight['harga'], 0, ',', '.'); ?></div>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-900/5">
                    <div class="text-xs font-semibold text-slate-600">Bangku tersedia</div>
                    <div class="mt-1 font-extrabold text-slate-900"><?php echo max(0, intval($flight['remaining_seats'])); ?></div>
                </div>
            </div>

            <div class="mt-6 alert alert-info">
                Pesanan akan disimpan <span class="font-extrabold">pending</span> sampai admin menyetujui.
            </div>
        </div>
    </div>

    <div class="lg:col-span-7">
        <div class="card card-pad">
            <div class="section-title">
                <div>
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Pesan Tiket</h2>
                    <p class="mt-1 text-sm text-slate-600">Lengkapi jumlah tiket dan data penumpang.</p>
                </div>
                <a href="dashboard.php" class="btn btn-outline no-underline">Kembali</a>
            </div>

            <?php if (isset($error)): ?>
                <div class="mt-5 alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="mt-5 space-y-4">
                <div>
                    <label class="label">Nama Penumpang</label>
                    <input type="text" class="input" value="<?php echo htmlspecialchars($_SESSION['nama']); ?>" readonly>
                </div>
                <div>
                    <label for="jumlah_tiket" class="label">Jumlah Tiket</label>
                    <input type="number" class="input" id="jumlah_tiket" name="jumlah_tiket" min="1" max="<?php echo max(0, intval($flight['remaining_seats'])); ?>" value="1" required>
                </div>
                <div id="extra-passengers"></div>
                <div>
                    <label for="total_harga" class="label">Total Harga</label>
                    <input type="text" class="input" id="total_harga" readonly>
                    <p class="help">Total otomatis mengikuti jumlah tiket.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
const jumlahTiketInput = document.getElementById('jumlah_tiket');
const totalHargaInput = document.getElementById('total_harga');
const extraContainer = document.getElementById('extra-passengers');
const pricePerTicket = <?php echo $flight['harga']; ?>;

function renderExtraPassengers() {
    const jumlah = parseInt(jumlahTiketInput.value) || 1;
    const ekstra = Math.max(0, jumlah - 1);
    totalHargaInput.value = 'Rp ' + (jumlah * pricePerTicket).toLocaleString('id-ID');
    extraContainer.innerHTML = '';

    if (ekstra > 0) {
        const title = document.createElement('div');
        title.className = 'mt-2';
        title.innerHTML = '<label class="label">Penumpang Tambahan</label>';
        extraContainer.appendChild(title);

        for (let i = 1; i <= ekstra; i++) {
            const wrapper = document.createElement('div');
            wrapper.className = 'mt-3';
            wrapper.innerHTML = `
                <label class="label">Nama Penumpang ${i + 1}</label>
                <input type="text" name="passenger_name[]" class="input" placeholder="Nama Penumpang ${i + 1}" required>
            `;
            extraContainer.appendChild(wrapper);
        }
    }
}

jumlahTiketInput.addEventListener('input', renderExtraPassengers);
window.addEventListener('load', renderExtraPassengers);
</script>
<?php include '../includes/footer.php'; ?>
