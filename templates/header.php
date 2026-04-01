<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'INBI2'; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header id="header">
    <div id="conteiner">
        <nav id="nav">
            <div id="info_nav1"><a href="/clother/index.php">INBI2</a></div>
            <ul id="info_nav2">
                <li><a href="/clother/api/products.php">SHOP</a></li>
                <li><a href="/clother/api/products.php"">NEW</a></li>
                <li><a href="/clother/api/products.php"">ABOUT</a></li>
            </ul>
            <div id="info_nav3">
                <a href="#">RU</a> / <a href="#">EN</a>  <a href="#" id="cartToggle" style="text-decoration: none; color: #000;">🛒 (<span id="cartCount">0</span>)</a>
            </div>
        </nav>
    </div>
</header>
