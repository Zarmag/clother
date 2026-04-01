


<?php
require_once '../includes/config.php'; // подключаем настройки БД
// Получаем все товары вместе со slug категории
$stmt = $pdo->query("
    SELECT p.*, c.slug AS category_slug
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id
");
$productsFromDB = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Преобразуем данные в формат, который ожидает твой JavaScript
$products = [];
foreach ($productsFromDB as $row) {
    // Декодируем JSON с размерами (если в БД они хранятся как JSON)
    $sizes = json_decode($row['sizes'], true) ?? [];
    
    $products[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => (float)$row['price'],
        'category' => $row['category_slug'] ?? 'other',
        'sizes' => $sizes,
        'isNew' => (bool)$row['is_new'],
        'img' => $row['image_url'], // путь к изображению, например "/assets/images/products/..."
        'stock'    => (int)$row['stock'],
    ];
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог товаров - INBI2</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- <link rel="stylesheet" href="../assets/css/catalog.css">
    <link rel="stylesheet" href="../assets/css/product.css"> -->
    <style>
        /* Стили для страницы товаров в стиле INBI2 */
        body {
            font-family: 'Manrope', Arial, sans-serif;
            background: #FFF;
            color: #000;
        }

        .products-page {
            margin-top: 88px;
            margin-bottom: 160px;
            padding: 80px 20px;
        }

        .products-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .catalog-header {
            margin-bottom: 60px;
        }

        .catalog-header h1 {
            font-size: 32px;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .catalog-controls {
            display: flex;
            gap: 30px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .search-block {
            flex: 1;
            min-width: 250px;
        }

        .search-block label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            letter-spacing: 0.05em;
        }

        .search-block input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #E0E0E0;
            font-size: 14px;
            font-family: 'Manrope', Arial, sans-serif;
            transition: border-color 0.2s ease;
        }

        .search-block input:focus {
            outline: none;
            border-color: #000;
        }

        .sort-block {
            min-width: 200px;
        }

        .sort-block label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            letter-spacing: 0.05em;
        }

        .sort-block select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #E0E0E0;
            font-size: 14px;
            font-family: 'Manrope', Arial, sans-serif;
            background: #FFF;
            cursor: pointer;
            transition: border-color 0.2s ease;
        }

        .sort-block select:focus {
            outline: none;
            border-color: #000;
        }

        .catalog-layout {
            display: flex;
            gap: 60px;
            align-items: flex-start;
        }

        .filters {
            width: 280px;
            flex-shrink: 0;
        }

        .filters h2 {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 30px;
        }

        .filter-group {
            border: none;
            padding: 0;
            margin-bottom: 30px;
        }

        .filter-group legend {
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.05em;
            margin-bottom: 15px;
            padding: 0;
        }

        .price-range {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .price-range label {
            font-size: 14px;
            font-weight: 400;
        }

        .price-range input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #E0E0E0;
            font-size: 14px;
            font-family: 'Manrope', Arial, sans-serif;
        }

        .price-range input:focus {
            outline: none;
            border-color: #000;
        }

        .size-options,
        .category-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .size-options label,
        .category-options label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 400;
            cursor: pointer;
        }

        .size-options input[type="checkbox"],
        .category-options input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #000;
        }

        .product-grid {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
        }

        .product-card {
            border: 1px solid #E0E0E0;
            background: #FFF;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            display: flex;
            flex-direction: column;
            height: 100%; 
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 4 / 5;
            overflow: hidden;
            background: #F5F5F5;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-title {
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.05em;
            margin: 20px 20px 8px;
            text-transform: uppercase;
            line-height: 1.4;
        }

        .product-price {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin: 0 20px 20px;
            color: #000;
        }

        .add-to-cart {
            margin: 0 20px 20px;
            padding: 12px;
            background: #000;
            color: #FFF;
            border: none;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.05em;
            cursor: pointer;
            transition: background 0.2s ease;
            font-family: 'Manrope', Arial, sans-serif;
            margin-top: auto;
        }

        .add-to-cart:hover {
            background: #333;
        }

        .pagination {
            margin-top: 60px;
            display: flex;
            justify-content: center;
        }

        .pagination ul {
            display: flex;
            list-style: none;
            gap: 10px;
            padding: 0;
        }

        .pagination a {
            padding: 10px 15px;
            border: 1px solid #E0E0E0;
            text-decoration: none;
            color: #000;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .pagination a:hover,
        .pagination a[aria-current="page"] {
            background: #000;
            color: #FFF;
            border-color: #000;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            margin: -1px;
            padding: 0;
            overflow: hidden;
            border: 0;
            clip: rect(0 0 0 0);
        }
        .price-range input {
            width: 100px; /* или другая подходящая ширина */
        }

        /* Стили корзины в стиле INBI2 */
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 999;
        }

        .cart-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .cart-drawer {
            position: fixed;
            top: 0;
            right: -420px;
            width: 420px;
            height: 100%;
            background: #FFF;
            box-shadow: -2px 0 8px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .cart-drawer.open {
            right: 0;
        }

        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px;
            border-bottom: 1px solid #E0E0E0;
        }

        .cart-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .close-cart {
            background: none;
            border: none;
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
            padding: 0;
            color: #000;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.2s ease;
        }

        .close-cart:hover {
            opacity: 0.6;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 20px 30px;
            list-style: none;
            margin: 0;
        }

        .cart-item {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid #E0E0E0;
        }

        .cart-item-image {
            width: 90px;
            height: 120px;
            background: #F5F5F5;
            flex-shrink: 0;
            overflow: hidden;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .cart-item-title {
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
            text-transform: uppercase;
            line-height: 1.4;
        }

        .cart-item-size {
            font-size: 12px;
            color: #6F6F6F;
            margin-bottom: 8px;
        }

        .cart-item-price {
            font-size: 16px;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 10px;
        }

        .cart-item-remove {
            background: none;
            border: 1px solid #E0E0E0;
            cursor: pointer;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.05em;
            color: #000;
            transition: all 0.2s ease;
            font-family: 'Manrope', Arial, sans-serif;
            margin-top: auto;
            width: fit-content;
        }

        .cart-item-remove:hover {
            border-color: #000;
            background: #F5F5F5;
        }

        .cart-footer {
            padding: 30px;
            border-top: 1px solid #E0E0E0;
        }

        .subtotal {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 20px;
        }

        .checkout-btn {
            width: 100%;
            padding: 16px;
            background: #000;
            color: #FFF;
            border: none;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.05em;
            cursor: pointer;
            text-transform: uppercase;
            transition: background 0.2s ease;
            font-family: 'Manrope', Arial, sans-serif;
        }

        .checkout-btn:hover {
            background: #333;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #6F6F6F;
        }

        .empty-cart p {
            font-size: 14px;
            letter-spacing: 0.05em;
        }

        @media (max-width: 1024px) {
            .catalog-layout {
                flex-direction: column;
            }

            .filters {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 20px;
            }

            .catalog-controls {
                flex-direction: column;
                align-items: stretch;
            }
        }

        /* Контейнер для кнопок */
.product-actions {
    display: flex;
    gap: 8px;
    margin: 0 20px 20px;
    margin-top: auto; /* прижимает к низу карточки */
}

/* Старая кнопка теперь занимает всё доступное место */
.add-to-cart {
    flex: 1;
    margin: 0; /* убираем старые margin-ы */
    /* остальные свойства остаются */
}

/* Новая маленькая кнопка AI */
.ai-button {
    width: 40px;
    height: 40px;
    padding: 0;
    background: #f0f0f0;
    color: #000;
    border: 1px solid #ccc;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s ease;
    font-family: 'Manrope', Arial, sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ai-button:hover {
    background: #ddd;
}

.add-to-cart {
    flex: 1;                     /* новая строка */
    margin: 0;                   /* убрали старые margin */
    padding: 12px;
    background: #000;
    color: #FFF;
    border: none;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.05em;
    cursor: pointer;
    transition: background 0.2s ease;
    font-family: 'Manrope', Arial, sans-serif;
}
.out-of-stock {
    flex: 1;
    margin: 0;
    padding: 12px;
    background: #ccc !important;
    color: #666 !important;
    border: none;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.05em;
    cursor: not-allowed;
    border-radius: 0; /* или как у тебя кнопки */
    text-transform: uppercase;
}
    </style>
</head>
<body>


<?php include '../templates/header.php'; ?>

<div class="products-page">
    <div class="products-container">
        <header class="catalog-header">
            <h1>Каталог товаров</h1>

            <div class="catalog-controls">
                <div class="search-block">
                    <label for="search-input">Поиск</label>
                    <input type="text" id="search-input" name="q" placeholder="Поиск товаров...">
                </div>

                <div class="sort-block">
                    <label for="sort-select">Сортировать:</label>
                    <select id="sort-select" name="sort">
                        <option value="popular">по популярности</option>
                        <option value="price_asc">по возрастанию цены</option>
                        <option value="price_desc">по убыванию цены</option>
                        <option value="newest">по новизне</option>
                    </select>
                </div>
            </div>
        </header>

        <div class="catalog-layout">
            <aside class="filters">
                <h2>Фильтры</h2>

                <fieldset class="filter-group">
                    <legend>Цена</legend>
                    <div class="price-range">
                        <label for="price-min">от</label>
                        <input type="number" id="price-min" name="price_min" min="0" placeholder="0">
                        <label for="price-max">до</label>
                        <input type="number" id="price-max" name="price_max" min="0" placeholder="10000">
                    </div>
                </fieldset>

                <fieldset class="filter-group">
                    <legend>Размер</legend>
                    <div class="size-options">
                        <label><input type="checkbox" name="size" value="xs"> XS</label>
                        <label><input type="checkbox" name="size" value="s"> S</label>
                        <label><input type="checkbox" name="size" value="m"> M</label>
                        <label><input type="checkbox" name="size" value="l"> L</label>
                        <label><input type="checkbox" name="size" value="xl"> XL</label>
                    </div>
                </fieldset>

                <fieldset class="filter-group">
                    <legend>Категория</legend>
                    <div class="category-options">
                        <label><input type="checkbox" name="category" value="t-shirts"> Футболки</label>
                        <label><input type="checkbox" name="category" value="hoodies"> Худи</label>
                        <label><input type="checkbox" name="category" value="pants"> Штаны</label>
                        <label><input type="checkbox" name="category" value="jackets"> Куртки</label>
                    </div>
                </fieldset>
            </aside>

            <main class="product-grid" id="product-grid">
                <!-- Товары будут вставляться сюда динамически -->
            </main>
        </div>

        <nav class="pagination" aria-label="Навигация по страницам">
            <ul>
                <li><a href="#" aria-current="page">1</a></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">...</a></li>
                <li><a href="#">10</a></li>
            </ul>
        </nav>
    </div>
</div>



    <!-- Оверлей (затемнение фона) -->
    <div class="cart-overlay" id="cartOverlay"></div>

    <!-- Выдвижная корзина -->
    <div class="cart-drawer" id="cartDrawer">
        <div class="cart-header">
            <h2>Your Bag</h2>
            <button class="close-cart" id="closeCart" aria-label="Закрыть корзину">✕</button>
        </div>

        <!-- Список товаров -->
        <ul class="cart-items" id="cartItems">
            <li class="empty-cart">
                <p>Корзина пуста</p>
            </li>
        </ul>

        <!-- Подвал корзины -->
        <div class="cart-footer">
            <div class="subtotal">
                <span>Subtotal</span>
                <span id="subtotalAmount">0 ₽</span>
            </div>
            <button class="checkout-btn" id="checkoutBtn">Checkout</button>
        </div>
    </div>

    <script>
const products = <?php echo json_encode($products, JSON_UNESCAPED_UNICODE); ?>;

let cart = JSON.parse(localStorage.getItem('inbi2_cart')) || [];

// ---------- Элементы управления ----------
const productGrid    = document.getElementById('product-grid');
const cartToggle     = document.getElementById('cartToggle');
const cartDrawer     = document.getElementById('cartDrawer');
const cartOverlay    = document.getElementById('cartOverlay');
const closeCartBtn   = document.getElementById('closeCart');
const cartItemsList  = document.getElementById('cartItems');
const subtotalSpan   = document.getElementById('subtotalAmount');
const cartCountSpan  = document.getElementById('cartCount');
const checkoutBtn    = document.getElementById('checkoutBtn');

// ---------- Элементы фильтрации ----------
const searchInput    = document.getElementById('search-input');
const sortSelect     = document.getElementById('sort-select');
const priceMin       = document.getElementById('price-min');
const priceMax       = document.getElementById('price-max');
const sizeCheckboxes = document.querySelectorAll('input[name="size"]');
const categoryCheckboxes = document.querySelectorAll('input[name="category"]');

// ---------- Состояние фильтров ----------
let currentFilters = {
    search: '',
    priceMin: 0,
    priceMax: Infinity,
    sizes: [],
    categories: []
};
let currentSort = 'popular';

// ---------- Debounce ----------
function debounce(func, delay) {
    let timeoutId;
    return function (...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func.apply(this, args), delay);
    };
}

// ---------- Фильтрация ----------
function filterProducts() {
    return products.filter(product => {
        // Поиск
        if (currentFilters.search && !product.name.toLowerCase().includes(currentFilters.search.toLowerCase())) {
            return false;
        }
        // Цена
        if (product.price < currentFilters.priceMin || product.price > currentFilters.priceMax) {
            return false;
        }
        // Размеры
        if (currentFilters.sizes.length > 0) {
            if (!product.sizes.some(size => currentFilters.sizes.includes(size))) {
                return false;
            }
        }
        // Категории
        if (currentFilters.categories.length > 0) {
            if (!currentFilters.categories.includes(product.category)) {
                return false;
            }
        }
        return true;
    });
}

// ---------- Сортировка ----------
function sortProducts(productsArray) {
    const sorted = [...productsArray];
    switch (currentSort) {
        case 'price_asc':
            sorted.sort((a, b) => a.price - b.price);
            break;
        case 'price_desc':
            sorted.sort((a, b) => b.price - a.price);
            break;
        case 'newest':
            sorted.sort((a, b) => (b.isNew ? 1 : 0) - (a.isNew ? 1 : 0));
            break;
        case 'popular':
        default:
            // оставляем как есть
            break;
    }
    return sorted;
}

// ---------- Сбор значений фильтров из DOM ----------
function collectFilters() {
    // Поиск
    currentFilters.search = searchInput.value;

    // Цена
    const min = parseFloat(priceMin.value);
    const max = parseFloat(priceMax.value);
    currentFilters.priceMin = isNaN(min) || min < 0 ? 0 : min;
    currentFilters.priceMax = isNaN(max) || max < 0 ? Infinity : max;

    // Размеры
    currentFilters.sizes = Array.from(sizeCheckboxes)
        .filter(cb => cb.checked)
        .map(cb => cb.value);

    // Категории
    currentFilters.categories = Array.from(categoryCheckboxes)
        .filter(cb => cb.checked)
        .map(cb => cb.value);
}

// ---------- Обновление каталога ----------
function updateCatalog() {
    const filtered = filterProducts();
    const sorted = sortProducts(filtered);
    renderProducts(sorted);
}

// ---------- Отрисовка товаров ----------
function renderProducts(list) {
    if (!productGrid) return;

    if (!list || list.length === 0) {
        productGrid.innerHTML = "<p style='text-align:center; padding:40px;'>Нет товаров</p>";
        return;
    }

    productGrid.innerHTML = list.map(p => `
        <article class="product-card">
            <a href="product.php?id=${p.id}" style="text-decoration:none;color:inherit">
                <div class="product-image">
                    <img src="${p.img}" alt="">
                </div>
                <h3 class="product-title">${p.name}</h3>
            </a>

            <div class="product-price">${Number(p.price).toLocaleString()} ₽</div>

            <div class="product-actions">
                ${p.stock > 0 ? `
                    <button class="add-to-cart" data-id="${p.id}">В корзину</button>
                ` : `
                    <button class="out-of-stock" disabled>Нет в наличии</button>
                `}
                <button class="ai-button" data-id="${p.id}">AI</button>
            </div>
        </article>
    `).join("");
}

// ---------- Корзина ----------
function saveCart() {
    localStorage.setItem('inbi2_cart', JSON.stringify(cart));
}

function updateCartDisplay() {
    if (!cartItemsList) return;

    if (cart.length === 0) {
        cartItemsList.innerHTML = `<li class="empty-cart"><p>Корзина пуста</p></li>`;
    } else {
        cartItemsList.innerHTML = cart.map(item => `
            <li class="cart-item" data-id="${item.id}">
                <div class="cart-item-image"><img src="${item.img}" alt=""></div>
                <div class="cart-item-details">
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-price">${Number(item.price).toLocaleString()} ₽</div>
                    <div>Количество: ${item.quantity}</div>
                    <button class="cart-item-remove">Удалить</button>
                </div>
            </li>
        `).join('');
    }

    const total = cart.reduce((s, i) => s + i.price * i.quantity, 0);
    if (subtotalSpan) subtotalSpan.textContent = total.toLocaleString() + " ₽";

    const count = cart.reduce((s, i) => s + i.quantity, 0);
    if (cartCountSpan) cartCountSpan.textContent = count;
}

function addToCart(productId) {
    productId = Number(productId);
    const product = products.find(p => Number(p.id) === productId);
    if (!product) return;

    if (product.stock <= 0) {
        alert("Товара нет в наличии");
        return;
    }

    const existing = cart.find(i => Number(i.id) === productId);

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            id: Number(product.id),
            name: product.name,
            price: Number(product.price),
            img: product.img,
            quantity: 1
        });
    }

    saveCart();
    updateCartDisplay();
}

