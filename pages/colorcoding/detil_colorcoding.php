<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_data");

// Memastikan ID ada di URL dan tidak kosong
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("location:colorcoding_admin.php");
    exit;
}

$id = $_GET['id'];
// Gunakan prepared statements untuk keamanan
$stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_colorcoding WHERE model_number = ?");
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan, kembali ke halaman utama dengan pesan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan.'); window.location.href='colorcoding_admin.php';</script>";
    exit;
}
?>
<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Detail Color Coding - <?php echo htmlspecialchars($data['model_name']); ?></title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../../assets/img/parkland.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link href="../../assets/fontawesome/css/fontawesome.css" rel="stylesheet" />
    <link href="../../assets/fontawesome/css/brands.css" rel="stylesheet" />
    <link href="../../assets/fontawesome/css/solid.css" rel="stylesheet" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- Helpers -->
    <script src="../../assets/vendor/js/helpers.js"></script>
    <script src="../../assets/js/config.js"></script>

    <style>
        .detail-label {
            font-weight: 600;
            color: #566a7f;
        }
        .detail-value {
            color: #697a8d;
        }
        .part-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border: 1px solid #d9dee3;
        }
        .part-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.5rem 1rem rgba(67, 89, 113, 0.15) !important;
        }
        .part-card .card-img-top {
            height: 200px;
            object-fit: cover;
        }
    </style>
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
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Detail Color Coding: <span class="text-primary"><?php echo htmlspecialchars($data['model_name']); ?></span></h5>
                                <div>
                                    <?php
                                    if (has_permission("input_quality_only")) {
                                        echo '<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDetailModal">
                                        <i class="fa-solid fa-plus me-1"></i> Tambah Detail
                                    </button>';
                                    }
                                    ?>
                                    <a href="cetak_colorcoding.php?id=<?php echo htmlspecialchars($id); ?>" target="_blank" class="btn btn-info">
                                        <i class="fa-solid fa-print me-1"></i> Cetak
                                    </a>
                                    <a href="colorcoding_admin.php" class="btn btn-secondary">
                                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <dl class="row">
                                    <dt class="col-sm-3 detail-label">Model Number</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['model_number']); ?></dd>

                                    <dt class="col-sm-3 detail-label">Model Name</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['model_name']); ?></dd>

                                    <dt class="col-sm-3 detail-label">Article Number</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['article_number']); ?></dd>

                                    <dt class="col-sm-3 detail-label">Color Combination</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['color_combination']); ?></dd>

                                    <dt class="col-sm-3 detail-label">Gender</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['gender']); ?></dd>

                                    <dt class="col-sm-3 detail-label">Last Number</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['last_number']); ?></dd>

                                    <dt class="col-sm-3 detail-label">Material Way ID</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo htmlspecialchars($data['material_way_id'] ? $data['material_way_id'] : '-'); ?></dd>

                                    <dt class="col-sm-3 detail-label">Date</dt>
                                    <dd class="col-sm-9 detail-value">: <?php echo date('d F Y', strtotime($data['date'])); ?></dd>
                                </dl>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <h5 class="card-header">Detail Color Coding</h5>
                            <div class="card-body">
                                <div class="row g-4">
                                    <?php
                                    // Gunakan prepared statements untuk keamanan
                                    $stmt_detil = mysqli_prepare($koneksi, "SELECT material_name, pantone_color, shoepart, supplier, img FROM tb_detil_colorcoding WHERE model_number = ?");
                                    mysqli_stmt_bind_param($stmt_detil, "s", $id);
                                    mysqli_stmt_execute($stmt_detil);
                                    $detil_query = mysqli_stmt_get_result($stmt_detil);

                                    if (mysqli_num_rows($detil_query) > 0) {
                                        while ($detil_data = mysqli_fetch_assoc($detil_query)) {
                                    ?>
                                            <div class="col-md-6 col-lg-4">
                                                <div class="card h-100 part-card">
                                                    <?php if (!empty($detil_data['img'])) : ?>
                                                        <img class="card-img-top" src="../../uploads/<?php echo htmlspecialchars($detil_data['img']); ?>" loading="lazy" alt="Shelf Image" style="cursor: pointer;" onclick="showImageModal('../../uploads/<?php echo htmlspecialchars($detil_data['img']); ?>')">
                                                    <?php else : ?>
                                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                                            <i class="fa-solid fa-image fa-2x text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="card-body">
                                                        <h5 class="card-title"><?php echo htmlspecialchars($detil_data['material_name']); ?></h5>
                                                        <h6 class="card-subtitle text-muted mb-2"><?php echo htmlspecialchars($detil_data['shoepart']); ?></h6>
                                                        <p class="card-text mb-1">
                                                            <strong>Color:</strong> <?php echo htmlspecialchars($detil_data['pantone_color']); ?>
                                                        </p>
                                                        <p class="card-text">
                                                            <strong>Supplier:</strong> <?php echo htmlspecialchars($detil_data['supplier']); ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                        <div class="col-12">
                                            <p class="text-center text-muted py-5">Belum ada data detail. Silakan klik tombol "Tambah Detail" untuk memulai.</p>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                © <script>document.write(new Date().getFullYear());</script>, Develop by :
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

    <!-- Modal -->
    <div class="modal fade" id="addDetailModal" tabindex="-1" aria-labelledby="addDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addDetailModalLabel">Tambah Detail Color Coding</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses_tambah_detil_colorcoding.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="model_number" value="<?php echo htmlspecialchars($data['model_number']); ?>">
                        <div class="mb-3">
                            <label for="material_name" class="form-label">Material Name</label>
                            <input type="text" class="form-control form-control-mobile" id="material_name" name="material_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="pantone_color" class="form-label">Pantone Color</label>
                            <input type="text" class="form-control form-control-mobile" id="pantone_color" name="pantone_color" required>
                        </div>
                        <div class="mb-3">
                            <label for="shoepart" class="form-label">Shoepart</label>
                            <input type="text" class="form-control form-control-mobile" id="shoepart" name="shoepart" required>
                        </div>
                        <div class="mb-3">
                            <label for="supplier" class="form-label">Supplier</label>
                            <input type="text" class="form-control form-control-mobile" id="supplier" name="supplier" required>
                        </div>
                        <div class="mb-3">
                            <label for="img" class="form-label">Shelf Image</label>
                            <input type="file" class="form-control form-control-mobile" id="img" name="img" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Shelf Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Shelf Image" style="max-width: 100%; height: auto;" loading="lazy">
                </div>
            </div>
        </div>
    </div>

    <script src="../../assets/js/mobile-optimizations.js"></script>
</body>

<script>
function showImageModal(src) {
    document.getElementById('modalImage').src = src;
    var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}
</script>

</html>