<?php
// backend/api/reviews.php - Interactive User Rating & Review Submission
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

$placeId = trim($data['place_id'] ?? '');
$rating = intval($data['rating'] ?? 0);
$comment = trim($data['comment'] ?? '');

$userName = $_SESSION['user']['fullname'] ?? trim($data['user_name'] ?? 'Traveler');

if (empty($placeId) || $rating < 1 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Please provide place ID, valid rating (1-5), and review comment.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, rating, reviews FROM places WHERE id = ?");
    $stmt->execute([$placeId]);
    $place = $stmt->fetch();

    if (!$place) {
        echo json_encode(['success' => false, 'message' => 'Place not found.']);
        exit;
    }

    $stmtIns = $pdo->prepare("INSERT INTO reviews (place_id, user_name, rating, comment) VALUES (?, ?, ?, ?)");
    $stmtIns->execute([$placeId, $userName, $rating, $comment]);

    $stmtAvg = $pdo->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE place_id = ?");
    $stmtAvg->execute([$placeId]);
    $stats = $stmtAvg->fetch();

    $newAvg = round(floatval($stats['avg_rating']), 1);
    $newCount = intval($stats['total_reviews']);

    $stmtUpd = $pdo->prepare("UPDATE places SET rating = ?, reviews = ? WHERE id = ?");
    $stmtUpd->execute([$newAvg, $newCount, $placeId]);

    $stmtRev = $pdo->prepare("SELECT user_name, rating, comment, DATE_FORMAT(created_at, '%b %d, %Y') as formatted_date FROM reviews WHERE place_id = ? ORDER BY id DESC");
    $stmtRev->execute([$placeId]);
    $updatedReviews = $stmtRev->fetchAll();

    echo json_encode([
        'success' => true,
        'message' => 'Thank you! Your rating and review have been submitted.',
        'new_rating' => $newAvg,
        'new_reviews_count' => $newCount,
        'user_reviews' => $updatedReviews
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
