<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("edit_data");

// Pastikan ini adalah permintaan POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $original_model_number = $_POST['original_model_number'];
    $model_number = $_POST['model_number'];
    $model_name = $_POST['model_name'];
    $article_number = $_POST['article_number'];
    $color_combination = $_POST['color_combination'];
    $gender = $_POST['gender'];
    $last_number = $_POST['last_number'];
    $material_way_id = $_POST['material_way_id'];
    $date = $_POST['date'];

    // Query untuk update data menggunakan prepared statement
    // Perhatikan penggunaan backtick `date` karena 'date' adalah reserved keyword di SQL.
    $query = "UPDATE tb_colorcoding SET 
                model_number = ?, 
                model_name = ?, 
                article_number = ?, 
                color_combination = ?, 
                gender = ?, 
                last_number = ?, 
                material_way_id = ?, 
                `date` = ? 
              WHERE model_number = ?";

    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        // Bind parameter ke statement
        // Tipe data: sssssssss (9 string)
        mysqli_stmt_bind_param($stmt, "sssssssss", 
            $model_number, 
            $model_name, 
            $article_number, 
            $color_combination, 
            $gender, 
            $last_number, 
            $material_way_id, 
            $date,
            $original_model_number
        );

        // Eksekusi statement
        if (mysqli_stmt_execute($stmt)) {
            // Jika berhasil, redirect ke halaman utama dengan pesan sukses
            header("location:colorcoding_admin.php?status=edit_sukses");
        } else {
            // Jika gagal, redirect dengan pesan error
            header("location:edit_colorcoding.php?id=" . urlencode($original_model_number) . "&status=edit_gagal&error=" . urlencode(mysqli_stmt_error($stmt)));
        }
        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        // Jika gagal, redirect dengan pesan error
        header("location:edit_colorcoding.php?id=" . urlencode($original_model_number) . "&status=edit_gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
} else {
    // Jika bukan POST, redirect ke halaman utama
    header("location:colorcoding_admin.php");
}
?>