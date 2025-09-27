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

    <title>File - Admin</title>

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
            <li class="menu-item active">
              <a href="../../pages/file/file_admin.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-file"></i>
                </span>
                <div data-i18n="Analytics">File</div>
              </a>
            </li>
            <li class="menu-item">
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
                <!-- Total Revenue -->
                <div class="col-12 col-lg-13 order-12 order-md-12 order-lg-2">
                  <div class="card">
                    <div class="row">
                      <div class="col-lg-12">
                        <div class="card-body">
                           <?php
                           $user = $_SESSION['user'];
                           echo "<h5 class='card-title text-primary'>Selamat datang, <strong>" . htmlspecialchars($user['username']) . "</strong> Apa Kabar !!</h5>";
                           ?>
                          <h5 class="card-title text-primary mb-5"> Welcome To File Incoming Material Information</h5>                         
                          <div class="d-flex justify-content-between align-items-center mb-3">
                            <?php
                            if (has_permission("input_data")) {
                              echo '<a href="../../pages/file/file_upload.php" class="btn btn-primary">
                              <span style="margin: 0.25em; border-radius: 0.25em;">
                                <i class="fa-solid fa-fw fa-plus"></i>
                              </span>
                            Upload File
                            </a>';
                            }
                            ?>
                            
                            <input type="text" id="searchInput" class="form-control w-auto" placeholder="Search files...">
                          </div>

                          <div class="card mt-2">                           
                            <div class="table-responsive text-nowrap">
                              <div class="table-responsive"><table class="table table-hover" id="fileTable">
                                <thead>
                                  <tr>
                                    <th>No</th>
                                    <th>File Name</th>
                                    <th>Action</th>
                                  </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                  <?php
                                  include '../../config/koneksi.php';
                                  $no = 1;
                                  $data = mysqli_query($koneksi, "SELECT * from tb_file");
                                  while ($d = mysqli_fetch_array($data)) {
                                    ?>
                                        <tr>
                                          <td><?php echo $no++; ?></td>
                                          <td><?php echo $d['nama_file']; ?></td>
                                          <td>
                                            <button type="button" class="btn btn-info btn-sm preview-btn" data-bs-toggle="modal" data-bs-target="#previewModal" data-id="<?php echo $d['id_file']; ?>" data-path="<?php echo htmlspecialchars($d['file_path']); ?>" data-filename="<?php echo htmlspecialchars($d['nama_file']); ?>">Preview</button>
                                            <?php
                                            if (has_permission("delete_data")) {
                                              echo '<a href="../../pages/file/delete_file.php?id=' . $d['id_file'] . '" class="btn btn-danger btn-sm delete-btn">Delete</a>';
                                            }
                                            ?>
                                          </td>
                                        </tr>
                                      <?php
                                  }
                                  ?>
                                </tbody>
                              </table></div>
                            </div>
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

    <!-- Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="previewModalLabel">Pratinjau File</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="previewModalBody">
            <!-- Konten pratinjau akan dimuat di sini oleh JavaScript -->
          </div>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>

    <!-- script for Preview Modal -->
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        var previewModal = document.getElementById('previewModal');
        previewModal.addEventListener('show.bs.modal', function (event) {
          var button = event.relatedTarget; // Tombol yang memicu modal
          var fileId = button.getAttribute('data-id');
          var filePath = button.getAttribute('data-path');
          var fileName = button.getAttribute('data-filename');
          var previewUrl = `../../pages/file/preview_file.php?id_file=${fileId}`;
          var ext = filePath.split('.').pop().toLowerCase();

          var modalTitle = previewModal.querySelector('.modal-title');
          var modalBody = previewModal.querySelector('.modal-body');

          modalTitle.textContent = 'Pratinjau: ' + fileName;

          if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'pdf'].includes(ext)) {
            modalBody.innerHTML = `<iframe src="${previewUrl}" style="width:100%; height:75vh; border:0;"></iframe>`;
          } else {
            modalBody.innerHTML = `<div class="text-center p-5"><p>Pratinjau tidak tersedia untuk format <strong>.${ext}</strong>.</p><a href="${previewUrl}" class="btn btn-primary" download>Unduh File</a></div>`;
          }
        });

        // Kosongkan konten saat modal ditutup untuk menghentikan pemutaran video/audio
        previewModal.addEventListener('hidden.bs.modal', function () {
          previewModal.querySelector('.modal-body').innerHTML = '';
        });

        // Konfirmasi sebelum menghapus
        var deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(function (button) {
          button.addEventListener('click', function (event) {
            if (!confirm('Apakah Anda yakin ingin menghapus file ini?')) {
              event.preventDefault();
            }
          });
        });
      });
    </script>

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