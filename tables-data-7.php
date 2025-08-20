<?php
include "koneksi.php";
if (!isset($_SESSION['user'])) {
    header('location:pages-login.php');
}

// Fetch the logged-in user's name
$nama_user = $_SESSION['user']['nama_user']; // Accessing 'nama_user' from the session

// Fetch user data
$query = "SELECT * FROM masakan WHERE status_makanan = 'Y'";
$query = "SELECT * FROM minuman WHERE status_minuman = 'Y'";
$result = mysqli_query($koneksi, $query);
$no = 1; // Initialize counter

if (isset($_GET['showModal']) && $_GET['showModal'] === 'addDetailOrder') {
    echo "<script>
            window.onload = function() {
                var addDetailOrderModal = new bootstrap.Modal(document.getElementById('addDetailOrderModal'));
                addDetailOrderModal.show();
            };
          </script>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Neuschwanstein Best Resto</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logon.png" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
  /* Styling modal content */
  .modal-content {
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* Styling labels and inputs */
  .form-label {
    font-weight: 600;
    font-size: 16px;
    color: #333;
  }

  /* Styling input and checkbox */
  .masakan-item, .minuman-item {
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 8px;
    transition: background-color 0.3s ease;
  }

  .masakan-item:hover, .minuman-item:hover {
    background-color: #eef;
  }

  .form-check-input {
    cursor: pointer;
  }

  .form-control {
    padding: 6px 12px;
  }

  .form-group {
    max-height: 300px;
    overflow-y: auto;
  }

  /* Spacing and margin adjustments */
  .modal-body {
    padding: 20px;
  }

  .modal-footer {
    border-top: 1px solid #eee;
  }

  .btn {
    border-radius: 5px;
    padding: 10px 15px;
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .form-control {
      width: 100%;
    }

    .form-check-input {
      margin-left: 0;
    }

    .masakan-item, .minuman-item {
      flex-direction: column;
      align-items: flex-start;
    }

    .masakan-item .form-check-input, .minuman-item .form-check-input {
      margin-bottom: 10px;
    }
  }
</style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.php" class="logo d-flex align-items-center">
        <img src="assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Neuschwanstein</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        

        <li class="nav-item dropdown pe-3">
          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <!-- Use dynamic data for the name -->
            <span class="d-none d-md-block dropdown-toggle ps-2"><?php echo $nama_user; ?></span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6><?php echo $nama_user; ?></h6>
              <span>Neuschwanstein's Worker</span>
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="dashboard.php">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-person-fill"></i><span>User</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="tables-data-1.php">
              <i class="bi bi-circle"></i><span>Administrator</span>
            </a>
          </li>
          <li>
            <a href="tables-data-2.php">
              <i class="bi bi-circle"></i><span>Waiter</span>
            </a>
          </li>
          <li>
            <a href="tables-data-3.php">
              <i class="bi bi-circle"></i><span>Kasir</span>
            </a>
          </li>
          <li>
            <a href="tables-data-5.php">
              <i class="bi bi-circle"></i><span>Akun Pending</span>
            </a>
          </li>
        </ul>
      </li><!-- End Components Nav -->

      <li class="nav-heading">Pages</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="tables-data-4.php">
          <i class="bi bi-person"></i>
          <span>Daftar Pelanggan</span>
        </a>
      </li><!-- End Profile Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="tables-data-6.php">
          <i class="bi bi-list-columns"></i>
          <span>Daftar Menu</span>
        </a>
      </li><!-- End F.A.Q Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-contact.html">
          <i class="bi bi-card-checklist"></i>
          <span>Order</span>
        </a>
      </li><!-- End Contact Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-register.html">
          <i class="bi bi-card-list"></i>
          <span>Transaksi</span>
        </a>
      </li><!-- End Register Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">
        <div class="pagetitle">
            <h1>Daftar Menu Makanan & Minuman</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active">Daftar Menu</li>
                </ol>
            </nav>
        </div>

        <section class="section">
    <div class="row">
        <div class="col-lg-12">
<!-- Daftar Order -->
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Daftar Order Dine In</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOrderModal">Tambah Order</button>
        </div>
        
        <!-- Table Order -->
        <table class="table datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Order</th>
                    <th>Atas Nama</th>
                    <th>No Meja</th>
                    <th>#Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Query untuk mengambil data orders
                $query = "SELECT o.id_order, o.atas_nama, m.no_meja 
                          FROM orders o
                          LEFT JOIN meja m ON o.no_meja = m.no_meja
                          WHERE o.status_order = 'P' AND o.proses_order = 'Dine in'";
                $result = mysqli_query($koneksi, $query);

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['id_order']}</td>
                        <td>{$row['atas_nama']}</td>
                        <td>{$row['no_meja']}</td>
                        <td>
                            <!-- Tombol Aksi -->
                            <button class='btn btn-info' data-bs-toggle='modal' data-bs-target='#detailOrderModal-{$row['id_order']}'>
                            <i class='bi bi-eye-fill'></i>
                            </button>
                            <button class='btn btn-success' data-bs-toggle='modal' data-bs-target='#completeOrderModal-{$row['id_order']}'>
                            <i class='bi bi-check2-square'></i>
                            </button>
                            <button class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#editOrderModal-{$row['id_order']}'>
                            <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteOrderModal-{$row['id_order']}'>
                            <i class='ri-eraser-fill'></i>
                            </button>
                        </td>
                    </tr>";
                    $no++;
                
                ?>

<!-- Detail Order Modal -->
<div class="modal fade" id="detailOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1" aria-labelledby="detailOrderModalLabel-<?php echo $row['id_order']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailOrderModalLabel-<?php echo $row['id_order']; ?>">Detail Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php
        // Query untuk mengambil data detail order
        $id_order = $row['id_order'];
        $queryDetailOrder = "SELECT d.*, o.no_meja, o.tanggal, o.id_user, u.nama_user, o.atas_nama, o.status_order, o.proses_order
                             FROM detail_order d
                             JOIN orders o ON d.id_order = o.id_order
                             JOIN user u ON o.id_user = u.id_user
                             WHERE d.id_order = '$id_order'";
        $resultDetailOrder = $koneksi->query($queryDetailOrder);
        if ($resultDetailOrder->num_rows > 0) {
          $detailRow = $resultDetailOrder->fetch_assoc();
          ?>

          <!-- Tampilkan detail order -->
          <div class="mb-3">
            <label class="form-label fw-bold">ID Order:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['id_order']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Atas Nama:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['atas_nama']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">No Meja:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['no_meja']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Tanggal:</label>
            <input type="text" class="form-control" value="<?php echo date('d-m-Y', strtotime($detailRow['tanggal'])); ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Proses Order:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['proses_order']; ?>" disabled>
          </div>

          <!-- Menampilkan daftar masakan dan minuman -->
          <div class="mb-3">
            <label class="form-label fw-bold">Detail Pesanan:</label>

            <!-- Divider untuk Masakan -->
            <h6 class="fw-bold">Masakan</h6>
            <ul class="list-group mb-3">
              <?php
              // Query untuk menampilkan masakan dan minuman berdasarkan id_order
              $queryPesanan = "SELECT d.id_masakan, d.id_minuman, d.stock, m.nama_masakan, mi.nama_minuman
                               FROM detail_order d
                               LEFT JOIN masakan m ON d.id_masakan = m.id_masakan
                               LEFT JOIN minuman mi ON d.id_minuman = mi.id_minuman
                               WHERE d.id_order = '$id_order'";
              $resultPesanan = $koneksi->query($queryPesanan);
              $hasMasakan = false;
              $hasMinuman = false;

              // Tampilkan masakan
              while ($pesananRow = $resultPesanan->fetch_assoc()) {
                if (!empty($pesananRow['nama_masakan'])) {
                  $hasMasakan = true;
                  echo '<li class="list-group-item"> ' . $pesananRow['nama_masakan'] . ' | ' . $pesananRow['stock'] . 'x</li>';
                }
              }

              if (!$hasMasakan) {
                echo '<li class="list-group-item">Tidak ada masakan dipesan.</li>';
              }
              ?>
            </ul>

            <!-- Divider untuk Minuman -->
            <h6 class="fw-bold">Minuman</h6>
            <ul class="list-group">
              <?php
              // Reset hasil query dan jalankan lagi untuk minuman
              $resultPesanan = $koneksi->query($queryPesanan); // Ulangi query jika diperlukan
              while ($pesananRow = $resultPesanan->fetch_assoc()) {
                if (!empty($pesananRow['nama_minuman'])) {
                  $hasMinuman = true;
                  echo '<li class="list-group-item"> ' . $pesananRow['nama_minuman'] . ' | ' . $pesananRow['stock'] . 'x</li>';
                }
              }

              if (!$hasMinuman) {
                echo '<li class="list-group-item">Tidak ada minuman dipesan.</li>';
              }
              ?>
            </ul>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Keterangan:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['keterangan']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Nama User (Input Order):</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['nama_user']; ?>" disabled>
          </div>

        <?php
        } else {
          echo "<p>Detail order tidak ditemukan.</p>";
        }
        ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editDetailOrderModal-<?php echo $row['id_order']; ?>">Edit Order</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>



<!-- Complete Modal -->
<div class="modal fade" id="completeOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Order Selesai</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin order atas nama <strong><?php echo $row['atas_nama']; ?></strong> sudah disiapkan ?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="complete_order.php">
                                                    <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Iya</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                <!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editOrderModalLabel">Edit Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="edit_order.php" method="POST">
        <div class="modal-body">
          <!-- Input hidden ID Order -->
          <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">

          <!-- Dropdown for No Meja -->
          <div class="mb-3">
            <label for="no_meja" class="form-label">Nomor Meja</label>
            <select class="form-select" id="no_meja" name="no_meja" required>
              <option value="0" <?php if ($row['no_meja'] == 0) echo 'selected'; ?>>Tidak Dine In</option>
              <?php
              // Fetch data from meja table
              $result_meja = mysqli_query($koneksi, "SELECT id_meja, no_meja FROM meja");
              while ($row_meja = mysqli_fetch_assoc($result_meja)) {
                $selected = ($row_meja['no_meja'] == $row['no_meja']) ? 'selected' : '';
                echo '<option value="' . $row_meja['no_meja'] . '" ' . $selected . '>' . $row_meja['no_meja'] . '</option>';
              }
              ?>
            </select>
          </div>

          <!-- Input for Atas Nama -->
          <div class="mb-3">
            <label for="atas_nama" class="form-label">Atas Nama</label>
            <input type="text" class="form-control" id="atas_nama" name="atas_nama" value="<?php echo $row['atas_nama']; ?>" required>
          </div>

          <!-- Dropdown for Proses Order -->
          <div class="mb-3">
            <label for="proses_order" class="form-label">Proses Order</label>
            <select class="form-select" id="proses_order" name="proses_order" required>
              <?php
              // Fetch data from proses table
              $result_proses = mysqli_query($koneksi, "SELECT id_proses, proses FROM proses");
              while ($row_proses = mysqli_fetch_assoc($result_proses)) {
                $selected_proses = ($row_proses['proses'] == $row['proses_order']) ? 'selected' : '';
                echo '<option value="' . $row_proses['proses'] . '" ' . $selected_proses . '>' . $row_proses['proses'] . '</option>';
              }
              ?>
            </select>
          </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Order</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus order atas nama <strong><?php echo $row['atas_nama']; ?></strong> ?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="delete_order.php">
                                                    <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

<!-- Edit Detail Order Modal -->
<div class="modal fade" id="editDetailOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1" aria-labelledby="editDetailOrderModalLabel-<?php echo $row['id_order']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editDetailOrderModalLabel-<?php echo $row['id_order']; ?>">Edit Detail Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="edit_detail_order.php" method="POST">
        <div class="modal-body">
          <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">

          <!-- Section for Masakan -->
          <div class="mb-3">
            <h6 class="fw-bold">Masakan</h6>
            <ul class="list-group">
              <?php
              // Query for masakan with status 'Y'
              $queryMasakan = "SELECT * FROM masakan WHERE status_makanan = 'Y'";
              $resultMasakan = $koneksi->query($queryMasakan);

              while ($masakanRow = $resultMasakan->fetch_assoc()) {
                // Check if this masakan is already ordered
                $id_masakan = $masakanRow['id_masakan'];
                $queryDetail = "SELECT * FROM detail_order WHERE id_order = '{$row['id_order']}' AND id_masakan = '$id_masakan'";
                $resultDetail = $koneksi->query($queryDetail);
                $isOrdered = $resultDetail->num_rows > 0;
                $orderedStock = $isOrdered ? $resultDetail->fetch_assoc()['stock'] : '';
                ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <input type="checkbox" name="masakan[]" value="<?php echo $masakanRow['id_masakan']; ?>" <?php if ($isOrdered) echo 'checked'; ?>>
                  <span><?php echo $masakanRow['nama_masakan']; ?></span>
                  <input type="number" name="stock_masakan[<?php echo $masakanRow['id_masakan']; ?>]" value="<?php echo $orderedStock; ?>" placeholder="Stock" class="form-control w-25" <?php if (!$isOrdered) echo 'disabled'; ?>>
                </li>
              <?php } ?>
            </ul>
          </div>

          <!-- Section for Minuman -->
          <div class="mb-3">
            <h6 class="fw-bold">Minuman</h6>
            <ul class="list-group">
              <?php
              // Query for minuman with status 'Y'
              $queryMinuman = "SELECT * FROM minuman WHERE status_minuman = 'Y'";
              $resultMinuman = $koneksi->query($queryMinuman);

              while ($minumanRow = $resultMinuman->fetch_assoc()) {
                // Check if this minuman is already ordered
                $id_minuman = $minumanRow['id_minuman'];
                $queryDetail = "SELECT * FROM detail_order WHERE id_order = '{$row['id_order']}' AND id_minuman = '$id_minuman'";
                $resultDetail = $koneksi->query($queryDetail);
                $isOrdered = $resultDetail->num_rows > 0;
                $orderedStock = $isOrdered ? $resultDetail->fetch_assoc()['stock'] : '';
                ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <input type="checkbox" name="minuman[]" value="<?php echo $minumanRow['id_minuman']; ?>" <?php if ($isOrdered) echo 'checked'; ?>>
                  <span><?php echo $minumanRow['nama_minuman']; ?></span>
                  <input type="number" name="stock_minuman[<?php echo $minumanRow['id_minuman']; ?>]" value="<?php echo $orderedStock; ?>" placeholder="Stock" class="form-control w-25" <?php if (!$isOrdered) echo 'disabled'; ?>>
                </li>
              <?php } ?>
            </ul>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Enable or disable stock input based on checkbox status
document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
  checkbox.addEventListener('change', function () {
    const stockInput = this.parentElement.querySelector('input[type="number"]');
    if (this.checked) {
      stockInput.disabled = false;
    } else {
      stockInput.value = '';
      stockInput.disabled = true;
    }
  });
});
</script>

                                
<?php } ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Daftar Order -->
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title">Daftar Order Take Out</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOrderModal">Tambah Order</button>
        </div>
        
        <!-- Table Order -->
        <table class="table datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Order</th>
                    <th>Atas Nama</th>
                    <th>No Meja</th>
                    <th>#Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                // Query untuk mengambil data orders
                $query = "SELECT o.id_order, o.atas_nama, m.no_meja 
                          FROM orders o
                          LEFT JOIN meja m ON o.no_meja = m.no_meja
                          WHERE o.status_order = 'P' AND o.proses_order = 'Take out'";
                $result = mysqli_query($koneksi, $query);

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$row['id_order']}</td>
                        <td>{$row['atas_nama']}</td>
                        <td>{$row['no_meja']}</td>
                        <td>
                           <!-- Tombol Aksi -->
                            <button class='btn btn-info' data-bs-toggle='modal' data-bs-target='#detailOrderModal-{$row['id_order']}'>
                            <i class='bi bi-eye-fill'></i>
                            </button>
                            <button class='btn btn-success' data-bs-toggle='modal' data-bs-target='#completeOrderModal-{$row['id_order']}'>
                            <i class='bi bi-check2-square'></i>
                            </button>
                            <button class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#editOrderModal-{$row['id_order']}'>
                            <i class='bi bi-pencil-square'></i>
                            </button>
                            <button class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteOrderModal-{$row['id_order']}'>
                            <i class='ri-eraser-fill'></i>
                            </button>
                        </td>
                    </tr>";
                    $no++;
                
                ?>

