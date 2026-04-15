<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            if ($user['role'] == 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../user/dashboard.php');
            }
            exit;
        } else {
            $error = 'Email atau password salah!';
        }
    }
}
$title = 'Login';
include '../includes/header.php';
?>
<section class="grid gap-6 lg:grid-cols-12 lg:items-start">
    <div class="lg:col-span-5">
        <div class="card card-pad">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali!</h2>
            <p class="mt-2 text-sm text-slate-600">Masuk untuk mengelola pemesanan tiket, melihat riwayat perjalanan, dan menikmati proses booking yang cepat dan profesional.</p>
            <ul class="mt-6 space-y-3 text-sm text-slate-600">
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-600"></span><span>Akses dashboard pengguna dan admin</span></li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-600"></span><span>Proses login aman dengan session</span></li>
                <li class="flex gap-2"><span class="mt-1 h-1.5 w-1.5 rounded-full bg-blue-600"></span><span>Kontrol penuh terhadap pesanan tiket</span></li>
            </ul>
        </div>
    </div>
    <div class="lg:col-span-7">
        <div class="card card-pad">
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Login</h2>
            <p class="mt-1 text-sm text-slate-600">Masukkan email dan password untuk melanjutkan.</p>

            <div class="mt-5 space-y-3">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Registrasi berhasil! Silakan login.</div>
                <?php endif; ?>
            </div>

            <form method="post" class="mt-5 space-y-4">
                <div>
                    <label for="email" class="label">Email</label>
                    <input type="email" class="input" id="email" name="email" placeholder="nama@domain.com" required>
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <input type="password" class="input" id="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-primary w-full">Login</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">Belum punya akun? <a class="font-extrabold text-blue-700 no-underline hover:text-blue-800" href="register.php">Daftar sekarang</a></p>
        </div>
    </div>
</section>
<?php include '../includes/footer.php'; ?>
