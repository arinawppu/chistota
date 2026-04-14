<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $rating = (int)$_POST['rating'];
    $text = trim($_POST['text']);
    
    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Введите ваше имя']);
        exit;
    }
    if ($rating < 1 || $rating > 5) {
        echo json_encode(['success' => false, 'message' => 'Выберите оценку']);
        exit;
    }
    if (empty($text)) {
        echo json_encode(['success' => false, 'message' => 'Напишите текст отзыва']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (name, rating, text, status) VALUES (:name, :rating, :text, 'pending')");
        $stmt->execute([':name' => $name, ':rating' => $rating, ':text' => $text]);
        echo json_encode(['success' => true, 'message' => 'Спасибо! Отзыв отправлен на модерацию']);
        exit;
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сохранения']);
        exit;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
    exit;
}
?>