<!-- Detail Order Modal -->
<div class="modal fade" id="detailOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1" aria-labelledby="detailOrderModalLabel-<?php echo $row['id_order']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailOrderModalLabel-<?php echo $row['id_order']; ?>">Detail Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php
        // Query untuk mengambil data detail order
        $id_order = $row['id_order'];
        $queryDetailOrder = "SELECT d.*, o.no_meja, o.tanggal, o.id_user, u.nama_user, o.atas_nama, o.status_order, o.proses_order
                             FROM detail_order d
                             JOIN orders o ON d.id_order = o.id_order
                             JOIN user u ON o.id_user = u.id_user
                             WHERE d.id_order = '$id_order'";
        $resultDetailOrder = $koneksi->query($queryDetailOrder);
        if ($resultDetailOrder->num_rows > 0) {
          $detailRow = $resultDetailOrder->fetch_assoc();
          ?>

          <!-- Tampilkan detail order -->
          <div class="mb-3">
            <label class="form-label fw-bold">ID Order:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['id_order']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Atas Nama:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['atas_nama']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">No Meja:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['no_meja']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Tanggal:</label>
            <input type="text" class="form-control" value="<?php echo date('d-m-Y', strtotime($detailRow['tanggal'])); ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Proses Order:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['proses_order']; ?>" disabled>
          </div>

          <!-- Menampilkan daftar masakan dan minuman -->
          <div class="mb-3">
            <label class="form-label fw-bold">Detail Pesanan:</label>

            <!-- Divider untuk Masakan -->
            <h6 class="fw-bold">Masakan</h6>
            <ul class="list-group mb-3">
              <?php
              // Query untuk menampilkan masakan dan minuman berdasarkan id_order
              $queryPesanan = "SELECT d.id_masakan, d.id_minuman, d.stock, m.nama_masakan, mi.nama_minuman
                               FROM detail_order d
                               LEFT JOIN masakan m ON d.id_masakan = m.id_masakan
                               LEFT JOIN minuman mi ON d.id_minuman = mi.id_minuman
                               WHERE d.id_order = '$id_order'";
              $resultPesanan = $koneksi->query($queryPesanan);
              $hasMasakan = false;
              $hasMinuman = false;

              // Tampilkan masakan
              while ($pesananRow = $resultPesanan->fetch_assoc()) {
                if (!empty($pesananRow['nama_masakan'])) {
                  $hasMasakan = true;
                  echo '<li class="list-group-item"> ' . $pesananRow['nama_masakan'] . ' | ' . $pesananRow['stock'] . 'x</li>';
                }
              }

              if (!$hasMasakan) {
                echo '<li class="list-group-item">Tidak ada masakan dipesan.</li>';
              }
              ?>
            </ul>

            <!-- Divider untuk Minuman -->
            <h6 class="fw-bold">Minuman</h6>
            <ul class="list-group">
              <?php
              // Reset hasil query dan jalankan lagi untuk minuman
              $resultPesanan = $koneksi->query($queryPesanan); // Ulangi query jika diperlukan
              while ($pesananRow = $resultPesanan->fetch_assoc()) {
                if (!empty($pesananRow['nama_minuman'])) {
                  $hasMinuman = true;
                  echo '<li class="list-group-item"> ' . $pesananRow['nama_minuman'] . ' | ' . $pesananRow['stock'] . 'x</li>';
                }
              }

              if (!$hasMinuman) {
                echo '<li class="list-group-item">Tidak ada minuman dipesan.</li>';
              }
              ?>
            </ul>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Keterangan:</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['keterangan']; ?>" disabled>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Nama User (Input Order):</label>
            <input type="text" class="form-control" value="<?php echo $detailRow['nama_user']; ?>" disabled>
          </div>

        <?php
        } else {
          echo "<p>Detail order tidak ditemukan.</p>";
        }
        ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editDetailOrderModal-<?php echo $row['id_order']; ?>">Edit Order</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>



