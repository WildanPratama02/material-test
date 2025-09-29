<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
require_once "../../config/koneksi.php";
redirect_if_not_logged_in();
require_permission("view_data");

// Pastikan hanya request POST yang diproses untuk keamanan
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location:colorcoding_admin.php");
    exit;
}

// Ambil semua data dari form
$model_number = $_POST['model_number'];
$material_name = $_POST['material_name'];
$pantone_color = $_POST['pantone_color'];
$shoepart = $_POST['shoepart'];
$supplier = $_POST['supplier'];

// Inisialisasi variabel untuk nama file gambar
$new_img_name = '';

// Cek apakah ada file yang diunggah dan tidak ada error
if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {
    $img_tmp_name = $_FILES['img']['tmp_name'];
    $img_name = $_FILES['img']['name'];
    
    // Tentukan direktori upload
    $upload_dir = '../../uploads/';
    
    // Buat direktori jika belum ada
    if (!is_dir($upload_dir)) {
        // 0777 adalah izin yang paling permisif, sesuaikan jika perlu
        mkdir($upload_dir, 0777, true);
    }

    // Dapatkan ekstensi file dan buat nama file baru yang unik untuk menghindari duplikasi
    $img_ext = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
    $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($img_ext, $allowed_exts)) {
        $new_img_name = uniqid("IMG-", true) . '.' . $img_ext;
        $upload_path = $upload_dir . $new_img_name;

        // Pindahkan file yang diupload ke direktori tujuan
        if (!move_uploaded_file($img_tmp_name, $upload_path)) {
            // Gagal memindahkan file, redirect dengan pesan error
            header("location:detil_colorcoding.php?id=" . urlencode($model_number) . "&status=gagal_upload");
            exit;
        }
    } else {
        // Tipe file tidak diizinkan, redirect dengan pesan error
        header("location:detil_colorcoding.php?id=" . urlencode($model_number) . "&status=gagal_tipe");
        exit;
    }
} else {
    // Error saat upload atau tidak ada file yang diunggah, redirect dengan pesan error
    header("location:detil_colorcoding.php?id=" . urlencode($model_number) . "&status=error_upload");
    exit;
}

// Siapkan dan jalankan query untuk memasukkan data ke database menggunakan prepared statements
$query = "INSERT INTO tb_detil_colorcoding (model_number, material_name, pantone_color, shoepart, supplier, img) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

if ($stmt) {
    // Bind parameter ke statement
    mysqli_stmt_bind_param($stmt, "ssssss", $model_number, $material_name, $pantone_color, $shoepart, $supplier, $new_img_name);
    
    if (mysqli_stmt_execute($stmt)) {
        // Jika berhasil, redirect kembali ke halaman detail dengan pesan sukses
        header("location:detil_colorcoding.php?id=" . urlencode($model_number) . "&status=sukses");
    } else {
        // Jika gagal, redirect dengan pesan error database
        header("location:detil_colorcoding.php?id=" . urlencode($model_number) . "&status=gagal_db");
    }
    mysqli_stmt_close($stmt);
} else {
    // Gagal mempersiapkan statement SQL
    header("location:detil_colorcoding.php?id=" . urlencode($model_number) . "&status=gagal_prepare");
}

mysqli_close($koneksi);
exit;
?>