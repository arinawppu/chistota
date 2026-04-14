<?php
require_once 'includes/db.php';

$stmt = $pdo->query("SELECT * FROM services ORDER BY 
    CASE category
        WHEN 'furniture' THEN 1
        WHEN 'carpets' THEN 2
        WHEN 'clothes' THEN 3
        WHEN 'special' THEN 4
    END");
$all_services = $stmt->fetchAll(PDO::FETCH_ASSOC);

$services_by_category = [
    'furniture' => [],
    'carpets' => [],
    'clothes' => [],
    'special' => []
];

foreach($all_services as $service) {
    $services_by_category[$service['category']][] = $service;
}

$category_names = [
    'furniture' => 'Химчистка мебели',
    'carpets' => 'Чистка ковров',
    'clothes' => 'Уход за одеждой',
    'special' => 'Спецуслуги'
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги | Чистота</title>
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
        .services-grid { padding: 60px 0; }
        .service-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .service-img { height: 220px; overflow: hidden; }
        .service-img img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .service-card:hover .service-img img { transform: scale(1.1); }
        .service-info { padding: 25px; }
        .service-info h3 { font-size: 20px; font-weight: 600; margin-bottom: 10px; color: #2c3e50; }
        .service-info p { color: #6c757d; font-size: 14px; margin-bottom: 15px; line-height: 1.6; }
        .service-price { font-size: 22px; font-weight: 700; color: #1e88e5; margin: 15px 0; }
        .category-title { margin: 40px 0 20px; color: #2c3e50; font-weight: 700; border-left: 5px solid #1e88e5; padding-left: 20px; }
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
                        <li class="nav-item"><a class="nav-link active" href="services.php">Услуги</a></li>
                        <li class="nav-item"><a class="nav-link" href="prices.php">Цены</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">О компании</a></li>
                        <li class="nav-item"><a class="nav-link" href="reviews.php">Отзывы</a></li>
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
                    <li class="breadcrumb-item active" aria-current="page">Услуги</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="page-header">
        <div class="container">
            <h1>Наши услуги</h1>
            <p>Профессиональная химчистка любых видов изделий с выездом на дом</p>
        </div>
    </section>

    <section class="services-grid">
        <div class="container">
            <?php foreach($services_by_category as $category => $services): ?>
                <?php if(!empty($services)): ?>
                    <?php 
                    $id_attr = '';
                    if($category == 'furniture') $id_attr = 'id="furniture"';
                    if($category == 'carpets') $id_attr = 'id="carpets"';
                    if($category == 'clothes') $id_attr = 'id="clothes"';
                    if($category == 'special') $id_attr = 'id="special"';
                    ?>
                    <h2 class="category-title" <?php echo $id_attr; ?>><?php echo $category_names[$category]; ?></h2>
                    <div class="row g-4 mb-5">
                        <?php foreach($services as $service): ?>
                        <div class="col-lg-3 col-md-6">
                            <div class="service-card">
                                <div class="service-img">
                                    <?php if($service['image_path'] && file_exists($service['image_path'])): ?>
                                        <img src="<?php echo $service['image_path']; ?>" alt="<?php echo $service['name']; ?>">
                                    <?php else: ?>
                                        <img src="images/placeholder.jpg" alt="<?php echo $service['name']; ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="service-info">
                                    <h3><?php echo $service['name']; ?></h3>
                                    <p><?php echo $service['description']; ?></p>
                                    <div class="service-price"><?php echo $service['price']; ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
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