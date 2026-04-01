<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Получаем ID товара
$productId = (int)($_POST['product_id'] ?? 0);

if ($productId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Неверный ID товара']);
    exit;
}

// Получаем данные товара
$stmt = $pdo->prepare("SELECT image_url, name FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Товар не найден']);
    exit;
}

// === ФОРМИРУЕМ ПРАВИЛЬНЫЙ ПУТЬ К ФАЙЛУ ОДЕЖДЫ ===
$image_url = trim($product['image_url'] ?? '');

// Убираем всё лишнее из пути (../, ./, ведущие /clother/, ведущие слеши)
$image_url = preg_replace('#^(\./|\.\./|/clother/)+#i', '', $image_url);
$image_url = ltrim($image_url, '/');

// Полный физический путь на сервере
$clothPath = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/clother/' . $image_url;

// Проверяем существование файла
if (!file_exists($clothPath) || !is_readable($clothPath)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Файл одежды не найден или недоступен',
        'path' => $clothPath,
        'original_url' => $product['image_url']
    ]);
    exit;
}

// === Папка для временных файлов модели ===
$uploadDir = '../uploads/temp/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
    chmod($uploadDir, 0777);
}

$modelTmp = $_FILES['model_image']['tmp_name'] ?? '';
$modelName = $_FILES['model_image']['name'] ?? '';

if (empty($modelTmp) || $_FILES['model_image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Фото модели не загружено или ошибка загрузки']);
    exit;
}

// Сохраняем временный файл модели
$modelPath = $uploadDir . 'model_' . time() . '_' . uniqid() . '.jpg';
if (!move_uploaded_file($modelTmp, $modelPath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Не удалось сохранить фото модели']);
    exit;
}

// === CURL к FitRoom ===
$apiKey = FITROOM_API_KEY; // Убедись, что константа определена в config.php

$ch = curl_init('https://platform.fitroom.app/api/tryon/v2/tasks');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'X-API-KEY: ' . $apiKey,
        'Content-Type: multipart/form-data'
    ],
    CURLOPT_POSTFIELDS => [
        'cloth_image'  => new CURLFile($clothPath, mime_content_type($clothPath), basename($clothPath)),
        'model_image'  => new CURLFile($modelPath, mime_content_type($modelPath), basename($modelPath)),
        'cloth_type'   => 'upper',      // 'upper', 'lower', 'full_set' — подбери под товар
        'hd_mode'      => 'false'
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 60,
    CURLOPT_FOLLOWLOCATION => true
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// Удаляем временный файл модели
@unlink($modelPath);

if ($curlError) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'CURL ошибка: ' . $curlError]);
    exit;
}

if ($httpCode !== 200) {
    $errorMsg = 'Ошибка API FitRoom: ' . $httpCode;
    if ($httpCode === 401) $errorMsg .= ' — неверный API-ключ';
    if ($httpCode === 402) $errorMsg .= ' — недостаточно кредитов';
    if ($httpCode === 400) $errorMsg .= ' — некорректное фото (попробуй другое селфи)';

    http_response_code($httpCode);
    echo json_encode([
        'success' => false,
        'error' => $errorMsg,
        'response' => $response
    ]);
    exit;
}

// === Получаем task_id ===
$task = json_decode($response, true);
$taskId = $task['task_id'] ?? null;

if (!$taskId) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Не получен task_id от FitRoom']);
    exit;
}

// === Поллинг результата (максимум 90 секунд) ===
$maxAttempts = 45; // 90 сек / 2 сек
for ($i = 0; $i < $maxAttempts; $i++) {
    sleep(2);

    $ch = curl_init("https://platform.fitroom.app/api/tryon/v2/tasks/$taskId");
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER => ['X-API-KEY: ' . $apiKey],
        CURLOPT_RETURNTRANSFER => true
    ]);
    $res = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($res, true);

    if (isset($data['status'])) {
        if ($data['status'] === 'COMPLETED') {
            echo json_encode([
                'success' => true,
                'image_url' => $data['download_signed_url'] ?? $data['result_url'] ?? ''
            ]);
            exit;
        }

        if ($data['status'] === 'FAILED') {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $data['error'] ?? 'Неизвестная ошибка FitRoom'
            ]);
            exit;
        }
    }
}

// Таймаут
http_response_code(504);
echo json_encode(['success' => false, 'error' => 'Время ожидания истекло (90 сек)']);
?>