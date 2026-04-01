<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
      .btn-primary {
    display: inline-block;
    padding: 16px 48px;
    background: #000;
    color: #FFF;
    text-decoration: none;
    font-size: 18px;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    border: none;
    transition: background 0.2s ease;
    cursor: pointer;
    font-family: 'Manrope', sans-serif;
}
.btn-primary:hover {
    background: #333;
}
    </style>
</head>
<body>
<?php $pageTitle = 'Главная'; ?>
<?php include 'templates/header.php'; ?>
<section id="hero">
  <div id="hero_section">
    <div id="info_hero">
      <div id="info_hero1">
        INBI
        <div id="info_hero12">Стиль — это способ рассказать о себе, не сказав ни слова</div>
      </div>

      <div id="img_main">
        <img src="/clother/assets/images/index/main.jpg" alt="Люди в одежде INBI2" id="img_people">
      </div>

      <div id="info_hero2">SHOP</div>
    </div>

    <div id="object_tovar">
            <img src="/clother/assets/images/index/tovar.jpg" alt="">
            <ul id="name_tovar">
                <li>Футболка Nigerfaxyi</li>
                <li>400₽</li>
            </ul>
        </div>   
  </div>
</section>

<section id="main">
    <div id="collection">
        <div id="name_year">WINTER</div>
        <div id="clother">
            <div id="case_clother">
                <div>                     <!-- первая колонка -->
                    <div class="card big">
                      <img src="/clother/assets/images/index/big.jpg" alt="">
                    </div>
                    <div class="card medium">
                      <img src="/clother/assets/images/index/medium.jpg" alt="">
                    </div>
                </div>
                <div>                     <!-- вторая колонка -->
                    <div class="card high">
                      <img src="/clother/assets/images/index/high1.jpg" alt="">
                    </div>
                    <div class="card little">
                      <img src="/clother/assets/images/index/little.jpg" alt="">
                  </div>
                </div>
                <div>                     <!-- третья колонка -->
                    <div class="card little">
                      <img src="/clother/assets/images/index/little2.jpg" alt="">
                    </div>
                    <div class="card high">
                      <img src="/clother/assets/images/index/high2.jpg" alt="">
                    </div>
                </div>
            </div>
            <div id="title">COLLECTION</div>
        </div>
    </div>
</section>

<section id="life">
    <div id="lifeblock">
        <div id="top_title_carts">IN REAL LIFE</div>
        <div id="middle_title_carts">How INBI2 looks outside the studio</div>
        <div id="main_carts">
            <div id="carts">
                <div>
                    <div class="img_carts" id="img_real1"><img src="/clother/assets/images/index/1.jpg" alt=""></div>
                    <div>
                        <div class="name_carts">Oversized hoodie</div>
                        <div class="kitchen_carts">Tailand</div>
                    </div>
                </div>
                <div>
                    <div class="img_carts" id="img_real2"><img src="/clother/assets/images/index/2.jpg" alt=""></div>
                    <div>
                        <div class="name_carts">Gunfuas</div>
                        <div class="kitchen_carts">China</div>
                    </div>
                </div>
                <div>
                    <div class="img_carts" id="img_real3"><img src="/clother/assets/images/index/3.jpg" alt=""></div>
                    <div>
                        <div class="name_carts">Landufago</div>
                        <div class="kitchen_carts">Russia</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section style="display: flex; justify-content: center; margin: -120px 0 180px;">
    <a href="/clother/api/products.php" class="btn-primary">К покупкам</a>
</section>

<div id="ai-chat" style="position:fixed; bottom:90px; right:20px; width:380px; background:#fff; border-radius:16px; box-shadow:0 12px 48px rgba(0,0,0,0.25); overflow:hidden; display:none; z-index:9999; font-family:'Manrope',sans-serif;">
  <div style="background:#000; color:#fff; padding:16px; text-align:center; font-weight:700; font-size:18px;">
    Стильный помощник INBI2
  </div>
  <div id="chat-messages" style="height:360px; overflow-y:auto; padding:16px; background:#f9f9f9;"></div>
  <div style="display:flex; padding:12px; border-top:1px solid #eee; background:#fff;">
    <input id="chat-input" type="text" placeholder="Спроси про размер, стиль, подарок..." style="flex:1; padding:12px 16px; border:1px solid #ddd; border-radius:24px; outline:none; font-size:15px;">
    <button id="send-btn" style="margin-left:12px; width:48px; height:48px; background:#000; color:#fff; border:none; border-radius:50%; font-size:20px; cursor:pointer; display:flex; align-items:center; justify-content:center;">
      →
    </button>
  </div>
</div>

<!-- Кнопка открытия/закрытия -->
<button id="chat-toggle-btn" style="position:fixed; bottom:20px; right:20px; width:64px; height:64px; background:#000; color:#fff; border:none; border-radius:50%; font-size:28px; cursor:pointer; box-shadow:0 8px 32px rgba(0,0,0,0.3); z-index:9998; transition:transform 0.2s;">
  💬
</button>




<script>
// ======== Настройки AI Berm ========
const API_KEY = "sk-UfHziH3bliGwkV6pBxcY4oaosoSE9cOHzx74d87nt1JqtTVT";  

