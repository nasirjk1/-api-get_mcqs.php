<?php
require '../config.php';

header("Content-Type: application/json; charset=UTF-8");

$category = $_GET['category'] ?? '';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;

if ($category) {
    $stmt = $pdo->prepare("SELECT * FROM mcqs WHERE category = ? ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([$category, $limit]);
    $mcqs = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT * FROM mcqs ORDER BY created_at DESC LIMIT " . $limit);
    $mcqs = $stmt->fetchAll();
}

echo json_encode($mcqs);