<!-- Complete Modal -->
<div class="modal fade" id="completeOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Order Selesai</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin order atas nama <strong><?php echo $row['atas_nama']; ?></strong> sudah disiapkan ?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="complete_order.php">
                                                    <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Iya</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                <!-- Edit Order Modal -->
<div class="modal fade" id="editOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1" aria-labelledby="editOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editOrderModalLabel">Edit Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="edit_order.php" method="POST">
        <div class="modal-body">
          <!-- Input hidden ID Order -->
          <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">

          <!-- Dropdown for No Meja -->
          <div class="mb-3">
            <label for="no_meja" class="form-label">Nomor Meja</label>
            <select class="form-select" id="no_meja" name="no_meja" required>
              <option value="0" <?php if ($row['no_meja'] == 0) echo 'selected'; ?>>Tidak Dine In</option>
              <?php
              // Fetch data from meja table
              $result_meja = mysqli_query($koneksi, "SELECT id_meja, no_meja FROM meja");
              while ($row_meja = mysqli_fetch_assoc($result_meja)) {
                $selected = ($row_meja['no_meja'] == $row['no_meja']) ? 'selected' : '';
                echo '<option value="' . $row_meja['no_meja'] . '" ' . $selected . '>' . $row_meja['no_meja'] . '</option>';
              }
              ?>
            </select>
          </div>

          <!-- Input for Atas Nama -->
          <div class="mb-3">
            <label for="atas_nama" class="form-label">Atas Nama</label>
            <input type="text" class="form-control" id="atas_nama" name="atas_nama" value="<?php echo $row['atas_nama']; ?>" required>
          </div>

          <!-- Dropdown for Proses Order -->
          <div class="mb-3">
            <label for="proses_order" class="form-label">Proses Order</label>
            <select class="form-select" id="proses_order" name="proses_order" required>
              <?php
              // Fetch data from proses table
              $result_proses = mysqli_query($koneksi, "SELECT id_proses, proses FROM proses");
              while ($row_proses = mysqli_fetch_assoc($result_proses)) {
                $selected_proses = ($row_proses['proses'] == $row['proses_order']) ? 'selected' : '';
                echo '<option value="' . $row_proses['proses'] . '" ' . $selected_proses . '>' . $row_proses['proses'] . '</option>';
              }
              ?>
            </select>
          </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>



