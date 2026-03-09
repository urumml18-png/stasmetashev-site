<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обо мне | Станислав Меташев — Финансовый эксперт</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700;900&display=swap" rel="stylesheet">
</head>
<body>

<style>
    /* ==========================================================================
       1. ГЛОБАЛЬНЫЕ ПЕРЕМЕННЫЕ И СТИЛИ
       ========================================================================== */
    :root {
        --accent: #ff3b00;
        --accent-hover: #e63500;
        --bg-black: #000000;
        --bg-dark-grey: #0f0f0f;
        --bg-light-grey: #f9f9f9;
        --bg-light: #ffffff;
        --card-border: rgba(0, 0, 0, 0.08);
        --text-main: #1a1a1a;
        --text-muted: #666666;
        --transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    * { box-sizing: border-box; -webkit-font-smoothing: antialiased; }
    
    body {
        margin: 0;
        padding: 0;
        font-family: 'Inter', sans-serif;
        line-height: 1.5;
        overflow-x: hidden;
    }

    .container {
        max-width: 1250px;
        margin: 0 auto;
        padding: 0 30px;
    }

    h2.section-title {
        font-size: clamp(36px, 5vw, 52px);
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: -1px;
        line-height: 1;
        margin-bottom: 50px;
    }

    /* ==========================================================================
       2. HERO SECTION
       ========================================================================== */
    .hero {
        background-color: var(--bg-black);
        color: #fff;
        padding: 160px 0 100px 0;
        position: relative;
    }

    .hero-grid {
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 80px;
        align-items: center;
    }

    .hero-content h1 {
        font-size: clamp(50px, 8vw, 95px);
        font-weight: 900;
        line-height: 0.85;
        text-transform: uppercase;
        margin: 0 0 40px 0;
    }

    .hero-content h1 span { color: var(--accent); display: block; }

    .hero-content p {
        font-size: 22px;
        color: #888;
        max-width: 550px;
        margin-bottom: 40px;
        font-weight: 300;
    }

    .hero-img-box { position: relative; z-index: 5; }
    .hero-img-box .frame {
        position: absolute;
        top: 30px; left: 30px;
        width: 100%; height: 100%;
        border: 2px solid var(--accent);
        border-radius: 30px;
        z-index: 1;
    }

    .hero-img-box .photo {
        position: relative; z-index: 2;
        border-radius: 30px;
        overflow: hidden;
        aspect-ratio: 4/5;
        background: #111;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    }
    .hero-img-box .photo img { width: 100%; height: 100%; object-fit: cover; }

    /* ==========================================================================
       3. NARRATIVE (ШАХМАТКА)
       ========================================================================== */
    .narrative { padding: 140px 0; background: var(--bg-light); color: var(--text-dark); }
    .narrative-item { display: flex; align-items: center; gap: 120px; margin-bottom: 160px; }
    .narrative-item:last-child { margin-bottom: 0; }
    .narrative-item.reverse { flex-direction: row-reverse; }
    .n-image { flex: 1; height: 550px; border-radius: 40px; overflow: hidden; position: relative; }
    .n-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 1s ease; }
    .n-image:hover img { transform: scale(1.05); }
    .n-text { flex: 1.1; }
    .n-text h2 { font-size: 42px; font-weight: 900; margin-bottom: 30px; text-transform: uppercase; color: var(--text-main); }
    .n-text p { font-size: 20px; color: var(--text-muted); line-height: 1.7; }

    /* ==========================================================================
       4. WORK SCOPE & EXPERTISE
       ========================================================================== */
    .work-scope { padding: 120px 0; background-color: var(--bg-light-grey); border-top: 1px solid #eee; }
    .work-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-top: 60px; }
    .work-card { background: #fff; padding: 50px 40px; border-radius: 40px; border: 1px solid var(--card-border); transition: var(--transition); position: relative; }
    .work-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: var(--accent); border-radius: 40px 40px 0 0; opacity: 0; transition: var(--transition); }
    .work-card:hover { transform: translateY(-15px); box-shadow: 0 40px 80px rgba(0,0,0,0.08); }
    .work-card:hover::before { opacity: 1; }
    .work-card h3 { font-size: 24px; font-weight: 900; text-transform: uppercase; margin-bottom: 20px; }
    .work-card p { font-size: 16px; color: var(--text-muted); margin: 0; }

    .expertise { padding: 140px 0; background: var(--bg-light-grey); border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
    .exp-label { display: inline-block; padding: 8px 16px; background: rgba(255, 59, 0, 0.1); color: var(--accent); font-weight: 800; text-transform: uppercase; font-size: 13px; letter-spacing: 2px; border-radius: 50px; margin-bottom: 25px; }
    .exp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; }
    .exp-item { padding-left: 40px; border-left: 2px solid #ddd; transition: var(--transition); }
    .exp-item:hover { border-left-color: var(--accent); }
    .exp-item h3 { font-size: 28px; font-weight: 900; margin-bottom: 20px; text-transform: uppercase; }
    .exp-item p { font-size: 18px; color: var(--text-muted); }

    /* ==========================================================================
       5. CONTACTS (ЭТАЛОН: ШИРОКИЙ БЛОК)
       ========================================================================== */
    .contact-section {
        background-color: var(--bg-dark-grey);
        padding: 160px 0; /* Увеличил отступ для масштабности */
        color: #ffffff;
    }

    .contact-container-wide {
        max-width: 1450px; /* Шире стандартного контейнера */
        margin: 0 auto;
        padding: 0 40px;
        display: flex;
        gap: 120px;
        align-items: center;
    }

    .contact-info { flex: 1.2; }

    .contact-info h2 {
        font-size: 68px; /* Крупнее заголовок */
        font-weight: 900;
        line-height: 1.05;
        margin-bottom: 40px;
        text-transform: uppercase;
    }

    .contact-info p {
        font-size: 20px;
        color: #aaa;
        line-height: 1.6;
        max-width: 500px;
    }

    .contact-form-wrapper {
        flex: 1;
        background: #1a1a1a;
        padding: 70px;
        border-radius: 50px;
        border: 1px solid #333;
    }

    .form-group { margin-bottom: 30px; }

    .form-input {
        width: 100%;
        background: #ffffff;
        border: none;
        padding: 22px 30px;
        border-radius: 20px;
        font-size: 17px;
        color: #000;
        outline: none;
        transition: 0.3s;
        box-sizing: border-box;
    }

    .form-input:focus {
        box-shadow: 0 0 0 4px rgba(255, 59, 0, 0.4);
    }

    textarea.form-input { height: 140px; resize: none; }

    .btn-send {
        width: 100%;
        background: var(--accent);
        color: #fff;
        border: none;
        padding: 26px;
        border-radius: 20px;
        font-size: 20px;
        font-weight: 900;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.4s;
    }

    .btn-send:hover {
        background: var(--accent-hover);
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(255, 59, 0, 0.3);
    }

    .privacy-note { font-size: 13px; color: #555; margin-top: 30px; text-align: center; }

    /* ==========================================================================
       6. RESPONSIVE
       ========================================================================== */
    @media (max-width: 1100px) {
        .contact-container-wide { flex-direction: column; text-align: center; gap: 60px; }
        .hero-grid { grid-template-columns: 1fr; }
        .hero-img-box { order: -1; margin-bottom: 60px; }
        .narrative-item, .narrative-item.reverse { flex-direction: column; text-align: center; gap: 50px; }
        .work-grid { grid-template-columns: repeat(2, 1fr); }
        .exp-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        .contact-info h2 { font-size: 44px; }
        .contact-form-wrapper { padding: 35px; }
        .n-image { height: 350px; }
    }
</style>

<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <h1>Станислав <br><span>Меташев</span></h1>
                <p>Ваш персональный проводник в мире финансов. Создаю стратегии, которые трансформируют доход в долгосрочный капитал.</p>
                <div style="margin-top: 20px;">
                    <a href="#contact" class="btn-send" style="display:inline-block; width:auto; padding: 20px 45px; text-decoration: none;">Начать сотрудничество</a>
                </div>
            </div>
            <div class="hero-img-box">
                <div class="frame"></div>
                <div class="photo">
                    <img src="11.jpg" alt="Станислав Меташев">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="narrative">
    <div class="container">
        <div class="narrative-item">
            <div class="n-image"><img src="12.jpg" alt="Почему выбирают Станислава"></div>
            <div class="n-text">
                <h2>Почему выбирают меня</h2>
                <p>Я пришёл в финансы из менеджмента крупных компаний. Именно там я понял главную вещь: недостаточно просто зарабатывать деньги — нужно уметь ими грамотно управлять. За 15 лет я помог сотням людей и семей выстроить систему, при которой деньги работают на них, а не наоборот.</p>
            </div>
        </div>

        <div class="narrative-item reverse">
            <div class="n-image"><img src="13.jpg" alt="Профессионализм"></div>
            <div class="n-text">
                <h2>Профессионализм без компромиссов</h2>
                <p>15 лет ежедневной практики, тысячи проведённых консультаций и реальные результаты у клиентов. Я не продаю «волшебные схемы» — я строю персональные стратегии, которые учитывают именно вашу ситуацию, риски и цели. Каждый шаг выверен, каждый совет проверен на практике.</p>
            </div>
        </div>

        <div class="narrative-item">
            <div class="n-image"><img src="14.jpg" alt="Результат"></div>
            <div class="n-text">
                <h2>Ваша финансовая свобода — мой результат</h2>
                <p>Для меня успех — это когда клиент перестаёт беспокоиться о деньгах и начинает жить так, как действительно хочет. Я остаюсь с вами не только на этапе планирования, но и на всём пути: от первых шагов до полной финансовой независимости.</p>
            </div>
        </div>
    </div>
</section>

<section class="work-scope">
    <div class="container">
        <h2 class="section-title" style="text-align: center;">Спектр моих работ</h2>
        <div class="work-grid">
            <div class="work-card"><h3>Инвестиции</h3><p>Индивидуальные стратегии на мировых рынках для стабильного прироста активов.</p></div>
            <div class="work-card"><h3>Криптовалюта</h3><p>Формирование безопасного цифрового портфеля и обучение работе с DEX/CEX.</p></div>
            <div class="work-card"><h3>Капитал</h3><p>Комплексное управление семейным бюджетом и создание родового наследия.</p></div>
            <div class="work-card"><h3>Налоги</h3><p>Законная оптимизация налоговых выплат и работа с международными юрисдикциями.</p></div>
            <div class="work-card"><h3>Банкинг</h3><p>Подбор премиальных продуктов, работа с кредитным плечом и депозитами.</p></div>
            <div class="work-card"><h3>Риски</h3><p>Страхование и хеджирование финансовых рисков для защиты вашего будущего.</p></div>
        </div>
    </div>
</section>

<section class="expertise">
    <div class="container">
        <span class="exp-label">Компетенции</span>
        <h2 class="section-title">Синергия опыта <br>и технологий</h2>
        <div class="exp-grid">
            <div class="exp-item"><h3>Для частных лиц</h3><p>Диагностика личного бюджета, разработка планов накопления и управление инвестиционным портфелем.</p></div>
            <div class="exp-item"><h3>Для бизнеса</h3><p>Оптимизация финансовых потоков, аудит и консалтинг по вопросам стратегического масштабирования.</p></div>
            <div class="exp-item"><h3>Банковский сектор</h3><p>Экспертиза в подборе банковских инструментов и сопровождение инвестиционных сделок любой сложности.</p></div>
            <div class="exp-item"><h3>Цифровые активы</h3><p>Интеграция инновационных блокчейн-решений в традиционную модель управления капиталом.</p></div>
        </div>
    </div>
</section>

<section id="contact" class="contact-section">
    <div class="contact-container-wide">
        <div class="contact-info">
            <h2>ЕСТЬ ВОПРОСЫ?<br>ПИШИТЕ МНЕ.</h2>
            <p>Я готов помочь вам сделать первый шаг к финансовой свободе. Оставьте заявку для первичной консультации.</p>
        </div>
        <div class="contact-form-wrapper">
            <form action="send.php" method="POST">
                <div class="form-group">
                    <input type="text" name="name" class="form-input" placeholder="Ваше имя" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-input" placeholder="Ваш Email" required>
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-input" placeholder="Опишите вашу задачу"></textarea>
                </div>
                <button type="submit" class="btn-send">Отправить запрос</button>
            </form>
            <p class="privacy-note">Нажимая кнопку, вы подтверждаете согласие на обработку персональных данных.</p>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reveals = document.querySelectorAll('.narrative-item, .work-card, .exp-item');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });

        reveals.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(40px)';
            el.style.transition = 'all 0.8s ease-out';
            observer.observe(el);
        });
    });
</script>

</body>
</html>