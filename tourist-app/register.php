<?php
// register.php - Register Page Wrapper
session_start();
if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
include 'register.html';
?>
