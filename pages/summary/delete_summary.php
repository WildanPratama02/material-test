<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
require_once "../../config/koneksi.php";

// Check authentication and permissions
redirect_if_not_logged_in();
require_permission("delete_data");

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Prepare the delete statement
    $stmt = $koneksi->prepare("DELETE FROM tb_summary_inspection_leather WHERE id_ins = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Deletion successful
        $stmt->close();
        $koneksi->close();
        header("Location: summary_inspection_leather.php?status=deleted");
        exit();
    } else {
        // Deletion failed
        $stmt->close();
    }
} else {
    // No ID provided
    $koneksi->close();
    header("Location: summary_inspection_leather.php?status=error");
    exit();
}
?>

$stmt->close();
$koneksi->close();
?>