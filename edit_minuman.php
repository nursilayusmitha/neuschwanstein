<?php
include 'koneksi.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $id_minuman = $_POST['id_minuman'];
    $nama_minuman = $_POST['nama_minuman'];
    $keterangan_minuman = $_POST['keterangan_minuman'];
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
        // Update the minuman record, including image data
        $stmt = $koneksi->prepare("UPDATE minuman SET nama_minuman = ?, keterangan_minuman = ?, harga = ?, dataimage = ?, tipeimage = ? WHERE id_minuman = ?");
        $stmt->bind_param('ssissi', $nama_minuman, $keterangan_minuman, $harga, $dataimage, $tipeimage, $id_minuman);
    } else {
        // If no image was uploaded, update only the name and price
        $stmt = $koneksi->prepare("UPDATE minuman SET nama_minuman = ?, keterangan_minuman = ?, harga = ? WHERE id_minuman = ?");
        $stmt->bind_param('ssii', $nama_minuman, $keterangan_minuman, $harga, $id_minuman);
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