<!-- Delete Modal -->
<div class="modal fade" id="deleteOrderModal-<?php echo $row['id_order']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Order</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus order atas nama <strong><?php echo $row['atas_nama']; ?></strong> ?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="delete_order.php">
                                                    <input type="hidden" name="id_order" value="<?php echo $row['id_order']; ?>">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

<?php } ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Add Order Modal -->
<div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addOrderModalLabel">Tambah Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="add_order.php" method="POST">
        <div class="modal-body">
          <!-- Dropdown for No Meja -->
          <div class="mb-3">
            <label for="no_meja" class="form-label">Nomor Meja</label>
            <select class="form-select" id="no_meja" name="no_meja" required>
              <option value="0">Tidak Dine In</option>
              <?php
              // Fetch data from meja table
              $result_meja = mysqli_query($koneksi, "SELECT id_meja, no_meja FROM meja");
              while ($row = mysqli_fetch_assoc($result_meja)) {
                echo '<option value="' . $row['no_meja'] . '">' . $row['no_meja'] . '</option>';
              }
              ?>
            </select>
          </div>

          <!-- Input for Atas Nama -->
          <div class="mb-3">
            <label for="atas_nama" class="form-label">Atas Nama</label>
            <input type="text" class="form-control" id="atas_nama" name="atas_nama" required>
          </div>

          <!-- Dropdown for Proses Order -->
          <div class="mb-3">
            <label for="proses_order" class="form-label">Proses Order</label>
            <select class="form-select" id="proses_order" name="proses_order" required>
              <option value="">Pilih Proses</option>
              <?php
              // Fetch data from proses table
              $result_proses = mysqli_query($koneksi, "SELECT id_proses, proses FROM proses");
              while ($row = mysqli_fetch_assoc($result_proses)) {
                echo '<option value="' . $row['proses'] . '">' . $row['proses'] . '</option>';
              }
              ?>
            </select>
          </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Tambah Order</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Add Detail Order Modal -->
