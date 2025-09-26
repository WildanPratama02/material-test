<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
require_once "../../config/koneksi.php";

// Check if user is logged in and has permission
redirect_if_not_logged_in();
require_permission("input_quality_only");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input data
    $model = mysqli_real_escape_string($koneksi, $_POST['model_name']);
    $incoming_date = mysqli_real_escape_string($koneksi, $_POST['incoming_date']);
    $inspection_date = mysqli_real_escape_string($koneksi, $_POST['inspection_date']);
    $supplier_name = mysqli_real_escape_string($koneksi, $_POST['supplier_name']);
    $material_name = mysqli_real_escape_string($koneksi, $_POST['material_name']);
    $color = mysqli_real_escape_string($koneksi, $_POST['color_name']);
    $qty_incoming = floatval($_POST['qty_incoming']);
    $qty_inspection = floatval($_POST['qty_inspection']);
    $percentage_release = floatval($_POST['percentage_release']);
    $scratch = floatval($_POST['Scratch']);
    $loose = floatval($_POST['loose']);
    $texture = floatval($_POST['texture']);
    $thickness = floatval($_POST['thickness']);
    $veins = floatval($_POST['veins']);
    $color_inconsistent = floatval($_POST['color_inconsistent']);
    $total_qty_reject = floatval($_POST['total_qty_reject']);
    $percentage_reject = floatval($_POST['percentage_reject']);

    // Prepare SQL query
    $query = "INSERT INTO tb_summary_inspection_leather (
        model, 
        incoming_date, 
        inspection_date, 
        supplier_name, 
        material_name, 
        color, 
        qty_incoming, 
        qty_inspection, 
        percentage_release, 
        scratch, 
        loose, 
        texture, 
        thickness, 
        veins, 
        color_inconsistent, 
        total_qty_reject, 
        percentage_reject
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    // Prepare and bind parameters
    $stmt = mysqli_prepare($koneksi, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 
            "ssssssddddddddddd", 
            $model,
            $incoming_date,
            $inspection_date,
            $supplier_name,
            $material_name,
            $color,
            $qty_incoming,
            $qty_inspection,
            $percentage_release,
            $scratch,
            $loose,
            $texture,
            $thickness,
            $veins,
            $color_inconsistent,
            $total_qty_reject,
            $percentage_reject
        );

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            // Success - Redirect with success message
            mysqli_stmt_close($stmt);
            header("Location: summary_inspection_leather.php?status=success&message=" . urlencode("Data successfully added"));
            exit();
        } else {
            // Error - Redirect with error message
            mysqli_stmt_close($stmt);
            header("Location: input_summary.php?status=error&message=" . urlencode("Error adding data: " . mysqli_error($koneksi)));
            exit();
        }
    } else {
        // Statement preparation failed
        header("Location: input_summary.php?status=error&message=" . urlencode("Error preparing statement: " . mysqli_error($koneksi)));
        exit();
    }
} else {
    // Not a POST request
    header("Location: input_summary.php?status=error&message=" . urlencode("Invalid request method"));
    exit();
}
?>