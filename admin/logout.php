<?php
session_start();

// Удаляем все данные сессии
$_SESSION = [];

// Уничтожаем куки сессии, если они есть
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Уничтожаем сессию полностью
session_destroy();

// Перенаправляем на страницу входа
header("Location: login.php");
exit;
?>