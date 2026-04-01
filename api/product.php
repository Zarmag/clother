<?php
require_once '../includes/config.php';
include '../templates/header.php'; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
SELECT p.*, c.name category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
WHERE p.id = ?
");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
    die("Товар не найден");
}

$sizes = json_decode($product['sizes'], true) ?? [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['name']) ?> — INBI2</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/styleoneproduct.css">

<style>

</style>

</head>
<body>



<section id="product">
  <div id="product_section">

    <!-- LEFT — фото -->
    <div id="product_left_box">
      <div class="product_image">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" 
             alt="<?= htmlspecialchars($product['name']) ?>" 
             id="mainImage">
      </div>
    </div>

    <!-- RIGHT — информация -->
<div id="product_right_box">
      
      <div class="product_info_block">
        <div class="category"><?= htmlspecialchars($product['category_name']) ?></div>
        <h1 class="product-name"><?= htmlspecialchars($product['name']) ?></h1>
      </div>

      <!-- Размеры -->
      <div class="product_info_block">
        <div class="size-title">Размер</div>
        <div class="sizes" id="sizesContainer">
          <?php foreach($sizes as $s): ?>
            <div class="size-btn" data-size="<?= htmlspecialchars($s) ?>">
              <?= strtoupper($s) ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Цена + кнопка -->
      <div class="product_info_block price-block">
    <div class="price">
        <?= number_format($product['price'], 0, '', ' ') ?> ₽
    </div>

    <?php if ($product['stock'] > 0): ?>
        <div id="add_buy" class="add-to-cart-btn" data-id="<?= $product['id'] ?>">
            Добавить в корзину
        </div>
    <?php else: ?>
        <div class="out-of-stock-btn">
            Нет в наличии
        </div>
    <?php endif; ?>
</div>

      <!-- Описание -->
      <div class="product_info_block">
        <div class="more-title">Описание</div>
        <div class="description">
          Минималистичная модель INBI2.<br>
          Базовый крой. Чистый дизайн. Без лишних деталей.<br>
          100% хлопок, плотность 240 г/м².
        </div>
      </div>

    </div>
  </div>
</section>



<?php include '../templates/footer.php'; ?>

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
// ================= PRODUCT DATA =================
const urlParams = new URLSearchParams(window.location.search);
const productId = Number(urlParams.get("id"));

const currentProduct = <?php echo json_encode($product, JSON_UNESCAPED_UNICODE); ?>;

if (currentProduct) {
    currentProduct.img = currentProduct.image_url || currentProduct.img;
    currentProduct.id  = Number(currentProduct.id); // гарантируем число
}

// ================= CART STATE =================
let cart = JSON.parse(localStorage.getItem('inbi2_cart')) || [];

// ================= DOM =================
const addBtn         = document.getElementById("add_buy");
const cartToggle     = document.getElementById('cartToggle');
const cartDrawer     = document.getElementById('cartDrawer');
const cartOverlay    = document.getElementById('cartOverlay');
const closeCartBtn   = document.getElementById('closeCart');
const cartItemsList  = document.getElementById('cartItems');
const subtotalSpan   = document.getElementById('subtotalAmount');
const cartCountSpan  = document.getElementById('cartCount');
const checkoutBtn    = document.getElementById('checkoutBtn');

// ================= STORAGE =================
function saveCart() {
    localStorage.setItem('inbi2_cart', JSON.stringify(cart));
}

// ================= UPDATE UI =================
function updateCartDisplay() {
    if (!cartItemsList) return;

    if (cart.length === 0) {
        cartItemsList.innerHTML = `<li class="empty-cart"><p>Корзина пуста</p></li>`;
    } else {
        cartItemsList.innerHTML = cart.map(item => `
            <li class="cart-item" data-id="${item.id}">
                <div class="cart-item-image">
                    <img src="${item.img}" alt="">
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-title">${item.name}</div>
                    <div class="cart-item-price">${Number(item.price).toLocaleString()} ₽</div>
                    <div>Количество: ${item.quantity}</div>
                    <button class="cart-item-remove">Удалить</button>
                </div>
            </li>
        `).join('');
    }

    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    if (subtotalSpan) subtotalSpan.textContent = total.toLocaleString() + " ₽";

    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (cartCountSpan) cartCountSpan.textContent = count;
}

// ================= ADD TO CART =================
function addToCart() {
    if (!currentProduct) {
        alert("Ошибка: товар не загружен");
        return;
    }

    if (currentProduct.stock <= 0) {
        alert("Товара нет в наличии");
        return;
    }

    const productId = Number(currentProduct.id);

    const existing = cart.find(item => Number(item.id) === productId);

    if (existing) {
        existing.quantity++;
    } else {
        cart.push({
            id:        productId,
            name:      currentProduct.name,
            price:     Number(currentProduct.price),
            img:       currentProduct.img,
            quantity:  1
        });
    }

    saveCart();
    updateCartDisplay();
    openCart();
}

// ================= REMOVE FROM CART =================
function removeFromCart(rawId) {
    const id = Number(rawId);

    console.log('[REMOVE] Пытаемся удалить ID:', id, typeof id);

    cart = cart.filter(item => {
        const itemId = Number(item.id);
        console.log('[COMPARE]', itemId, '!==', id, '→', itemId !== id);
        return itemId !== id;
    });

    saveCart();
    updateCartDisplay();
}

// ================= OPEN / CLOSE =================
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

// ================= CHECKOUT =================
function goToCheckout() {
    if (!cart.length) {
        alert("Корзина пуста");
        return;
    }
    window.location.href = "checkout.php";
}

// ================= EVENTS =================
if (addBtn) {
    addBtn.addEventListener("click", addToCart);
}

if (cartToggle) {
    cartToggle.addEventListener("click", e => {
        e.preventDefault();
        openCart();
    });
}

if (closeCartBtn) closeCartBtn.addEventListener("click", closeCart);
if (cartOverlay) cartOverlay.addEventListener("click", closeCart);

if (checkoutBtn) {
    checkoutBtn.addEventListener("click", goToCheckout);
}

// Делегированное удаление из корзины
document.addEventListener('click', e => {
    const btn = e.target.closest('.cart-item-remove');
    if (btn) {
        const item = btn.closest('.cart-item');
        if (item) {
            const id = item.dataset.id;
            removeFromCart(id);
        }
    }
});

document.addEventListener("keydown", e => {
    if (e.key === "Escape") closeCart();
});

// ================= INIT =================
updateCartDisplay();
</script>
</body>
</html>