function removeFromCart(rawId) {
    const id = Number(rawId);
    cart = cart.filter(item => Number(item.id) !== id);
    saveCart();
    updateCartDisplay();
}

function openCart() {
    if (cartDrawer) cartDrawer.classList.add("open");
    if (cartOverlay) cartOverlay.classList.add("open");
    document.body.style.overflow = "hidden";
}

function closeCart() {
    if (cartDrawer) cartDrawer.classList.remove("open");
    if (cartOverlay) cartOverlay.classList.remove("open");
    document.body.style.overflow = "";
}

// ---------- Обработчики событий ----------
// Поиск
searchInput.addEventListener('input', () => {
    collectFilters();
    updateCatalog();
});

// Сортировка
sortSelect.addEventListener('change', () => {
    currentSort = sortSelect.value;
    updateCatalog();
});

// Чекбоксы размеров
sizeCheckboxes.forEach(cb => cb.addEventListener('change', () => {
    collectFilters();
    updateCatalog();
}));

// Чекбоксы категорий
categoryCheckboxes.forEach(cb => cb.addEventListener('change', () => {
    collectFilters();
    updateCatalog();
}));

// Поля цены с debounce
const debouncedUpdate = debounce(() => {
    collectFilters();
    updateCatalog();
}, 300);

priceMin.addEventListener('input', debouncedUpdate);
priceMax.addEventListener('input', debouncedUpdate);

