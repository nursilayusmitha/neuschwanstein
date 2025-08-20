<?php
session_start();  // Ensure the session is started
include 'koneksi.php';  // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure user is logged in
    if (!isset($_SESSION['user'])) {
        die('Error: User tidak terdeteksi. Silakan login kembali.');
    }

    // Fetch user ID from session
    $id_user = $_SESSION['user']['id_user'];

    // Get form data
    $no_meja = $_POST['no_meja'];
    $atas_nama = $_POST['atas_nama'];
    $proses_order = $_POST['proses_order'];
    
    // Set status_order automatically
    $status_order = "P"; // Default value for new order status
    $tanggal = date('Y-m-d'); // Current date

    // Insert into orders table
    $stmt = $koneksi->prepare("INSERT INTO orders (no_meja, tanggal, id_user, atas_nama, status_order, proses_order) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('isisss', $no_meja, $tanggal, $id_user, $atas_nama, $status_order, $proses_order);

    if ($stmt->execute()) {
        // If insert is successful
        $last_id = $stmt->insert_id;
        $_SESSION['last_order_id'] = $last_id;

        // Redirect to details page with modal trigger
        header('Location: tables-data-7.php?showModal=addDetailOrder');
        exit();
    }

    $stmt->close();
    $koneksi->close();
}
?>
