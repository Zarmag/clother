<?php
require_once '../includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product) die("Товар не найден");

$cloth_url = $product['image_url'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>AI Примерка — <?=htmlspecialchars($product['name'])?> | INBI2</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .tryon-page { max-width: 1200px; margin: 80px auto; padding: 0 20px; }
        .tryon-grid { display: flex; gap: 80px; align-items: flex-start; }
        .cloth-side { flex: 1; text-align: center; }
        .cloth-side img { width: 100%; max-width: 520px; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .upload-side { flex: 1; background: #fff; padding: 50px 40px; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); text-align: center; }
        #result { margin-top: 30px; max-width: 100%; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); display: none; }
        button { background:#000; color:#fff; padding:18px 40px; font-size:17px; border:none; border-radius:8px; cursor:pointer; margin-top:20px; }
        .loading { display:none; font-size:18px; color:#666; margin:30px 0; }
    </style>
</head>
<body>
<?php include '../templates/header.php'; ?>

<div class="tryon-page">
    <div class="tryon-grid">
        <!-- Левая сторона — одежда -->
        <div class="cloth-side">
            <h1><?=htmlspecialchars($product['name'])?></h1>
            <img src="<?=htmlspecialchars($cloth_url)?>" alt="">
            <p style="margin-top:20px; color:#666;">Эта вещь будет примерена на тебе</p>
        </div>

        <!-- Правая сторона — загрузка и результат -->
        <div class="upload-side">
            <h2>Загрузи своё фото</h2>
            <p>AI покажет реалистичную примерку за 9–30 секунд</p>

            <input type="file" id="modelPhoto" accept="image/*" hidden>
            <button onclick="document.getElementById('modelPhoto').click()">📸 Выбрать своё фото</button>

            <div id="status" style="margin:20px 0; min-height:24px;"></div>
            
            <button id="tryBtn" style="display:none;">🚀 Примерить с AI (FitRoom)</button>
            
            <div class="loading" id="loading">⏳ AI генерирует примерку...<br>Пожалуйста, подожди 9–30 секунд</div>
            
            <img id="result" alt="Результат примерки">
        </div>
    </div>
</div>

<script>
const modelInput = document.getElementById('modelPhoto');
const tryBtn = document.getElementById('tryBtn');
const statusEl = document.getElementById('status');
const loading = document.getElementById('loading');
const resultImg = document.getElementById('result');

let selectedFile = null;

modelInput.addEventListener('change', e => {
    selectedFile = e.target.files[0];
    if(selectedFile) {
        statusEl.textContent = `✓ Выбрано: ${selectedFile.name}`;
        tryBtn.style.display = 'block';
    }
});

tryBtn.addEventListener('click', async () => {
    if(!selectedFile) return alert('Сначала выбери своё фото');

    loading.style.display = 'block';
    tryBtn.style.display = 'none';
    resultImg.style.display = 'none';

    const formData = new FormData();
    formData.append('model_image', selectedFile);
    formData.append('product_id', <?= $product['id'] ?>);

    try {
        const res = await fetch('tryon-process.php', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if(data.success) {
            resultImg.src = data.image_url;
            resultImg.style.display = 'block';
        } else {
            alert('Ошибка: ' + (data.error || 'Попробуй другое фото'));
        }
    } catch(e) {
        alert('Ошибка сети');
    }

    loading.style.display = 'none';
    tryBtn.style.display = 'block';
});
</script>

<?php include '../templates/footer.php'; ?>
</body>
</html>