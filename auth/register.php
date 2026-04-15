<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = 'user'; // Default role

    if (empty($nama) || empty($email) || empty($password)) {
        $error = 'Semua field harus diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email tidak valid!';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$nama, $email, $hashed_password, $role])) {
                header('Location: login.php?success=1');
                exit;
            } else {
                $error = 'Registrasi gagal!';
            }
        }
    }
}
$title = 'Register';
include '../includes/header.php';
?>
<section class="grid gap-6 lg:grid-cols-12 lg:items-start">
    <div class="lg:col-span-5">
        <div class="card card-pad">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Buat akun baru</h2>
            <p class="mt-2 text-sm text-slate-600">Daftar sekarang untuk memesan tiket, menyimpan riwayat penerbangan, dan mendapatkan kontrol penuh atas perjalanan Anda.</p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-600"></span><span>Akses dashboard pemesanan modern</span></li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-600"></span><span>Pesan banyak penumpang tanpa repot</span></li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-600"></span><span>Login cepat dengan keamanan session</span></li>
            </ul>
        </div>
    </div>
    <div class="lg:col-span-7">
        <div class="card card-pad">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Register</h2>
            <p class="mt-1 text-sm text-slate-600">Isi data dengan benar untuk membuat akun.</p>

            <div class="mt-5">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
            </div>

            <form method="post" class="mt-5 space-y-4">
                <div>
                    <label for="nama" class="label">Nama Lengkap</label>
                    <input type="text" class="input" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                <div>
                    <label for="email" class="label">Email</label>
                    <input type="email" class="input" id="email" name="email" placeholder="nama@domain.com" required>
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <input type="password" class="input" id="password" name="password" placeholder="Buat password" required>
                </div>
                <button type="submit" class="btn btn-primary w-full">Daftar</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">Sudah punya akun? <a class="font-extrabold text-blue-700 no-underline hover:text-blue-800" href="login.php">Login di sini</a></p>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
