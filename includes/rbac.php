<?php
require_once __DIR__ . '/../config/koneksi.php';
function get_user_permissions($role_id) {
    global $koneksi;
    $permissions = [];
    $sql = "SELECT p.name FROM permissions p JOIN role_permissions rp ON p.id = rp.permission_id WHERE rp.role_id = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $role_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $permissions[] = $row['name'];
    return $permissions;
}
function has_permission($permission) {
    if (!isset($_SESSION['permissions'])) {
        $_SESSION['permissions'] = get_user_permissions($_SESSION['user']['role_id']);
    }
    return in_array($permission, $_SESSION['permissions']);
}
function require_permission($permission) {
    if (!has_permission($permission)) {
        die("Access denied: missing permission '$permission'.");
    }
}
