<?php
// Assuming a connection has already been established
include 'koneksi.php'; // Your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $nama_minuman = $_POST['nama_minuman'];
    $keterangan_minuman = $_POST['keterangan_minuman'];
    $harga = $_POST['harga'];
    $stock = $_POST['stock'];

    // Automatically set status_minuman to 'Y' (active)
    $status_minuman = 'Y';

    // Handle file upload
    $dataimage = null;
    $tipeimage = null;

    if (isset($_FILES['dataimage']) && $_FILES['dataimage']['error'] == UPLOAD_ERR_OK) {
        // Check if the file type is either image/png or image/jpeg
        $allowed_types = ['image/png', 'image/jpeg'];
        $file_type = $_FILES['dataimage']['type'];

        if (in_array($file_type, $allowed_types)) {
            // Read image content and store it in $dataimage
            $dataimage = file_get_contents($_FILES['dataimage']['tmp_name']);
            $tipeimage = $file_type;
        } else {
            die('Only PNG and JPEG image formats are allowed.');
        }
    }

    // Prepare SQL statement for insertion
    $stmt = $koneksi->prepare("INSERT INTO minuman (nama_minuman, keterangan_minuman, harga, status_minuman, stock, dataimage, tipeimage) VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Check if the statement was prepared correctly
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($koneksi->error));
    }

    // Bind the parameters to the SQL query (s for string, i for integer)
    $stmt->bind_param('ssisiss', $nama_minuman, $keterangan_minuman, $harga, $status_minuman, $stock, $dataimage, $tipeimage);

    // Execute the statement
    if ($stmt->execute()) {
        // Redirect or display success message
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        // Show any SQL execution errors
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$koneksi->close();
?>