const API_URL = "https://api.aiberm.com/v1/chat/completions";

const SYSTEM_PROMPT = `Ты — стильный и знающий консультант по одежде бренда INBI2.
Отвечай всегда коротко (3–8 предложений), вежливо, уверенно, с лёгким премиум-тоном, на русском.
Помогай выбрать размер, фасон, материал, сочетания.
Если не знаешь точно — честно говори "уточню у команды" или "посмотри таблицу размеров".
Используй 1–2 эмодзи за сообщение. Не навязывай покупку.`;

// ======== Загрузка и сохранение истории ========
const STORAGE_KEY = 'inbi2_chat_history';

function loadChatHistory() {
  const saved = localStorage.getItem(STORAGE_KEY);
  return saved ? JSON.parse(saved) : [];
}

function saveChatHistory(history) {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(history));
}

// ======== Функция запроса к AI ========
async function askAI(userMessage) {
  try {
    const response = await fetch(API_URL, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Authorization": `Bearer ${API_KEY}`
      },
      body: JSON.stringify({
        model: "gpt-4o-mini",
        messages: [
          { role: "system", content: SYSTEM_PROMPT },
          { role: "user", content: userMessage }
        ],
        temperature: 0.7,
        max_tokens: 300
      })
    });

    if (!response.ok) throw new Error(`Ошибка ${response.status}`);

    const data = await response.json();
    return data.choices[0].message.content.trim();

  } catch (err) {
    console.error("AI ошибка:", err);
    return "Извини, что-то пошло не так 😅 Попробуй ещё раз или пиши @egoora";
  }
}

// ======== Отправка и отображение ========
async function sendMessage() {
  const input = document.getElementById("chat-input");
  const messages = document.getElementById("chat-messages");

  const text = input.value.trim();
  if (!text) return;

  // Показываем сообщение пользователя
  messages.innerHTML += `
    <div style="margin:12px 0; text-align:right;">
      <span style="background:#000; color:#fff; padding:12px 18px; border-radius:20px; border-bottom-right-radius:4px; display:inline-block; max-width:80%; word-wrap:break-word; line-height:1.5;">
        ${text}
      </span>
    </div>
  `;
  input.value = "";

  messages.scrollTop = messages.scrollHeight;

  // Сохраняем в историю
  const history = loadChatHistory();
  history.push({ role: "user", content: text });
  saveChatHistory(history);

  // "Пишу..."
  const loading = document.createElement("div");
  loading.innerHTML = `
    <div style="margin:12px 0; text-align:left;">
      <span style="background:#e0e0e0; padding:12px 18px; border-radius:20px; border-bottom-left-radius:4px; display:inline-block;">
        Пишу...
      </span>
    </div>
  `;
  messages.appendChild(loading);
  messages.scrollTop = messages.scrollHeight;

  const answer = await askAI(text);

  loading.remove();

  // Показываем ответ AI
  messages.innerHTML += `
    <div style="margin:12px 0; text-align:left;">
      <span style="background:#f0f0f0; padding:12px 18px; border-radius:20px; border-bottom-left-radius:4px; display:inline-block; max-width:80%; word-wrap:break-word; line-height:1.5;">
        ${answer}
      </span>
    </div>
  `;
  messages.scrollTop = messages.scrollHeight;

  // Сохраняем ответ в историю
  history.push({ role: "assistant", content: answer });
  saveChatHistory(history);
}

// ======== Загрузка истории при открытии чата ========
function loadHistoryIntoChat() {
  const messages = document.getElementById("chat-messages");
  messages.innerHTML = ""; // очищаем перед загрузкой

  const history = loadChatHistory();
  history.forEach(msg => {
    if (msg.role === "user") {
      messages.innerHTML += `
        <div style="margin:12px 0; text-align:right;">
          <span style="background:#000; color:#fff; padding:12px 18px; border-radius:20px; border-bottom-right-radius:4px; display:inline-block; max-width:80%; word-wrap:break-word; line-height:1.5;">
            ${msg.content}
          </span>
        </div>
      `;
    } else if (msg.role === "assistant") {
      messages.innerHTML += `
        <div style="margin:12px 0; text-align:left;">
          <span style="background:#f0f0f0; padding:12px 18px; border-radius:20px; border-bottom-left-radius:4px; display:inline-block; max-width:80%; word-wrap:break-word; line-height:1.5;">
            ${msg.content}
          </span>
        </div>
      `;
    }
  });

  messages.scrollTop = messages.scrollHeight;
}

// События
document.getElementById("send-btn").addEventListener("click", sendMessage);
document.getElementById("chat-input").addEventListener("keypress", e => {
  if (e.key === "Enter") {
    e.preventDefault();
    sendMessage();
  }
});

// Открытие/закрытие чата + загрузка истории
document.getElementById("chat-toggle-btn").addEventListener("click", () => {
  const chat = document.getElementById("ai-chat");
  const isOpen = chat.style.display === "block";

  chat.style.display = isOpen ? "none" : "block";

  if (!isOpen) {
    loadHistoryIntoChat(); // загружаем историю при открытии
  }
});
</script>
<?php include 'templates/footer.php'; ?>
</body>
</html>
