<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_data");
?>

<?php
session_start();
include 'koneksi.php';

// Pastikan ID file ada dan tidak kosong
if (isset($_GET['id_file']) && !empty($_GET['id_file'])) {
    $id_file = intval($_GET['id_file']);

    // Gunakan prepared statement untuk mencegah SQL Injection
    $query = "SELECT file_path, nama_file FROM tb_file WHERE id_file = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        // 'i' berarti parameter adalah integer
        mysqli_stmt_bind_param($stmt, "i", $id_file);
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $d = mysqli_fetch_assoc($result);

            if ($d && isset($d['file_path'])) {
                $file_path = $d['file_path'];

                // Cek apakah file ada di server
                if (file_exists($file_path)) {
                    // Dapatkan tipe MIME file untuk header yang benar
                    $mime_type = mime_content_type($file_path);
                    if (!$mime_type) {
                        // Default jika tipe MIME tidak terdeteksi
                        $mime_type = 'application/octet-stream';
                    }

                    // Set header untuk menampilkan file di browser (inline)
                    header('Content-Type: ' . $mime_type);
                    header('Content-Disposition: inline; filename="' . basename($d['nama_file']) . '"');
                    header('Content-Length: ' . filesize($file_path));
                    
                    // Baca dan kirim konten file ke browser
                    readfile($file_path);
                    exit;
                } else {
                    die("File tidak ditemukan di server.");
                }
            } else {
                die("Data file tidak ditemukan di database.");
            }
        }
        mysqli_stmt_close($stmt);
    } else {
        die("Gagal mempersiapkan statement SQL: " . mysqli_error($koneksi));
    }
} else {
    die("ID file tidak valid atau tidak diberikan.");
}

mysqli_close($koneksi);
?>