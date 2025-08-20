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
        <a class="nav-link collapsed" href="tables-data-7.php">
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
            <!-- Daftar Makanan -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Daftar Menu Makanan</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMasakanModal">Add Masakan</button>
                    </div>
                    
                    <!-- Table Makanan -->
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Masakan</th>
                                <th>Harga</th>
                                <th>Stock</th>
                                <th>#Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = "SELECT * FROM masakan WHERE status_makanan = 'Y'";
                            $result = mysqli_query($koneksi, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>{$no}</td>
                                    <td>{$row['nama_masakan']}</td>
                                    <td>{$row['harga']}</td>
                                    <td>{$row['stock']}</td>
                                    <td>
                                        <button class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#editMasakanModal-{$row['id_masakan']}'>
                                        <i class='bi bi-pencil-square'></i>
                                        </button>
                                        <button class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteMasakanModal-{$row['id_masakan']}'>
                                        <i class='ri-eraser-fill'></i>
                                        </button>
                                    </td>
                                </tr>";
                                $no++;
                            
                            ?>
                            <!-- Edit Masakan Modal -->
<div class="modal fade" id="editMasakanModal-<?php echo $row['id_masakan']; ?>" tabindex="-1" aria-labelledby="editMasakanModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editMasakanModalLabel">Edit Masakan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="edit_masakan.php" method="POST" enctype="multipart/form-data">
          <!-- Hidden input for ID -->
          <input type="hidden" id="id_masakan" name="id_masakan" value="<?php echo $row['id_masakan']; ?>">
          
          <!-- Input for Name -->
          <div class="mb-3">
            <label for="nama_masakan" class="form-label">Nama Masakan</label>
            <input type="text" class="form-control" id="nama_masakan" name="nama_masakan" value="<?php echo $row['nama_masakan']; ?>" required>
          </div>
          
          <!-- Input for Keterangan -->
          <div class="mb-3">
            <label for="keterangan_masakan" class="form-label">Keterangan Masakan</label>
            <input type="text" class="form-control" id="keterangan_masakan" name="keterangan_masakan" value="<?php echo $row['keterangan_masakan']; ?>" required>
          </div>

          <!-- Input for Price -->
          <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $row['harga']; ?>" required>
          </div>
          
          <!-- Image Upload -->
          <div class="mb-3">
            <label for="dataimage" class="form-label">Gambar</label>
            <input type="file" class="form-control" id="dataimage" name="dataimage">
            
            <!-- Display current image if available -->
            <?php if (!empty($row['dataimage'])): ?>
                <img src="data:image/jpeg;base64,<?php echo base64_encode($row['dataimage']); ?>" alt="Current Image" style="max-width: 100px;">
            <?php else: ?>
                <p>Gambar tidak tersedia</p>
            <?php endif; ?>
          </div>
          
          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteMasakanModal-<?php echo $row['id_masakan']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Menu Makanan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus menu makanan <strong><?php echo $row['nama_masakan']; ?></strong> ini?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="delete_masakan.php">
                                                    <input type="hidden" name="id_masakan" value="<?php echo $row['id_masakan']; ?>">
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

            <!-- Daftar Minuman -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Daftar Menu Minuman</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMinumanModal">Add Minuman</button>
                    </div>
                    
                    <!-- Table Minuman -->
                    <table class="table datatable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Minuman</th>
                                <th>Harga</th>
                                <th>Stock</th>
                                <th>#Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = "SELECT * FROM minuman WHERE status_minuman = 'Y'";
                            $result = mysqli_query($koneksi, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>{$no}</td>
                                    <td>{$row['nama_minuman']}</td>
                                    <td>{$row['harga']}</td>
                                    <td>{$row['stock']}</td>
                                    <td>
                                        <button class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#editMinumanModal-{$row['id_minuman']}'>
                                        <i class='bi bi-pencil-square'></i>
                                        </button>
                                        <button class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteMinumanModal-{$row['id_minuman']}'>
                                        <i class='ri-eraser-fill'></i>
                                        </button>
                                    </td>
                                </tr>";
                                $no++;
                            
                            ?>
                           <!-- Edit Minuman Modal -->
<div class="modal fade" id="editMinumanModal-<?php echo $row['id_minuman']; ?>" tabindex="-1" aria-labelledby="editMinumanModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editMinumanModalLabel">Edit Minuman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="edit_minuman.php" method="POST" enctype="multipart/form-data">
          <!-- Hidden input for ID -->
          <input type="hidden" id="id_minuman" name="id_minuman" value="<?php echo $row['id_minuman']; ?>">
          
          <!-- Input for Name -->
          <div class="mb-3">
            <label for="nama_minuman" class="form-label">Nama Minuman</label>
            <input type="text" class="form-control" id="nama_minuman" name="nama_minuman" value="<?php echo $row['nama_minuman']; ?>" required>
          </div>
          
          <!-- Input for Keterangan -->
          <div class="mb-3">
            <label for="keterangan_minuman" class="form-label">Keterangan Masakan</label>
            <input type="text" class="form-control" id="keterangan_minuman" name="keterangan_minuman" value="<?php echo $row['keterangan_minuman']; ?>" required>
          </div>
          
          <!-- Input for Price -->
          <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" value="<?php echo $row['harga']; ?>" required>
          </div>
          
          <!-- Image Upload -->
          <div class="mb-3">
            <label for="dataimage" class="form-label">Gambar</label>
            <input type="file" class="form-control" id="dataimage" name="dataimage">
            
            <!-- Display current image if available -->
            <?php if (!empty($row['dataimage'])): ?>
                <img src="data:image/jpeg;base64,<?php echo base64_encode($row['dataimage']); ?>" alt="Current Image" style="max-width: 100px;">
            <?php else: ?>
                <p>Gambar tidak tersedia</p>
            <?php endif; ?>
          </div>
          
          <!-- Submit Button -->
          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Delete Modal -->
<div class="modal fade" id="deleteMinumanModal-<?php echo $row['id_minuman']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Menu Minuman</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus menu minuman <strong><?php echo $row['nama_minuman']; ?></strong> ini?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="delete_minuman.php">
                                                    <input type="hidden" name="id_minuman" value="<?php echo $row['id_minuman']; ?>">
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
        </div>
    </div>

<!-- Add Masakan Modal -->
<div class="modal fade" id="addMasakanModal" tabindex="-1" aria-labelledby="addMasakanModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addMasakanModalLabel">Tambah Masakan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="add_masakan.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label for="nama_masakan" class="form-label">Nama Masakan</label>
            <input type="text" class="form-control" id="nama_masakan" name="nama_masakan" required>
          </div>
          <div class="mb-3">
            <label for="keterangan_masakan" class="form-label">Keterangan Masakan</label>
            <input type="text" class="form-control" id="keterangan_masakan" name="keterangan_masakan" required>
          </div>
          <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" required>
          </div>
          <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" class="form-control" id="stock" name="stock" required>
          </div>
          <div class="mb-3">
            <label for="dataimage" class="form-label">Gambar Masakan</label>
            <input type="file" class="form-control" id="dataimage" name="dataimage">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Tambah Masakan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Add Minuman Modal -->
<div class="modal fade" id="addMinumanModal" tabindex="-1" aria-labelledby="addMinumanModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addMinumanModalLabel">Tambah Minuman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="add_minuman.php" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label for="nama_minuman" class="form-label">Nama Minuman</label>
            <input type="text" class="form-control" id="nama_minuman" name="nama_minuman" required>
          </div>
          <div class="mb-3">
            <label for="keterangan_minuman" class="form-label">Keterangan Minuman</label>
            <input type="text" class="form-control" id="keterangan_minuman" name="keterangan_minuman" required>
          </div>
          <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" required>
          </div>
          <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" class="form-control" id="stock" name="stock" required>
          </div>
          <div class="mb-3">
            <label for="dataimage" class="form-label">Gambar Minuman</label>
            <input type="file" class="form-control" id="dataimage" name="dataimage">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Tambah Minuman</button>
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