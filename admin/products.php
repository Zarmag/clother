<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

// Удаление товара
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: products.php?msg=Товар удалён");
    exit;
}

// Обновление наличия
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stock'])) {
    $id    = (int)$_POST['id'];
    $stock = (int)$_POST['stock'];
    $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
    $stmt->execute([$stock, $id]);
    header("Location: products.php?msg=Наличие обновлено");
    exit;
}

// Получаем все товары
$stmt = $pdo->query("
    SELECT p.id, p.name, p.price, p.stock, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Товары — Админка INBI2</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: 'Manrope', sans-serif; background:#f8f8f8; }
        .admin-header {
            background:#111; color:#fff; padding:15px 30px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .container { max-width:1200px; margin:30px auto; padding:0 20px; }
        table { width:100%; border-collapse:collapse; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        th, td { padding:14px; text-align:left; border-bottom:1px solid #eee; }
        th { background:#f1f1f1; }
        .actions a { margin-right:12px; color:#e74c3c; text-decoration:none; font-weight:600; }
        .actions a:hover { text-decoration:underline; }
        .stock-input { width:80px; padding:6px; text-align:center; }
        .msg { background:#2ecc71; color:#fff; padding:12px; border-radius:6px; margin-bottom:20px; text-align:center; }
    </style>
</head>
<body>

<div class="admin-header">
    <h2>Управление товарами</h2>
    <div>
        <a href="add-product.php" style="color:#fff; margin-right:30px; text-decoration:none; font-weight:600;">+ Добавить товар</a>
        <a href="logout.php" style="background:#c0392b; color:#fff; padding:8px 18px; border-radius:6px; text-decoration:none;">
            Выйти
        </a>
    </div>
</div>

<div class="container">
    <?php if (isset($_GET['msg'])): ?>
        <div class="msg"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Наличие (шт)</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="6" style="text-align:center; padding:40px;">Товаров пока нет</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                        <td><?= number_format($p['price'], 0, '', ' ') ?> ₽</td>
                        <td>
                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <input type="number" name="stock" value="<?= $p['stock'] ?>" class="stock-input" min="0">
                                <button type="submit" name="update_stock" style="margin-left:8px; padding:6px 12px; background:#27ae60; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                                    Обновить
                                </button>
                            </form>
                        </td>
                        <td class="actions">
                            <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Удалить товар «<?= htmlspecialchars($p['name']) ?>»?')">Удалить</a>
                            <!-- Можно добавить позже: <a href="edit-product.php?id=<?= $p['id'] ?>">Редактировать</a> -->
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>