<?php
require_once '../includes/db.php';

$stmt = $pdo->query("SELECT id, name, phone, created_at FROM requests ORDER BY created_at DESC");
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Админка - Заявки</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Заявки на звонок</h1>
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Дата</th></tr></thead>
            <tbody>
                <?php foreach($requests as $request): ?>
                <tr><td><?php echo $request['id']; ?></td><td><?php echo htmlspecialchars($request['name']); ?></td><td><?php echo htmlspecialchars($request['phone']); ?></td><td><?php echo $request['created_at']; ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>