<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    
    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO requests (name, phone) VALUES (:name, :phone)");
        $stmt->execute([':name' => $name, ':phone' => $phone]);
        echo json_encode(['success' => true, 'message' => 'Спасибо! Заявка отправлена']);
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