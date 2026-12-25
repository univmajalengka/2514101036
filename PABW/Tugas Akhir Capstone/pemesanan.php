<?php
require_once 'koneksi.php';

$daftar_paket = [
    'Jelajah Telaga' => 150000,
    'Hunting Foto'   => 200000,
    'Liburan Bareng' => 350000
];

$paket_terpilih = isset($_GET['paket']) && array_key_exists($_GET['paket'], $daftar_paket)
    ? $_GET['paket']
    : 'Jelajah Telaga';

$harga_terpilih = isset($_GET['harga']) && is_numeric($_GET['harga']) && (int)$_GET['harga'] > 0
    ? (int)$_GET['harga']
    : $daftar_paket[$paket_terpilih];

$tanggal_min = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemesanan Paket | Telaga Biru Nila</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .booking-card {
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
    .total-text {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--deep);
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
        <li class="nav-item"><a class="nav-link" href="index.html#tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#daya-tarik">Daya Tarik</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#paket">Paket Wisata</a></li>
        <li class="nav-item"><a class="nav-link" href="index.html#galeri">Galeri</a></li>
        <li class="nav-item"><a class="nav-link active" href="pemesanan.php">Pesan</a></li>
        <li class="nav-item"><a class="nav-link" href="data_pesanan.php">Data Pesanan</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
  <div class="booking-card">
    <div class="section-kicker">Form Reservasi Kunjungan</div>
    <h1 class="h2 mt-1 mb-4" style="color:var(--deep)">Pemesanan Telaga Biru Nila</h1>

    <form action="proses_simpan.php" method="POST">
      <div class="mb-3">
        <label for="paket_wisata" class="form-label fw-semibold">Paket Wisata</label>
        <select name="paket_wisata" id="paket_wisata" class="form-select form-select-lg" required>
          <?php foreach ($daftar_paket as $nama_paket => $harga_paket): ?>
            <option value="<?= htmlspecialchars($nama_paket) ?>"
                    data-harga="<?= (int)$harga_paket ?>"
                    <?= ($nama_paket === $paket_terpilih) ? 'selected' : '' ?>>
              <?= htmlspecialchars($nama_paket) ?> — Rp <?= number_format($harga_paket, 0, ',', '.') ?> / orang
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="nama_pemesan" class="form-label fw-semibold">Nama Lengkap Pemesan</label>
        <input type="text" id="nama_pemesan" name="nama_pemesan" class="form-control" placeholder="Masukkan nama lengkap" required>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
          <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label fw-semibold">Alamat Email</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required>
        </div>
      </div>

      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="jumlah_orang" class="form-label fw-semibold">Jumlah Peserta (Orang)</label>
          <input type="number" id="jumlah_orang" name="jumlah_orang" class="form-control" min="1" max="100" value="1" required>
        </div>
        <div class="col-md-6">
          <label for="tanggal_wisata" class="form-label fw-semibold">Tanggal Kunjungan</label>
          <input type="date" id="tanggal_wisata" name="tanggal_wisata" class="form-control" min="<?= htmlspecialchars($tanggal_min) ?>" required>
        </div>
      </div>

      <div class="mb-4">
        <label for="catatan" class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
        <textarea id="catatan" name="catatan" rows="3" class="form-control" placeholder="Permintaan khusus, rombongan, atau catatan kunjungan"></textarea>
      </div>

      <div class="summary-box mb-4">
        <div class="d-flex justify-content-between">
          <span>Harga Satuan</span>
          <strong id="labelHargaSatuan">Rp <?= number_format($harga_terpilih, 0, ',', '.') ?> / orang</strong>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2 total-text">
          <span>Estimasi Total</span>
          <span id="labelTotalHarga" style="color:var(--teal)">Rp <?= number_format($harga_terpilih, 0, ',', '.') ?></span>
        </div>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-teal flex-grow-1">Simpan Pesanan</button>
        <a href="index.html#paket" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">Kembali</a>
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