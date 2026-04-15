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

$adminPayeeName = 'Admin Ticketing Pesawat';
$ewalletAccounts = [
    ['provider' => 'OVO', 'phone' => '0812-3456-7890'],
    ['provider' => 'GoPay', 'phone' => '0813-2222-1111'],
    ['provider' => 'DANA', 'phone' => '0851-1000-2000'],
];

$bankAccounts = [
    ['bank' => 'BCA', 'number' => '1234567890'],
    ['bank' => 'BRI', 'number' => '0987654321'],
    ['bank' => 'BNI', 'number' => '1122334455'],
    ['bank' => 'Mandiri', 'number' => '1400012345678'],
];

$vaBanks = [
    ['bank' => 'BCA', 'va' => '8808 0012 3456 789'],
    ['bank' => 'BRI', 'va' => '002 1122 3344 5566'],
    ['bank' => 'BNI', 'va' => '988 9900 1122 3344'],
    ['bank' => 'Mandiri', 'va' => '70012 34567 890'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedPayment = $_POST['payment_method'] ?? '';
    $selectedBank = trim($_POST['payment_bank'] ?? '');

    if (!in_array($selectedPayment, $paymentMethods, true)) {
        $error = 'Pilih metode pembayaran yang valid.';
    } elseif (in_array($selectedPayment, ['Transfer Bank', 'Virtual Account'], true)) {
        $allowedBanks = array_map(static fn($b) => $b['bank'], $selectedPayment === 'Transfer Bank' ? $bankAccounts : $vaBanks);
        if ($selectedBank === '' || !in_array($selectedBank, $allowedBanks, true)) {
            $error = 'Pilih bank yang valid.';
        } else {
            $selectedPayment = $selectedPayment . ' - ' . $selectedBank;
        }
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

            <div class="mt-4 card card-pad">
                <h3 class="text-base font-extrabold tracking-tight text-slate-900">Instruksi Pembayaran</h3>
                <p class="mt-1 text-sm text-slate-600">Detail akan muncul sesuai metode yang dipilih.</p>
                <div id="payment-instructions" class="mt-4 text-sm text-slate-700"></div>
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
                                <option value="<?php echo htmlspecialchars($method); ?>" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === $method) ? 'selected' : ''; ?>><?php echo htmlspecialchars($method); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div id="bank-field" class="hidden">
                        <label for="payment_bank" class="label">Pilih Bank</label>
                        <select id="payment_bank" name="payment_bank" class="select">
                            <option value="">Pilih bank...</option>
                            <?php foreach ($bankAccounts as $bank): ?>
                                <option value="<?php echo htmlspecialchars($bank['bank']); ?>" <?php echo (isset($_POST['payment_bank']) && $_POST['payment_bank'] === $bank['bank']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($bank['bank']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="help">Untuk Transfer Bank atau Virtual Account.</p>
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

<script>
const paymentMethodEl = document.getElementById('payment_method');
const paymentBankEl = document.getElementById('payment_bank');
const bankFieldEl = document.getElementById('bank-field');
const instructionsEl = document.getElementById('payment-instructions');

const PAYMENT = <?php echo json_encode([
    'payee' => $adminPayeeName,
    'ewallet' => $ewalletAccounts,
    'transfer' => $bankAccounts,
    'va' => $vaBanks,
], JSON_UNESCAPED_UNICODE); ?>;

function escapeHtml(text) {
  return String(text)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');
}

function setBankOptions(mode) {
  const list = mode === 'va' ? PAYMENT.va : PAYMENT.transfer;
  const current = paymentBankEl.value;
  const options = ['<option value="">Pilih bank...</option>']
    .concat(list.map((b) => `<option value="${escapeHtml(b.bank)}">${escapeHtml(b.bank)}</option>`))
    .join('');
  paymentBankEl.innerHTML = options;
  if (current && list.some((b) => b.bank === current)) {
    paymentBankEl.value = current;
  }
}

function renderInstructions() {
  const method = paymentMethodEl.value;
  const bank = paymentBankEl.value;

  bankFieldEl.classList.add('hidden');
  instructionsEl.innerHTML = '<span class="text-slate-500">Pilih metode pembayaran untuk melihat detail.</span>';

  if (!method) return;

  if (method === 'E-Wallet (OVO / GoPay)') {
    const lines = PAYMENT.ewallet.map((e) => `
      <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-900/5">
        <div>
          <div class="text-xs font-semibold text-slate-600">${escapeHtml(e.provider)}</div>
          <div class="mt-1 font-extrabold text-slate-900">${escapeHtml(e.phone)}</div>
        </div>
        <div class="text-xs font-semibold text-slate-500">a.n. ${escapeHtml(PAYMENT.payee)}</div>
      </div>
    `).join('');
    instructionsEl.innerHTML = `
      <div class="space-y-3">
        <div class="text-sm font-semibold text-slate-700">Kirim ke nomor berikut:</div>
        ${lines}
        <div class="text-xs text-slate-500">Setelah transfer, unggah bukti pembayaran.</div>
      </div>
    `;
    return;
  }

  if (method === 'Transfer Bank') {
    bankFieldEl.classList.remove('hidden');
    setBankOptions('transfer');
    const item = PAYMENT.transfer.find((b) => b.bank === bank);
    instructionsEl.innerHTML = `
      <div class="space-y-3">
        <div class="text-sm font-semibold text-slate-700">Transfer ke rekening admin:</div>
        <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-900/5">
          <div class="text-xs font-semibold text-slate-600">Bank</div>
          <div class="mt-1 font-extrabold text-slate-900">${escapeHtml(bank || 'Pilih bank')}</div>
          <div class="mt-3 text-xs font-semibold text-slate-600">Nomor Rekening</div>
          <div class="mt-1 font-extrabold text-slate-900">${escapeHtml(item ? item.number : '—')}</div>
          <div class="mt-3 text-xs font-semibold text-slate-600">Atas Nama</div>
          <div class="mt-1 font-bold text-slate-900">${escapeHtml(PAYMENT.payee)}</div>
        </div>
        <div class="text-xs text-slate-500">Setelah transfer, unggah bukti pembayaran.</div>
      </div>
    `;
    return;
  }

  if (method === 'Virtual Account') {
    bankFieldEl.classList.remove('hidden');
    setBankOptions('va');
    const item = PAYMENT.va.find((b) => b.bank === bank);
    instructionsEl.innerHTML = `
      <div class="space-y-3">
        <div class="text-sm font-semibold text-slate-700">Gunakan Virtual Account:</div>
        <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-900/5">
          <div class="text-xs font-semibold text-slate-600">Bank</div>
          <div class="mt-1 font-extrabold text-slate-900">${escapeHtml(bank || 'Pilih bank')}</div>
          <div class="mt-3 text-xs font-semibold text-slate-600">Nomor Virtual Account</div>
          <div class="mt-1 font-extrabold text-slate-900">${escapeHtml(item ? item.va : '—')}</div>
          <div class="mt-3 text-xs font-semibold text-slate-600">Atas Nama</div>
          <div class="mt-1 font-bold text-slate-900">${escapeHtml(PAYMENT.payee)}</div>
        </div>
        <div class="text-xs text-slate-500">Setelah pembayaran, unggah bukti pembayaran.</div>
      </div>
    `;
    return;
  }

  if (method === 'Kartu Kredit') {
    instructionsEl.innerHTML = `
      <div class="space-y-2">
        <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-900/5">
          <div class="text-sm font-semibold text-slate-800">Kartu Kredit</div>
          <div class="mt-1 text-sm text-slate-600">Metode ini bersifat demo. Silakan lakukan pembayaran sesuai arahan admin, lalu unggah bukti.</div>
        </div>
      </div>
    `;
    return;
  }

  if (method === 'Bayar di Konter') {
    instructionsEl.innerHTML = `
      <div class="space-y-2">
        <div class="rounded-xl bg-slate-50 px-4 py-3 ring-1 ring-slate-900/5">
          <div class="text-sm font-semibold text-slate-800">Bayar di Konter</div>
          <div class="mt-1 text-sm text-slate-600">Metode ini bersifat demo. Admin akan menghubungi Anda untuk konfirmasi pembayaran.</div>
        </div>
      </div>
    `;
  }
}

paymentMethodEl.addEventListener('change', renderInstructions);
paymentBankEl.addEventListener('change', renderInstructions);
window.addEventListener('load', renderInstructions);
</script>
<?php include '../includes/footer.php'; ?>
