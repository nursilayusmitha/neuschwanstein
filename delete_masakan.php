<?php
include "koneksi.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    header('location:pages-login.php');
    exit;
}

// Mendapatkan ID pengguna yang akan dihapus
$id_masakan = $_POST['id_masakan'];

// Mengupdate status pengguna menjadi 'N'
$query = "UPDATE masakan SET status_makanan = 'N' WHERE id_masakan = '$id_masakan'";
$result = mysqli_query($koneksi, $query);

// Cek apakah penghapusan berhasil
if ($result) {
    $_SESSION['success'] = 'Menu berhasil dihapus.';
} else {
    $_SESSION['error'] = 'Terjadi kesalahan saat menghapus user.';
}

// Redirect kembali ke halaman sebelumnya (data users)
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>

