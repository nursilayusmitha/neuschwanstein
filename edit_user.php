<?php
include "koneksi.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION['user'])) {
    header('location:pages-login.php');
    exit;
}

// Mendapatkan data dari form
$id_user = $_POST['id_user'];
$username = $_POST['username'];
$nama_user = $_POST['nama_user'];
$id_level = $_POST['id_level'];

// Handle file upload (jika ada)
$dataimage = null;
$tipeimage = null;

if (isset($_FILES['dataimage']) && $_FILES['dataimage']['error'] == UPLOAD_ERR_OK) {
    // Check for valid image types (PNG and JPEG)
    $allowed_types = ['image/png', 'image/jpeg'];
    $file_type = $_FILES['dataimage']['type'];

    if (in_array($file_type, $allowed_types)) {
        $dataimage = file_get_contents($_FILES['dataimage']['tmp_name']);
        $tipeimage = $file_type;
    } else {
        die('Only PNG and JPEG image formats are allowed.');
    }
}

// Proses update data user, termasuk gambar jika ada
if ($dataimage !== null) {
    // Update user dengan gambar baru
    $stmt = $koneksi->prepare("UPDATE user SET username = ?, nama_user = ?, id_level = ?, dataimage = ?, tipeimage = ? WHERE id_user = ?");
    $stmt->bind_param('ssissi', $username, $nama_user, $id_level, $dataimage, $tipeimage, $id_user);
} else {
    // Jika tidak ada gambar yang diupload, hanya update data lainnya
    $stmt = $koneksi->prepare("UPDATE user SET username = ?, nama_user = ?, id_level = ? WHERE id_user = ?");
    $stmt->bind_param('ssii', $username, $nama_user, $id_level, $id_user);
}

// Eksekusi query dan cek apakah berhasil
if ($stmt->execute()) {
    $_SESSION['success'] = 'User berhasil diperbarui.';
} else {
    $_SESSION['error'] = 'Terjadi kesalahan saat memperbarui user.';
}

// Redirect kembali ke halaman sebelumnya
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;

?>
