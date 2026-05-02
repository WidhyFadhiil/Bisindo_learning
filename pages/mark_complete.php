<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn() || !isset($_POST['lesson_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authorized.']);
    exit;
}

$lesson_id = (int)$_POST['lesson_id'];
$user_id   = (int)$_SESSION['user_id'];

$database = new Database();
$pdo      = $database->getConnection();

$stmt = $pdo->prepare("SELECT id, type, name FROM lessons WHERE id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) {
    echo json_encode(['success' => false, 'message' => 'Lesson not found.']);
    exit;
}

$already = isLessonCompleted($user_id, $lesson_id, $pdo);

if ($already) {
    echo json_encode(['success' => true, 'message' => 'Already completed.', 'points_earned' => 0]);
    exit;
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO progress (user_id, lesson_id, lesson_type, lesson_name, completed_at, score)
        VALUES (?, ?, ?, ?, NOW(), 100)
        ON DUPLICATE KEY UPDATE completed_at = NOW(), score = 100
    ");
    $stmt->execute([$user_id, $lesson_id, $lesson['type'], $lesson['name']]);

    $points_earned = 10;
    $pdo->prepare("UPDATE users SET points = points + ? WHERE id = ?")->execute([$points_earned, $user_id]);

    $pdo->commit();

    echo json_encode(['success' => true, 'points_earned' => $points_earned]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Failed to save.']);
}
