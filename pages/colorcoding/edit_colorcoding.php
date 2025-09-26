<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("input_quality_only");


// Periksa apakah ID ada di URL
if (!isset($_GET['id'])) {
    header("location:colorcoding_admin.php?status=id_tidak_ditemukan");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$query = mysqli_query($koneksi, "SELECT * FROM tb_colorcoding WHERE model_number = '$id'");
$d = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan, redirect kembali
if (!$d) {
    header("location:colorcoding_admin.php?status=data_tidak_ditemukan");
    exit;
}
?>
<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Edit Color Coding - Admin</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/parkland.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link href="../../assets/fontawesome/css/fontawesome.css" rel="stylesheet" />
    <link href="../../assets/fontawesome/css/brands.css" rel="stylesheet" />
    <link href="../../assets/fontawesome/css/solid.css" rel="stylesheet" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../../assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../../assets/js/config.js"></script>
      <link rel="stylesheet" href="../../assets/css/mobile.css" />
</head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="../../pages/home_admin.php" class="app-brand-link">
              <img src="../../assets/img/logo biru.png" width=80% alt="" loading="lazy">
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item">
              <a href="../../pages/dashboard/home_admin.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-home"></i>
                </span>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../pages/file/file_admin.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-file"></i>
                </span>
                <div data-i18n="Analytics">File</div>
              </a>
            </li>
            <li class="menu-item active">
              <a href="../../pages/colorcoding/colorcoding_admin.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-swatchbook"></i>
                </span>
                <div data-i18n="Analytics">Color Coding</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../pages/material/incomingmat_admin.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-industry"></i>
                </span>
                <div data-i18n="Analytics">Information Material</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../pages/summary/summary_inspection_leather.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-list-alt"></i>
                </span>
                <div data-i18n="Analytics">Summary Inspection Leather 3rd Party</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../auth/logout.php" class="menu-link" onclick="return confirm('Yakin ingin logout?')">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-sign-out-alt"></i>
                </span>
                <div data-i18n="Logout">Logout</div>
              </a>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <h5 class="card-header">Edit Data Color Coding</h5>
                    <div class="card-body">
                      <?php
                      if (isset($_GET['status']) && $_GET['status'] == 'edit_gagal') {
                          echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                  <strong>Gagal!</strong> Data gagal diperbarui. Error: ' . htmlspecialchars(urldecode($_GET['error'])) . '
                                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>';
                      }
                      ?>
                      <form action="proses_edit_colorcoding.php" method="POST">
                        <input type="hidden" name="original_model_number" value="<?php echo htmlspecialchars($d['model_number']); ?>">
                        
                        <div class="mb-3">
                          <label for="model_number" class="form-label">Model Number</label>
                          <input type="text" class="form-control form-control-mobile" id="model_number" name="model_number" value="<?php echo htmlspecialchars($d['model_number']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="model_name" class="form-label">Model Name</label>
                          <input type="text" class="form-control form-control-mobile" id="model_name" name="model_name" value="<?php echo htmlspecialchars($d['model_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="article_number" class="form-label">Article Number</label>
                          <input type="text" class="form-control form-control-mobile" id="article_number" name="article_number" value="<?php echo htmlspecialchars($d['article_number']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="color_combination" class="form-label">Color Combination</label>
                          <input type="text" class="form-control form-control-mobile" id="color_combination" name="color_combination" value="<?php echo htmlspecialchars($d['color_combination']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="gender" class="form-label">Gender</label>
                          <input type="text" class="form-control form-control-mobile" id="gender" name="gender" value="<?php echo htmlspecialchars($d['gender']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="last_number" class="form-label">Last Number</label>
                          <input type="text" class="form-control form-control-mobile" id="last_number" name="last_number" value="<?php echo htmlspecialchars($d['last_number']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="material_way_id" class="form-label">Material Way ID</label>
                          <input type="text" class="form-control form-control-mobile" id="material_way_id" name="material_way_id" value="<?php echo htmlspecialchars($d['material_way_id']); ?>" required>
                        </div>
                        <div class="mb-3">
                          <label for="date" class="form-label">Date</label>
                          <input type="date" class="form-control form-control-mobile" id="date" name="date" value="<?php echo htmlspecialchars($d['date']); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="colorcoding_admin.php" class="btn btn-secondary">Batal</a>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <div class="mb-2 mb-md-0">
                  ©
                  <script>
                    document.write(new Date().getFullYear());
                  </script>
                  , Develop by : 
                  <a href="https://themeselection.com" target="_blank" class="footer-link fw-bolder">QIP Digital System</a>
                </div>
              </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->
     
    <!-- Core JS -->
    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../assets/vendor/js/menu.js"></script>
    <!-- Main JS -->
    <script src="../../assets/js/main.js"></script>
      <script src="../../assets/js/mobile-optimizations.js"></script>
</body>
</html>