<div class="modal fade" id="addDetailOrderModal" tabindex="-1" aria-labelledby="addDetailOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addDetailOrderModalLabel">Tambah Detail Order</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="add_detail_order.php" method="POST">
        <div class="modal-body">
          
          <!-- Masakan Section -->
          <div class="mb-4">
            <label for="id_masakan" class="form-label fw-bold">Pilih Masakan</label>
            <div id="masakan-container" class="form-group">
              <?php 
              $result = $koneksi->query("SELECT id_masakan, nama_masakan, stock FROM masakan WHERE status_makanan = 'Y'");
              while ($row = $result->fetch_assoc()) {
                  echo '
                    <div class="masakan-item d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                      <label class="form-check-label">'.$row['nama_masakan'].' (Stock: '.$row['stock'].')</label>
                      <div class="d-flex align-items-center">
                        <input type="checkbox" name="id_masakan[]" value="'.$row['id_masakan'].'" class="form-check-input me-2">
                        <input type="number" name="jumlah_masakan[]" min="1" max="'.$row['stock'].'" placeholder="Jumlah" class="form-control" style="width: 80px;">
                      </div>
                    </div>';
              }
              ?>
            </div>
          </div>

          <!-- Minuman Section -->
          <div class="mb-4">
            <label for="id_minuman" class="form-label fw-bold">Pilih Minuman</label>
            <div id="minuman-container" class="form-group">
              <?php 
              $result = $koneksi->query("SELECT id_minuman, nama_minuman, stock FROM minuman WHERE status_minuman = 'Y'");
              while ($row = $result->fetch_assoc()) {
                  echo '
                    <div class="minuman-item d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                      <label class="form-check-label">'.$row['nama_minuman'].' (Stock: '.$row['stock'].')</label>
                      <div class="d-flex align-items-center">
                        <input type="checkbox" name="id_minuman[]" value="'.$row['id_minuman'].'" class="form-check-input me-2">
                        <input type="number" name="jumlah_minuman[]" min="1" max="'.$row['stock'].'" placeholder="Jumlah" class="form-control" style="width: 80px;">
                      </div>
                    </div>';
              }
              ?>
            </div>
          </div>

          <!-- Keterangan Input -->
          <div class="mb-3">
            <label for="keterangan" class="form-label fw-bold">Keterangan</label>
            <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Tambahkan catatan jika diperlukan">
          </div>
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Tambah Detail Order</button>
        </div>
      </form>
    </div>
  </div>
</div>



</section>

    </main>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Neuschwanstein</span></strong>. All Rights Reserved
    </div>
    <!-- <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div> -->
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>