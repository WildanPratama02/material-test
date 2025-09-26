<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
require_once "../../config/koneksi.php";
redirect_if_not_logged_in();
require_permission("input_quality_only");

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: summary_inspection_leather.php");
    exit();
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Fetch existing data from the main summary table
$query = "SELECT * FROM tb_summary_inspection_leather WHERE id_ins = '$id'";
$result = mysqli_query($koneksi, $query);
$summary = mysqli_fetch_assoc($result);

if (!$summary) {
    echo "Data not found.";
    exit();
}

// Query to get material list from database
$materials = [];
$query_materials = "SELECT id_material, material_name FROM tb_material ORDER BY material_name ASC";
$result_materials = mysqli_query($koneksi, $query_materials);
if ($result_materials) {
    while ($row = mysqli_fetch_assoc($result_materials)) {
        $materials[] = $row;
    }
    mysqli_free_result($result_materials);
} else {
    error_log("Error fetching materials: " . mysqli_error($koneksi));
}

// Query to get color list from database
$colors = [];
$query_colors = "SELECT id_color, color_name FROM tb_color ORDER BY color_name ASC";
$result_colors = mysqli_query($koneksi, $query_colors);
if ($result_colors) {
    while ($row = mysqli_fetch_assoc($result_colors)) {
        $colors[] = $row;
    }
    mysqli_free_result($result_colors);
} else {
    error_log("Error fetching colors: " . mysqli_error($koneksi));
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

    <title>Edit Summary - Admin</title>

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
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    <!-- Page CSS -->
    <style>
      .form-label {
        font-weight: 500;
        color: #566a7f;
        margin-bottom: 0.3rem;
      }
      .card {
        border: 0;
        box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
      }
      .input-group-text {
        background-color: #f5f5f9;
        border-color: #d9dee3;
      }
      .form-control:focus,
      .form-select:focus {
        border-color: #696cff;
        box-shadow: 0 0 0.25rem rgba(105, 108, 255, 0.1);
      }
      .form-select {
        padding-top: 0.35rem;
        padding-bottom: 0.35rem;
        padding-left: 0.7rem;
        background-position: right 0.7rem center;
      }
      .form-control-sm {
        padding: 0.35rem 0.7rem;
      }
      .border-end {
        border-right-color: #f0f0f0 !important;
      }
      .text-muted {
        color: #697a8d !important;
      }
      @media (max-width: 768px) {
        .border-end {
          border-right: none !important;
          border-bottom: 1px solid #f0f0f0;
          margin-bottom: 2rem;
          padding-bottom: 2rem;
        }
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
            <li class="menu-item active">
              <a href="../../pages/summary/summary_inspection_leather.php" class="menu-link">
                <span style="margin: 0.25em; border-radius: 0.25em; padding: .25em 0.5em">
                    <i class="fa-solid fa-fw fa-list-alt"></i>
                </span>
                <div data-i18n="Analytics">Sumary Inspection Leather 3rd Party</div>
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
                        <div class="container mt-2">
                          <div class="card shadow-sm">
                            <div class="card-body">
                              <h2 class="card-title text-primary mb-4">Edit Summary Inspection Leather 3rd Party Impactiva</h2>
                              <form method="post" action="process_edit_summary.php">
                                <input type="hidden" name="id_ins" value="<?= htmlspecialchars($summary['id_ins']) ?>">
                                <div class="row">
                                  <!-- Left Column -->
                                  <div class="col-md-6 border-end">
                                    <h4 class="text-muted mb-4">Basic Information</h4>
                                    <div class="mb-3">
                                      <label for="model_name" class="form-label">Model Name</label>
                                      <input type="text" class="form-control form-control-sm" name="model_name" id="model_name" value="<?= htmlspecialchars($summary['model']) ?>" required>
                                    </div>
                                    <div class="row g-3 mb-3">
                                      <div class="col-md-6">
                                        <label for="incoming_date" class="form-label">Incoming Date</label>
                                        <input type="date" class="form-control form-control-sm" name="incoming_date" id="incoming_date" value="<?= htmlspecialchars($summary['incoming_date']) ?>" onfocus="this.showPicker()" required>
                                      </div>
                                      <div class="col-md-6">
                                        <label for="inspection_date" class="form-label">Inspection Date</label>
                                        <input type="date" class="form-control form-control-sm" name="inspection_date" id="inspection_date" value="<?= htmlspecialchars($summary['inspection_date']) ?>" onfocus="this.showPicker()" required>
                                      </div>
                                    </div>
                                    <div class="mb-3">
                                      <label for="supplier_name" class="form-label">Supplier Name</label>
                                      <select class="form-select form-select-sm" name="supplier_name" id="supplier_name" required>
                                        <option value="">Select Supplier</option>
                                        <option value="CPL" <?= ($summary['supplier_name'] == 'CPL') ? 'selected' : '' ?>>CPL</option>
                                        <option value="SADESA" <?= ($summary['supplier_name'] == 'SADESA') ? 'selected' : '' ?>>SADESA</option>
                                        <option value="XIANGJIANG" <?= ($summary['supplier_name'] == 'XIANGJIANG') ? 'selected' : '' ?>>XIANGJIANG</option>
                                      </select>
                                    </div>
                                    <div class="row g-3 mb-3">
                                      <div class="col-md-6">
                                        <label for="material_name" class="form-label">Material Name</label>
                                        <select class="form-select form-select-sm" name="material_name" id="material_name" required>
                                            <option value="">Select Material</option>
                                            <?php foreach ($materials as $material): ?>
                                                <option value="<?= htmlspecialchars($material['material_name']) ?>" <?= ($summary['material_name'] == $material['material_name']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($material['material_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                      </div>
                                      <div class="col-md-6">
                                        <label for="color_name" class="form-label">Color Name</label>
                                        <select class="form-select form-select-sm" name="color_name" id="color_name" required>
                                            <option value="">Color Material</option>
                                            <?php foreach ($colors as $color): ?>
                                                <option value="<?= htmlspecialchars($color['color_name']) ?>" <?= ($summary['color'] == $color['color_name']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($color['color_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                      </div>
                                    </div>
                                    <div class="row g-3 mb-3">
                                      <div class="col-md-6">
                                        <label for="qty_incoming" class="form-label">Qty Incoming (SF)</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="qty_incoming" id="qty_incoming" value="<?= htmlspecialchars($summary['qty_incoming']) ?>">
                                      </div>
                                      <div class="col-md-6">
                                        <label for="qty_inspection" class="form-label">Qty Inspection (SF)</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="qty_inspection" id="qty_inspection" value="<?= htmlspecialchars($summary['qty_inspection']) ?>">
                                      </div>
                                    </div>
                                    <div class="mb-3">
                                      <label for="percentage_release" class="form-label">Percentage Release</label>
                                      <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" class="form-control form-control-mobile" name="percentage_release" id="percentage_release" value="<?= htmlspecialchars($summary['percentage_release']) ?>">
                                        <span class="input-group-text">%</span>
                                      </div>
                                    </div>
                                  </div>

                                  <!-- Right Column -->
                                  <div class="col-md-6">
                                    <h4 class="text-muted mb-4">Defect Details</h4>
                                    <div class="row g-3">
                                      <div class="col-md-6">
                                        <label for="Scratch" class="form-label">Scratch</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="Scratch" id="Scratch" value="<?= htmlspecialchars($summary['Scratch'] ?? '') ?>">
                                      </div>
                                      <div class="col-md-6">
                                        <label for="loose" class="form-label">Loose</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="loose" id="loose" value="<?= htmlspecialchars($summary['loose'] ?? '') ?>">
                                      </div>
                                      <div class="col-md-6">
                                        <label for="texture" class="form-label">Nap/Texture</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="texture" id="texture" value="<?= htmlspecialchars($summary['texture'] ?? '') ?>">
                                      </div>
                                      <div class="col-md-6">
                                        <label for="thickness" class="form-label">Thickness</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="thickness" id="thickness" value="<?= htmlspecialchars($summary['thickness'] ?? '') ?>">
                                      </div>
                                      <div class="col-md-6">
                                        <label for="veins" class="form-label">Veins</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="veins" id="veins" value="<?= htmlspecialchars($summary['veins'] ?? '') ?>">
                                      </div>
                                      <div class="col-md-6">
                                        <label for="color_inconsistent" class="form-label">Color Inconsistent</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm" name="color_inconsistent" id="color_inconsistent" value="<?= htmlspecialchars($summary['color_inconsistent'] ?? '') ?>">
                                      </div>
                                    </div>

                                    <div class="mt-4 pt-3 border-top">
                                      <h4 class="text-muted mb-4">Summary</h4>
                                      <div class="row g-3">
                                        <div class="col-md-6">
                                          <label for="total_qty_reject" class="form-label">Total Qty Reject (sf)</label>
                                          <input type="number" step="0.01" class="form-control form-control-sm" name="total_qty_reject" id="total_qty_reject" value="<?= htmlspecialchars($summary['total_qty_reject']) ?>">
                                        </div>
                                        <div class="col-md-6">
                                          <label for="percentage_reject" class="form-label">Percentage Reject</label>
                                          <div class="input-group input-group-sm">
                                            <input type="number" step="0.01" class="form-control form-control-mobile" name="percentage_reject" id="percentage_reject" value="<?= htmlspecialchars($summary['percentage_reject']) ?>">
                                            <span class="input-group-text">%</span>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <div class="mt-4 text-end">
                                  <a href="summary_inspection_leather.php" class="btn btn-outline-primary me-2">
                                    <i class="fa-solid fa-arrow-left"></i> Back
                                  </a>
                                  <button type="reset" class="btn btn-outline-secondary me-2">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                  </button>
                                  <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-save"></i> Submit
                                  </button>
                                </div>
                              </form>
                            </div>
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
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- Initialize Select2 -->
    <script>
        $(document).ready(function() {
            $('#material_name').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Select Material',
                allowClear: true
            });
            $('#color_name').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Select Color',
                allowClear: true
            });

            // Auto calculate Percentage Release
            function calculatePercentageRelease() {
                const qtyIncoming = parseFloat($('#qty_incoming').val()) || 0;
                const qtyInspection = parseFloat($('#qty_inspection').val()) || 0;
                
                if (qtyIncoming > 0) {
                    const percentage = (qtyInspection / qtyIncoming) * 100;
                    $('#percentage_release').val(percentage.toFixed(2));
                } else {
                    $('#percentage_release').val('');
                }
            }

            // Calculate Total Qty Reject
            function calculateTotalQtyReject() {
                const scratch = parseFloat($('#Scratch').val()) || 0;
                const loose = parseFloat($('#loose').val()) || 0;
                const texture = parseFloat($('#texture').val()) || 0;
                const thickness = parseFloat($('#thickness').val()) || 0;
                const veins = parseFloat($('#veins').val()) || 0;
                const colorInconsistent = parseFloat($('#color_inconsistent').val()) || 0;

                const total = scratch + loose + texture + thickness + veins + colorInconsistent;
                $('#total_qty_reject').val(total.toFixed(2));

                // Calculate percentage reject if qty_inspection is available
                const qtyInspection = parseFloat($('#qty_inspection').val()) || 0;
                if (qtyInspection > 0) {
                    const percentageReject = (total / qtyInspection) * 100;
                    $('#percentage_reject').val(percentageReject.toFixed(2));
                } else {
                    $('#percentage_reject').val('');
                }
            }

            // Add event listeners for input changes
            $('#qty_incoming, #qty_inspection').on('input', calculatePercentageRelease);
            
            // Add event listeners for all defect inputs
            $('#Scratch, #loose, #texture, #thickness, #veins, #color_inconsistent, #qty_inspection').on('input', calculateTotalQtyReject);
        });
    </script>

    <!-- Main JS -->
    <script src="../../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
      <script src="../../assets/js/mobile-optimizations.js"></script>
</body>
</html>