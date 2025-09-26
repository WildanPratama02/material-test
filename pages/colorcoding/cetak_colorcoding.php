<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_report");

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

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Color Coding - <?php echo htmlspecialchars($data['model_name']); ?></title>
    <link rel="icon" type="image/x-icon" href="../assets/img/parkland.png" />
    <!-- Menggunakan Bootstrap untuk styling dasar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="../../assets/fontawesome/css/fontawesome.css" rel="stylesheet" />
    <link href="../../assets/fontawesome/css/solid.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f5f5f9;
            font-family: 'Public Sans', sans-serif;
        }
        .print-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #fff;
            border: 1px solid #d9dee3;
            border-radius: 0.5rem;
            box-shadow: 0 2px 6px 0 rgba(67, 89, 113, 0.12);
        }
        .print-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #d9dee3;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .print-header img {
            max-height: 50px;
        }
        .card-header h5 {
            margin-bottom: 0;
            color: #566a7f;
            font-weight: 600;
        }
        .dl-horizontal dt {
            width: 40%;
            font-weight: 600;
            color: #566a7f;
        }
        .dl-horizontal dd {
            width: 60%;
        }
        .part-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            border: 1px solid #d9dee3;
        }
        .part-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px 0 rgba(67, 89, 113, 0.2);
        }
        .part-card .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-img-top-placeholder {
            width: 100%;
            height: 200px;
            background-color: #f1f1f1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid #d9dee3;
        }
        .card-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .list-group-item {
            padding: 0.75rem 1.25rem;
            border-color: #d9dee3;
        }
        .list-group-item strong {
            color: #566a7f;
        }
        @media print {
            body {
                background-color: #fff;
            }
            .print-container {
                max-width: 100%;
                margin: 0;
                padding: 0;
                border: none;
                box-shadow: none;
            }
            .no-print {
                display: none !important;
            }
            .part-card {
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #dee2e6;
            }
            .row {
                --bs-gutter-x: 1.5rem;
            }
            .col-md-6 {
                flex: 0 0 auto;
                width: 50%;
            }
        }
    </style>
    <link rel="stylesheet" href="../../assets/css/mobile.css" />
</head>
<body>

<div class="print-container">
    <div class="text-center mb-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fa-solid fa-print me-1"></i> Cetak Halaman
        </button>
        <a href="detil_colorcoding.php?id=<?php echo htmlspecialchars($id); ?>" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="print-header">
        <img src="../../assets/img/logo biru.png" alt="Logo" loading="lazy">
        <h4>Color Coding Specification</h4>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Informasi Model</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <dl class="row dl-horizontal">
                        <dt class="col-sm-5">Model Number</dt>
                        <dd class="col-sm-7">: <?php echo htmlspecialchars($data['model_number']); ?></dd>
                        <dt class="col-sm-5">Model Name</dt>
                        <dd class="col-sm-7">: <?php echo htmlspecialchars($data['model_name']); ?></dd>
                        <dt class="col-sm-5">Article Number</dt>
                        <dd class="col-sm-7">: <?php echo htmlspecialchars($data['article_number']); ?></dd>
                        <dt class="col-sm-5">Color Combination</dt>
                        <dd class="col-sm-7">: <?php echo htmlspecialchars($data['color_combination']); ?></dd>
                    </dl>
                </div>
                <div class="col-md-6">
                    <dl class="row dl-horizontal">
                        <dt class="col-sm-5">Gender</dt>
                        <dd class="col-sm-7">: <?php echo htmlspecialchars($data['gender']); ?></dd>
                        <dt class="col-sm-5">Last Number</dt>
                        <dd class="col-sm-7">: <?php echo htmlspecialchars($data['last_number']); ?></dd>
                        <dt class="col-sm-5">Date</dt>
                        <dd class="col-sm-7">: <?php echo date('d F Y', strtotime($data['date'])); ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mt-5">Detail Parts</h5>
    <div class="row">
        <?php
        // Gunakan prepared statements untuk keamanan
        $stmt_detil = mysqli_prepare($koneksi, "SELECT material_name, pantone_color, shoepart, supplier, img FROM tb_detil_colorcoding WHERE model_number = ?");
        mysqli_stmt_bind_param($stmt_detil, "s", $id);
        mysqli_stmt_execute($stmt_detil);
        $detil_result = mysqli_stmt_get_result($stmt_detil);
        if (mysqli_num_rows($detil_result) > 0) {
            while ($detil_data = mysqli_fetch_assoc($detil_result)) {
        ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 part-card">
                        <?php if (!empty($detil_data['img'])) : ?>
                            <img class="card-img-top" src="../../uploads/<?php echo htmlspecialchars($detil_data['img']); ?> loading="lazy">" alt="<?php echo htmlspecialchars($detil_data['material_name']); ?>">
                        <?php else : ?>
                            <div class="card-img-top-placeholder text-center text-muted py-5">
                                <i class="fa-solid fa-image fa-3x"></i>
                                <p class="mt-2">No Image</p>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h6 class="card-title"><?php echo htmlspecialchars($detil_data['material_name']); ?></h6>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><strong>Shoepart:</strong> <?php echo htmlspecialchars($detil_data['shoepart']); ?></li>
                            <li class="list-group-item"><strong>Pantone:</strong> <?php echo htmlspecialchars($detil_data['pantone_color']); ?></li>
                            <li class="list-group-item"><strong>Supplier:</strong> <?php echo htmlspecialchars($detil_data['supplier']); ?></li>
                        </ul>
                    </div>
                </div>
        <?php
            }
        } else {
            echo '<div class="col-12"><p class="text-center text-muted">Tidak ada data detail parts.</p></div>';
        }
        mysqli_stmt_close($stmt_detil);
        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        ?>
    </div>
</div>

    <script src="../../assets/js/mobile-optimizations.js"></script>
</body>
</html>