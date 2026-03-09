<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Станислав Меташев | Финансовый эксперт</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Базовые стили */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background-color: #f5f2eb; 
            color: #1a1a1a; 
            overflow-x: hidden; 
        }

        /* Навигация */
        header {
            position: fixed; 
            top: 0; width: 100%; height: 80px;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 60px; z-index: 1000; 
            background: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .nav-links a {
            color: #fff; text-decoration: none; margin-right: 30px;
            text-transform: uppercase; font-size: 12px; letter-spacing: 1.5px;
            transition: 0.3s; font-weight: 600;
        }
        .nav-links a:hover { color: #ff3b00; }
        .social-icons a { color: white; margin-left: 20px; font-size: 20px; transition: 0.3s; }
        .social-icons a:hover { color: #ff3b00; }

        /* Главный экран */
        .hero { 
            display: flex; height: 100vh; align-items: center; position: relative;
            background-color: #1a1a1a;
            z-index: 10;
        }

        .hero-content { 
            flex: 1; padding: 0 5% 0 12%; z-index: 12; 
        }
        .hero-content .label { color: #ff3b00; text-transform: uppercase; letter-spacing: 4px; margin-bottom: 20px; font-weight: 700; font-size: 14px; display: block; }
        .hero-content h1 { font-size: 72px; line-height: 1; margin-bottom: 25px; color: white; font-weight: 900; }
        .hero-content p { color: #999; font-size: 22px; margin-bottom: 45px; max-width: 550px; line-height: 1.5; }

        .btn-main {
            display: inline-block; background: #ff3b00; color: white;
            padding: 20px 50px; text-decoration: none; border-radius: 2px;
            font-weight: bold; transition: 0.3s; text-transform: uppercase; letter-spacing: 2px; font-size: 14px;
        }
        .btn-main:hover { background: #e63500; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(255, 59, 0, 0.3); }

        .hero-image {
            position: absolute; right: 0; top: 0; width: 50%; height: 100%; 
            background: url('stas.1.png') no-repeat center top; 
            background-size: cover;
            z-index: 11;
        }

        /* ГЛУБОКИЙ ГРАДИЕНТНЫЙ ПЕРЕХОД */
        .transition-wrapper {
            background: linear-gradient(to bottom, 
                #1a1a1a 0%, 
                #1a1a1a 15%, 
                #22211f 45%,
                #f5f2eb 90%,
                #f5f2eb 100%);
            padding: 280px 0 150px 0; 
            position: relative;
            z-index: 5;
            margin-top: -2px;
        }

        .info-container {
            display: flex;
            max-width: 1200px;
            margin: 0 auto;
            width: 90%;
            align-items: center;
        }

        .info-photo {
            width: 45%;
            height: 720px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 30px 40px 80px rgba(0,0,0,0.4);
            position: relative;
            z-index: 6;
        }
        .info-photo img { width: 100%; height: 100%; object-fit: cover; }

        .info-card {
            width: 55%;
            background: #ffffff;
            color: #1a1a1a;
            padding: 100px 80px;
            margin-left: -100px;
            z-index: 7;
            border-radius: 4px;
            box-shadow: 0 50px 100px rgba(0,0,0,0.15);
        }

        .info-card h2 {
            font-size: 40px; margin-bottom: 35px; text-transform: uppercase; font-weight: 900; line-height: 1.1;
        }

        .info-card p {
            font-size: 18px; line-height: 1.9; margin-bottom: 25px; color: #333;
        }

        /* СЕКЦИЯ ПРОБЛЕМ */
        .problems-section {
            background-color: #f5f2eb;
            padding: 100px 0 180px 0;
            text-align: center;
        }

        .problems-title {
            font-size: 56px;
            text-transform: uppercase;
            font-weight: 900;
            margin-bottom: 120px;
            color: #1a1a1a;
            letter-spacing: -1.5px;
            line-height: 1;
        }

        .problems-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 45px;
            max-width: 1400px;
            margin: 0 auto;
            width: 95%;
        }

        .p-card {
            background: #ffffff;
            padding: 70px 50px;
            border-radius: 24px; 
            box-shadow: 0 15px 50px rgba(0,0,0,0.05);
            transition: 0.5s cubic-bezier(0.19, 1, 0.22, 1);
            display: flex;
            flex-direction: column;
            text-align: left;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .p-card:hover {
            transform: translateY(-20px);
            box-shadow: 0 40px 90px rgba(0,0,0,0.12);
            border-color: #ff3b00;
        }

        .p-card .icon-box {
            width: 70px;
            height: 70px;
            background: rgba(255, 59, 0, 0.07);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            margin-bottom: 40px;
        }

        .p-card i {
            font-size: 36px;
            color: #ff3b00;
        }

        .p-card h3 {
            font-size: 24px;
            color: #000;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .p-card p {
            font-size: 17px;
            line-height: 1.7;
            color: #555;
        }

        .whatsapp-btn-small {
            display: inline-block; background: #25D366; color: white;
            padding: 20px 45px; text-decoration: none; border-radius: 4px;
            font-weight: bold; transition: 0.3s; font-size: 14px; text-transform: uppercase; margin-top: 15px;
        }

/* СЕКЦИЯ: КАК Я РАБОТАЮ (ВЫРАВНИВАНИЕ ПО ВЕРХНЕМУ БЛОКУ) */
.work-process-section {
    background-color: #f5f2eb;
    padding: 100px 0 160px 0;
}

.work-process-inner {
    /* Эти настройки должны быть ТАКИМИ ЖЕ, как в блоке с карточками (problems-grid) */
    max-width: 1300px; 
    margin: 0 auto; 
    width: 95%;
    /* Прижимаем все содержимое к левому краю контейнера */
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.work-process-header {
    font-size: 52px;
    text-transform: uppercase;
    font-weight: 900;
    margin-bottom: 90px;
    color: #1a1a1a;
    letter-spacing: -1px;
    text-align: left;
    /* Обнуляем отступы, чтобы буква К была ровно по линии */
    padding-left: 0;
    margin-left: 0;
}

.process-grid {
    display: grid;
    /* Делаем в одну колонку, чтобы всё шло по левому краю */
    grid-template-columns: 1fr; 
    gap: 60px;
    max-width: 900px; /* Ограничиваем ширину текста, чтобы не расползался */
    text-align: left;
}

.process-item {
    display: flex;
    position: relative;
    align-items: flex-start;
}

.process-number {
    font-size: 72px;
    font-weight: 900;
    color: rgba(255, 59, 0, 0.1); /* Цвет цифр как на макете */
    line-height: 0.8;
    margin-right: 35px;
    min-width: 85px; /* Фиксируем ширину цифр для ровного текста */
    transition: 0.4s;
    user-select: none;
}

.process-item:hover .process-number {
    color: rgba(255, 59, 0, 0.8);
    transform: translateX(10px);
}

.process-content h3 {
    font-size: 24px;
    font-weight: 800;
    text-transform: uppercase;
    margin-bottom: 15px;
    color: #000;
    letter-spacing: 0.5px;
}

.process-content p {
    font-size: 17px;
    line-height: 1.8;
    color: #444;
    margin-bottom: 10px;
}

.process-content .highlight {
    font-weight: 600;
    color: #1a1a1a;
    display: block;
    margin-top: 10px;
}

/* АДАПТИВНОСТЬ ДЛЯ ТЕЛЕФОНОВ */
@media (max-width: 768px) {
    .work-process-inner {
        width: 90%;
    }
    .work-process-header {
        font-size: 34px;
        margin-bottom: 50px;
    }
    .process-item {
        flex-direction: column;
    }
    .process-number {
        font-size: 50px;
        margin-bottom: 15px;
        min-width: auto;
    }
}

/* СЕКЦИЯ: МОИ УСЛУГИ (ИТОГОВЫЙ ВАРИАНТ) */
.services-section {
    background-color: #f5f2eb; /* Фон в тон прошлого блока */
    padding: 100px 0;
    text-align: center;
}

.services-intro {
    margin-bottom: 60px;
}

.services-intro h2 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 15px;
    color: #1a1a1a;
}

.services-intro p {
    font-size: 16px;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 1300px;
    margin: 0 auto;
    width: 95%;
}

.service-card {
    background: #ffffff; /* Белые блоки */
    padding: 50px 35px;
    border-radius: 30px; /* Скругления */
    box-shadow: 0 10px 40px rgba(0,0,0,0.04);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s ease;
}

.service-card:hover {
    transform: translateY(-8px);
}

.service-card h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #1a1a1a;
    min-height: 50px;
    display: flex;
    align-items: center;
}

.service-price {
    font-size: 48px;
    font-weight: 800;
    color: #000;
    margin-bottom: 35px;
}

/* Зеленый доллар */
.currency {
    color: #28a745; 
    margin-right: 2px;
}

.service-list {
    list-style: none;
    padding: 0;
    margin: 0;
    text-align: left; /* Текст пунктов лучше слева для черточек */
    width: 100%;
}

.service-list li {
    font-size: 15px;
    color: #333;
    line-height: 1.5;
    margin-bottom: 15px;
    position: relative;
    padding-left: 25px; /* Место под черточку */
}

/* Черные черточки как на скрине */
.service-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 10px;
    width: 12px;
    height: 2px;
    background-color: #000;
}

/* Адаптивность */
@media (max-width: 992px) {
    .services-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .services-grid { grid-template-columns: 1fr; }
    .services-intro h2 { font-size: 32px; }
}
   
/* ОБЩИЙ ФОН ДЛЯ СЕКЦИЙ (ПЕСОЧНЫЙ) */
.services-section, .work-process-section {
    background-color: #f5f2eb !important;
}

/* СЕКЦИЯ: МОИ УСЛУГИ */
.service-card {
    background: #ffffff;
    border-radius: 30px;
    padding: 50px 35px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.04);
}
.currency { color: #28a745; font-weight: 900; } /* Зеленый $ */
.service-list li {
    position: relative;
    padding-left: 25px;
    list-style: none;
    margin-bottom: 12px;
}
.service-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 10px;
    width: 12px;
    height: 2px;
    background-color: #000; /* Черные черточки */
}

/* СЕКЦИЯ: КОНТАКТЫ (КРЕАТИВНЫЙ ДИЗАЙН) */
.contact-section {
    background-color: #0f0f0f; /* Глубокий черный */
    padding: 120px 0;
    color: #ffffff;
    position: relative;
    overflow: hidden;
}

.contact-container {
    max-width: 1100px;
    margin: 0 auto;
    width: 90%;
    display: flex;
    gap: 80px;
    align-items: center;
}

.contact-info {
    flex: 1;
}

.contact-info h2 {
    font-size: 56px;
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 30px;
    text-transform: uppercase;
}

.contact-info p {
    font-size: 18px;
    color: #888;
    line-height: 1.6;
}

.contact-form-wrapper {
    flex: 1;
    background: #1a1a1a;
    padding: 50px;
    border-radius: 40px;
    border: 1px solid #333;
}

.form-group {
    margin-bottom: 25px;
}

.form-input {
    width: 100%;
    background: #ffffff; /* Белые поля */
    border: none;
    padding: 18px 25px;
    border-radius: 15px;
    font-size: 16px;
    color: #000;
    outline: none;
    transition: 0.3s;
}

.form-input:focus {
    box-shadow: 0 0 0 4px rgba(255, 59, 0, 0.3);
}

textarea.form-input {
    resize: none;
    height: 120px;
}

.btn-send {
    width: 100%;
    background: #ff3b00; /* Яркая кнопка */
    color: #fff;
    border: none;
    padding: 20px;
    border-radius: 15px;
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-send:hover {
    background: #e63500;
    transform: translateY(-3px);
}

.privacy-note {
    font-size: 12px;
    color: #555;
    margin-top: 20px;
    text-align: center;
    line-height: 1.4;
}

/* АДАПТИВНОСТЬ */
@media (max-width: 992px) {
    .contact-container { flex-direction: column; text-align: center; gap: 50px; }
    .contact-info h2 { font-size: 42px; }
    .contact-form-wrapper { width: 100%; padding: 30px; }
}

    </style>
</head>
<body>
    <header>
        <nav class="nav-links">
            <a href="index.php">Главная</a>
            <a href="about.php">Обо мне</a>
            <a href="reviews.php">Портфель</a>
            <a href="portfolio.php">Услуги</a>
            <a href="contacts.php">Контакты</a>
            
        </nav>
        <div class="social-icons">
            <a href="https://t.me/77759539115"><i class="fab fa-telegram"></i></a>
            <a href="https://wa.me/77759539115"><i class="fab fa-whatsapp"></i></a>
        </div>
    </header>