<?php
// backend/api/places.php - Get Dynamic Tourist Destinations from tourist_db
session_start();
define('IS_API', true);
header('Content-Type: application/json');

require_once __DIR__ . '/../db.php';

$id = trim($_GET['id'] ?? '');
$category = trim($_GET['category'] ?? '');
$search = trim($_GET['search'] ?? '');

try {
    if (!empty($id)) {
        $stmt = $pdo->prepare("SELECT * FROM places WHERE id = ?");
        $stmt->execute([$id]);
        $place = $stmt->fetch();

        if (!$place) {
            echo json_encode(['success' => false, 'message' => 'Place not found']);
            exit;
        }

        $place['nearby'] = json_decode($place['nearby'] ?? '[]', true);

        $stmtRev = $pdo->prepare("SELECT user_name, rating, comment, DATE_FORMAT(created_at, '%b %d, %Y') as formatted_date FROM reviews WHERE place_id = ? ORDER BY id DESC");
        $stmtRev->execute([$id]);
        $place['user_reviews'] = $stmtRev->fetchAll();

        echo json_encode(['success' => true, 'place' => $place]);
        exit;
    }

    $sql = "SELECT * FROM places WHERE 1=1";
    $params = [];

    if (!empty($category) && strtolower($category) !== 'all') {
        $sql .= " AND LOWER(category) = LOWER(?)";
        $params[] = $category;
    }

    if (!empty($search)) {
        $sql .= " AND (LOWER(name) LIKE LOWER(?) OR LOWER(location) LIKE LOWER(?) OR LOWER(category) LIKE LOWER(?))";
        $searchTerm = "%" . $search . "%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    $sql .= " ORDER BY rating DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $places = $stmt->fetchAll();

    foreach ($places as &$p) {
        $p['nearby'] = json_decode($p['nearby'] ?? '[]', true);
    }

    echo json_encode(['success' => true, 'count' => count($places), 'places' => $places]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
