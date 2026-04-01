<?php
require_once '../includes/config.php';

// Получаем корзину из GET (закодирована в URL)
$cartJson = urldecode($_GET['cart'] ?? '[]');
$cart = json_decode($cartJson, true);

if (empty($cart)) {
    die("<h1>Корзина пуста</h1><p><a href='products.php'>Вернуться</a></p>");
}

// Обработка формы оформления
$success = false;
$orderCode = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();

    try {
        foreach ($cart as $item) {
            $id       = (int)($item['id'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 0);

            if ($id <= 0 || $quantity <= 0) continue;

            $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $stock = $stmt->fetchColumn();

            if ($stock === false || $stock < $quantity) {
                throw new Exception("Недостаточно товара ID $id");
            }

            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$quantity, $id]);
        }

        $pdo->commit();

        // Генерируем красивый код заказа
        $orderCode = 'ORD-' . date('Y') . '-' . str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT);

        $success = true;

        // Очищаем корзину на клиенте
        echo "<script>localStorage.removeItem('inbi2_cart');</script>";

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Оформление заказа — INBI2</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
    body { 
        font-family: 'Manrope', sans-serif; 
        background: #f8f8f8; 
        color: #000; 
        margin: 0;
    }
    .checkout-wrapper { 
        max-width: 900px; 
        margin: 80px auto; 
        padding: 40px; 
        background: #fff; 
        border-radius: 12px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
    }
    h1 { 
        text-align: center; 
        margin-bottom: 40px; 
        font-size: 32px; 
        font-weight: 600; 
        letter-spacing: 0.05em; 
    }
    .form-group { 
        margin-bottom: 20px; 
    }
    input, select { 
        width: 100%; 
        padding: 14px; 
        border: 1px solid #ddd; 
        border-radius: 6px; 
        font-size: 16px; 
        font-family: 'Manrope', sans-serif;
    }
    input:focus, select:focus { 
        outline: none; 
        border-color: #000; 
    }
    .btn-back, button { 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        padding: 14px 32px; 
        background: #000; 
        color: #fff; 
        text-decoration: none; 
        border: none; 
        border-radius: 8px; 
        font-weight: 600; 
        font-size: 16px; 
        cursor: pointer; 
        transition: all 0.3s ease; 
    }
    .btn-back:hover, button:hover { 
        background: #222; 
        transform: translateY(-2px); 
        box-shadow: 0 8px 24px rgba(0,0,0,0.2); 
    }
    .success-box { 
        text-align: center; 
        padding: 60px 20px; 
        background: #e8f5e9; 
        border-radius: 12px; 
    }
    .order-code { 
        font-size: 36px; 
        font-weight: bold; 
        color: #2e7d32; 
        margin: 20px 0; 
        letter-spacing: 2px; 
    }
    .error-box { 
        background: #ffebee; 
        padding: 40px; 
        border-radius: 12px; 
        text-align: center; 
        color: #c62828; 
    }
    .top-back { 
        margin-bottom: 40px; 
        text-align: left; 
    }
</style>
</head>
<body>

<div class="checkout-wrapper">

    <!-- Кнопка Назад вверху слева (всегда видна) -->
    <div class="top-back">
        <a href="javascript:history.back()" class="btn-back">
            ← Назад
        </a>
    </div>

    <?php if ($success): ?>
        <div class="success-box">
            <h1>Заказ успешно оформлен!</h1>
            <p style="font-size:20px; margin-bottom:20px;">Ваш код заказа:</p>
            <div class="order-code"><?= htmlspecialchars($orderCode) ?></div>
            <p style="font-size:18px; margin:30px 0;">
                Напишите мне в Telegram <strong>@egoora</strong> этот код,<br>
                и я подтвержу заказ и согласуем оплату/доставку.
            </p>
            <a href="products.php" class="btn-back">
                ← Вернуться в магазин
            </a>
        </div>

    <?php elseif ($error): ?>
        <div class="error-box">
            <h1>Ошибка</h1>
            <p style="font-size:18px; margin:20px 0;"><?= htmlspecialchars($error) ?></p>
            <a href="javascript:history.back()" class="btn-back">
                ← Назад
            </a>
        </div>

    <?php else: ?>
        <h1>Оформление заказа</h1>

        <form method="POST">
            <div class="form-group">
                <input type="text" name="name" placeholder="Ваше имя" required>
            </div>
            <div class="form-group">
                <input type="tel" name="phone" placeholder="Телефон" required>
            </div>
            <div class="form-group">
                <input type="text" name="address" placeholder="Адрес доставки">
            </div>
            <div class="form-group">
                <select name="payment" required>
                    <option value="">Способ оплаты</option>
                    <option value="telegram">Перевод на карту (по коду в Telegram)</option>
                </select>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 30px;">
                <a href="javascript:history.back()" class="btn-back" style="flex: 1; background: #333;">
                    ← Назад
                </a>
                <button type="submit" style="flex: 2;">
                    Завершить оформление
                </button>
            </div>
        </form>
    <?php endif; ?>

</div>
</body>
</html>