<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: user/dashboard.php');
    }
    exit;
}
$title = 'Selamat Datang';
include 'includes/header.php';
?>
<section class="rounded-3xl bg-blue-600 text-white shadow-sm ring-1 ring-white/10">
    <div class="p-7 sm:p-10">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div>
                <span class="inline-flex items-center rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white/90">Pemesanan tiket pesawat modern</span>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight sm:text-5xl">Terbang lebih cepat, aman, dan tanpa ribet.</h1>
                <p class="mt-4 max-w-prose text-white/85">Pesan tiket penerbangan dengan mudah, atur kursi favorit, dan pantau perjalanan Anda secara real-time melalui portal sederhana untuk pengguna dan admin.</p>

                <div class="mt-7 flex flex-wrap items-center gap-4">
                    <a href="auth/login.php" class="btn btn-lg bg-white text-blue-700 hover:bg-slate-100 no-underline">Masuk untuk mulai</a>
                    <a href="auth/register.php" class="text-base font-semibold text-white/90 no-underline hover:text-white">Belum punya akun? Daftar</a>
                </div>

                <div class="mt-7 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-semibold tracking-wide text-white/80">Respons cepat</div>
                        <div class="mt-1 text-sm font-bold text-white/95">Booking &amp; pembayaran</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-semibold tracking-wide text-white/80">Status jelas</div>
                        <div class="mt-1 text-sm font-bold text-white/95">Pending / Approve</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                        <div class="text-xs font-semibold tracking-wide text-white/80">Untuk semua</div>
                        <div class="mt-1 text-sm font-bold text-white/95">User &amp; Admin</div>
                    </div>
                </div>
            </div>

            <div class="card card-pad">
                <div class="flex items-center justify-between">
                    <span class="badge badge-muted">Promo Terbaru</span>
                    <span class="text-xs font-semibold text-slate-500">Selamat datang</span>
                </div>
                <h3 class="mt-4 text-xl font-extrabold tracking-tight text-slate-900">Jakarta &rarr; Bali</h3>
                <p class="mt-1 text-sm text-slate-600">Keberangkatan 24 Mei &bull; 08:30 WIB</p>

                <div class="mt-6 grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Maskapai</div>
                        <div class="mt-1 font-bold text-slate-900">Garuda Indonesia</div>
                    </div>
                    <div>
                        <div class="text-xs font-semibold text-slate-500">Durasi</div>
                        <div class="mt-1 font-bold text-slate-900">1j 45m</div>
                    </div>
                </div>

                <div class="mt-7 rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-900/5">
                    <div class="text-xs font-semibold text-slate-600">Harga mulai dari</div>
                    <div class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900">Rp 550.000</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mt-8 grid gap-4 md:grid-cols-3">
    <div class="card card-pad">
        <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-700 ring-1 ring-blue-100">01</div>
        <h3 class="text-base font-extrabold text-slate-900">Pilih jadwal dengan cepat</h3>
        <p class="mt-1 text-sm text-slate-600">Lihat daftar penerbangan yang tersedia, lengkap dengan harga dan sisa bangku.</p>
    </div>
    <div class="card card-pad">
        <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-700 ring-1 ring-blue-100">02</div>
        <h3 class="text-base font-extrabold text-slate-900">Pembayaran rapi &amp; aman</h3>
        <p class="mt-1 text-sm text-slate-600">Pilih metode pembayaran, unggah bukti, lalu tunggu verifikasi admin dengan transparan.</p>
    </div>
    <div class="card card-pad">
        <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-sm font-extrabold text-blue-700 ring-1 ring-blue-100">03</div>
        <h3 class="text-base font-extrabold text-slate-900">Riwayat selalu tersimpan</h3>
        <p class="mt-1 text-sm text-slate-600">Pantau semua pemesanan dari satu halaman riwayat, termasuk status persetujuan.</p>
    </div>
</section>

<section class="mt-8 card card-pad">
    <div class="section-title">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">Cara pesan tiket</h2>
            <p class="mt-1 text-sm text-slate-600">3 langkah singkat untuk menyelesaikan pemesanan.</p>
        </div>
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="mb-3 inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-sm font-extrabold text-slate-700">1</div>
            <h3 class="text-sm font-extrabold text-slate-900">Masuk atau buat akun</h3>
            <p class="mt-1 text-sm text-slate-600">Akun digunakan untuk menyimpan riwayat dan melacak status pesanan.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="mb-3 inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-sm font-extrabold text-slate-700">2</div>
            <h3 class="text-sm font-extrabold text-slate-900">Pilih penerbangan &amp; isi penumpang</h3>
            <p class="mt-1 text-sm text-slate-600">Tentukan jumlah tiket, lalu tambahkan nama penumpang lain bila perlu.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="mb-3 inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-sm font-extrabold text-slate-700">3</div>
            <h3 class="text-sm font-extrabold text-slate-900">Bayar &amp; tunggu verifikasi</h3>
            <p class="mt-1 text-sm text-slate-600">Unggah bukti pembayaran. Admin akan meninjau dan menyetujui pesanan.</p>
        </div>
    </div>

    <div class="mt-7 flex flex-wrap items-center gap-4">
        <a href="auth/login.php" class="btn btn-primary no-underline">Mulai booking</a>
        <div class="text-sm font-semibold text-slate-600">
            Belum punya akun? <a href="auth/register.php" class="font-extrabold text-blue-700 no-underline hover:text-blue-800">Daftar</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
