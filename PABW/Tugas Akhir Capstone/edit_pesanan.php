<?php
require_once 'koneksi.php';

$daftar_paket = [
    'Jelajah Telaga' => 150000,
    'Hunting Foto'   => 200000,
    'Liburan Bareng' => 350000
];

$daftar_status = [
    'Menunggu Konfirmasi',
    'Dikonfirmasi',
    'Dibatalkan'
];

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: data_pesanan.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paket_wisata   = trim($_POST['paket_wisata'] ?? '');
    $nama_pemesan   = trim($_POST['nama_pemesan'] ?? '');
    $no_hp          = trim($_POST['no_hp'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $jumlah_orang   = (int)($_POST['jumlah_orang'] ?? 0);
    $tanggal_wisata = trim($_POST['tanggal_wisata'] ?? '');
    $catatan        = trim($_POST['catatan'] ?? '');
    $status_pesanan = trim($_POST['status_pesanan'] ?? 'Menunggu Konfirmasi');

    if (!array_key_exists($paket_wisata, $daftar_paket)) {
        $errors[] = "Paket wisata tidak valid.";
    }
    if ($nama_pemesan === '') {
        $errors[] = "Nama pemesan wajib diisi.";
    }
    if ($no_hp === '') {
        $errors[] = "Nomor HP wajib diisi.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    if ($jumlah_orang < 1) {
        $errors[] = "Jumlah peserta minimal 1 orang.";
    }
    $tanggal_obj = DateTime::createFromFormat('Y-m-d', $tanggal_wisata);
    if (!$tanggal_obj || $tanggal_obj->format('Y-m-d') !== $tanggal_wisata) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }
    if (!in_array($status_pesanan, $daftar_status, true)) {
        $errors[] = "Status pesanan tidak valid.";
    }

    if (empty($errors)) {
        $harga_satuan = $daftar_paket[$paket_wisata];
        $total_harga  = $harga_satuan * $jumlah_orang;

        $sql_update = "UPDATE pesanan SET
                            nama_pemesan = ?,
                            no_hp = ?,
                            email = ?,
                            paket_wisata = ?,
                            harga_satuan = ?,
                            jumlah_orang = ?,
                            total_harga = ?,
                            tanggal_wisata = ?,
                            catatan = ?,
                            status_pesanan = ?
                       WHERE id = ?";

        $stmt_update = mysqli_prepare($koneksi, $sql_update);
        if (!$stmt_update) {
            die("Gagal menyiapkan query update: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param(
            $stmt_update,
            "ssssiiisssi",
            $nama_pemesan,
            $no_hp,
            $email,
            $paket_wisata,
            $harga_satuan,
            $jumlah_orang,
            $total_harga,
            $tanggal_wisata,
            $catatan,
            $status_pesanan,
            $id
        );

        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            header('Location: data_pesanan.php?status=update');
            exit;
        } else {
            $errors[] = "Gagal memperbarui data: " . mysqli_stmt_error($stmt_update);
            mysqli_stmt_close($stmt_update);
        }
    }
}

