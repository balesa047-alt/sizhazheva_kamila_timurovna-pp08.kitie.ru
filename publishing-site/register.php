<?php
require 'includes/db.php';
require 'includes/header.php';

// Если форма отправлена (после JS-валидации)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $login = trim($_POST['login']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Хешируем пароль
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Вставляем в базу
    $stmt = $pdo->prepare("INSERT INTO users (full_name, login, email, password, role) 
                           VALUES (?, ?, ?, ?, 'user')");
    $stmt->execute([$fullName, $login, $email, $hash]);

    // Перенаправляем на вход
    header('Location: /login.php?registered=1');
    exit;
}
?>

<h2>Регистрация</h2>

<form id="registerForm" method="POST" action="">
    <div class="form-group">
        <label>ФИО</label>
        <input type="text" id="full_name" name="full_name" required>
    </div>
    <div class="form-group">
        <label>Логин</label>
        <input type="text" id="login" name="login" required>
    </div>
    <div class="form-group">
        <label>Email</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Пароль</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
        <label>Повтор пароля</label>
        <input type="password" id="password2" name="password2" required>
    </div>
    <div class="form-group">
        <label>
            <input type="checkbox" id="consent" name="consent" required>
            Согласен на обработку персональных данных
        </label>
    </div>
    <button type="submit">Зарегистрироваться</button>
</form>

<?php require 'includes/footer.php'; ?>