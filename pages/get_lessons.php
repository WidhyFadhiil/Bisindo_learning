<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $database = new Database();
    $pdo      = $database->getConnection();

    $type  = $_GET['type'] ?? 'all';
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 0;

    if ($type !== 'all' && in_array($type, ['letter','number','word','sentence'])) {
        $sql  = "SELECT * FROM lessons WHERE type = ? ORDER BY name";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$type]);
    } else {
        $stmt = $pdo->query("SELECT * FROM lessons ORDER BY FIELD(type,'letter','number','word','sentence'), name");
    }

    $lessons = $stmt->fetchAll();

    if ($limit > 0) {
        $lessons = array_slice($lessons, 0, $limit);
    }

    echo json_encode($lessons, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode([]);
}