$sql_select = "SELECT * FROM pesanan WHERE id = ? LIMIT 1";
$stmt_select = mysqli_prepare($koneksi, $sql_select);
if (!$stmt_select) {
    die("Gagal menyiapkan query ambil data: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt_select, "i", $id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$pesanan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt_select);

if (!$pesanan) {
    header('Location: data_pesanan.php');
    exit;
}

$val_paket   = $_POST['paket_wisata']   ?? $pesanan['paket_wisata'];
$val_nama    = $_POST['nama_pemesan']   ?? $pesanan['nama_pemesan'];
$val_hp      = $_POST['no_hp']          ?? $pesanan['no_hp'];
$val_email   = $_POST['email']          ?? $pesanan['email'];
$val_jumlah  = isset($_POST['jumlah_orang']) ? (int)$_POST['jumlah_orang'] : (int)$pesanan['jumlah_orang'];
$val_tanggal = $_POST['tanggal_wisata'] ?? $pesanan['tanggal_wisata'];
$val_catatan = $_POST['catatan']        ?? $pesanan['catatan'];
$val_status  = $_POST['status_pesanan'] ?? $pesanan['status_pesanan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pesanan | Telaga Biru Nila</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .edit-card {
      max-width: 700px;
      margin: 40px auto;
      background: #fff;
      border: 1px solid #e3efec;
      border-radius: 22px;
      padding: 32px;
      box-shadow: 0 10px 30px rgba(16, 68, 72, 0.08);
    }
    .summary-box {
      background: var(--mint);
      border: 1px solid #bfe6de;
      border-radius: 16px;
      padding: 16px 20px;
    }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.html#beranda">
      <span class="brand-mark">≈</span><span>TELAGA <span style="color:var(--teal)">BIRU NILA</span></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link" href="index.html#beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#paket">Paket Wisata</a></li>
        <li class="nav-item"><a class="nav-link" href="pemesanan.php">Pesan</a></li>
        <li class="nav-item"><a class="nav-link active" href="data_pesanan.php">Data Pesanan</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
  <div class="edit-card">
    <div class="section-kicker">Perbarui Reservasi</div>
    <h1 class="h2 mt-1 mb-4" style="color:var(--deep)">Edit Pesanan #<?= (int)$id ?></h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger rounded-4">
        <strong>Periksa kembali input Anda:</strong>
        <ul class="mb-0 mt-1">
          <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="edit_pesanan.php?id=<?= (int)$id ?>" method="POST">
      <input type="hidden" name="id" value="<?= (int)$id ?>">

      <div class="mb-3">
        <label for="paket_wisata" class="form-label fw-semibold">Paket Wisata</label>
        <select name="paket_wisata" id="paket_wisata" class="form-select" required>
          <?php foreach ($daftar_paket as $nama_paket => $harga_paket): ?>
            <option value="<?= htmlspecialchars($nama_paket) ?>"
                    data-harga="<?= (int)$harga_paket ?>"
                    <?= ($nama_paket === $val_paket) ? 'selected' : '' ?>>
              <?= htmlspecialchars($nama_paket) ?> — Rp <?= number_format($harga_paket, 0, ',', '.') ?> / orang
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="nama_pemesan" class="form-label fw-semibold">Nama Lengkap Pemesan</label>
        <input type="text" id="nama_pemesan" name="nama_pemesan" class="form-control" value="<?= htmlspecialchars($val_nama) ?>" required>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
          <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?= htmlspecialchars($val_hp) ?>" required>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label fw-semibold">Alamat Email</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($val_email) ?>" required>
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="jumlah_orang" class="form-label fw-semibold">Jumlah Peserta (Orang)</label>
          <input type="number" id="jumlah_orang" name="jumlah_orang" class="form-control" min="1" max="100" value="<?= (int)$val_jumlah ?>" required>
        </div>
        <div class="col-md-6">
          <label for="tanggal_wisata" class="form-label fw-semibold">Tanggal Kunjungan</label>
          <input type="date" id="tanggal_wisata" name="tanggal_wisata" class="form-control" value="<?= htmlspecialchars($val_tanggal) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="status_pesanan" class="form-label fw-semibold">Status Pesanan</label>
        <select name="status_pesanan" id="status_pesanan" class="form-select" required>
          <?php foreach ($daftar_status as $st): ?>
            <option value="<?= htmlspecialchars($st) ?>" <?= ($st === $val_status) ? 'selected' : '' ?>>
              <?= htmlspecialchars($st) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-4">
        <label for="catatan" class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
        <textarea id="catatan" name="catatan" rows="3" class="form-control"><?= htmlspecialchars($val_catatan) ?></textarea>
      </div>

      <div class="summary-box mb-4">
        <div class="d-flex justify-content-between">
          <span>Harga Satuan</span>
          <strong id="labelHargaSatuan">Rp 0 / orang</strong>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2 fw-bold" style="color:var(--deep)">
          <span>Total Harga Terbaru</span>
          <span id="labelTotalHarga" style="color:var(--teal)">Rp 0</span>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-teal flex-grow-1">Simpan Perubahan</button>
        <a href="data_pesanan.php" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">Batal</a>
      </div>
    </form>
  </div>
</main>

<footer>
  <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
    <span>© 2026 Telaga Biru Nila — Pemesanan Wisata Alam.</span>
    <span>Jaga alam, bawa pulang sampahmu 🌿</span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const selectPaket = document.getElementById('paket_wisata');
    const inputJumlah = document.getElementById('jumlah_orang');
    const labelHargaSatuan = document.getElementById('labelHargaSatuan');
    const labelTotalHarga = document.getElementById('labelTotalHarga');

    function formatRupiah(angka) {
      return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitungTotal() {
      const opsi = selectPaket.options[selectPaket.selectedIndex];
      const harga = parseInt(opsi.getAttribute('data-harga')) || 0;
      const jumlah = Math.max(1, parseInt(inputJumlah.value) || 1);
      labelHargaSatuan.textContent = formatRupiah(harga) + ' / orang';
      labelTotalHarga.textContent = formatRupiah(harga * jumlah);
    }

    selectPaket.addEventListener('change', hitungTotal);
    inputJumlah.addEventListener('input', hitungTotal);
    hitungTotal();
  });
</script>
</body>
</html>