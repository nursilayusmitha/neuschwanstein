<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_order = $_POST['id_order'];

    // Update or insert masakan
    if (isset($_POST['masakan'])) {
        foreach ($_POST['masakan'] as $id_masakan) {
            $stock = isset($_POST['stock_masakan'][$id_masakan]) ? $_POST['stock_masakan'][$id_masakan] : 0;

            // Check if this masakan is already in detail_order
            $queryCheckMasakan = "SELECT * FROM detail_order WHERE id_order = '$id_order' AND id_masakan = '$id_masakan'";
            $resultCheckMasakan = $koneksi->query($queryCheckMasakan);

            if ($resultCheckMasakan->num_rows > 0) {
                // Update existing masakan order
                $queryUpdateMasakan = "UPDATE detail_order SET stock = '$stock' WHERE id_order = '$id_order' AND id_masakan = '$id_masakan'";
                $koneksi->query($queryUpdateMasakan);
            } else {
                // Insert new masakan order
                $queryInsertMasakan = "INSERT INTO detail_order (id_order, id_masakan, stock) VALUES ('$id_order', '$id_masakan', '$stock')";
                $koneksi->query($queryInsertMasakan);
            }

            // Update stock in masakan table
            $queryUpdateStockMasakan = "UPDATE masakan SET stock = stock - '$stock' WHERE id_masakan = '$id_masakan'";
            $koneksi->query($queryUpdateStockMasakan);
        }
    }

    // Update or insert minuman
    if (isset($_POST['minuman'])) {
        foreach ($_POST['minuman'] as $id_minuman) {
            $stock = isset($_POST['stock_minuman'][$id_minuman]) ? $_POST['stock_minuman'][$id_minuman] : 0;

            // Check if this minuman is already in detail_order
            $queryCheckMinuman = "SELECT * FROM detail_order WHERE id_order = '$id_order' AND id_minuman = '$id_minuman'";
            $resultCheckMinuman = $koneksi->query($queryCheckMinuman);

            if ($resultCheckMinuman->num_rows > 0) {
                // Update existing minuman order
                $queryUpdateMinuman = "UPDATE detail_order SET stock = '$stock' WHERE id_order = '$id_order' AND id_minuman = '$id_minuman'";
                $koneksi->query($queryUpdateMinuman);
            } else {
                // Insert new minuman order
                $queryInsertMinuman = "INSERT INTO detail_order (id_order, id_minuman, stock) VALUES ('$id_order', '$id_minuman', '$stock')";
                $koneksi->query($queryInsertMinuman);
            }

            // Update stock in minuman table
            $queryUpdateStockMinuman = "UPDATE minuman SET stock = stock - '$stock' WHERE id_minuman = '$id_minuman'";
            $koneksi->query($queryUpdateStockMinuman);
        }
    }

    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>
