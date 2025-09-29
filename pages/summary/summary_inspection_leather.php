<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
require_once "../../config/koneksi.php";
redirect_if_not_logged_in();
require_permission("view_data");

// Fetch data from database
$query = "SELECT id_ins, model, incoming_date, inspection_date, supplier_name, material_name, color, qty_incoming, qty_inspection, percentage_release, scratch, loose, texture, thickness, veins, color_inconsistent, total_qty_reject, percentage_reject FROM tb_summary_inspection_leather ORDER BY incoming_date DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../../assets/">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Summary Inspection Leather 3rd Party Impactiva - Admin</title>
    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/parkland.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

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
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.2.2/css/fixedHeader.bootstrap5.min.css"/>

    <!-- Page CSS -->
    <style>
      .btn-icon {
        padding: 0.25rem 0.4rem;
        font-size: 0.8rem;
        line-height: 1;
        border-radius: 0.2rem;
      }
      .card {
        box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
      }
      .table-responsive {
        margin: 1rem 0;
      }
      .action-buttons {
        white-space: nowrap;
      }
      .action-buttons .btn {
        margin: 0 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        padding: 0;
      }
      .action-buttons .btn:first-child {
        margin-left: 0;
      }
      .action-buttons .btn:last-child {
        margin-right: 0;
      }
      .action-buttons .btn i {
        font-size: 0.75rem;
      }
      .filters input {
        width: 100%;
        padding: 3px;
        box-sizing: border-box;
      }
      .dataTables_wrapper .btn-group .btn {
        padding: 0.375rem 0.75rem;
      }
      .dataTables_wrapper .dataTables_filter {
        margin-bottom: 1rem;
      }
      .dataTables_wrapper .dataTables_filter input {
        margin-left: 0.5em;
        border-radius: 0.25rem;
        border: 1px solid #d9dee3;
      }
      .dataTables_wrapper .dataTables_length select {
        border-radius: 0.25rem;
        border: 1px solid #d9dee3;
      }
      .table thead th {
        background-color: #f5f5f9;
        border-bottom: 2px solid #d9dee3;
      }
      .filters th {
        padding: 8px;
      }
      .filters input {
        width: 100%;
        padding: 5px;
        border: 1px solid #d9dee3;
        border-radius: 4px;
        font-size: 0.9em;
      }
      .dt-buttons .dropdown-menu {
        padding: 0.5rem;
      }
      .dt-buttons .dropdown-item {
        padding: 0.5rem 1rem;
      }
      .dt-buttons .dropdown-item i {
        margin-right: 0.5rem;
      }
    </style>

    <!-- Helpers -->
    <script src="../../assets/vendor/js/helpers.js"></script>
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
                <div data-i18n="Analytics">Summary Inspection Leather 3rd Party</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../auth/logout.php" class="menu-link" onclick="return confirm('Are you sure you want to logout?')">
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
              <?php
              // Display status messages
              if (isset($_GET['status'])) {
                  if ($_GET['status'] == 'deleted') {
                      echo '<div class="alert alert-success alert-dismissible" role="alert">
                              Data has been successfully deleted
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                  } else if ($_GET['status'] == 'error') {
                      echo '<div class="alert alert-danger alert-dismissible" role="alert">
                              An error occurred while processing your request
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>';
                  }
              }
              ?>
              <div class="row">
                <div class="col-12">
                  <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Summary Inspection Leather</h5>
                      <a href="input_summary.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Data
                      </a>
                    </div>
                    <div class="card-body">
                      <div class="table-responsive">
                        <div class="table-responsive"><table id="summaryTable" class="table table-striped table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Model</th>
                              <th>Incoming Date</th>
                              <th>Inspection Date</th>
                              <th>Supplier</th>
                              <th>Material</th>
                              <th>Color</th>
                              <th>Qty Incoming</th>
                              <th>Qty Inspection</th>
                              <th class="d-none">Percentage Release</th>
                              <th class="d-none">Scratch</th>
                              <th class="d-none">Loose</th>
                              <th class="d-none">Texture</th>
                              <th class="d-none">Thickness</th>
                              <th class="d-none">Veins</th>
                              <th class="d-none">Color Inconsistent</th>
                              <th class="d-none">Total Quantity Reject</th>
                              <th class="d-none">Percentage Reject</th>
                              <th>Actions</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php 
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                              echo "<tr>";
                              echo "<td>" . $no++ . "</td>";
                              echo "<td>" . htmlspecialchars($row['model']) . "</td>";
                              echo "<td>" . date('d-m-Y', strtotime($row['incoming_date'])) . "</td>";
                              echo "<td>" . date('d-m-Y', strtotime($row['inspection_date'])) . "</td>";
                              echo "<td>" . htmlspecialchars($row['supplier_name']) . "</td>";
                              echo "<td>" . htmlspecialchars($row['material_name']) . "</td>";
                              echo "<td>" . htmlspecialchars($row['color']) . "</td>";
                              echo "<td>" . number_format($row['qty_incoming'], 2) . "</td>";
                              echo "<td>" . number_format($row['qty_inspection'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['percentage_release'], 2) . "%</td>";
                              echo "<td class='d-none'>" . number_format($row['scratch'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['loose'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['texture'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['thickness'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['veins'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['color_inconsistent'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['total_qty_reject'], 2) . "</td>";
                              echo "<td class='d-none'>" . number_format($row['percentage_reject'], 2) . "%</td>";
                              echo "<td class='text-center action-buttons'>
                                      <div class='btn-group' role='group'>
                                        <button type='button' class='btn btn-info btn-icon detail-btn' data-bs-toggle='modal' data-bs-target='#detailModal' data-id='" . htmlspecialchars($row['id_ins']) . "' title='Detail'>
                                          <i class='fas fa-eye'></i>
                                        </button>
                                        " . (has_permission("delete_data") ? "
                                        <a href='edit_summary.php?id=" . urlencode($row['id_ins']) . "' class='btn btn-warning btn-icon' title='Edit'>
                                          <i class='fas fa-edit'></i>
                                        </a>
                                        <a href='delete_summary.php?id=" . urlencode($row['id_ins']) . "' class='btn btn-danger btn-icon' title='Delete' onclick=\"return confirm('Are you sure you want to delete this data?')\">
                                          <i class='fas fa-trash'></i>
                                        </a>
                                        " : "") . "
                                      </div>
                                    </td>";
                              echo "</tr>";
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
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <div class="mb-2 mb-md-0">
                  © <script>document.write(new Date().getFullYear());</script>
                  , made with by <a href="#" class="footer-link fw-bolder">QIP Digital System</a>
                </div>
              </div>
            </footer>
            <!-- / Footer -->
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="detailModalLabel">Detail Summary</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div id="detail-content">
              <!-- Content will be loaded here via AJAX -->
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Core JS -->
    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../assets/vendor/js/menu.js"></script>

    <!-- DataTables JS -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/fixedheader/3.2.2/js/dataTables.fixedHeader.min.js"></script>

    <!-- Initialize DataTable -->
    <script>
      $(document).ready(function() {
        var table = $('#summaryTable').DataTable({
          pageLength: 10,
          responsive: true,
          order: [[2, 'desc']], // Sort by incoming date by default
          dom: '<"row mb-3"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>' +
               '<"row"<"col-sm-12"tr>>' +
               '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
          buttons: [
            {
              extend: 'collection',
              text: '<i class="fas fa-download"></i> Export',
              className: 'btn btn-primary dropdown-toggle me-2',
              buttons: [
                {
                  extend: 'excel',
                  text: '<i class="fas fa-file-excel"></i> Excel',
                  className: 'dropdown-item',
                  exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17]
                  }
                },
                {
                  extend: 'pdf',
                  text: '<i class="fas fa-file-pdf"></i> PDF',
                  className: 'dropdown-item',
                  exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17]
                  }
                },
                {
                  extend: 'print',
                  text: '<i class="fas fa-print"></i> Print',
                  className: 'dropdown-item',
                  exportOptions: {
                    columns: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17]
                  }
                }
              ]
            },
          ],
          fixedHeader: true,
          language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries per page",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
              first: "First",
              last: "Last",
              next: "Next",
              previous: "Previous"
            },
            buttons: {
              collection: 'Export <span class="caret"></span>'
            }
          }
        });
      });
    </script>

    <script>
      $(document).ready(function() {
        $('#detailModal').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget); // Button that triggered the modal
          var id = button.data('id'); // Extract info from data-* attributes
          var modal = $(this);
          modal.find('.modal-body #detail-content').html('Loading...');

          $.ajax({
            url: 'detail_summary.php',
            type: 'GET',
            data: { id: id },
            success: function(response) {
              modal.find('.modal-body #detail-content').html(response);
            },
            error: function() {
              modal.find('.modal-body #detail-content').html('Error loading content.');
            }
          });
        });
      });
    </script>

    <!-- Main JS -->
    <script src="../../assets/js/main.js"></script>
      <script src="../../assets/js/mobile-optimizations.js"></script>
</body>
</html>