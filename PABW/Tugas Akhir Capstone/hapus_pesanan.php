<?php
require_once 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: data_pesanan.php');
    exit;
}

$sql = "DELETE FROM pesanan WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
if (!$stmt) {
    die("Gagal menyiapkan query hapus: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: data_pesanan.php?status=hapus');
    exit;
} else {
    $error_msg = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menghapus pesanan: " . htmlspecialchars($error_msg));
}
?>