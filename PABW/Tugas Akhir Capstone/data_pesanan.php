<?php
require_once 'koneksi.php';

$status =$_GET['status'] ?? '';
$pesan_notif = '';$tipe_notif = 'alert-success';

if ($status === 'sukses') {$pesan_notif = 'Pesanan baru Telaga Biru Nila berhasil disimpan ke database!';
} elseif ($status === 'update') {$pesan_notif = 'Data pesanan berhasil diperbarui!';
} elseif ($status === 'hapus') {
    $pesan_notif = 'Data pesanan berhasil dihapus!';$tipe_notif = 'alert-warning';
}

$sql = "SELECT * FROM pesanan ORDER BY id DESC";
$result = mysqli_query($koneksi,$sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pesanan | Telaga Biru Nila</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .data-card {
      background: #fff;
      border: 1px solid #e3efec;
      border-radius: 22px;
      padding: 28px;
      box-shadow: 0 10px 30px rgba(16, 68, 72, 0.08);
    }
    .table thead th {
      background-color: var(--deep);
      color: #fff;
      font-weight: 600;
      white-space: nowrap;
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
        <li class="nav-item"><a class="nav-link" href="pemesanan.php">Pesan</a></li>
        <li class="nav-item"><a class="nav-link active" href="data_pesanan.php">Data Pesanan</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-5">
  <div class="data-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <div class="section-kicker">Rekap Reservasi</div>
        <h1 class="h2 mt-1 mb-0" style="color:var(--deep)">Data Pesanan Telaga Biru Nila</h1>
      </div>
      <a href="pemesanan.php" class="btn btn-teal">+ Tambah Pesanan</a>
    </div>

    <?php if ($pesan_notif !== ''): ?>
      <div class="alert <?= htmlspecialchars($tipe_notif) ?> rounded-4" role="alert">
        <?= htmlspecialchars($pesan_notif) ?>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Pemesan</th>
            <th>Kontak</th>
            <th>Paket Wisata</th>
            <th>Tanggal</th>
            <th>Peserta</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php $no = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <?php
              $badge_class = 'text-bg-warning';
              if ($row['status_pesanan'] === 'Dikonfirmasi') {$badge_class = 'text-bg-success';
              } elseif ($row['status_pesanan'] === 'Dibatalkan') {$badge_class = 'text-bg-danger';
              }
              ?>
              <tr>
                <td><?= $no++ ?></td>
                <td>
                  <strong><?= htmlspecialchars($row['nama_pemesan']) ?></strong>
                  <?php if (!empty($row['catatan'])): ?>
                    <div class="small text-secondary">Catatan: <?= htmlspecialchars($row['catatan']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <div><?= htmlspecialchars($row['no_hp']) ?></div>
                  <div class="small text-secondary"><?= htmlspecialchars($row['email']) ?></div>
                </td>
                <td><?= htmlspecialchars($row['paket_wisata']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_wisata']) ?></td>
                <td><?= (int)$row['jumlah_orang'] ?> org</td>
                <td class="fw-bold" style="color:var(--deep)">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td><span class="badge rounded-pill <?= $badge_class ?>"><?= htmlspecialchars($row['status_pesanan']) ?></span></td>
                <td>
                  <div class="d-flex gap-1">
                    <a href="edit_pesanan.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Edit</a>
                    <a href="hapus_pesanan.php?id=<?= (int)$row['id'] ?>"
                       class="btn btn-sm btn-outline-danger rounded-pill px-3"
                       onclick="return confirm('Hapus pesanan atas nama <?= htmlspecialchars(addslashes($row['nama_pemesan'])) ?>?');">
                      Hapus
                    </a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" class="text-center py-4 text-secondary">
                Belum ada data pesanan. Klik <strong>+ Tambah Pesanan</strong> untuk membuat reservasi baru.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<footer>
  <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
    <span>© 2026 Telaga Biru Nila — Manajemen Data Pesanan.</span>
    <span>Jaga alam, bawa pulang sampahmu 🌿</span>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>