<?php
require_once '../includes/config.php';

// Простая защита (логин admin)
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

$uploadDir = '../assets/images/products/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Получаем категории
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name']);
    $price      = (float)$_POST['price'];
    $category_id= (int)$_POST['category_id'];
    $description= trim($_POST['description']);
    $color      = trim($_POST['color']);
    $material   = trim($_POST['material']);
    $stock      = (int)$_POST['stock'];
    $is_new     = isset($_POST['is_new']) ? 1 : 0;

    // Размеры
    $sizes = $_POST['sizes'] ?? [];
    $sizesJson = json_encode($sizes);

    // Загрузка фото
    $images = [];
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp) {
            if ($_FILES['images']['error'][$key] === 0) {
                $ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                $newName = uniqid('prod_') . '.' . $ext;
                $dest = $uploadDir . $newName;
                
                if (move_uploaded_file($tmp, $dest)) {
                    $images[] = '/assets/images/products/' . $newName;
                }
            }
        }
    }

    $image_url = $images[0] ?? null;           // главное фото
    $gallery   = json_encode(array_slice($images, 1)); // остальные

    $stmt = $pdo->prepare("
        INSERT INTO products 
        (name, price, category_id, description, color, material, sizes, image_url, gallery, stock, is_new)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name, $price, $category_id, $description, $color, $material,
        $sizesJson, $image_url, $gallery, $stock, $is_new
    ]);

    $newId = $pdo->lastInsertId();
    echo "<script>alert('Товар №$newId успешно добавлен!'); window.location.href='add-product.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить товар — INBI2 Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-form { max-width: 900px; margin: 40px auto; padding: 40px; background:#fff; border-radius:12px; box-shadow:0 10px 40px rgba(0,0,0,0.1); }
        input, textarea, select { width:100%; padding:12px; margin:8px 0 20px; border:1px solid #ddd; border-radius:6px; }
        label { font-weight:600; display:block; margin:15px 0 5px; }
        button { background:#000; color:#fff; padding:15px 40px; font-size:16px; border:none; border-radius:6px; cursor:pointer; }
    </style>
</head>
<body>
<a href="products.php" style="background:#3498db; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none; margin-left:20px;">
    Список товаров
</a>
<div style="position: fixed; top: 20px; right: 30px; z-index: 9999;">
    <a href="logout.php" 
       style="background: #c0392b; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 12px rgba(0,0,0,0.2); transition: all 0.2s;">
        Выйти
    </a>
</div>
<div class="admin-form">
    <h1>Добавить новый товар</h1>
    <form method="POST" enctype="multipart/form-data">

        <label>Название товара</label>
        <input type="text" name="name" required>

        <label>Цена (₽)</label>
        <input type="number" name="price" step="0.01" required>

        <label>Категория</label>
        <select name="category_id" required>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Цвет</label>
        <input type="text" name="color" placeholder="Белый, Чёрный, Серый...">

        <label>Материал</label>
        <input type="text" name="material" placeholder="100% хлопок, 80% хлопок 20% полиэстер...">

        <label>Описание</label>
        <textarea name="description" rows="6" placeholder="Подробное описание товара..."></textarea>

        <label>Размеры (выбери несколько)</label>
        <div style="display:flex;gap:15px;flex-wrap:wrap;margin-bottom:20px;">
            <?php foreach(['XS','S','M','L','XL','XXL'] as $s): ?>
                <label><input type="checkbox" name="sizes[]" value="<?= strtolower($s) ?>"> <?= $s ?></label>
            <?php endforeach; ?>
        </div>

        <label>Наличие (шт)</label>
        <input type="number" name="stock" value="10" required>

        <label><input type="checkbox" name="is_new"> Это новинка</label>

        <label>Фото товара (первое станет главным, можно несколько)</label>
        <input type="file" name="images[]" multiple accept="image/*" required>

        <button type="submit">Добавить товар</button>
    </form>
</div>

</body>
</html>