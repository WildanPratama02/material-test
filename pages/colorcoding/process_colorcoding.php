<?php
require_once "../../includes/functions.php";
require_once "../../includes/rbac.php";
redirect_if_not_logged_in();
require_permission("view_data");

// Collect data from the form
$model_number = $_POST['model_number'];
$model_name = $_POST['model_name'];
$material_way_id = $_POST['material_way_id'];
$article_number = $_POST['article_number'];
$color_combination = $_POST['color_combination'];
$gender = $_POST['gender'];
$last_number = $_POST['last_number'];
$date = $_POST['date'];

// Prepare and execute the SQL query (using prepared statements for security)
$stmt = $koneksi->prepare("INSERT INTO tb_colorcoding (model_number, model_name, material_way_id, article_number, color_combination, gender, last_number, date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $model_number, $model_name, $material_way_id, $article_number, $color_combination, $gender, $last_number, $date);

if ($stmt->execute()) {
  // Redirect to the list page on success
  header("Location: colorcoding_admin.php?status=sukses");
  exit;
} else {
  echo "Error inserting data: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>