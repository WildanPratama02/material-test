<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_data");
?>

<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
  data-assets-path="../../assets/" data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Incoming Material - Admin</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="../../assets/img/parkland.png" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <!-- Icons. Fontawesome -->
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

  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
  <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" />
  <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" />
  <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css" />

  <!-- Page CSS -->
  <style>
    .dataTables_wrapper .dataTables_filter {
      margin-bottom: 1rem;
    }

    .dt-buttons {
      display: none;
    }

    .dt-buttons .btn {
      margin-right: 0.5rem;
    }

    .table thead th {
      white-space: nowrap;
      background-color: #f5f5f9;
    }

    .dataTables_wrapper .dataTables_length select {
      min-width: 80px;
    }

    .filter-section {
      background: #f8f9fa;
      padding: 1rem;
      border-radius: 0.5rem;
      margin-bottom: 1rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .dataTables_info {
      padding-top: 0.5rem !important;
    }

    .dt-button-collection {
      padding: 0.5rem;
    }

    .dt-button-collection .dt-button {
      margin: 0.2rem 0;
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
          <li class="menu-item active">
            <a href="../pages/material/incomingmat_admin.php" class="menu-link">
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
              <div class="col-lg-12 mb-2 order-0">
                <div class="card">
                  <div class="d-flex align-items-first row">
                    <div class="col-sm-5">
                      <!-- <div class="card-body">
                          <h5 class="card-title text-primary"> Haii <?php echo $_SESSION['username']; ?>, Apa kabar ??</h5>
                          <h5 class="card-title text-primary"> Welcome To Incoming Material Information</h5>
                        </div> -->
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                      <!-- <div class="card-body pb-0 px-0 px-md-4"> -->
                      <!-- <img
                            src="../assets/img/illustrations/man-with-laptop-light.png"
                            height="130"
                            alt="View Badge User"
                            data-app-dark-img="illustrations/man-with-laptop-dark.png"
                            data-app-light-img="illustrations/man-with-laptop-light.png"
                          / loading="lazy"> -->
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <?php
            // ===== Default Parameter ===== //
            $today = date("Ymd"); // format YYYYMMDD sesuai API kamu
            
            $start_date = isset($_GET['start_date']) ? str_replace("-", "", $_GET['start_date']) : $today;
            $end_date = isset($_GET['end_date']) ? str_replace("-", "", $_GET['end_date']) : $today;
            $mat_cd = isset($_GET['mat_cd']) ? $_GET['mat_cd'] : "";

            // ===== URL API ===== //
            // API dasar tanpa filter material
            $apiUrl = "http://192.168.44.149/apidata/Qip/incomingStatus/{$start_date}/{$end_date}/";

            // Kalau ada filter material
            if (!empty($mat_cd)) {
              $apiUrl .= "?mat_cd={$mat_cd}";
            }

            // ===== Ambil Data dari API ===== //
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode($response, true);
            $data = $result['data'] ?? [];
            ?>

            <!-- Total Revenue -->
            <div class="col-12 col-lg-12 order-12 order-md-12 order-lg-2">
              <div class="card">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="card-body">
                      <?php
                      $user = $_SESSION['user'];
                      echo "<h5 class='card-title text-primary'>Selamat datang, <strong>" . htmlspecialchars($user['username']) . "</strong> Apa Kabar !!</h5>";
                      ?>
                      <h5 class="card-title text-primary mb-5"> Welcome To Incoming Material Information</h5>
                      <div class="card mt-2">
                        <div class="table-responsive text-nowrap">
                          <div class="filter-section">
                            <form id="filterForm" method="GET" class="row g-3 align-items-end">
                              <div class="col-md-4">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control form-control-sm" name="start_date"
                                  value="<?= isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d') ?>">
                              </div>
                              <div class="col-md-4">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control form-control-sm" name="end_date"
                                  value="<?= isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d') ?>">
                              </div>
                              <div class="col-md-4 d-flex align-items-end">
                                <div>
                                  <button type="submit" class="btn btn-primary btn-sm me-2">
                                    <i class="fa-solid fa-filter"></i> Apply Filters
                                  </button>
                                  <button type="button" id="resetFilters" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-rotate"></i> Reset
                                  </button>
                                </div>
                              </div>
                            </form>
                          </div>
                          <div class="mb-3">
                            <div class="btn-group">
                              <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-file-export"></i> Export
                              </button>
                              <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" id="exportExcel"><i
                                      class="fa-solid fa-file-excel text-success"></i> Export to Excel</a></li>
                                <li><a class="dropdown-item" href="#" id="exportPDF"><i
                                      class="fa-solid fa-file-pdf text-danger"></i> Export to PDF</a></li>
                                <li><a class="dropdown-item" href="#" id="exportCSV"><i
                                      class="fa-solid fa-file-csv text-info"></i> Export to CSV</a></li>
                                <li>
                                  <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#" id="printTable"><i
                                      class="fa-solid fa-print text-secondary"></i> Print</a></li>
                              </ul>
                            </div>
                            <div class="dropdown d-inline-block">
                              <button type="button" class="btn btn-info btn-sm dropdown-toggle"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-columns"></i> Toggle Columns
                              </button>
                              <ul class="dropdown-menu dropdown-menu-end" id="columnToggle">
                                <!-- Column toggle options will be added here dynamically -->
                              </ul>
                            </div>
                          </div>
                          <div class="table-responsive"><table id="materialTable" class="table table-hover table-striped w-100">
                            <thead>
                              <tr>
                                <th>No</th>
                                <th>IC Date</th>
                                <th>CST Code</th>
                                <th>CST Name</th>
                                <th>Type</th>
                                <th>Material Code</th>
                                <th>Material Name</th>
                                <th>Color Code</th>
                                <th>Color Name</th>
                                <th>Spec</th>
                                <th>Unit</th>
                                <th>Receive QTY</th>
                                <th>Good QTY</th>
                                <th>Bad QTY</th>
                                <th>Inspect QTY</th>
                                <th>Visual Check</th>
                                <th>Visual Check Bad</th>
                                <th>Lab Test</th>
                                <th>Lab Test Bad</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php if (!empty($data)): ?>
                                <?php $no = 1;
                                foreach ($data as $row): 
                                  // Ensure all data fields are properly initialized
                                  $rowData = array(
                                    'no' => $no++,                                    
                                    'ic_date' => !empty($row['IC_DATE']) && ($date = DateTime::createFromFormat('Ymd', $row['IC_DATE'])) 
                                                ? $date->format('d/m/Y') 
                                                : '-',
                                    'cst_cd' => htmlspecialchars($row['CST_CD'] ?? '-'),
                                    'cst_nm' => htmlspecialchars($row['CST_NM'] ?? '-'),
                                    'ic_type_nm' => htmlspecialchars($row['IC_TYPE_NM'] ?? '-'),
                                    'mat_cd' => htmlspecialchars($row['MAT_CD'] ?? '-'),
                                    'mat_nm' => htmlspecialchars($row['MAT_NM'] ?? '-'),
                                    'col_cd' => htmlspecialchars($row['COL_CD'] ?? '-'),
                                    'col_nm' => htmlspecialchars($row['COL_NM'] ?? '-'),
                                    'spec' => htmlspecialchars($row['SPEC'] ?? '-'),
                                    'cst_unit' => htmlspecialchars($row['CST_UNIT'] ?? '-'),
                                    'cst_rec_qty' => htmlspecialchars($row['CST_REC_QTY'] ?? '0'),
                                    'cst_good_qty' => htmlspecialchars($row['CST_GOOD_QTY'] ?? '0'),
                                    'cst_bad_qty' => htmlspecialchars($row['CST_BAD_QTY'] ?? '0'),
                                    'ic_qty' => htmlspecialchars($row['IC_QTY'] ?? '0'),
                                    'ic_result_visual' => htmlspecialchars($row['IC_RESULT_VISUAL_CHECK'] ?? '-'),
                                    'ic_bad_visual' => htmlspecialchars($row['IC_BAD_CODE_VISUAL_CHECK'] ?? '-'),
                                    'ic_result_lab' => htmlspecialchars($row['IC_RESULT_LAB_TEST'] ?? '-'),
                                    'bad_code_lab' => htmlspecialchars($row['BAD_CODE_LAB_TEST'] ?? '-')
                                  );
                                ?>
                                  <tr>
                                    <td data-order="<?= $rowData['no'] ?>"><?= $rowData['no'] ?></td>
                                    <td data-order="<?= $row['IC_DATE'] ?? '' ?>"><?= $rowData['ic_date'] ?></td>
                                    <td><?= $rowData['cst_cd'] ?></td>
                                    <td><?= $rowData['cst_nm'] ?></td>
                                    <td><?= $rowData['ic_type_nm'] ?></td>
                                    <td><?= $rowData['mat_cd'] ?></td>
                                    <td><?= $rowData['mat_nm'] ?></td>
                                    <td><?= $rowData['col_cd'] ?></td>
                                    <td><?= $rowData['col_nm'] ?></td>
                                    <td><?= $rowData['spec'] ?></td>
                                    <td><?= $rowData['cst_unit'] ?></td>
                                    <td data-order="<?= (float)$rowData['cst_rec_qty'] ?>"><?= $rowData['cst_rec_qty'] ?></td>
                                    <td data-order="<?= (float)$rowData['cst_good_qty'] ?>"><?= $rowData['cst_good_qty'] ?></td>
                                    <td data-order="<?= (float)$rowData['cst_bad_qty'] ?>"><?= $rowData['cst_bad_qty'] ?></td>
                                    <td data-order="<?= (float)$rowData['ic_qty'] ?>"><?= $rowData['ic_qty'] ?></td>
                                    <td><?= $rowData['ic_result_visual'] ?></td>
                                    <td><?= $rowData['ic_bad_visual'] ?></td>
                                    <td><?= $rowData['ic_result_lab'] ?></td>
                                    <td><?= $rowData['bad_code_lab'] ?></td>
                                  </tr>
                                <?php endforeach; ?>
                              <?php endif; ?>
                            </tbody>
                          </table></div>
                        </div>
                      </div>
                    </div>
                  </div>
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
  <!-- build:js assets/vendor/js/core.js -->
  <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../../assets/vendor/libs/popper/popper.js"></script>
  <script src="../../assets/vendor/js/bootstrap.js"></script>
  <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

  <script src="../../assets/vendor/js/menu.js"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="../../assets/vendor/libs/apex-charts/apexcharts.js"></script>

  <!-- DataTables JS -->
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>
  <script type="text/javascript"
    src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
  <script type="text/javascript"
    src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

  <!-- Main JS -->
  <script src="../../assets/js/main.js"></script>

  <!-- Page JS -->
  <script src="../../assets/js/dashboards-analytics.js"></script>

  <script>
    $(document).ready(function () {
      // Initialize DataTable
      var table = $('#materialTable').DataTable({
  processing: true,
  dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>rtip',
  lengthMenu: [[10, 25, 50, 100, -1], ['10 rows', '25 rows', '50 rows', '100 rows', 'Show All']],
  // columns option removed to fix column count error
  buttons: [
          {
            extend: 'excel',
            text: 'Excel',
            filename: 'Incoming_Material_Report_' + new Date().toISOString().slice(0, 10),
            title: 'Incoming Material Report',
            messageTop: function () {
              return 'Report Date: ' + new Date().toLocaleDateString() + '\n' +
                'Date Range: ' + $('#filterForm input[name="start_date"]').val() + ' to ' +
                $('#filterForm input[name="end_date"]').val();
            },
            exportOptions: {
              columns: ':not(.no-export)',
              format: {
                header: function (data, columnIdx) {
                  return data.replace(/<[^>]*>/g, '').replace(/\n/g, ' ').trim();
                },
                body: function (data, row, column, node) {
                  // Preserve numerical data
                  if (typeof data === 'number') {
                    return data;
                  }
                  // Format date for the Date column
                  if (column === 1 && data.length === 8) {
                    var year = data.substr(0, 4);
                    var month = data.substr(4, 2);
                    var day = data.substr(6, 2);
                    return day + '/' + month + '/' + year;
                  }
                  return data.replace(/<[^>]*>/g, '').replace(/\n/g, ' ').trim();
                }
              }
            },
            customize: function (xlsx) {
              var sheet = xlsx.xl.worksheets['sheet1.xml'];
              $('row c[r^="C"]', sheet).attr('s', '2'); // Format dates
              $('row c[r^="L"]', sheet).attr('s', '3'); // Format numbers
            }
          },
          {
            extend: 'pdf',
            text: 'PDF',
            filename: 'Incoming_Material_Report_' + new Date().toISOString().slice(0, 10),
            title: 'Incoming Material Report',
            messageTop: function () {
              return 'Report Date: ' + new Date().toLocaleDateString() + '\n' +
                'Date Range: ' + $('#filterForm input[name="start_date"]').val() + ' to ' +
                $('#filterForm input[name="end_date"]').val();
            },
            exportOptions: {
              columns: ':not(.no-export)',
              format: {
                body: function (data, row, column, node) {
                  return data.replace(/<[^>]*>/g, '').replace(/\n/g, ' ').trim();
                }
              }
            },
            customize: function (doc) {
              // Improve PDF styling
              doc.defaultStyle.fontSize = 8;
              doc.styles.tableHeader.fontSize = 9;
              doc.styles.tableHeader.fillColor = '#f8f9fa';
              doc.content[1].layout = 'lightHorizontalLines';

              // Add table styling
              var objLayout = {};
              objLayout['hLineWidth'] = function (i) { return .5; };
              objLayout['vLineWidth'] = function (i) { return .5; };
              objLayout['hLineColor'] = function (i) { return '#aaa'; };
              objLayout['vLineColor'] = function (i) { return '#aaa'; };
              objLayout['paddingLeft'] = function (i) { return 4; };
              objLayout['paddingRight'] = function (i) { return 4; };
              doc.content[1].layout = objLayout;
            },
            orientation: 'landscape',
            pageSize: 'A4'
          },
          {
            extend: 'csv',
            text: 'CSV',
            filename: 'Incoming_Material_Report_' + new Date().toISOString().slice(0, 10),
            exportOptions: {
              columns: ':not(.no-export)',
              format: {
                body: function (data, row, column, node) {
                  return data.replace(/<[^>]*>/g, '').replace(/\n/g, ' ').trim();
                }
              }
            },
            customize: function (csv) {
              // Add header with date range
              return 'Incoming Material Report\n' +
                'Report Date: ' + new Date().toLocaleDateString() + '\n' +
                'Date Range: ' + $('#filterForm input[name="start_date"]').val() + ' to ' +
                $('#filterForm input[name="end_date"]').val() + '\n\n' + csv;
            }
          },
          {
            extend: 'print',
            text: 'Print',
            title: 'Incoming Material Report',
            messageTop: function () {
              return '<div class="mb-3">' +
                '<strong>Report Date:</strong> ' + new Date().toLocaleDateString() + '<br>' +
                '<strong>Date Range:</strong> ' + $('#filterForm input[name="start_date"]').val() +
                ' to ' + $('#filterForm input[name="end_date"]').val() + '</div>';
            },
            exportOptions: {
              columns: ':not(.no-export)',
              format: {
                body: function (data, row, column, node) {
                  return data.replace(/<select.*?select>/g, '').trim();
                }
              },
            },
            customize: function (win) {
              $(win.document.body)
                .css('font-size', '10pt')
                .prepend(
                  '<div class="text-right mb-3">' +
                  '<img src="../../assets/img/parkland.png" style="height: 50px; margin-bottom: 10px" loading="lazy"><br>' +
                  '</div>'
                );

              $(win.document.body).find('table')
                .addClass('table table-bordered table-striped')
                .css('font-size', 'inherit');

              $(win.document.body).find('th')
                .css('background-color', '#f8f9fa');
            }
          }
        ],
        responsive: true,
        pageLength: 10,
        ordering: true,
        fixedHeader: true,
        language: {
          search: '<i class="fa-solid fa-search"></i>',
          searchPlaceholder: 'Search records...',
          lengthMenu: '_MENU_',
          info: 'Showing _START_ to _END_ of _TOTAL_ entries',
          emptyTable: "Tidak ada data ditemukan.",
          paginate: {
            first: '<i class="fa-solid fa-angles-left"></i>',
            last: '<i class="fa-solid fa-angles-right"></i>',
            next: '<i class="fa-solid fa-angle-right"></i>',
            previous: '<i class="fa-solid fa-angle-left"></i>'
          }
        },
        initComplete: function () {
          // Add the buttons to a specific location
          var buttonGroup = $('<div class="btn-group mb-3"></div>');
          $('.dt-buttons').appendTo(buttonGroup);
          buttonGroup.insertBefore('.dataTables_filter');

          // Style the length menu
          $('.dataTables_length select').addClass('form-select form-select-sm');

          // Style the search input
          $('.dataTables_filter input').addClass('form-control form-control-sm');
        }
      });

      // Reset filters button handler
      $('#resetFilters').on('click', function () {
        $('#filterForm')[0].reset();
        table.search('').columns().search('').draw();
      });

      // Export button handlers
      $('#exportExcel').on('click', function (e) {
        e.preventDefault();
        table.button('.buttons-excel').trigger();
      });

      $('#exportPDF').on('click', function (e) {
        e.preventDefault();
        table.button('.buttons-pdf').trigger();
      });

      $('#exportCSV').on('click', function (e) {
        e.preventDefault();
        table.button('.buttons-csv').trigger();
      });

      $('#printTable').on('click', function (e) {
        e.preventDefault();
        table.button('.buttons-print').trigger();
      });

      // Add column visibility toggle options
      table.columns().every(function (index) {
        var column = this;
        var title = $(column.header()).text();

        var menuItem = $('<li><a class="dropdown-item" href="#">' +
          '<div class="form-check">' +
          '<input class="form-check-input column-toggle" type="checkbox" checked data-column="' + index + '">' +
          '<label class="form-check-label">' + title + '</label>' +
          '</div></a></li>');

        $('#columnToggle').append(menuItem);
      });

      // Handle column toggle clicks
      $(document).on('change', '.column-toggle', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var column = table.column($(this).attr('data-column'));
        column.visible(!column.visible());
      });

      // Add select all/none options
      var selectAllItem = $('<li><hr class="dropdown-divider"></li>' +
        '<li><a class="dropdown-item" href="#" id="selectAllColumns">Show All Columns</a></li>' +
        '<li><a class="dropdown-item" href="#" id="hideAllColumns">Hide All Columns</a></li>');
      $('#columnToggle').append(selectAllItem);

      // Handle select all/none
      $('#selectAllColumns').on('click', function (e) {
        e.preventDefault();
        table.columns().visible(true);
        $('.column-toggle').prop('checked', true);
      });

      $('#hideAllColumns').on('click', function (e) {
        e.preventDefault();
        // Keep at least one column visible
        table.columns().visible(false);
        table.column(0).visible(true);
        $('.column-toggle').prop('checked', false);
        $('.column-toggle[data-column="0"]').prop('checked', true);
      });

      // Prevent dropdown from closing when clicking checkboxes
      $('#columnToggle .form-check').on('click', function (e) {
        e.stopPropagation();
      });

      // Style improvements
      $('.dataTables_wrapper .dataTables_filter input').addClass('form-control form-control-sm ms-2');
      $('.dataTables_wrapper .dataTables_length select').addClass('form-control form-control-sm mx-2');
    });
  </script>

  <!-- Place this tag in your head or just before your close body tag. -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="../../assets/js/mobile-optimizations.js"></script>
</body>

</html>