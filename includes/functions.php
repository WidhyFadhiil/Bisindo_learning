<?php
require_once __DIR__ . '/../config/databases.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'pages/login.php');
        exit();
    }
}

function logout(): void {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . 'index.php');
    exit();
}

function getUserProgress(int $user_id, PDO $pdo): array {
    $stmt = $pdo->prepare("SELECT * FROM progress WHERE user_id = ? ORDER BY completed_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

/**
 * Mengembalikan statistik progres pengguna:
 * total_lessons, completed, percent, points
 */
function getUserStats(int $user_id, PDO $pdo): array {
    // Total materi
    $total = (int)$pdo->query("SELECT COUNT(*) FROM lessons")->fetchColumn();

    // Materi yang sudah diselesaikan user ini
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM progress WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $completed = (int)$stmt->fetchColumn();

    $percent = $total > 0 ? round(($completed / $total) * 100) : 0;

    // Points user
    $stmt = $pdo->prepare("SELECT points FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $points = (int)($stmt->fetchColumn() ?: 0);

    return [
        'total'     => $total,
        'completed' => $completed,
        'percent'   => $percent,
        'points'    => $points,
    ];
}

/**
 * Cek apakah lesson sudah diselesaikan user
 */
function isLessonCompleted(int $user_id, int $lesson_id, PDO $pdo): bool {
    $stmt = $pdo->prepare("SELECT id FROM progress WHERE user_id = ? AND lesson_id = ?");
    $stmt->execute([$user_id, $lesson_id]);
    return (bool)$stmt->fetch();
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
