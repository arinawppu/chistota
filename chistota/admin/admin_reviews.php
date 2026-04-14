<?php
require_once '../includes/db.php';

if(isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $pdo->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?")->execute([$id]);
    header("Location: admin_reviews.php");
    exit;
}

if(isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE id = ?")->execute([$id]);
    header("Location: admin_reviews.php");
    exit;
}

$pending = $pdo->query("SELECT * FROM reviews WHERE status = 'pending' ORDER BY created_at DESC")->fetchAll();
$approved = $pdo->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Админка - Отзывы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: white; border-radius: 10px; padding: 20px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .rating i { color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Модерация отзывов</h1>
        <div class="card">
            <h2 class="mb-3">На модерации (<?php echo count($pending); ?>)</h2>
            <?php if(empty($pending)): ?>
                <p class="text-muted">Нет отзывов на модерации</p>
            <?php else: ?>
                <?php foreach($pending as $review): ?>
                <div class="border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4><?php echo htmlspecialchars($review['name']); ?></h4>
                            <div class="rating"><?php for($i=1;$i<=5;$i++): ?><?php if($i<=$review['rating']): ?><i class="fas fa-star"></i><?php else: ?><i class="far fa-star"></i><?php endif; ?><?php endfor; ?></div>
                            <p class="mt-2"><?php echo htmlspecialchars($review['text']); ?></p>
                            <small class="text-muted"><?php echo $review['created_at']; ?></small>
                        </div>
                        <div>
                            <a href="?approve=<?php echo $review['id']; ?>" class="btn btn-success btn-sm">✅ Одобрить</a>
                            <a href="?reject=<?php echo $review['id']; ?>" class="btn btn-danger btn-sm">❌ Отклонить</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="card">
            <h2 class="mb-3">Одобренные отзывы (<?php echo count($approved); ?>)</h2>
            <?php foreach($approved as $review): ?>
            <div class="border-bottom pb-3 mb-3">
                <h4><?php echo htmlspecialchars($review['name']); ?></h4>
                <div class="rating"><?php for($i=1;$i<=5;$i++): ?><?php if($i<=$review['rating']): ?><i class="fas fa-star"></i><?php else: ?><i class="far fa-star"></i><?php endif; ?><?php endfor; ?></div>
                <p><?php echo htmlspecialchars($review['text']); ?></p>
                <small class="text-muted"><?php echo $review['created_at']; ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>