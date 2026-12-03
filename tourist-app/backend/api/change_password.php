<?php
// backend/api/change_password.php - Change Password Endpoint
define('IS_API', true);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?? $_POST;

$oldPass = trim($input['old_password'] ?? '');
$newPass = trim($input['new_password'] ?? '');
$confirmPass = trim($input['confirm_password'] ?? '');

// Check user session
$userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;
if (!$userId && isset($input['email'])) {
    // Lookup by email if provided
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->execute([trim($input['email'])]);
    $user = $stmt->fetch();
    if ($user) {
        $userId = $user['id'];
    }
}

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'User session not found. Please log in first.']);
    exit;
}

if (empty($oldPass) || empty($newPass) || empty($confirmPass)) {
    echo json_encode(['success' => false, 'message' => 'All fields (Old Password, New Password, Confirm Password) are required.']);
    exit;
}

if ($newPass !== $confirmPass) {
    echo json_encode(['success' => false, 'message' => 'New Password and Confirm Password do not match.']);
    exit;
}

if (strlen($newPass) < 6) {
    echo json_encode(['success' => false, 'message' => 'New password must be at least 6 characters long.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User account not found in database.']);
        exit;
    }

    // Verify old password (supports hashed password or direct string fallback)
    $passwordValid = password_verify($oldPass, $user['password']) || ($oldPass === $user['password']);

    if (!$passwordValid) {
        echo json_encode(['success' => false, 'message' => 'Incorrect Old Password. Please try again.']);
        exit;
    }

    // Hash new password and update in MySQL database
    $newHash = password_hash($newPass, PASSWORD_BCRYPT);
    $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    $updateStmt->execute([$newHash, $userId]);

    echo json_encode([
        'success' => true,
        'message' => 'Password updated successfully in database!'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
