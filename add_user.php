<?php
include "koneksi.php";

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: pages-login.php');
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_user = $_POST['nama_user'];
    $id_level = $_POST['id_level'];

    // Check if the username already exists
    $checkQuery = "SELECT * FROM user WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Username already exists
        echo "<script>alert('Username sudah dipakai. Silakan pilih username lain.'); window.history.back();</script>";
    } else {
        // Hash the password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Handle file upload for user image
        $dataimage = null;
        $tipeimage = null;

        if (isset($_FILES['dataimage']) && $_FILES['dataimage']['error'] == UPLOAD_ERR_OK) {
            // Allowed image types
            $allowed_types = ['image/png', 'image/jpeg'];
            $file_type = $_FILES['dataimage']['type'];

            if (in_array($file_type, $allowed_types)) {
                // Baca konten gambar
                $dataimage = file_get_contents($_FILES['dataimage']['tmp_name']);
                $tipeimage = $file_type;

                // Validasi jika file image berhasil dibaca
                if ($dataimage === false) {
                    die('Failed to read image file.');
                }
            } else {
                die('Only PNG and JPEG image formats are allowed.');
            }
        }

        // Insert user data into the database
        $query = "INSERT INTO user (username, password, nama_user, id_level, status, dataimage, tipeimage) VALUES (?, ?, ?, ?, 'Y', ?, ?)";
        $stmt = mysqli_prepare($koneksi, $query);
        
        // Binding parameter harus menggunakan "blob" untuk file
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $hashed_password, $nama_user, $id_level, $dataimage, $tipeimage);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: ' . $_SERVER['HTTP_REFERER']); // Redirect setelah sukses
            exit();
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    }
}
?>
