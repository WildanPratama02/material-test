<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("input_quality_only");

// Periksa apakah ID ada di URL dan tidak kosong
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Gunakan prepared statement untuk keamanan dari SQL Injection
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_colorcoding WHERE model_number = ?");
    
    // Periksa apakah statement berhasil disiapkan
    if ($stmt) {
        // Bind parameter ke statement
        mysqli_stmt_bind_param($stmt, "s", $id);

        // Eksekusi statement
        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil, redirect ke halaman utama dengan pesan sukses
            header("location:colorcoding_admin.php?status=hapus_sukses");
        } else {
            // Jika gagal, redirect dengan pesan error
            header("location:colorcoding_admin.php?status=hapus_gagal");
        }
        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        // Gagal menyiapkan statement
        header("location:colorcoding_admin.php?status=hapus_gagal");
    }
} else {
    // Jika ID tidak ada atau kosong, redirect ke halaman utama
    header("location:colorcoding_admin.php?status=id_tidak_ditemukan");
}

// Tutup koneksi
mysqli_close($koneksi);
?>