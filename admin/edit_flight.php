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

$stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->execute([$id]);
$flight = $stmt->fetch();
if (!$flight) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_maskapai = trim($_POST['nama_maskapai']);
    $tanggal_berangkat = $_POST['tanggal_berangkat'];
    $tanggal_sampai = $_POST['tanggal_sampai'];
    $asal = trim($_POST['asal']);
    $tujuan = trim($_POST['tujuan']);
    $jumlah_bangku = (int)$_POST['jumlah_bangku'];
    $harga = (float)$_POST['harga'];

    if (empty($nama_maskapai) || empty($tanggal_berangkat) || empty($tanggal_sampai) || empty($asal) || empty($tujuan) || $jumlah_bangku <= 0 || $harga <= 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        $stmt = $pdo->prepare("UPDATE flights SET nama_maskapai = ?, tanggal_berangkat = ?, tanggal_sampai = ?, asal = ?, tujuan = ?, jumlah_bangku = ?, harga = ? WHERE id = ?");
        if ($stmt->execute([$nama_maskapai, $tanggal_berangkat, $tanggal_sampai, $asal, $tujuan, $jumlah_bangku, $harga, $id])) {
            header('Location: dashboard.php?success=1');
            exit;
        } else {
            $error = 'Gagal mengupdate jadwal!';
        }
    }
}
$title = 'Edit Jadwal Penerbangan';
include '../includes/header.php';
?>
<section class="mx-auto max-w-3xl">
    <div class="card card-pad">
        <div class="section-title">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Edit Jadwal Penerbangan</h2>
                <p class="mt-1 text-sm text-slate-600">Perbarui informasi jadwal dengan detail penerbangan yang benar.</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline no-underline">Kembali</a>
        </div>

        <?php if (isset($error)): ?>
            <div class="mt-5 alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="nama_maskapai" class="label">Nama Maskapai</label>
                <input type="text" class="input" id="nama_maskapai" name="nama_maskapai" value="<?php echo htmlspecialchars($flight['nama_maskapai']); ?>" required>
            </div>
            <div>
                <label for="tanggal_berangkat" class="label">Tanggal Berangkat</label>
                <input type="date" class="input" id="tanggal_berangkat" name="tanggal_berangkat" value="<?php echo htmlspecialchars($flight['tanggal_berangkat']); ?>" required>
            </div>
            <div>
                <label for="tanggal_sampai" class="label">Tanggal Sampai</label>
                <input type="date" class="input" id="tanggal_sampai" name="tanggal_sampai" value="<?php echo htmlspecialchars($flight['tanggal_sampai']); ?>" required>
            </div>
            <div>
                <label for="asal" class="label">Asal</label>
                <input type="text" class="input" id="asal" name="asal" value="<?php echo htmlspecialchars($flight['asal']); ?>" required>
            </div>
            <div>
                <label for="tujuan" class="label">Tujuan</label>
                <input type="text" class="input" id="tujuan" name="tujuan" value="<?php echo htmlspecialchars($flight['tujuan']); ?>" required>
            </div>
            <div>
                <label for="jumlah_bangku" class="label">Jumlah Bangku</label>
                <input type="number" class="input" id="jumlah_bangku" name="jumlah_bangku" value="<?php echo intval($flight['jumlah_bangku']); ?>" min="1" required>
            </div>
            <div>
                <label for="harga" class="label">Harga</label>
                <input type="number" class="input" id="harga" name="harga" value="<?php echo htmlspecialchars($flight['harga']); ?>" step="0.01" min="0" required>
            </div>
            <div class="sm:col-span-2 flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="dashboard.php" class="btn btn-outline no-underline">Batal</a>
            </div>
        </form>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
