<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("delete_data");
?>
<?php
session_start();
include 'koneksi.php';

// Pastikan ID file ada dan tidak kosong
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_file = intval($_GET['id']);

    // 1. Ambil path file dari database sebelum menghapus record
    $query_select = "SELECT file_path FROM tb_file WHERE id_file = ?";
    $stmt_select = mysqli_prepare($koneksi, $query_select);
    
    if ($stmt_select) {
        mysqli_stmt_bind_param($stmt_select, "i", $id_file);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $d = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt_select);

        // 2. Hapus file fisik dari server jika ada
        if ($d && !empty($d['file_path'])) {
            $file_path = $d['file_path'];
            if (file_exists($file_path)) {
                // Coba hapus file
                if (!unlink($file_path)) {
                    // Gagal menghapus file fisik, mungkin karena permission.
                    // Anda bisa menambahkan notifikasi error di sini jika perlu.
                    // Contoh: header("Location: file_admin.php?status=gagal_hapus_file"); exit;
                }
            }
        }

        // 3. Hapus record dari database
        $query_delete = "DELETE FROM tb_file WHERE id_file = ?";
        $stmt_delete = mysqli_prepare($koneksi, $query_delete);

        if ($stmt_delete) {
            mysqli_stmt_bind_param($stmt_delete, "i", $id_file);
            
            if (mysqli_stmt_execute($stmt_delete)) {
                // Sukses, redirect ke halaman file admin
                header("Location: file_admin.php?status=sukses_hapus");
                exit;
            } else {
                die("Gagal menghapus data dari database: " . mysqli_stmt_error($stmt_delete));
            }
            mysqli_stmt_close($stmt_delete);
        } else {
            die("Gagal mempersiapkan statement SQL untuk delete: " . mysqli_error($koneksi));
        }
    } else {
        die("Gagal mempersiapkan statement SQL untuk select: " . mysqli_error($koneksi));
    }
} else {
    // Jika tidak ada ID, redirect
    header('Location: file_admin.php');
    exit;
}

mysqli_close($koneksi);
?>