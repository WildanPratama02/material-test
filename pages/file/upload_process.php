<?php
// Tentukan path target dengan benar, relatif terhadap file ini.
$targetDir = "../uploads/";

// Daftar tipe file yang diizinkan.
$allowedTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];

// --- Fungsi untuk menampilkan pesan error dan menghentikan skrip ---
function die_with_error($message) {
    // Anda bisa membuat halaman error yang lebih bagus di sini.
    die("Error: " . $message);
}

// --- Mulai proses upload ---
if (isset($_FILES['file']) && $_FILES['file']['error'] == UPLOAD_ERR_OK) {
    
    // Pastikan direktori tujuan ada dan bisa ditulisi.
    if (!is_dir($targetDir)) {
        // Coba buat direktori jika belum ada.
        if (!mkdir($targetDir, 0755, true)) {
            die_with_error("Gagal membuat direktori uploads.");
        }
    }
    if (!is_writable($targetDir)) {
        die_with_error("Direktori uploads tidak dapat ditulisi. Periksa perizinan folder.");
    }

    $fileName = basename($_FILES["file"]["name"]);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validasi tipe file.
    if (!in_array($fileType, $allowedTypes)) {
        die_with_error("Format file tidak didukung. Hanya izinkan: " . implode(', ', $allowedTypes));
    }

    // Buat nama file yang unik untuk menghindari penimpaan file.
    $uniqueName = time() . '_' . uniqid() . '_' . $fileName;
    $targetFilePath = $targetDir . $uniqueName;

    // Pindahkan file dari temporary ke direktori tujuan.
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
        // --- Koneksi dan simpan ke database ---
        $conn = new mysqli("localhost", "root", "", "db_mat_status");
        if ($conn->connect_error) {
            // Hapus file yang sudah ter-upload jika koneksi DB gagal.
            unlink($targetFilePath); 
            die_with_error("Koneksi database gagal: " . $conn->connect_error);
        }

        // Gunakan prepared statement untuk keamanan.
        $stmt = $conn->prepare("INSERT INTO tb_file (nama_file, file_path) VALUES (?, ?)");
        if ($stmt === false) {
            unlink($targetFilePath);
            die_with_error("Gagal mempersiapkan statement: " . $conn->error);
        }
        
        $stmt->bind_param("ss", $fileName, $targetFilePath);
        
        if ($stmt->execute()) {
            // Sukses
            $stmt->close();
            $conn->close();
            header("Location: file_admin.php?success=1");
            exit;
        } else {
            // Hapus file jika insert ke DB gagal.
            unlink($targetFilePath);
            die_with_error("Gagal menyimpan data file ke database: " . $stmt->error);
        }
    } else {
        die_with_error("Gagal memindahkan file yang diunggah. Cek konfigurasi server.");
    }
} else {
    // Tangani error upload dari PHP.
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE   => "Ukuran file melebihi batas (upload_max_filesize).",
        UPLOAD_ERR_FORM_SIZE  => "Ukuran file melebihi batas (MAX_FILE_SIZE).",
        UPLOAD_ERR_PARTIAL    => "File hanya terunggah sebagian.",
        UPLOAD_ERR_NO_FILE    => "Tidak ada file yang diunggah.",
        UPLOAD_ERR_NO_TMP_DIR => "Direktori temporary tidak ditemukan.",
        UPLOAD_ERR_CANT_WRITE => "Gagal menulis file ke disk.",
        UPLOAD_ERR_EXTENSION  => "Ekstensi PHP menghentikan proses upload.",
    ];
    $errorCode = $_FILES['file']['error'] ?? UPLOAD_ERR_NO_FILE;
    die_with_error($uploadErrors[$errorCode] ?? "Terjadi error yang tidak diketahui saat upload.");
}
?>

