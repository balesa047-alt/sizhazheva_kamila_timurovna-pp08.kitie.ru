<?php
require 'includes/db.php';
require 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Успешный вход
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: /admin/');
        } else {
            header('Location: /dashboard.php');
        }
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>

<h2>Вход</h2>

<?php if ($error): ?>
    <div class="error-message" style="margin-bottom:15px;"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label>Логин</label>
        <input type="text" name="login" required>
    </div>
    <div class="form-group">
        <label>Пароль</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit">Войти</button>
</form>

<p style="margin-top:15px;">Нет аккаунта? <a href="/register.php">Зарегистрируйтесь</a></p>

<?php require 'includes/footer.php'; ?>