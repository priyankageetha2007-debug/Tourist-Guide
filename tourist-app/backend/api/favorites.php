<?php
// backend/api/favorites.php - User Favorites Management
session_start();
define('IS_API', true);
header('Content-Type: application/json');

require_once __DIR__ . '/../db.php';

$userId = $_SESSION['user']['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!$userId) {
        echo json_encode(['success' => true, 'favorites' => []]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT p.* FROM places p JOIN favorites f ON p.id = f.place_id WHERE f.user_id = ? ORDER BY f.id DESC");
        $stmt->execute([$userId]);
        $favs = $stmt->fetchAll();

        foreach ($favs as &$p) {
            $p['nearby'] = json_decode($p['nearby'] ?? '[]', true);
        }

        echo json_encode(['success' => true, 'favorites' => $favs]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);
    if (!$data) $data = $_POST;

    $placeId = trim($data['place_id'] ?? '');

    if (empty($placeId)) {
        echo json_encode(['success' => false, 'message' => 'Place ID required']);
        exit;
    }

    if (!$userId) {
        echo json_encode(['success' => true, 'isFavorite' => true, 'message' => 'Favorite saved locally (Guest mode)']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND place_id = ?");
        $stmt->execute([$userId, $placeId]);
        $fav = $stmt->fetch();

        if ($fav) {
            $del = $pdo->prepare("DELETE FROM favorites WHERE id = ?");
            $del->execute([$fav['id']]);
            echo json_encode(['success' => true, 'isFavorite' => false, 'message' => 'Removed from Favorites']);
        } else {
            $ins = $pdo->prepare("INSERT INTO favorites (user_id, place_id) VALUES (?, ?)");
            $ins->execute([$userId, $placeId]);
            echo json_encode(['success' => true, 'isFavorite' => true, 'message' => 'Saved to Favorites!']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
?>
