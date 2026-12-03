<?php
// backend/api/login.php - User Login Authentication
session_start();
define('IS_API', true);
header('Content-Type: application/json');

require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);
if (!$data) $data = $_POST;

$loginInput = trim($data['username'] ?? $data['email'] ?? '');
$password = trim($data['password'] ?? '');

$isGuest = isset($data['isGuest']) ? $data['isGuest'] : false;

if ($isGuest) {
    $guestData = [
        'id' => 0,
        'fullname' => 'Guest Traveler',
        'email' => 'guest@touristguide.com',
        'phone' => '',
        'role' => 'guest'
    ];
    $_SESSION['user'] = $guestData;
    echo json_encode([
        'success' => true,
        'message' => 'Guest Login successful!',
        'user' => $guestData
    ]);
    exit;
}

if (empty($loginInput) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please enter email/phone and password.']);
    exit;
}

// -------------------------------------------------------------
// DEFAULT ADMIN CREDENTIALS CONFIGURATION
// You can modify the admin username and password here as needed.
// -------------------------------------------------------------
$adminUsername = 'admin';
$adminEmail = 'admin@gmail.com';
$adminPassword = 'admin121345';

if (($loginInput === $adminUsername || $loginInput === $adminEmail) && $password === $adminPassword) {
    $adminData = [
        'id' => 0, // Admin doesn't have a real DB id in this setup
        'fullname' => 'Administrator',
        'email' => 'admin@touristapp.com',
        'phone' => '0000000000',
        'role' => 'admin'
    ];

    $_SESSION['user'] = $adminData;

    echo json_encode([
        'success' => true,
        'message' => 'Admin Login successful!',
        'user' => $adminData
    ]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR phone = ?");
    $stmt->execute([$loginInput, $loginInput]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid email/phone or password.']);
        exit;
    }

    $userData = [
        'id' => $user['id'],
        'fullname' => $user['fullname'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'role' => $user['role'] ?? 'user'
    ];

    $_SESSION['user'] = $userData;

    echo json_encode([
        'success' => true,
        'message' => 'Login successful!',
        'user' => $userData
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