// Клики по кнопкам
document.addEventListener('click', e => {
    if (e.target.matches('.add-to-cart')) {
        addToCart(e.target.dataset.id);
    }

    if (e.target.matches('.ai-button')) {
        const id = e.target.dataset.id;
        window.location.href = `ai-tryon.php?id=${id}`;
    }

    const removeBtn = e.target.closest('.cart-item-remove');
    if (removeBtn) {
        const item = removeBtn.closest('.cart-item');
        if (item) removeFromCart(item.dataset.id);
    }
});

if (cartToggle) cartToggle.addEventListener('click', e => { e.preventDefault(); openCart(); });
if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
if (cartOverlay) cartOverlay.addEventListener('click', closeCart);

if (checkoutBtn) {
    checkoutBtn.addEventListener('click', () => {
        if (!cart.length) {
            alert("Корзина пуста");
            return;
        }

        // Проверка наличия
        let canCheckout = true;
        let missingItems = [];

        cart.forEach(item => {
            const product = products.find(p => Number(p.id) === Number(item.id));
            if (!product || product.stock < item.quantity) {
                canCheckout = false;
                missingItems.push(product ? product.name : `Товар ID ${item.id}`);
            }
        });

        if (!canCheckout) {
            alert("Некоторых товаров не хватает на складе!\n\n" + 
                  missingItems.map(name => `— ${name}`).join('\n') + 
                  "\n\nУменьшите количество или удалите товар.");
            return;
        }

        const cartEncoded = encodeURIComponent(JSON.stringify(cart));
        window.location.href = `checkout.php?cart=${cartEncoded}`;
    });
}

document.addEventListener('keydown', e => {
    if (e.key === "Escape") closeCart();
});

// ---------- Инициализация ----------
renderProducts(products);
updateCartDisplay();
</script>
    <?php include '../templates/footer.php'; ?>
</body>
</html>
