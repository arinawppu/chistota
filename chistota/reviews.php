<?php
require_once 'includes/db.php';

$stmt = $pdo->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC");
$all_reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы | Чистота</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; color: #333; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; }
        .navbar-brand { font-size: 24px; font-weight: 700; color: #1e88e5; }
        .nav-link { font-weight: 500; color: #2c3e50; margin: 0 10px; }
        .nav-link:hover, .nav-link.active { color: #1e88e5; }
        .btn-primary { background: #1e88e5; border: none; padding: 10px 25px; border-radius: 50px; font-weight: 600; }
        .btn-primary:hover { background: #1565c0; }
        .page-header { background: linear-gradient(135deg, #1e88e5, #26c6da); color: white; padding: 60px 0; text-align: center; }
        .page-header h1 { font-size: 48px; font-weight: 700; margin-bottom: 15px; }
        .breadcrumbs { padding: 15px 0; background: #f8f9fa; }
        .breadcrumb { margin-bottom: 0; }
        .reviews-section { padding: 60px 0; }
        .review-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; height: 100%; }
        .review-header { display: flex; align-items: center; margin-bottom: 15px; }
        .review-avatar i { font-size: 48px; color: #aaa; margin-right: 15px; }
        .review-author h4 { font-size: 16px; margin-bottom: 5px; }
        .rating i { color: #ffc107; font-size: 14px; }
        .footer { background: #2c3e50; color: white; padding: 50px 0 20px; margin-top: 60px; }
        .footer a { color: #ddd; text-decoration: none; }
        .footer a:hover { color: white; }
        .footer-brand { font-size: 24px; font-weight: 700; margin-bottom: 15px; }
        .social-links a { display: inline-block; width: 36px; height: 36px; background: rgba(255,255,255,0.1); text-align: center; line-height: 36px; border-radius: 50%; margin-right: 8px; }
        .footer-bottom { display: flex; justify-content: space-between; align-items: center; color: #aaa; font-size: 14px; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        @media (max-width: 768px) { .page-header h1 { font-size: 32px; } .footer-bottom { flex-direction: column; gap: 10px; } }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand" href="index.php"><span>Чистота</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Главная</a></li>
                        <li class="nav-item"><a class="nav-link" href="services.php">Услуги</a></li>
                        <li class="nav-item"><a class="nav-link" href="prices.php">Цены</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">О компании</a></li>
                        <li class="nav-item"><a class="nav-link active" href="reviews.php">Отзывы</a></li>
                        <li class="nav-item"><a class="nav-link" href="contacts.php">Контакты</a></li>
                    </ul>
                    <a href="tel:+74852222222" class="btn btn-primary"><i class="fas fa-phone-alt"></i> +7 (4852) 22-22-22</a>
                </div>
            </nav>
        </div>
    </header>

    <div class="breadcrumbs">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Главная</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Отзывы</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="page-header">
        <div class="container">
            <h1>Отзывы наших клиентов</h1>
            <p>Более 2000 человек доверили нам свои вещи</p>
        </div>
    </section>

    <section class="reviews-section">
        <div class="container">
            <div class="row">
                <?php foreach($all_reviews as $review): ?>
                <div class="col-md-6">
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-avatar"><i class="fas fa-user-circle"></i></div>
                            <div class="review-author">
                                <h4><?php echo htmlspecialchars($review['name']); ?></h4>
                                <div class="rating">
                                    <?php for($i=1;$i<=5;$i++): ?>
                                        <?php if($i<=$review['rating']): ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <p><?php echo htmlspecialchars($review['text']); ?></p>
                        <span style="font-size:12px;color:#6c757d;"><?php echo date('d.m.Y', strtotime($review['created_at'])); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4"><div class="footer-brand"><span>Чистота</span></div><p>Профессиональная химчистка в Ярославле с 2018 года. Работаем с 9:00 до 21:00 без выходных.</p></div>
                <div class="col-md-2"><h6 style="color:white;margin-bottom:20px;">Услуги</h6><ul style="list-style:none;padding:0;"><li style="margin-bottom:10px;"><a href="services.php#furniture">Мебель</a></li><li style="margin-bottom:10px;"><a href="services.php#carpets">Ковры</a></li><li style="margin-bottom:10px;"><a href="services.php#clothes">Одежда</a></li><li style="margin-bottom:10px;"><a href="services.php#special">Спецуслуги</a></li></ul></div>
                <div class="col-md-2"><h6 style="color:white;margin-bottom:20px;">Информация</h6><ul style="list-style:none;padding:0;"><li style="margin-bottom:10px;"><a href="about.php">О компании</a></li><li style="margin-bottom:10px;"><a href="prices.php">Цены</a></li><li style="margin-bottom:10px;"><a href="reviews.php">Отзывы</a></li><li style="margin-bottom:10px;"><a href="contacts.php">Контакты</a></li></ul></div>
                <div class="col-md-4"><h6 style="color:white;margin-bottom:20px;">Контакты</h6><p><i class="fas fa-phone" style="margin-right:10px;"></i> +7 (4852) 22-22-22</p><p><i class="fas fa-envelope" style="margin-right:10px;"></i> info@chistota76.ru</p><p><i class="fas fa-map-marker-alt" style="margin-right:10px;"></i> ул. Свободы, 15 / ул. Кирова, 42</p><div class="social-links mt-3"><a href="#"><i class="fab fa-vk"></i></a><a href="#"><i class="fab fa-telegram"></i></a><a href="#"><i class="fab fa-whatsapp"></i></a></div></div>
            </div>
            <div class="footer-bottom"><p>© 2026 Химчистка «Чистота». Все права защищены.</p><a href="#" style="color:#ddd;">Политика конфиденциальности</a></div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>