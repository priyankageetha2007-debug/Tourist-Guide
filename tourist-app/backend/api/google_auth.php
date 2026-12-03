<?php
// backend/api/google_auth.php - Google OAuth / Simulated Authentication Endpoint
define('IS_API', true);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?? $_POST;

$email = trim($input['email'] ?? 'priyanka.google@gmail.com');
$fullname = trim($input['fullname'] ?? 'Priyanka K (Google)');
$phone = trim($input['phone'] ?? '+91 98765 43210');
$googleId = trim($input['google_id'] ?? 'GOOG_' . time());

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required for Google Sign-In.']);
    exit;
}

try {
    // Check if user already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $existingUser = $stmt->fetch();

    if ($existingUser) {
        $userSession = [
            'id' => $existingUser['id'],
            'fullname' => $existingUser['fullname'],
            'email' => $existingUser['email'],
            'phone' => $existingUser['phone'],
            'profession' => $existingUser['profession'] ?? 'Traveler',
            'language' => $existingUser['language'] ?? 'English'
        ];
    } else {
        // Register new Google user
        $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, profession, language) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$fullname, $email, $phone, password_hash('GoogleOAuthSecret', PASSWORD_DEFAULT), 'Travel Explorer', 'English']);
        $newId = $pdo->lastInsertId();

        $userSession = [
            'id' => $newId,
            'fullname' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'profession' => 'Travel Explorer',
            'language' => 'English'
        ];
    }

    $_SESSION['user'] = $userSession;
    echo json_encode([
        'success' => true,
        'message' => 'Google Authentication Successful!',
        'user' => $userSession
    ]);
} catch(PDOException $e) {
    // Fallback to local session
    $userSession = [
        'id' => 99,
        'fullname' => $fullname,
        'email' => $email,
        'phone' => $phone,
        'profession' => 'Travel Explorer',
        'language' => 'English'
    ];
    $_SESSION['user'] = $userSession;
    echo json_encode([
        'success' => true,
        'message' => 'Google Authentication Successful (Session Mode)!',
        'user' => $userSession
    ]);
}
?>
