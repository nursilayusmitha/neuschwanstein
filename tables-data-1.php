<?php
include "koneksi.php";
if (!isset($_SESSION['user'])) {
    header('location:pages-login.php');
}

// Fetch the logged-in user's name
$nama_user = $_SESSION['user']['nama_user']; // Accessing 'nama_user' from the session
$user_id = $_SESSION['user']['id_user']; // Accessing 'id_user' from the session

// Fetch user data for the logged-in user
$query = "SELECT dataimage, tipeimage FROM user WHERE id_user = '$user_id' AND status = 'Y' AND id_level = 1"; // Added 'id_level = 1'
$result = mysqli_query($koneksi, $query);
$user_data = mysqli_fetch_assoc($result);

// Check if user has a profile image
if ($user_data['dataimage']) {
    // Convert the binary data in 'dataimage' to an image URL or base64
    $profile_image = "data:" . $user_data['tipeimage'] . ";base64," . base64_encode($user_data['dataimage']);
} else {
    // Default image if no profile picture
    $profile_image = "assets/img/profile-image.jpg";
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
 
@media (max-width: 768px) {
    .datatable-top {
        justify-content: flex-start; /* Keep left alignment even on smaller screens */
        width: 600px;
    }

    .datatable-bottom {
        justify-content: flex-start; /* Keep left alignment even on smaller screens */
        width: 600px;
    }

    .datatable-input {
        width: 250px; /* Adjust width of search box for small screens */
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
          <img src="<?php echo $profile_image; ?>" alt="Profile" class="rounded-circle">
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
            <h1>Data Users Administrator</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title">User Data</h5>
                            <!-- Add User Button -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                Add User
                            </button>
                        </div>

                       <!-- Table wrapper for responsive scrolling -->
<div class="table-responsive">
    <table class="table datatable">
        <thead>
            <tr>
                <th>No</th>
                <th>Image</th>
                <th>ID User</th>
                <th>Username</th>
                <th>Nama User</th>
                <th>#Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1; // Inisialisasi variabel nomor
        $query = "SELECT * FROM user WHERE id_level = 1 AND status = 'Y'"; // Menambahkan kondisi 'id_level = 1'
        $result = mysqli_query($koneksi, $query);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>";

            // Cek apakah ada data gambar dan tampilkan
            if (!empty($row['dataimage'])) {
                echo "<img src='data:" . $row['tipeimage'] . ";base64," . base64_encode($row['dataimage']) . "' alt='User Image' style='max-width: 50px; max-height: 50px;'>";
            } else {
                echo "<img src='assets/img/profile-image.jpg' alt='No Image' style='max-width: 50px; max-height: 50px;'>";
            }

            echo "</td>
                    <td>{$row['id_user']}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['nama_user']}</td>
                    <td>
                        <button type='button' class='btn btn-warning' data-bs-toggle='modal' data-bs-target='#editModal-{$row['id_user']}'>
                            <i class='bi bi-pencil-square'></i>
                        </button>
                        <button type='button' class='btn btn-danger' data-bs-toggle='modal' data-bs-target='#deleteModal-{$row['id_user']}'>
                            <i class='ri-eraser-fill'></i>
                        </button>
                    </td>
                </tr>";

            $no++; // Increment nomor baris

        ?>
                                <!-- Edit Modal -->
                                <div class="modal fade" id="editModal-<?php echo $row['id_user']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" action="edit_user.php" enctype="multipart/form-data">
                                                    <input type="hidden" name="id_user" value="<?php echo $row['id_user']; ?>">
                                                    <div class="mb-3">
                                                        <label for="username" class="form-label">Username</label>
                                                        <input type="text" class="form-control" id="username" name="username" value="<?php echo $row['username']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="nama_user" class="form-label">Nama</label>
                                                        <input type="text" class="form-control" id="nama_user" name="nama_user" value="<?php echo $row['nama_user']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="level" class="form-label">Level</label>
                                                        <select class="form-select" name="id_level" required>
                                                            <option value="1" <?php echo $row['id_level'] == 1 ? 'selected' : ''; ?>>Admin</option>
                                                            <option value="2" <?php echo $row['id_level'] == 2 ? 'selected' : ''; ?>>Waiter</option>
                                                            <option value="3" <?php echo $row['id_level'] == 3 ? 'selected' : ''; ?>>Kasir</option>
                                                        </select>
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
                                                    <div class="text-center">
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteModal-<?php echo $row['id_user']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin menghapus user <strong><?php echo $row['nama_user']; ?></strong>?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <form method="POST" action="delete_user.php">
                                                    <input type="hidden" name="id_user" value="<?php echo $row['id_user']; ?>">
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
                            <!-- End of user data table -->
                        </div>
                    </div>
                    <!-- Add User Modal -->
                      <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <!-- Vertical Form -->
                              <form action="add_user.php" method="POST" class="row g-3" enctype="multipart/form-data">
                                <div class="col-12">
                                  <label for="username" class="form-label">Username</label>
                                  <input type="text" name="username" class="form-control" id="username" required>
                                </div>
                                <div class="col-12">
                                  <label for="password" class="form-label">Password</label>
                                  <input type="password" name="password" class="form-control" id="password" required>
                                </div>
                                <div class="col-12">
                                  <label for="nama_user" class="form-label">Nama User</label>
                                  <input type="text" name="nama_user" class="form-control" id="nama_user" required>
                                </div>
                                <div class="col-12">
                                  <label for="id_level" class="form-label">Level</label>
                                  <select name="id_level" class="form-select" id="id_level" required>
                                    <option value="1">Admin</option>
                                  </select>
                                </div>
                                <!-- Image Upload -->
                                <div class="col-12">
                                  <label for="dataimage" class="form-label">Gambar Masakan</label>
                                  <input type="file" class="form-control" id="dataimage" name="dataimage" accept="image/png, image/jpeg">
                                </div>
                                <div class="text-center">
                                  <button type="submit" class="btn btn-primary">Submit</button>
                                  <button type="reset" class="btn btn-secondary">Reset</button>
                                </div>
                              </form><!-- Vertical Form -->    
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div><!-- End Add User Modal -->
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