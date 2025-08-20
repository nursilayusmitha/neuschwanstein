<?php
include "koneksi.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    header('location:pages-login.php');
    exit;
}

// Mendapatkan ID pengguna yang akan dihapus
$id_order = $_POST['id_order'];

// Mengupdate status pengguna menjadi 'N'
$query = "UPDATE orders SET status_order = 'D' WHERE id_order = '$id_order'";
$result = mysqli_query($koneksi, $query);

// Cek apakah penghapusan berhasil
if ($result) {
    $_SESSION['success'] = 'Order berhasil diselesaikan.';
} else {
    $_SESSION['error'] = 'Terjadi kesalahan saat menyelesaikan order.';
}

// Redirect kembali ke halaman sebelumnya (data users)
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>

