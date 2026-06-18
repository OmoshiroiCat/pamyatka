<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $result = mysqli_query($connect, "SELECT * FROM users WHERE login='$login' AND password='$password'");
    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['login'] = $row['login'];
        header('Location: cabinet.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Пассажирам.РФ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page">
        <h1>Пассажирам.РФ</h1>
        <h2>Вход</h2>

        <?php if ($error != '') { ?>
            <p class="error"><?= $error ?></p>
        <?php } ?>

        <form method="post">
            <label>Логин</label>
            <input type="text" name="login" required>

            <label>Пароль</label>
            <input type="password" name="password" required>

            <button type="submit">Войти</button>
        </form>

        <a href="register.php">Еще не зарегистрированы? Регистрация</a>
    </div>
</body>
</html>
