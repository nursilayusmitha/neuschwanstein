<?php
// Assuming a connection has already been established
include 'koneksi.php'; // Your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data from POST
    $nama_masakan = $_POST['nama_masakan'];
    $keterangan_masakan = $_POST['keterangan_masakan'];
    $harga = $_POST['harga'];
    $stock = $_POST['stock'];

    // Automatically set status_makanan to 'Y' (active)
    $status_makanan = 'Y';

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
    $stmt = $koneksi->prepare("INSERT INTO masakan (nama_masakan, keterangan_masakan, harga, status_makanan, stock, dataimage, tipeimage) VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Check if the statement was prepared correctly
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($koneksi->error));
    }

    // Bind the parameters to the SQL query (s for string, i for integer)
    $stmt->bind_param('ssisiss', $nama_masakan, $keterangan_masakan, $harga, $status_makanan, $stock, $dataimage, $tipeimage);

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
