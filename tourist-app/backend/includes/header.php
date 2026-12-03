<?php
// backend/includes/header.php - Shared Layout Header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../db.php';

$sessionUser = $_SESSION['user'] ?? null;
$userName = $sessionUser['fullname'] ?? 'Traveler';
$userEmail = $sessionUser['email'] ?? 'guest@touristguide.com';
$userInitial = strtoupper(substr($userName, 0, 1));
$activePage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tourist Guide & Local Language Translator</title>
<link rel="stylesheet" href="assets/css/style.css">
<script>
  window.SESSION_USER = <?php echo json_encode($sessionUser); ?>;
</script>
</head>
<body>
<div class="app-shell active" style="display:flex; min-height:100vh;">
