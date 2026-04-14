<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты | Чистота</title>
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
        .contacts-section { padding: 60px 0; }
        .contact-info { background: white; border-radius: 10px; padding: 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); height: 100%; }
        .contact-item { display: flex; margin-bottom: 30px; }
        .contact-icon { width: 50px; height: 50px; background: #e3f2fd; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; color: #1e88e5; font-size: 20px; }
        .contact-text h4 { font-size: 18px; font-weight: 600; margin-bottom: 5px; }
        .contact-text p { color: #6c757d; margin-bottom: 0; }
        .contact-form { background: white; border-radius: 10px; padding: 40px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .contact-form h3 { margin-bottom: 20px; color: #2c3e50; }
        .form-control { padding: 12px; border-radius: 8px; border: 1px solid #e0e0e0; margin-bottom: 20px; }
        .form-control:focus { border-color: #1e88e5; box-shadow: none; }
        .map { margin-top: 40px; border-radius: 10px; overflow: hidden; height: 400px; }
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
                        <li class="nav-item"><a class="nav-link" href="reviews.php">Отзывы</a></li>
                        <li class="nav-item"><a class="nav-link active" href="contacts.php">Контакты</a></li>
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
                    <li class="breadcrumb-item active" aria-current="page">Контакты</li>
                </ol>
            </nav>
        </div>
    </div>

    <section class="page-header">
        <div class="container">
            <h1>Контакты</h1>
            <p>Свяжитесь с нами любым удобным способом</p>
        </div>
    </section>

    <section class="contacts-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="contact-info">
                        <div class="contact-item"><div class="contact-icon"><i class="fas fa-phone"></i></div><div class="contact-text"><h4>Телефон</h4><p>+7 (4852) 22-22-22</p><p>+7 (4852) 33-33-33</p></div></div>
                        <div class="contact-item"><div class="contact-icon"><i class="fas fa-envelope"></i></div><div class="contact-text"><h4>Email</h4><p>info@chistota76.ru</p><p>zakaz@chistota76.ru</p></div></div>
                        <div class="contact-item"><div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div><div class="contact-text"><h4>Адреса</h4><p>ул. Свободы, 15</p><p>ул. Кирова, 42</p></div></div>
                        <div class="contact-item"><div class="contact-icon"><i class="fas fa-clock"></i></div><div class="contact-text"><h4>Режим работы</h4><p>Пн-Вс: 9:00 - 21:00</p><p>Без выходных</p></div></div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="contact-form">
                        <h3>Напишите нам</h3>
                        <form>
                            <div class="row">
                                <div class="col-md-6"><input type="text" class="form-control" placeholder="Ваше имя"></div>
                                <div class="col-md-6"><input type="tel" class="form-control" placeholder="Телефон"></div>
                            </div>
                            <input type="email" class="form-control" placeholder="Email">
                            <textarea class="form-control" rows="5" placeholder="Сообщение"></textarea>
                            <button type="submit" class="btn btn-primary w-100">Отправить сообщение</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="map">
                <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A0b2e7b8b8a5b5b5b5b5b5b5b5b5b5b5b&amp;source=constructor" width="100%" height="400" frameborder="0"></iframe>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4"><div class="footer-brand"><span>Чистота</span></div><p>Профессиональная химчистка в Ярославле с 2018 года. Работаем с 9:00 до 21:00 без выходных.</p></div>
                <div class="col-md-2"><h6 style="color: white; margin-bottom: 20px;">Услуги</h6><ul style="list-style: none; padding: 0;"><li style="margin-bottom: 10px;"><a href="service-furniture.php">Мебель</a></li><li style="margin-bottom: 10px;"><a href="service-carpets.php">Ковры</a></li><li style="margin-bottom: 10px;"><a href="service-clothes.php">Одежда</a></li><li style="margin-bottom: 10px;"><a href="service-special.php">Спецуслуги</a></li></ul></div>
                <div class="col-md-2"><h6 style="color: white; margin-bottom: 20px;">Информация</h6><ul style="list-style: none; padding: 0;"><li style="margin-bottom: 10px;"><a href="about.php">О компании</a></li><li style="margin-bottom: 10px;"><a href="prices.php">Цены</a></li><li style="margin-bottom: 10px;"><a href="reviews.php">Отзывы</a></li><li style="margin-bottom: 10px;"><a href="contacts.php">Контакты</a></li></ul></div>
                <div class="col-md-4"><h6 style="color: white; margin-bottom: 20px;">Контакты</h6><p><i class="fas fa-phone" style="margin-right: 10px;"></i> +7 (4852) 22-22-22</p><p><i class="fas fa-envelope" style="margin-right: 10px;"></i> info@chistota76.ru</p><p><i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i> ул. Свободы, 15 / ул. Кирова, 42</p><div class="social-links mt-3"><a href="#"><i class="fab fa-vk"></i></a><a href="#"><i class="fab fa-telegram"></i></a><a href="#"><i class="fab fa-whatsapp"></i></a></div></div>
            </div>
            <div class="footer-bottom"><p>© 2026 Химчистка «Чистота». Все права защищены.</p><a href="#" style="color: #ddd;">Политика конфиденциальности</a></div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>