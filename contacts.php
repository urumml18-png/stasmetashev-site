<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — Станислав Меташев</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: #000; color: #fff; overflow-x: hidden; }
        
        /* ОБНОВЛЕННАЯ ШАПКА */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 80px;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(10px);
            z-index: 1000;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .header-container {
            width: 95%; /* Увеличил ширину для разлета по краям */
            max-width: 1800px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between; /* Лого слева, остальное справа */
            align-items: center;
        }

        .logo {
            font-weight: 900;
            font-size: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
            flex: 1; /* Даем пространство слева */
        }

        .logo span { color: #ff3b00; }

        /* МЕНЮ СТРОГО ПО ЦЕНТРУ */
        .nav-menu {
            display: flex;
            gap: 30px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .nav-menu a {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            opacity: 0.7;
        }

        .nav-menu a:hover, .nav-menu a.active {
            opacity: 1;
            color: #ff3b00;
        }

        /* ПРАВАЯ ЧАСТЬ */
        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
            justify-content: flex-end;
            flex: 1; /* Даем пространство справа */
        }

        .header-socials {
            display: flex;
            gap: 15px;
        }

        .header-socials a {
            color: #fff;
            font-size: 18px;
            opacity: 0.8;
            transition: 0.3s;
        }

        .header-socials a:hover {
            color: #ff3b00;
            transform: translateY(-2px);
        }

        .btn-consult {
            background: #ff3b00;
            color: #fff;
            padding: 12px 24px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-consult:hover {
            background: #fff;
            color: #000;
        }

        /* ОСТАЛЬНЫЕ БЛОКИ БЕЗ ИЗМЕНЕНИЙ */
        .map-container { position: relative; width: 100%; height: 600px; margin-top: 80px; background: #111; }
        #map { width: 100%; height: 100%; filter: invert(90%) hue-rotate(180deg) brightness(95%) contrast(90%); }
        .info-overlay { position: absolute; top: 50px; right: 10%; width: 350px; background: #fff; padding: 40px; z-index: 100; color: #000; box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
        .info-overlay h2 { font-size: 28px; font-weight: 900; margin-bottom: 20px; }
        .contact-item { margin-bottom: 20px; }
        .contact-item label { display: block; font-size: 10px; color: #ff3b00; font-weight: 800; margin-bottom: 5px; text-transform: uppercase; }
        .contact-item span { font-size: 16px; font-weight: 600; }
        .contact-section { padding: 100px 0; background: #000; }
        .contact-container { max-width: 1200px; margin: 0 auto; width: 90%; display: flex; gap: 60px; }
        .contact-info { flex: 1; }
        .contact-info h2 { font-size: 48px; font-weight: 900; line-height: 1; margin-bottom: 30px; }
        .contact-form { flex: 1; display: grid; gap: 15px; }
        .form-input { background: #111; border: 1px solid #333; color: #fff; padding: 20px; border-radius: 5px; font-size: 16px; }
        .form-btn { background: #ff3b00; color: #fff; border: none; padding: 20px; font-weight: 700; text-transform: uppercase; cursor: pointer; }

        @media (max-width: 1100px) {
            .nav-menu { display: none; }
            .header-container { justify-content: space-between; }
        }
    </style>
</head>
<body>

<header>
    <div class="header-container">
        <div class="logo">СТАНИСЛАВ <span>МЕТАШЕВ</span></div>
        
        <nav class="nav-menu">
            <a href="index.php">Главная</a>
            <a href="about.php">Обо мне</a>
            <a href="portfolio.php">Портфолио</a>
            <a href="services.php">Услуги</a>
            <a href="contacts.php" class="active">Контакты</a>
        </nav>

        <div class="header-right">
            <div class="header-socials">
                <a href="https://wa.me/77759539115" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://t.me/77759539115" target="_blank"><i class="fab fa-telegram"></i></a>
            </div>
            <a href="#" class="btn-consult">Записаться</a>
        </div>
    </div>
</header>

<div class="map-container">
    <div id="map"></div>
    <<div class="info-overlay">
    <h2>ИНФОРМАЦИЯ</h2>
    <p class="intro-text">
        Я всегда на связи и готов помочь вам по телефону, электронной почте или в социальных сетях. Отвечаю максимально оперативно.
    </p>

    <div class="contact-item">
        <label>Телефон</label>
        <span>+7 (775) 953 91 15</span>
    </div>

    <div class="contact-item">
        <label>Email</label>
        <span>metashevlive@mail.com</span>
    </div>

    <div class="contact-item">
        <label>Адрес</label>
        <span>г. Москва, ул. Буденовский Вал 30</span>
    </div>
    </div>
</div>

<section class="contact-section">
    <div class="contact-container">
        <div class="contact-info">
            <h2>ЕСТЬ ВОПРОСЫ?<br>ПИШИТЕ МНЕ.</h2>
            <p style="color: #888; margin-top: 20px;">Оставьте заявку, и я проконсультирую вас по вопросам инвестиций и управления капиталом.</p>
        </div>
        <form class="contact-form">
            <input type="text" class="form-input" placeholder="Ваше имя">
            <input type="email" class="form-input" placeholder="Ваш Email">
            <textarea class="form-input" placeholder="Сообщение" rows="5"></textarea>
            <button class="form-btn">Отправить сообщение</button>
        </form>
    </div>
</section>

<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>
<script>
    window.onload = function() {
        if (typeof ymaps !== 'undefined') {
            ymaps.ready(function() {
                var myMap = new ymaps.Map("map", {
                    center: [55.751244, 37.618423], 
                    zoom: 12,
                    controls: []
                });
                var myPlacemark = new ymaps.Placemark([55.751244, 37.618423], {}, {
                    preset: 'islands#redDotIcon'
                });
                myMap.geoObjects.add(myPlacemark);
            });
        }
    };
</script>

</body>
</html>