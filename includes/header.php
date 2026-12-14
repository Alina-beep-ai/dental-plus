<?php
// includes/header.php
// Подключается из index.php после обработки запроса и загрузки данных
// $pageTitle и $metaDescription могут быть заданы в подключаемой странице (pages/*.php)
// Если не заданы — используются значения по умолчанию.

$siteName = 'Дентал Плюс';
$defaultTitle = 'Стоматологическая клиника «Дентал Плюс» в Москве';
$defaultDescription = 'Современная стоматология полного цикла: терапия, хирургия, имплантация, ортодонтия и эстетика. Онлайн-запись 24/7, прозрачные цены, гарантия.';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle ?? $defaultTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription ?? $defaultDescription); ?>">

    <!-- Open Graph (по желанию, для соцсетей) -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($siteName); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle ?? $defaultTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($metaDescription ?? $defaultDescription); ?>">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ВЕРХНЯЯ ПОЛОСА -->
<div class="top-bar">
    <div class="container">
        <div class="top-contacts">
            <span>Москва, ул. Примерная, 10</span>
            <a href="tel:+74951234567">+7 (495) 123-45-67</a>
            <span>Ежедневно 09:00–21:00</span>
        </div>
        <div>
            <a href="index.php?page=login">Личный кабинет</a>
        </div>
    </div>
</div>

<!-- ШАПКА -->
<header>
    <div class="container header-main">
        <a href="index.php" class="logo">Дентал <span>Плюс</span></a>

        <nav class="main-nav" aria-label="Основная навигация">
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="index.php?page=services">Услуги</a></li>
                <li><a href="index.php?page=prices">Цены</a></li>
                <li><a href="index.php?page=doctors">Врачи</a></li>
                <li><a href="index.php?page=about">О клинике</a></li>
                <li><a href="index.php?page=article-implant">Статья</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="index.php?page=booking" class="btn btn-cta">Записаться онлайн</a>
        </div>
    </div>
</header>