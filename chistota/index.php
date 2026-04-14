<?php
require_once 'includes/db.php';

$categories = [
    'furniture' => 'Химчистка мебели',
    'carpets' => 'Чистка ковров', 
    'clothes' => 'Уход за одеждой',
    'special' => 'Спецуслуги'
];

$services_by_category = [];

foreach(array_keys($categories) as $cat) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE category = ? LIMIT 2");
    $stmt->execute([$cat]);
    $services_by_category[$cat] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Чистота | Химчистка в Ярославле</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; color: #333; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; }
        .navbar-brand { font-size: 24px; font-weight: 700; color: #1e88e5; }
        .navbar-brand i { color: #26c6da; margin-right: 8px; }
        .nav-link { font-weight: 500; color: #2c3e50; margin: 0 10px; }
        .nav-link:hover, .nav-link.active { color: #1e88e5; }
        .btn-primary { background: #1e88e5; border: none; padding: 10px 25px; border-radius: 50px; font-weight: 600; }
        .btn-primary:hover { background: #1565c0; }
        .btn-outline-primary { border-color: #1e88e5; color: #1e88e5; border-radius: 50px; }
        .btn-outline-primary:hover { background: #1e88e5; color: white; }
        .btn-lg { padding: 12px 30px; }
        .hero-slider { height: 500px; }
        .carousel-item { height: 500px; background-size: cover; background-position: center; position: relative; }
        .carousel-item:after { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); z-index: 1; }
        .carousel-caption { z-index: 2; }
        .slide-1 { background: url('images/slider/dog.jpg'); background-size: cover; background-position: center; }
        .slide-2 { background: url('images/slider/cha.jpg'); background-size: cover; background-position: center; }
        .slide-3 { background: url('images/slider/ecocl.jpg'); background-size: cover; background-position: center; }
        .slide-4 { background: url('images/slider/del.png'); background-size: cover; background-position: center; }
        .advantages { padding: 60px 0; }
        .advantage-card { text-align: center; padding: 30px 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
        .advantage-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .advantage-card i { font-size: 48px; color: #1e88e5; margin-bottom: 20px; }
        .advantage-card h3 { font-size: 18px; margin-bottom: 10px; }
        .advantage-card p { color: #6c757d; font-size: 14px; margin-bottom: 0; }
        .section-header { text-align: center; margin-bottom: 40px; }
        .section-header h2 { font-size: 36px; color: #2c3e50; margin-bottom: 15px; }
        .section-header h2:after { content: ''; display: block; width: 80px; height: 3px; background: #1e88e5; margin: 15px auto 0; }
        .section-header p { color: #6c757d; font-size: 18px; }
        .popular-services { padding: 60px 0 30px; background: white; }
        .service-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .service-img { height: 200px; background: #e1f5fe; display: flex; align-items: center; justify-content: center; }
        .service-img i { font-size: 64px; color: #1e88e5; }
        .service-info { padding: 20px; }
        .service-info h3 { font-size: 18px; margin-bottom: 8px; }
        .service-info p { color: #6c757d; font-size: 14px; margin-bottom: 10px; }
        .service-price { font-size: 20px; font-weight: 700; color: #1e88e5; margin: 15px 0; }
        .gallery { padding: 30px 0 60px; background: white; }
        .ba-card { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .ba-label { position: absolute; top: 10px; left: 10px; background: rgba(0,0,0,0.7); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; }
        .ba-label-after { left: auto; right: 10px; background: #1e88e5; }
        .ba-description { padding: 15px; margin-bottom: 0; font-weight: 500; }
        .reviews { padding: 60px 0; background: #f8f9fa; }
        .review-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); height: 100%; }
        .review-header { display: flex; align-items: center; margin-bottom: 15px; }
        .review-avatar i { font-size: 48px; color: #aaa; margin-right: 15px; }
        .review-author h4 { font-size: 16px; margin-bottom: 5px; }
        .rating i { color: #ffc107; font-size: 14px; }
        .order-form { padding: 60px 0; background: #f5f5f5; }
        .order-card { background: white; padding: 40px; border-radius: 10px; text-align: center; box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .order-card input { padding: 12px 20px; border-radius: 50px; border: 1px solid #ddd; }
        .footer { background: #2c3e50; color: white; padding: 50px 0 20px; }
        .footer a { color: #ddd; text-decoration: none; }
        .footer a:hover { color: white; }
        .footer-brand { font-size: 24px; font-weight: 700; margin-bottom: 15px; }
        .footer-brand i { color: #26c6da; margin-right: 8px; }
        .social-links a { display: inline-block; width: 36px; height: 36px; background: rgba(255,255,255,0.1); text-align: center; line-height: 36px; border-radius: 50%; margin-right: 8px; }
        .footer-bottom { display: flex; justify-content: space-between; align-items: center; color: #aaa; font-size: 14px; margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .service-img img { width: 100%; height: 100%; object-fit: cover; }
        .partners-auto { background: #2c3e50; padding: 30px 0; overflow: hidden; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .partners-track-container { overflow: hidden; white-space: nowrap; }
        .partners-track { display: inline-block; animation: scrollPartners 30s linear infinite; white-space: nowrap; }
        .partners-track:hover { animation-play-state: paused; }
        .partner-logo-auto { display: inline-block; background: rgba(255,255,255,0.1); color: white; padding: 15px 30px; margin: 0 15px; border-radius: 50px; font-weight: 600; font-size: 16px; letter-spacing: 1px; border: 1px solid rgba(255,255,255,0.05); transition: 0.3s; white-space: nowrap; }
        .partner-logo-auto:hover { background: rgba(30,136,229,0.3); transform: scale(1.05); }
        @keyframes scrollPartners { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .partners { display: none !important; }
        .add-review { padding: 60px 0; background: linear-gradient(135deg, #1e88e5, #26c6da); }
        .review-card-form { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); max-width: 600px; margin: 0 auto; }
        .review-card-form h3 { color: #2c3e50; font-weight: 700; }
        .review-card-form .form-control { border: 1px solid #e0e0e0; border-radius: 50px; padding: 12px 20px; }
        .review-card-form textarea.form-control { border-radius: 20px; resize: vertical; }
        .review-card-form .form-control:focus { border-color: #1e88e5; box-shadow: 0 0 0 3px rgba(30,136,229,0.1); }
        .rating-stars .star { font-size: 35px; cursor: pointer; color: #ddd; transition: color 0.2s; margin: 0 5px; }
        .rating-stars .star.active { color: #ffc107; }
        .rating-stars .star:hover { color: #ffc107; }
        @media (max-width: 768px) {
            .carousel-caption h1 { font-size: 28px; }
            .carousel-caption { text-align: center; }
            .hero-slider, .carousel-item { height: 400px; }
            .section-header h2 { font-size: 28px; }
            .footer-bottom { flex-direction: column; gap: 10px; }
            .review-card-form { margin: 0 15px; padding: 30px 20px; }
        }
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
                        <li class="nav-item"><a class="nav-link active" href="index.php">Главная</a></li>
                        <li class="nav-item"><a class="nav-link" href="services.php">Услуги</a></li>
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

    <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active slide-1">
                <div class="container">
                    <div class="carousel-caption">
                        <h1>Профессиональная химчистка в Ярославле</h1>
                        <p class="lead">Вернём чистоту вашим вещам с гарантией качества</p>
                        <a href="#order" class="btn btn-primary btn-lg">Заказать выезд</a>
                        <a href="prices.php" class="btn btn-outline-light btn-lg ms-2">Узнать цены</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item slide-2">
                <div class="container">
                    <div class="carousel-caption">
                        <h2>Акция -30% на чистку ковров</h2>
                        <p class="lead">Только в феврале! Ковры, паласы, ковролин со скидкой</p>
                        <a href="#order" class="btn btn-primary btn-lg">Оставить заявку</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item slide-3">
                <div class="container">
                    <div class="carousel-caption">
                        <h2>Ведущие производители химии</h2>
                        <p class="lead">Используем только сертифицированные средства KREUSSLER, ECOLAB, SEITZ</p>
                        <a href="#partners" class="btn btn-primary btn-lg">Наши партнёры</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item slide-4">
                <div class="container">
                    <div class="carousel-caption">
                        <h2>Бесплатный выезд и доставка</h2>
                        <p class="lead">При заказе от 2000 рублей</p>
                        <a href="contacts.php" class="btn btn-primary btn-lg">Наши адреса</a>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
    </div>

    <section class="advantages">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3"><div class="advantage-card"><i class="fas fa-truck"></i><h3>Выезд в день заказа</h3><p>Приедем в удобное время</p></div></div>
                <div class="col-md-3"><div class="advantage-card"><i class="fas fa-certificate"></i><h3>Гарантия 14 дней</h3><p>Переделаем бесплатно</p></div></div>
                <div class="col-md-3"><div class="advantage-card"><i class="fas fa-leaf"></i><h3>Эко-средства</h3><p>Сертифицированная химия</p></div></div>
                <div class="col-md-3"><div class="advantage-card"><i class="fas fa-star"></i><h3>Опыт 8 лет</h3><p>Более 5000 клиентов</p></div></div>
            </div>
        </div>
    </section>

    <section class="popular-services">
        <div class="container">
            <div class="section-header"><h2>Наши услуги</h2><p>Выберите то, что нужно почистить</p></div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-img"><img src="images/services/chd.jpg" alt="Химчистка мебели"></div>
                        <div class="service-info"><h3>Химчистка мебели</h3><p>Диваны, кресла, матрасы</p><div class="service-price">от 990 ₽</div><a href="services.php#furniture" class="btn btn-outline-primary w-100">Подробнее</a></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-img"><img src="images/services/cd.jpg" alt="Чистка ковров"></div>
                        <div class="service-info"><h3>Чистка ковров</h3><p>Ковры, ковролин, паласы</p><div class="service-price">от 250 ₽/м²</div><a href="services.php#carpets" class="btn btn-outline-primary w-100">Подробнее</a></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-img"><img src="images/services/od.jpg" alt="Уход за одеждой"></div>
                        <div class="service-info"><h3>Уход за одеждой</h3><p>Пуховики, пальто, платья</p><div class="service-price">от 490 ₽</div><a href="services.php#clothes" class="btn btn-outline-primary w-100">Подробнее</a></div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card">
                        <div class="service-img"><img src="images/services/du.jpg" alt="Спецуслуги"></div>
                        <div class="service-info"><h3>Спецуслуги</h3><p>После потопа, сложные пятна</p><div class="service-price">индивидуально</div><a href="services.php#special" class="btn btn-outline-primary w-100">Подробнее</a></div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5"><a href="services.php" class="btn btn-primary btn-lg">Все услуги</a></div>
        </div>
    </section>

    <section class="gallery">
        <div class="container">
            <div class="section-header"><h2>Результаты нашей работы</h2><p>Фото «До и После» — лучшее подтверждение качества</p></div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="ba-card">
                        <div class="row g-0">
                            <div class="col-6 position-relative"><div class="ba-label">До</div><img src="images/gallery/ддо.png" alt="До чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                            <div class="col-6 position-relative"><div class="ba-label ba-label-after">После</div><img src="images/gallery/дпо.png" alt="После чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                        </div>
                        <p class="ba-description">Химчистка дивана, 3 года без чистки</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ba-card">
                        <div class="row g-0">
                            <div class="col-6 position-relative"><div class="ba-label">До</div><img src="images/gallery/кдо.png" alt="До чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                            <div class="col-6 position-relative"><div class="ba-label ba-label-after">После</div><img src="images/gallery/кпо.png" alt="После чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                        </div>
                        <p class="ba-description">Чистка ковра, сложное пятно от красок</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ba-card">
                        <div class="row g-0">
                            <div class="col-6 position-relative"><div class="ba-label">До</div><img src="images/gallery/1до.png" alt="До чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                            <div class="col-6 position-relative"><div class="ba-label ba-label-after">После</div><img src="images/gallery/1по.png" alt="После чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                        </div>
                        <p class="ba-description">Чистка светлого дивана книжки</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ba-card">
                        <div class="row g-0">
                            <div class="col-6 position-relative"><div class="ba-label">До</div><img src="images/gallery/2до.png" alt="До чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                            <div class="col-6 position-relative"><div class="ba-label ba-label-after">После</div><img src="images/gallery/2по.png" alt="После чистки" style="width:100%;height:200px;object-fit:cover;"></div>
                        </div>
                        <p class="ba-description">Химчистка углового дивана из флока</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    $stmt = $pdo->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC LIMIT 3");
    $main_reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <section class="reviews">
        <div class="container">
            <div class="section-header"><h2>Нас рекомендуют</h2><p>Более 2000 клиентов оценили качество нашей работы</p></div>
            <div class="row">
                <?php foreach($main_reviews as $review): ?>
                <div class="col-md-4">
                    <div class="review-card">
                        <div class="review-header"><div class="review-avatar"><i class="fas fa-user-circle"></i></div><div class="review-author"><h4><?php echo htmlspecialchars($review['name']); ?></h4><div class="rating"><?php for($i=1;$i<=5;$i++): ?><?php if($i<=$review['rating']): ?><i class="fas fa-star"></i><?php else: ?><i class="far fa-star"></i><?php endif; ?><?php endfor; ?></div></div></div>
                        <p><?php echo htmlspecialchars($review['text']); ?></p>
                        <span style="font-size:12px;color:#6c757d;"><?php echo date('d.m.Y', strtotime($review['created_at'])); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4"><a href="reviews.php" class="btn btn-outline-primary">Все отзывы</a></div>
        </div>
    </section>

    <section class="add-review">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="review-card-form">
                        <h3 class="text-center mb-4">Оставьте свой отзыв</h3>
                        <p class="text-center mb-4">Нам важно ваше мнение!</p>
                        <div id="reviewMessage" style="display:none;margin-bottom:20px;padding:15px;border-radius:10px;"></div>
                        <form id="reviewForm">
                            <div class="mb-3"><input type="text" class="form-control" id="reviewName" placeholder="Ваше имя" required></div>
                            <div class="mb-3">
                                <div class="rating-stars text-center mb-2">
                                    <span class="star" data-rating="1">★</span>
                                    <span class="star" data-rating="2">★</span>
                                    <span class="star" data-rating="3">★</span>
                                    <span class="star" data-rating="4">★</span>
                                    <span class="star" data-rating="5">★</span>
                                    <input type="hidden" id="reviewRating" value="5">
                                </div>
                                <p class="text-center small text-muted">Поставьте оценку</p>
                            </div>
                            <div class="mb-3"><textarea class="form-control" id="reviewText" rows="4" placeholder="Ваш отзыв" required></textarea></div>
                            <button type="submit" class="btn btn-primary w-100" id="reviewSubmitBtn">Отправить отзыв</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('.star').on('click', function() {
            var rating = $(this).data('rating');
            $('#reviewRating').val(rating);
            $('.star').removeClass('active');
            for(var i = 1; i <= rating; i++) { $('.star[data-rating="' + i + '"]').addClass('active'); }
        });
        $('#reviewForm').on('submit', function(e) {
            e.preventDefault();
            var name = $('#reviewName').val();
            var rating = $('#reviewRating').val();
            var text = $('#reviewText').val();
            var submitBtn = $('#reviewSubmitBtn');
            if(name.trim() == '' || text.trim() == '') { showReviewMessage('Заполните все поля', 'error'); return; }
            submitBtn.prop('disabled', true).text('Отправка...');
            $.ajax({
                url: 'ajax/ajax_review.php',
                type: 'POST',
                data: { name: name, rating: rating, text: text },
                dataType: 'json',
                success: function(response) {
                    if(response.success) { showReviewMessage(response.message, 'success'); $('#reviewForm')[0].reset(); $('.star').removeClass('active'); $('.star[data-rating="5"]').addClass('active'); $('#reviewRating').val(5); }
                    else { showReviewMessage(response.message, 'error'); }
                },
                error: function() { showReviewMessage('Ошибка соединения', 'error'); },
                complete: function() { submitBtn.prop('disabled', false).text('Отправить отзыв'); }
            });
        });
        function showReviewMessage(text, type) {
            var messageDiv = $('#reviewMessage');
            messageDiv.show();
            if(type == 'success') { messageDiv.css({'background-color':'#d4edda','color':'#155724','border':'1px solid #c3e6cb'}); }
            else { messageDiv.css({'background-color':'#f8d7da','color':'#721c24','border':'1px solid #f5c6cb'}); }
            messageDiv.html('<i class="fas ' + (type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle') + '" style="margin-right: 10px;"></i>' + text);
            setTimeout(function() { messageDiv.fadeOut(); }, 4000);
        }
    });
    </script>

    <section id="order" class="order-form">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="order-card">
                        <h2>Оставьте заявку</h2>
                        <p>Мы перезвоним за 5 минут и уточним детали</p>
                        <div id="orderMessage" style="display:none;margin-bottom:20px;padding:15px;border-radius:10px;"></div>
                        <form id="orderForm">
                            <div class="row">
                                <div class="col-md-4 mb-3 mb-md-0"><input type="text" class="form-control" id="name" name="name" placeholder="Ваше имя" required></div>
                                <div class="col-md-4 mb-3 mb-md-0"><input type="tel" class="form-control" id="phone" name="phone" placeholder="+7 (___) ___-__-__" required></div>
                                <div class="col-md-4"><button type="submit" class="btn btn-primary w-100" id="submitBtn">Заказать звонок</button></div>
                            </div>
                            <small class="d-block mt-3" style="color:#6c757d;">Нажимая на кнопку, вы соглашаетесь с политикой конфиденциальности</small>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#orderForm').on('submit', function(e) {
            e.preventDefault();
            var name = $('#name').val();
            var phone = $('#phone').val();
            var submitBtn = $('#submitBtn');
            if(name.trim() == '' || phone.trim() == '') { showMessage('Заполните все поля', 'error'); return; }
            submitBtn.prop('disabled', true).text('Отправка...');
            $.ajax({
                url: 'ajax/ajax_request.php',
                type: 'POST',
                data: { name: name, phone: phone },
                dataType: 'json',
                success: function(response) {
                    if(response.success) { showMessage(response.message, 'success'); $('#orderForm')[0].reset(); }
                    else { showMessage(response.message, 'error'); }
                },
                error: function() { showMessage('Ошибка соединения', 'error'); },
                complete: function() { submitBtn.prop('disabled', false).text('Заказать звонок'); }
            });
        });
        function showMessage(text, type) {
            var messageDiv = $('#orderMessage');
            messageDiv.show();
            if(type == 'success') { messageDiv.css({'background-color':'#d4edda','color':'#155724','border':'1px solid #c3e6cb'}); }
            else { messageDiv.css({'background-color':'#f8d7da','color':'#721c24','border':'1px solid #f5c6cb'}); }
            messageDiv.html('<i class="fas ' + (type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle') + '" style="margin-right: 10px;"></i>' + text);
            setTimeout(function() { messageDiv.fadeOut(); }, 3000);
        }
    });
    </script>

    <footer class="footer">
        <div class="partners-auto" id="partners">
            <div class="container">
                <h5 style="color:#ddd;text-align:center;margin-bottom:30px;">Наши партнёры и поставщики</h5>
                <div class="partners-track-container">
                    <div class="partners-track">
                        <span class="partner-logo-auto">KREUSSLER</span>
                        <span class="partner-logo-auto">SECOBRA</span>
                        <span class="partner-logo-auto">FIRBIMATIC</span>
                        <span class="partner-logo-auto">ELECTROLUX</span>
                        <span class="partner-logo-auto">RENZACCI</span>
                        <span class="partner-logo-auto">ECOLAB</span>
                        <span class="partner-logo-auto">SEITZ</span>
                        <span class="partner-logo-auto">BRILL</span>
                        <span class="partner-logo-auto">KREUSSLER</span>
                        <span class="partner-logo-auto">SECOBRA</span>
                        <span class="partner-logo-auto">FIRBIMATIC</span>
                        <span class="partner-logo-auto">ELECTROLUX</span>
                        <span class="partner-logo-auto">RENZACCI</span>
                        <span class="partner-logo-auto">ECOLAB</span>
                        <span class="partner-logo-auto">SEITZ</span>
                        <span class="partner-logo-auto">BRILL</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="container" style="padding-top:30px;">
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