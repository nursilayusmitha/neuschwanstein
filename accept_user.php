<?php
include "koneksi.php";
session_start();

// Pastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    header('location:pages-login.php');
    exit;
}

// Mendapatkan ID pengguna yang akan dihapus
$id_user = $_POST['id_user'];

// Mengupdate status pengguna menjadi 'N'
$query = "UPDATE user SET status = 'Y' WHERE id_user = '$id_user'";
$result = mysqli_query($koneksi, $query);

// Cek apakah penghapusan berhasil
if ($result) {
    $_SESSION['success'] = 'Status akun user berhasil diaktifkan.';
} else {
    $_SESSION['error'] = 'Terjadi kesalahan saat mengubah status user.';
}

// Redirect kembali ke halaman sebelumnya (data users)
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>

