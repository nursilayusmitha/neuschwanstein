<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_order = $_SESSION['last_order_id']; // Dapatkan id_order dari sesi sebelumnya
    $id_masakan_array = $_POST['id_masakan'] ?? [];
    $jumlah_masakan_array = $_POST['jumlah_masakan'] ?? [];
    $id_minuman_array = $_POST['id_minuman'] ?? [];
    $jumlah_minuman_array = $_POST['jumlah_minuman'] ?? [];
    $keterangan = $_POST['keterangan'];

    // Mulai transaksi untuk memastikan konsistensi
    $koneksi->begin_transaction();

    try {
        // Masakan: Insert ke detail_order dan update stok
        foreach ($id_masakan_array as $key => $id_masakan) {
            $jumlah = $jumlah_masakan_array[$key];

            if ($jumlah > 0) { // Hanya insert jika jumlah valid
                // Insert ke tabel detail_order
                $stmt = $koneksi->prepare("INSERT INTO detail_order (id_order, id_masakan, keterangan, stock) VALUES (?, ?, ?, ?)");
                $stmt->bind_param('iisi', $id_order, $id_masakan, $keterangan, $jumlah);
                $stmt->execute();
                
                // Update stok di tabel masakan
                $stmt = $koneksi->prepare("UPDATE masakan SET stock = stock - ? WHERE id_masakan = ?");
                $stmt->bind_param('ii', $jumlah, $id_masakan);
                $stmt->execute();
            }
        }

        // Minuman: Insert ke detail_order dan update stok
        foreach ($id_minuman_array as $key => $id_minuman) {
            $jumlah = $jumlah_minuman_array[$key];

            if ($jumlah > 0) { // Hanya insert jika jumlah valid
                // Insert ke tabel detail_order
                $stmt = $koneksi->prepare("INSERT INTO detail_order (id_order, id_minuman, keterangan, stock) VALUES (?, ?, ?, ?)");
                $stmt->bind_param('iisi', $id_order, $id_minuman, $keterangan, $jumlah);
                $stmt->execute();

                // Update stok di tabel minuman
                $stmt = $koneksi->prepare("UPDATE minuman SET stock = stock - ? WHERE id_minuman = ?");
                $stmt->bind_param('ii', $jumlah, $id_minuman);
                $stmt->execute();
            }
        }

        // Commit transaksi
        $koneksi->commit();

        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } catch (Exception $e) {
        $koneksi->rollback(); // Rollback jika ada error
        echo "Error: " . $e->getMessage();
    }

    $stmt->close();
    $koneksi->close();
}
?>
