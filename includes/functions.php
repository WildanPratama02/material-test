<?php
session_start();
function is_logged_in() {
    return isset($_SESSION['user']);
}
function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header("Location: ../index.php?error=unauthorized");
        exit();
    }
}