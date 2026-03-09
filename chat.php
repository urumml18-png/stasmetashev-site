<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Финансовый интеллект | Станислав Меташев</title>
    <style>
        /* ОСНОВНОЙ КОНТЕЙНЕР */
        #chatWidget {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 999999;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* КНОПКА ОТКРЫТИЯ (ОБЛАЧКО) */
        #chatButton {
            width: 70px;
            height: 70px;
            background: #ff4500;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(255, 69, 0, 0.4);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        #chatButton:hover { transform: scale(1.1); }

        /* ОКНО ЧАТА */
        #chatWindow {
            display: none; 
            width: 420px;
            height: 700px;
            background: #111111;
            border-radius: 25px;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.8);
            border: 1px solid #333;
            position: absolute;
            bottom: 90px;
            right: 0;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ШАПКА */
        #chatHeader {
            background: #1c1c1c;
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid #333;
        }
        #chatHeader img {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            margin-right: 15px;
            border: 2px solid #ff4500;
            object-fit: cover;
        }
        #chatHeader .status-box { display: flex; flex-direction: column; }
        #chatHeader .name { color: #fff; font-weight: 700; font-size: 17px; }
        #chatHeader .status { color: #4caf50; font-size: 13px; display: flex; align-items: center; gap: 6px; }
        #chatHeader .status::before { content: ''; width: 8px; height: 8px; background: #4caf50; border-radius: 50%; display: inline-block; }

        /* ЧАТ-ЗОНА */
        #chatMsgs {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
            background: #0a0a0a;
            scrollbar-width: thin;
            scrollbar-color: #333 #0a0a0a;
        }
        #chatMsgs::-webkit-scrollbar { width: 6px; }
        #chatMsgs::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }

        .msg {
            max-width: 85%;
            padding: 12px 18px;
            border-radius: 18px;
            font-size: 15px;
            line-height: 1.5;
        }
        .bot { background: #222; color: #e0e0e0; align-self: flex-start; border-bottom-left-radius: 2px; border: 1px solid #333; }
        .user { background: #ff4500; color: #fff; align-self: flex-end; border-bottom-right-radius: 2px; }

        /* БЫСТРЫЕ КНОПКИ (ЗЕЛЕНАЯ ЗОНА) */
        #quickBtns {
            padding: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            background: #141414;
            border-top: 1px solid #333;
        }
        .qBtn {
            background: rgba(255, 69, 0, 0.1);
            border: 1px solid #ff4500;
            color: #ff4500;
            padding: 7px 15px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .qBtn:hover { background: #ff4500; color: #fff; }

        /* ПОЛЕ ВВОДА + WHATSAPP */
        #chatInputArea {
            padding: 20px;
            background: #1c1c1c;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        #userInput {
            flex: 1;
            background: #222;
            border: 1px solid #444;
            color: #fff;
            padding: 12px 15px;
            border-radius: 12px;
            outline: none;
            font-size: 14px;
        }
        #sendBtn, #waBtn {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }
        #sendBtn { background: #ff4500; }
        #sendBtn:hover { background: #e63e00; }
        #waBtn { background: #25d366; }
        #waBtn:hover { background: #20ba5a; }

        /* ФОРМА ТЕЛЕФОНА */
        .call-card {
            background: #1a1a1a;
            border: 1px solid #ff4500;
            padding: 15px;
            border-radius: 15px;
            margin: 10px 0;
            width: 100%;
        }
        .call-card input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #444;
            background: #000;
            color: #fff;
        }
        .call-card button {
            width: 100%;
            background: #ff4500;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div id="chatWidget">
    <div id="chatWindow">
        <div id="chatHeader">
            <img src="https://i.postimg.cc/0jXmYmYm/avatar.jpg" alt="Станислав">
            <div class="status-box">
                <span class="name">Станислав Меташев</span>
                <span class="status">В сети</span>
            </div>
        </div>
        
        <div id="chatMsgs">
            <div class="msg bot">Здравствуйте! Я ваш финансовый консультант. Готов ответить на любые вопросы по управлению капиталом и инвестициям.</div>
        </div>
        
        <div id="quickBtns">
            <button class="qBtn" onclick="botAnswer('Про подушку')">Про подушку</button>
            <button class="qBtn" onclick="botAnswer('С чего начать?')">С чего начать?</button>
            <button class="qBtn" onclick="botAnswer('Получить КП')">Получить КП</button>
            <button class="qBtn" onclick="openCallForm()">Заказать звонок</button>
        </div>

        <div id="chatInputArea">
            <input type="text" id="userInput" placeholder="Напишите вопрос..." onkeypress="if(event.keyCode==13) processUserMessage()">
            
            <button id="waBtn" onclick="window.open('https://wa.me/79219356063', '_blank')" title="Написать в WhatsApp">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M12.031 6.172c-2.32 0-4.591 1.168-4.591 3.406 0 .502.115.985.326 1.404l.255.503L7.02 14.31l2.896-.742.485.281c.507.292 1.074.447 1.631.447 2.423 0 4.603-1.158 4.603-3.414 0-2.256-2.18-3.71-4.604-3.71zm0-1.672c3.275 0 6.276 2.019 6.276 5.382 0 3.363-3.001 5.086-6.276 5.086-.677 0-1.33-.105-1.947-.306l-3.321.85 1.012-3.235c-.319-.553-.489-1.18-.489-1.831 0-3.363 3.001-4.946 6.745-4.946z"/></svg>
            </button>

            <button id="sendBtn" onclick="processUserMessage()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
            </button>
        </div>
    </div>

    <div id="chatButton" onclick="toggleChat()">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="white">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H5.17L4 17.17V4h16v12z"/>
            <circle cx="8" cy="10" r="1.5"/><circle cx="12" cy="10" r="1.5"/><circle cx="16" cy="10" r="1.5"/>
        </svg>
    </div>
</div>

<script>
/**
 * ЭКСПЕРТНАЯ БАЗА ЗНАНИЙ (РАСШИРЕННАЯ)
 */
const BRAIN = [
    {
        keys: ["финансовая грамотность", "финграм", "грамотность", "что такое финансовая грамотность"],
        answer: "Финансовая грамотность — это критически важный навык управления личными денежными потоками. Она базируется на 4-х фундаментах:\n1. Контроль: Четкое понимание, куда уходит каждый рубль.\n2. Планирование: Умение ставить цели и достигать их через бюджет.\n3. Безопасность: Наличие резервного фонда (подушки).\n4. Рост: Инвестирование дельты (разницы между доходами и расходами) в активы.\nБез этих основ человек попадает в ловушку 'крысиных бегов', сколько бы он ни зарабатывал."
    },
    {
        keys: ["капитал", "что такое капитал", "создать капитал"],
        answer: "Капитал — это совокупность активов, которые приносят вам пассивный доход. В методологии Станислава мы делим его на типы:\n- Резервный (ликвидный запас на экстренный случай);\n- Консервативный (облигации, золото, защищающие от инфляции);\n- Доходный (акции, недвижимость, генерирующие основной рост);\n- Агрессивный (криптоактивы, венчур).\nВаша главная цель — вырастить такой объем капитала, чтобы доход от него полностью покрывал ваши жизненные потребности."
    },
    {
        keys: ["про подушку", "подушка безопасности", "резерв"],
        answer: "Финансовая подушка безопасности — это ваша личная страховая компания. \n- Правильный размер: от 6 до 12 месяцев ваших средних расходов. \n- Где хранить: Только в ликвидных инструментах (накопительные счета, короткие депозиты), доступ к которым есть 24/7. \n- Золотое правило: Подушка не предназначена для инвестиций. Это деньги для вашего спокойного сна и защиты от форс-мажоров."
    },
    {
        keys: ["с чего начать", "первые шаги"],
        answer: "Путь инвестора начинается не с покупки акций, а с наведения порядка. План действий:\n1. Оцифровка: Запишите все свои доходы, расходы и долги.\n2. Чистка: Закройте все потребительские кредиты и кредитные карты.\n3. Накопление: Сформируйте подушку хотя бы на 3 месяца.\n4. Стратегия: Определите свою риск-устойчивость и цель. \nТолько после этого мы открываем брокерский счет. Дисциплина важнее суммы на старте."
    },
    {
        keys: ["получить кп", "сотрудничество", "услуги"],
        answer: "Для получения детального коммерческого предложения на сопровождение вашего капитала, пожалуйста, нажмите кнопку 'Заказать звонок' и оставьте свой номер. Мы проведем первичный аудит и предложим стратегию под ваши цели."
    },
    {
        keys: ["сложный процент", "магия процентов"],
        answer: "Сложный процент — это 'восьмое чудо света'. Это процесс, когда доход за прошлый период прибавляется к основному капиталу и в следующем периоде вы получаете процент уже на бОльшую сумму. На горизонте 10-20 лет сложный процент способен превратить скромные ежемесячные вложения в многомиллионное состояние."
    },
    {
        keys: ["инфляция", "цены растут"],
        answer: "Инфляция — это скрытый враг вашего капитала. Если ваши деньги лежат в наличных или под низкий процент в банке, они ежегодно теряют покупательную способность. Единственный способ защититься — владеть активами, которые растут быстрее цен (бизнес-акции, золото, качественная недвижимость)."
    },
    {
        keys: ["активы", "пассивы"],
        answer: "Главное правило Кийосаки, которое мы применяем: Актив кладет деньги в ваш карман, пассив — вынимает их. Ваша задача — минимизировать пассивы (кредиты на гаджеты, дорогие авто в долг) и максимизировать активы (ценные бумаги, арендная недвижимость)."
    },
    {
        keys: ["золото", "металлы"],
        answer: "Золото — это вечный защитный актив. Оно не приносит дивидендов, но сохраняет стоимость в периоды геополитических кризисов и высокой инфляции. Рекомендуемая доля в сбалансированном портфеле: 5-10%."
    },
    {
        keys: ["крипта", "биткоин", "криптовалюта"],
        answer: "Криптоактивы — это инструмент с высокой волатильностью. Мы рассматриваем их как агрессивную часть портфеля. Они могут дать колоссальный рост, но из-за рисков их доля не должна превышать 3-7% от общего капитала."
    },
    {
        keys: ["налоги", "иис"],
        answer: "Инвестиции в России позволяют законно экономить на налогах. Через ИИС (Индивидуальный инвестиционный счет) вы можете либо вернуть 13% от вложенной суммы через налоговый вычет, либо полностью освободить прибыль от налогов. Это обязательный инструмент для каждого резидента РФ."
    },
    {
        keys: ["диверсификация", "риски"],
        answer: "Диверсификация — это единственный 'бесплатный обед' в финансах. Распределяя деньги по разным странам, валютам и секторам экономики, вы снижаете риск потери капитала. Если падает один сектор, другой его уравновешивает."
    },
    {
        keys: ["дивиденды", "купоны"],
        answer: "Дивиденды — это ваша доля в прибыли компании. Купоны — это процент за пользование вашими деньгами в облигациях. Это те самые 'денежные потоки', которые создают ваш пассивный доход."
    },
    {
        keys: ["ипотека", "кредиты"],
        answer: "Кредит — это покупка будущего за счет сегодняшних возможностей. Ипотека может быть инструментом (если ставка ниже инфляции и актив окупается), но потребительские кредиты — это финансовый яд."
    },
    {
        keys: ["фондовый рынок", "биржа"],
        answer: "Биржа — это место, где капитал перетекает от нетерпеливых к терпеливым. Это самый эффективный способ стать совладельцем крупнейших компаний мира с минимальным порогом входа."
    },
    {
        keys: ["недвижимость", "бетон"],
        answer: "Недвижимость — надежный, но низколиквидный актив. Она требует управления и налогов. В грамотном портфеле недвижимость должна дополнять ликвидные бумаги, а не заменять их."
    },
    {
        keys: ["мышление", "психология"],
        answer: "Психология инвестора важнее его интеллекта. Умение не продавать на панике и не покупать на эйфории — вот что создает богатство. Мы работаем не только с цифрами, но и с дисциплиной."
    },
    {
        keys: ["валюта", "доллар", "юань"],
        answer: "Хранить все деньги в одной валюте — опасно. Мы рекомендуем корзину валют, чтобы защититься от девальвации рубля. Сейчас актуально сочетание рубля, юаня и золота."
    },
    {
        keys: ["пенсия", "свое будущее"],
        answer: "Государственная пенсия — это риск. Личный пенсионный фонд, сформированный из активов — это гарантия. Чем раньше вы начнете, тем меньше усилий потребуется."
    }
];

// ЛОГИКА ИНТЕРФЕЙСА
function toggleChat() {
    const win = document.getElementById('chatWindow');
    win.style.display = (win.style.display === 'flex' ? 'none' : 'flex');
}

function addMessage(text, type) {
    const chatMsgs = document.getElementById('chatMsgs');
    const msgDiv = document.createElement('div');
    msgDiv.className = `msg ${type}`;
    msgDiv.innerHTML = text.replace(/\n/g, '<br>');
    chatMsgs.appendChild(msgDiv);
    chatMsgs.scrollTop = chatMsgs.scrollHeight;
}

// ФОРМА ЗВОНКА
function openCallForm() {
    const msgs = document.getElementById('chatMsgs');
    const card = document.createElement('div');
    card.className = 'call-card';
    card.innerHTML = `
        <strong style="color:#fff; display:block; margin-bottom:5px;">Заказать обратный звонок</strong>
        <p style="color:#aaa; font-size:12px; margin:0;">Оставьте ваш номер, и мы свяжемся с вами для консультации.</p>
        <input type="text" id="phoneInput" placeholder="+7 (___) ___-__-__">
        <button onclick="sendPhoneData()">Отправить заявку</button>
    `;
    msgs.appendChild(card);
    msgs.scrollTop = msgs.scrollHeight;
}

function sendPhoneData() {
    const phone = document.getElementById('phoneInput').value;
    if (phone.length < 10) {
        alert("Пожалуйста, введите корректный номер телефона.");
        return;
    }
    addMessage("Заявка на звонок: " + phone, "user");
    setTimeout(() => {
        addMessage("Ваш номер " + phone + " принят. Станислав свяжется с вами в ближайшее время.", "bot");
    }, 800);
}

function processUserMessage() {
    const input = document.getElementById('userInput');
    const rawText = input.value.trim();
    if (!rawText) return;

    addMessage(rawText, 'user');
    input.value = "";

    setTimeout(() => {
        const textLow = rawText.toLowerCase();
        let bestMatch = null;
        let maxScore = 0;

        for (let item of BRAIN) {
            for (let key of item.keys) {
                if (textLow.includes(key.toLowerCase())) {
                    if (key.length > maxScore) {
                        maxScore = key.length;
                        bestMatch = item.answer;
                    }
                }
            }
        }

        const finalResponse = bestMatch 
            ? bestMatch 
            : "Интересный вопрос. Чтобы я мог дать на него точный экспертный ответ, попробуйте уточнить формулировку или спросите про 'капитал', 'финграм' или 'подушку безопасности'. Также вы всегда можете заказать звонок Станиславу.";
        
        addMessage(finalResponse, 'bot');
    }, 600);
}

function botAnswer(val) {
    document.getElementById('userInput').value = val;
    processUserMessage();
}
</script>

</body>
</html>