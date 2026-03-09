<?php include 'header.php'; ?>

<style>
    /* БАЗОВЫЕ НАСТРОЙКИ */
    body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; color: #000; }
    
    /* ОТСТУП СВЕРХУ (Чтобы не липло к шапке) */
    .calc-wrapper { padding: 120px 0 80px; max-width: 1200px; margin: 0 auto; display: flex; gap: 60px; width: 92%; }
    
    .info-side { flex: 1; }
    .info-side h1 { font-size: 56px; font-weight: 900; line-height: 1.1; text-transform: uppercase; margin-bottom: 25px; }
    .info-side p { font-size: 18px; color: #444; line-height: 1.6; max-width: 450px; }

    /* ФОРМА КАЛЬКУЛЯТОРА */
    .form-side { flex: 1; background: #000; padding: 50px; border-radius: 30px; color: #fff; }
    .f-group { margin-bottom: 20px; }
    .f-group label { display: block; font-size: 13px; margin-bottom: 10px; color: #bbb; text-transform: uppercase; font-weight: 700; }
    .f-group input { width: 100%; padding: 18px; border-radius: 10px; border: none; font-size: 16px; color: #000; outline: none; box-sizing: border-box; }
    
    /* БЛОК РЕЗУЛЬТАТА */
    .white-box { background: #fff; color: #000; padding: 30px; border-radius: 15px; margin-top: 25px; }
    .white-box span { font-weight: 700; font-size: 13px; display: block; margin-bottom: 5px; text-transform: uppercase; }
    .white-box div { font-size: 36px; font-weight: 900; color: #ff3b00; }

    /* КНОПКА ВОЗВРАТА */
    .nav-bottom { text-align: center; margin: 40px 0 100px; }
    .btn-return { display: inline-flex; background: #0066ff; color: #fff; padding: 18px 40px; border-radius: 12px; text-decoration: none; font-weight: 700; text-transform: uppercase; font-size: 14px; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,102,255,0.3); }
    .btn-return:hover { background: #0052cc; transform: translateY(-3px); }

    /* ЕДИНЫЙ ПОДВАЛ (БЛОК КОНТАКТЫ) */
    .footer-section { background: #0a0a0a; padding: 100px 0; color: #fff; }
    .footer-container { max-width: 1200px; margin: 0 auto; display: flex; gap: 60px; align-items: center; width: 92%; }
    .footer-info { flex: 1; }
    .footer-info h2 { font-size: 50px; font-weight: 900; line-height: 1.1; text-transform: uppercase; margin: 0 0 25px; }
    .footer-form { flex: 1; background: #141414; padding: 45px; border-radius: 30px; }
    .footer-form input, .footer-form textarea { width: 100%; background: #fff; border: none; padding: 18px; border-radius: 12px; margin-bottom: 15px; font-size: 16px; box-sizing: border-box; color: #000; font-family: inherit; }
    .btn-send { width: 100%; background: #ff3b00; color: #fff; border: none; padding: 20px; border-radius: 12px; font-size: 18px; font-weight: 800; text-transform: uppercase; cursor: pointer; transition: 0.3s; }
    .btn-send:hover { background: #e63500; }

    @media (max-width: 992px) {
        .calc-wrapper, .footer-container { flex-direction: column; text-align: center; }
        .info-side h1 { font-size: 38px; }
        .footer-info h2 { font-size: 36px; }
    }
</style>

<main class="calc-wrapper">
    <div class="info-side">
        <h1>ПОГАШЕНИЕ ДОЛГА<br>КАЛЬКУЛЯТОР</h1>
        <p>Узнайте точную сумму переплаты по вашему кредиту или займу. Введите данные, чтобы увидеть, сколько денег забирает банк в виде процентов.</p>
    </div>
    
    <div class="form-side">
        <div class="f-group">
            <label>Сумма вашего долга (₽)</label>
            <input type="number" id="debtAmount" placeholder="Например: 500000" oninput="calcDebt()">
        </div>
        <div class="f-group">
            <label>Годовая ставка (%)</label>
            <input type="number" id="debtRate" placeholder="Например: 15" oninput="calcDebt()">
        </div>
        <div class="f-group">
            <label>Срок погашения (в месяцах)</label>
            <input type="number" id="debtMonths" placeholder="Например: 12" oninput="calcDebt()">
        </div>
        
        <div class="white-box">
            <span>Ваша общая переплата:</span>
            <div id="overpayResult">0 ₽</div>
        </div>
    </div>
</main>

<div class="nav-bottom">
    <a href="index.php" class="btn-return">← НАЗАД К ВЫБОРУ</a>
</div>

<section class="footer-section">
    <div class="footer-container">
        <div class="footer-info">
            <h2>ДАВАЙТЕ СОЗДАДИМ ВАШ КАПИТАЛ</h2>
            <p style="color: #666; font-size: 18px;">Оставьте заявку, и я свяжусь с вами в течение рабочего дня.</p>
        </div>
        <div class="footer-form">
            <form action="send.php" method="POST">
                <input type="text" name="name" placeholder="Ваше имя" required>
                <input type="text" name="phone" placeholder="Номер телефона" required>
                <textarea name="comment" placeholder="Ваш комментарий (необязательно)" style="height: 100px;"></textarea>
                <button type="submit" class="btn-send">ОТПРАВИТЬ ЗАПРОС</button>
            </form>
        </div>
    </div>
</section>

<script>
function calcDebt() {
    // Получаем значения
    const s = parseFloat(document.getElementById('debtAmount').value) || 0;
    const n = parseFloat(document.getElementById('debtMonths').value) || 0;
    const r = (parseFloat(document.getElementById('debtRate').value) || 0) / 100 / 12;

    if (s > 0 && n > 0 && r > 0) {
        // Формула аннуитетного платежа
        const m = s * (r + (r / (Math.pow(1 + r, n) - 1)));
        // Общая переплата = (платеж * количество месяцев) - тело долга
        const totalOverpay = (m * n) - s;
        document.getElementById('overpayResult').innerText = Math.round(totalOverpay).toLocaleString() + ' ₽';
    } else if (s > 0 && n > 0 && r === 0) {
        // Если ставка 0%
        document.getElementById('overpayResult').innerText = '0 ₽';
    } else {
        document.getElementById('overpayResult').innerText = '0 ₽';
    }
}
</script>

<?php include 'footer.php'; ?>