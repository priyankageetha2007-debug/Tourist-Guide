<?php
// backend/api/profile.php - Get and Update User Profile
define('IS_API', true);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$user = $_SESSION['user'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }
    // Fetch latest user details from DB
    try {
        $stmt = $pdo->prepare("SELECT id, fullname, email, phone, profession, language FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $dbUser = $stmt->fetch();
        if ($dbUser) {
            $_SESSION['user'] = array_merge($_SESSION['user'], $dbUser);
            echo json_encode(['success' => true, 'user' => $_SESSION['user']]);
        } else {
            echo json_encode(['success' => true, 'user' => $user]);
        }
    } catch(Exception $e) {
        echo json_encode(['success' => true, 'user' => $user]);
    }
    exit;
}

if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true) ?? $_POST;

    $fullname = trim($input['fullname'] ?? $user['fullname'] ?? '');
    $email = trim($input['email'] ?? $user['email'] ?? '');
    $phone = trim($input['phone'] ?? $user['phone'] ?? '');
    $profession = trim($input['profession'] ?? $user['profession'] ?? 'Traveler');
    $language = trim($input['language'] ?? $user['language'] ?? 'English');

    if (empty($fullname) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Full name and email are required.']);
        exit;
    }

    if ($user && isset($user['id']) && $user['id'] > 0) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ?, phone = ?, profession = ?, language = ? WHERE id = ?");
            $stmt->execute([$fullname, $email, $phone, $profession, $language, $user['id']]);
            
            $_SESSION['user']['fullname'] = $fullname;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['phone'] = $phone;
            $_SESSION['user']['profession'] = $profession;
            $_SESSION['user']['language'] = $language;

            echo json_encode(['success' => true, 'message' => 'Profile updated successfully!', 'user' => $_SESSION['user']]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Failed to update profile: ' . $e->getMessage()]);
        }
    } else {
        // Guest user local session update
        $_SESSION['user'] = [
            'id' => 0,
            'fullname' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'profession' => $profession,
            'language' => $language
        ];
        echo json_encode(['success' => true, 'message' => 'Session profile updated!', 'user' => $_SESSION['user']]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
?>
