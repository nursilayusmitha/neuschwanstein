<?php
include 'koneksi.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $id_masakan = $_POST['id_masakan'];
    $nama_masakan = $_POST['nama_masakan'];
    $keterangan_masakan = $_POST['keterangan_masakan'];
    $harga = $_POST['harga'];

    // Handle file upload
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

    // Check if an image was uploaded or not
    if ($dataimage !== null) {
        // Update the masakan record, including image data
        $stmt = $koneksi->prepare("UPDATE masakan SET nama_masakan = ?, keterangan_masakan = ?, harga = ?, dataimage = ?, tipeimage = ? WHERE id_masakan = ?");
        $stmt->bind_param('ssissi', $nama_masakan, $keterangan_masakan, $harga, $dataimage, $tipeimage, $id_masakan);
    } else {
        // If no image was uploaded, update only the name and price
        $stmt = $koneksi->prepare("UPDATE masakan SET nama_masakan = ?, keterangan_masakan = ?, harga = ? WHERE id_masakan = ?");
        $stmt->bind_param('ssii', $nama_masakan, $keterangan_masakan, $harga, $id_masakan);
    }

    // Execute the statement
    if ($stmt->execute()) {
        // Success, redirect back to the page
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $koneksi->close();
}
?>
