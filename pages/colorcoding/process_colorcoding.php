<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_data");

// Collect data from the form
$material_name = $_POST['material_name'];
$jenis_material = $_POST['jenis_material'];
$color = $_POST['color'];
$supplier = $_POST['supplier'];
$model = $_POST['model'];
$artikel = $_POST['artikel'];
$date = $_POST['date'];

// Prepare and execute the SQL query (using prepared statements for security)
$stmt = $koneksi->prepare("INSERT INTO tb_colorgrouping (material_name, jenis_material, color, supplier, model, artikel, receive_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss",$material_name, $jenis_material, $color, $supplier, $model, $artikel,$date);

if ($stmt->execute()) {
  // Redirect to the list page on success
  header("Location: colorcoding_admin.php?status=sukses");
  exit;
} else {
  echo "Error inserting data: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>