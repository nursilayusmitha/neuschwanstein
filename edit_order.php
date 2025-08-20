<?php
include 'koneksi.php';  // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure user is logged in
    if (!isset($_SESSION['user'])) {
        die('Error: User tidak terdeteksi. Silakan login kembali.');
    }

    // Fetch user ID from session
    $id_user = $_SESSION['user']['id_user'];

    // Get form data
    $id_order = $_POST['id_order'];  // Hidden input for ID order
    $no_meja = $_POST['no_meja'];
    $atas_nama = $_POST['atas_nama'];
    $proses_order = $_POST['proses_order'];
    
    // Update order in the orders table
    $stmt = $koneksi->prepare("UPDATE orders SET no_meja = ?, atas_nama = ?, proses_order = ? WHERE id_order = ?");
    $stmt->bind_param('issi', $no_meja, $atas_nama, $proses_order, $id_order);

    if ($stmt->execute()) {
        // If update is successful
        $_SESSION['message'] = 'Order berhasil diupdate';

        // Redirect to the same page or another page
        header('Location: tables-data-7.php');
        exit();
    } else {
        // If update fails
        $_SESSION['error'] = 'Gagal mengupdate order';
        header('Location: tables-data-7.php');
        exit();
    }

    $stmt->close();
    $koneksi->close();
}
?>
