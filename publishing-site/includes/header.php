<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Издательский дом</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="site-header">
    <a href="/index.php" class="logo-link" title="На главную">
        <img src="/logo/logo.png" alt="Логотип" class="logo">
    </a>
    <h1>Издательский дом</h1>
</header>

<nav class="vertical-menu">
    <a href="/index.php">Главная</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/dashboard.php">Личный кабинет</a>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="/admin/">Админ-панель</a>
        <?php endif; ?>
        <a href="/logout.php">Выход</a>
    <?php else: ?>
        <a href="/login.php">Вход</a>
        <a href="/register.php">Регистрация</a>
    <?php endif; ?>
</nav>

<main class="content">