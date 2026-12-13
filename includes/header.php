<?php
// header.php — с добавленным тегом main и возвращенной кнопкой "Войти"
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Стоматология «Дентал Плюс»</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="top-bar">
    <div class="container">
        <div class="top-contacts">
            <span>Работаем ежедневно 9:00–21:00</span>
        </div>
    </div>
</div>

<header>
    <div class="container header-main">
        <!-- Логотип теперь без ссылки, чтобы WAVE не ругался на "Redundant link" -->
        <div class="logo">Дентал<span>Плюс</span></div>
        
        <nav class="main-nav">
            <ul>
                <!-- Подсветка активного пункта меню -->
                <li><a href="index.php" class="<?= ($page == 'home') ? 'active' : '' ?>">Главная</a></li>
                <li><a href="index.php?page=services" class="<?= ($page == 'services') ? 'active' : '' ?>">Услуги</a></li>
                <li><a href="index.php?page=doctors" class="<?= ($page == 'doctors' || $page == 'doctor') ? 'active' : '' ?>">Врачи</a></li>
                <li><a href="index.php?page=prices" class="<?= ($page == 'prices') ? 'active' : '' ?>">Цены</a></li>
                <li><a href="index.php?page=about" class="<?= ($page == 'about') ? 'active' : '' ?>">О клинике</a></li>
                <li><a href="index.php?page=booking" class="<?= ($page == 'booking') ? 'active' : '' ?>">Запись</a></li>
            </ul>
        </nav>
        
        <div class="header-actions">
            <!-- ВОЗВРАЩЕНА КНОПКА ВХОДА -->
            <a href="index.php?page=login" class="btn btn-outline" style="margin-right: 10px;">Войти</a>
            <a href="index.php?page=booking" class="btn btn-primary">Записаться</a>
        </div>
    </div>
</header>

<main id="main-content">