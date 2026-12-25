<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pemesanan.php');
    exit;
}

$daftar_paket = [
    'Jelajah Telaga' => 150000,
    'Hunting Foto'   => 200000,
    'Liburan Bareng' => 350000
];

$paket_wisata   = trim($_POST['paket_wisata'] ?? '');
$nama_pemesan   = trim($_POST['nama_pemesan'] ?? '');
$no_hp          = trim($_POST['no_hp'] ?? '');
$email          = trim($_POST['email'] ?? '');
$jumlah_orang   = (int)($_POST['jumlah_orang'] ?? 0);
$tanggal_wisata = trim($_POST['tanggal_wisata'] ?? '');
$catatan        = trim($_POST['catatan'] ?? '');

$errors = [];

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

if (!empty($errors)) {
    echo "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'><title>Gagal Menyimpan</title></head><body>";
    echo "<h3>Terjadi Kesalahan Input:</h3><ul>";
    foreach ($errors as $err) {
        echo "<li>" . htmlspecialchars($err) . "</li>";
    }
    echo "</ul><p><a href='pemesanan.php'>Kembali ke Form Pemesanan</a></p></body></html>";
    exit;
}

$harga_satuan   = $daftar_paket[$paket_wisata];
$total_harga    = $harga_satuan * $jumlah_orang;
$status_pesanan = 'Menunggu Konfirmasi';

$sql = "INSERT INTO pesanan (
            nama_pemesan,
            no_hp,
            email,
            paket_wisata,
            harga_satuan,
            jumlah_orang,
            total_harga,
            tanggal_wisata,
            catatan,
            status_pesanan
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssiiisss",
    $nama_pemesan,
    $no_hp,
    $email,
    $paket_wisata,
    $harga_satuan,
    $jumlah_orang,
    $total_harga,
    $tanggal_wisata,
    $catatan,
    $status_pesanan
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: data_pesanan.php?status=sukses');
    exit;
} else {
    $error_msg = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menyimpan data pesanan: " . htmlspecialchars($error_msg));
}
?>