<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
require_once "../../config/koneksi.php";
redirect_if_not_logged_in();
require_permission("input_quality_only");

// Ensure user is logged in and has permission
redirect_if_not_logged_in();
require_permission("input_quality_only");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve POST data
    $id_ins = mysqli_real_escape_string($koneksi, $_POST['id_ins']);
    $model_name = mysqli_real_escape_string($koneksi, $_POST['model_name']);
    $incoming_date = mysqli_real_escape_string($koneksi, $_POST['incoming_date']);
    $inspection_date = mysqli_real_escape_string($koneksi, $_POST['inspection_date']);
    $supplier_name = mysqli_real_escape_string($koneksi, $_POST['supplier_name']);
    $material_name = mysqli_real_escape_string($koneksi, $_POST['material_name']);
    $color_name = mysqli_real_escape_string($koneksi, $_POST['color_name']);
    $qty_incoming = mysqli_real_escape_string($koneksi, $_POST['qty_incoming']);
    $qty_inspection = mysqli_real_escape_string($koneksi, $_POST['qty_inspection']);
    $percentage_release = mysqli_real_escape_string($koneksi, $_POST['percentage_release']);
    $total_qty_reject = mysqli_real_escape_string($koneksi, $_POST['total_qty_reject']);
    $percentage_reject = mysqli_real_escape_string($koneksi, $_POST['percentage_reject']);

    // Defect data
    $scratch = mysqli_real_escape_string($koneksi, $_POST['Scratch'] ?? 0);
    $loose = mysqli_real_escape_string($koneksi, $_POST['loose'] ?? 0);
    $texture = mysqli_real_escape_string($koneksi, $_POST['texture'] ?? 0);
    $thickness = mysqli_real_escape_string($koneksi, $_POST['thickness'] ?? 0);
    $veins = mysqli_real_escape_string($koneksi, $_POST['veins'] ?? 0);
    $color_inconsistent = mysqli_real_escape_string($koneksi, $_POST['color_inconsistent'] ?? 0);

    // Update tb_summary_inspection_leather
    $query_summary = "UPDATE tb_summary_inspection_leather SET
        model = '$model_name',
        incoming_date = '$incoming_date',
        inspection_date = '$inspection_date',
        supplier_name = '$supplier_name',
        material_name = '$material_name',
        color = '$color_name',
        qty_incoming = '$qty_incoming',
        qty_inspection = '$qty_inspection',
        percentage_release = '$percentage_release',
        total_qty_reject = '$total_qty_reject',
        percentage_reject = '$percentage_reject',
        Scratch = '$scratch',
        loose = '$loose',
        texture = '$texture',
        thickness = '$thickness',
        veins = '$veins',
        color_inconsistent = '$color_inconsistent'
        WHERE id_ins = '$id_ins'";
    
    if (mysqli_query($koneksi, $query_summary)) {
        // Redirect with success message
        header("Location: summary_inspection_leather.php?status=edit_success");
        exit();
    } else {
        // Redirect with error message
        error_log("Error updating summary: " . mysqli_error($koneksi));
        header("Location: edit_summary.php?id=$id_ins&status=error");
        exit();
    }

} else {
    // Redirect if not a POST request
    header("Location: summary_inspection_leather.php");
    exit();
}
?>