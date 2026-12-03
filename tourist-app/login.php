<?php
// login.php - Login Page Wrapper
session_start();
if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    if (isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: index.php');
    }
    exit;
}
include 'login.html';
?>
