<?php
// backend/api/session.php - Return active user session
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    echo json_encode([
        'loggedIn' => true,
        'user' => $_SESSION['user']
    ]);
} else {
    echo json_encode([
        'loggedIn' => false,
        'user' => null
    ]);
}
?>
