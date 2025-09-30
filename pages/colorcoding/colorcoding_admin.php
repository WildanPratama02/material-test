<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_data");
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

    <title>Color Coding - Admin</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/parkland.png" />
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>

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

    <link rel="stylesheet" href="../../assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->
    <style>
      .color-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border-left: 3px solid #696cff; /* Warna primer dari tema Sneat */
      }

      .color-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
      }

      .card-header .btn-icon {
        width: 2rem;
        height: 2rem;
        font-size: 0.9rem;
      }

      .card-footer {
        background-color: rgba(0,0,0,0.03); /* Warna latar abu-abu sangat terang */
        border-top: 1px solid rgba(0,0,0,0.125);
      }
    </style>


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
            <a href="../../pages/dashboard/home_admin.php" class="app-brand-link">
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
                <div data-i18n="Analytics">Color Grouping</div>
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
          <!-- Navbar -->
          <div class="layout-menu-toggle container-xl navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>
          
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row">
                <div class="col-lg-13 mb-2 order-0">
                  <div class="card">
                    <div class="d-flex align-items-first row">
                      <div class="col-sm-5">
                      </div>
                      <div class="col-sm-5 text-center text-sm-left">
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Total Revenue -->
                <div class="col-12 col-lg-13 order-12 order-md-12 order-lg-2">
                  <div class="card">
                    <div class="row">
                      <div class="col-lg-12">
                        <div class="card-body">
                          <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="card-title text-primary mb-0">Data Color Grouping</h5>
                            <?php
                              if (has_permission("input_quality_only")) {

                                echo ' <a href="../../pages/colorcoding/input_colorcoding.php" class="btn btn-primary">
                                <i class="fa-solid fa-plus me-1"></i> Tambah Data
                            </a>';
                              }
                            ?>
                          </div>

                          <?php
                          if (isset($_GET['status'])) {
                              if ($_GET['status'] == 'edit_sukses') {
                                  echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                          <strong>Berhasil!</strong> Data berhasil diperbarui.
                                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                              } elseif ($_GET['status'] == 'hapus_sukses') {
                                  echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                          <strong>Berhasil!</strong> Data berhasil dihapus.
                                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                              } elseif ($_GET['status'] == 'hapus_gagal') {
                                  echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                          <strong>Gagal!</strong> Data gagal dihapus.
                                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>';
                              }
                          }
                          ?>

                          <div class="row">
                              <?php
                              // Pastikan file koneksi.php ada di direktori yang benar
                              include '../../config/koneksi.php'; 
                              $query = mysqli_query($koneksi, "SELECT * FROM tb_colorgrouping ORDER BY material_name DESC");
                              if(mysqli_num_rows($query) > 0) {
                                while ($d = mysqli_fetch_array($query)) {
                              ?>
                              <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 color-card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0" title="<?php echo htmlspecialchars($d['material_name']); ?>"><?php echo htmlspecialchars($d['material_name']); ?></h5>
                                        <div>
                                            <a href="detil_colorcoding.php?id=<?php echo $d['id_colorgrouping']; ?>" class="btn btn-sm btn-icon btn-outline-info" title="Detail">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <?php 
                                            if (has_permission("input_quality_only")) {
                                              echo '<a href="edit_colorcoding.php?id=' . $d['id_colorgrouping'] . '" class="btn btn-sm btn-icon btn-outline-primary" title="Edit">
                                                <i class="fa-solid fa-pencil"></i>
                                            </a>';
                                                                     
                                            echo '<a href="delete_colorcoding.php?id=' . $d['id_colorgrouping'] . '" class="btn btn-sm btn-icon btn-outline-danger" onclick="return confirm(&quot;Apakah Anda yakin ingin menghapus data ini?&quot;);" title="Delete">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </a>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-subtitle text-muted mb-3"><?php echo htmlspecialchars($d['material_name']); ?></h6>
                                        <p class="card-text">
                                            <strong>Color:</strong> <?php echo htmlspecialchars($d['jenis_material']); ?><br>
                                            <strong>Gender:</strong> <?php echo htmlspecialchars($d['color']); ?><br>
                                            <strong>Supplier:</strong> <?php echo htmlspecialchars($d['supplier']); ?><br>
                                            <strong>Model:</strong> <?php echo htmlspecialchars($d['model']); ?><br>
                                            <strong>Artikel:</strong> <?php echo htmlspecialchars($d['artikel']); ?><br>
                                        </p>
                                    </div>
                                    <div class="card-footer">
                                        <small class="text-muted"><strong>Receive Date:</strong> <?php echo date('d M Y', strtotime($d['receive_date'])); ?></small>
                                    </div>
                                </div>
                              </div>
                              <?php
                                }
                              } else {
                                  echo '<div class="col-12"><p class="text-center text-muted">Tidak ada data untuk ditampilkan. Silakan tambah data baru.</p></div>';
                              }
                              ?>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--/ Total Revenue -->

                <!--/ Transactions -->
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
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
      <script src="../../assets/js/mobile-optimizations.js"></script>
</body>
</html>
