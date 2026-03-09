<?php include 'header.php'; ?>

<style>
    /* БАЗОВЫЕ НАСТРОЙКИ */
    body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; color: #000; }
    
    /* ОТСТУП СВЕРХУ */
    .calc-wrapper { padding: 120px 0 80px; }
    .container-split { max-width: 1200px; margin: 0 auto; display: flex; gap: 80px; align-items: flex-start; width: 92%; }
    
    .info-side { flex: 1; }
    .info-side h1 { font-size: 64px; font-weight: 900; line-height: 1; text-transform: uppercase; margin-bottom: 30px; }
    .info-side p { font-size: 18px; color: #444; line-height: 1.6; max-width: 500px; }
    
    /* ФОРМА КАЛЬКУЛЯТОРА */
    .form-side { flex: 1; }
    .calc-form { background: #000; padding: 50px; border-radius: 35px; color: #fff; }
    .f-group { margin-bottom: 25px; }
    .f-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 12px; text-transform: uppercase; color: #fff; }
    .f-group input, .f-group select { width: 100%; padding: 18px; border-radius: 10px; border: none; font-size: 16px; color: #000; outline: none; box-sizing: border-box; }
    
    /* БЛОК ИТОГА */
    .total-box { background: #fff; color: #000; padding: 35px; border-radius: 20px; margin-top: 35px; }
    .total-box span { font-weight: 700; font-size: 14px; display: block; margin-bottom: 8px; text-transform: uppercase; }
    .total-amount { font-size: 50px; font-weight: 900; color: #ff3b00; line-height: 1; }

    /* КНОПКА ВОЗВРАТА */
    .nav-bottom { text-align: center; margin: 40px 0 100px; }
    .btn-return { display: inline-flex; background: #0066ff; color: #fff; padding: 18px 40px; border-radius: 12px; text-decoration: none; font-weight: 700; text-transform: uppercase; transition: 0.3s; }
    .btn-return:hover { background: #0052cc; transform: translateY(-3px); }

    /* ПОДВАЛ (ЕДИНЫЙ СТИЛЬ) */
    .footer-section { background: #0a0a0a; padding: 100px 0; color: #fff; }
    .footer-container { max-width: 1200px; margin: 0 auto; display: flex; gap: 60px; align-items: center; width: 92%; }
    .footer-info { flex: 1; }
    .footer-info h2 { font-size: 50px; font-weight: 900; line-height: 1.1; text-transform: uppercase; margin: 0 0 25px; }
    .footer-form { flex: 1; background: #141414; padding: 45px; border-radius: 30px; }
    .footer-form input, .footer-form textarea { width: 100%; background: #fff; border: none; padding: 18px; border-radius: 12px; margin-bottom: 15px; font-size: 16px; box-sizing: border-box; color: #000; font-family: inherit; }
    .btn-send { width: 100%; background: #ff3b00; color: #fff; border: none; padding: 20px; border-radius: 12px; font-size: 18px; font-weight: 800; text-transform: uppercase; cursor: pointer; transition: 0.3s; }
    .btn-send:hover { background: #e63500; }

    @media (max-width: 992px) {
        .container-split, .footer-container { flex-direction: column; text-align: center; }
        .info-side h1 { font-size: 42px; }
        .footer-info h2 { font-size: 36px; }
    }
</style>

<main class="calc-wrapper">
    <div class="container-split">
        <div class="info-side">
            <h1>ИНВЕСТИЦИИ<br>КАЛЬКУЛЯТОР</h1>
            <p>Хотите узнать, сколько будут стоить ваши инвестиции? Этот инструмент покажет потенциал ваших накоплений. Пора перестать гадать и начать планировать.</p>
        </div>
        <div class="form-side">
            <div class="calc-form">
                <div class="f-group">
                    <label>Начальная сумма (₽)</label>
                    <input type="number" id="startSum" value="0" oninput="calcInvest()">
                </div>
                <div class="f-group">
                    <label>Ежемесячное пополнение (₽)</label>
                    <input type="number" id="monthlyAdd" value="0" oninput="calcInvest()">
                </div>
                <div class="f-group">
                    <label>Срок (лет)</label>
                    <input type="number" id="years" value="5" oninput="calcInvest()">
                </div>
                <div class="f-group">
                    <label>Ставка (%)</label>
                    <input type="number" id="rate" value="10" oninput="calcInvest()">
                </div>
                <div class="total-box">
                    <span>Итоговый капитал через указанный срок:</span>
                    <div class="total-amount" id="investResult">0 ₽</div>
                </div>
            </div>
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
function calcInvest() {
    let p = parseFloat(document.getElementById('startSum').value) || 0;
    let pmt = parseFloat(document.getElementById('monthlyAdd').value) || 0;
    let r = (parseFloat(document.getElementById('rate').value) || 0) / 100 / 12;
    let n = (parseFloat(document.getElementById('years').value) || 0) * 12;
    
    let fv = 0;
    if (r === 0) {
        fv = p + (pmt * n);
    } else {
        fv = p * Math.pow(1 + r, n) + pmt * ((Math.pow(1 + r, n) - 1) / r);
    }
    
    document.getElementById('investResult').innerText = Math.round(fv).toLocaleString() + ' ₽';
}

// Запуск расчета при загрузке страницы
window.onload = calcInvest;
</script>

<?php include 'footer.php'; ?>