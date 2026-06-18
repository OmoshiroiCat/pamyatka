<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $fio = $_POST['fio'];
    $birth_date = $_POST['birth_date'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    if (strlen($login) < 6) {
        $error = 'Логин минимум 6 символов (латиница и цифры)';
    } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $login)) {
        $error = 'Логин только латиница и цифры';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль минимум 6 символов';
    } elseif ($fio == '' || $birth_date == '' || $phone == '' || $email == '') {
        $error = 'Заполните все поля';
    } else {
        $check = mysqli_query($connect, "SELECT id FROM users WHERE login='$login'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Такой логин уже есть';
        } else {
            mysqli_query($connect, "INSERT INTO users (login, password, fio, birth_date, phone, email)
                VALUES ('$login', '$password', '$fio', '$birth_date', '$phone', '$email')");
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Пассажирам.РФ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page">
        <h1>Пассажирам.РФ</h1>
        <h2>Регистрация</h2>

        <?php if ($error != '') { ?>
            <p class="error"><?= $error ?></p>
        <?php } ?>

        <form method="post">
            <label>Логин</label>
            <input type="text" name="login" required>

            <label>Пароль</label>
            <input type="password" name="password" required>

            <label>ФИО</label>
            <input type="text" name="fio" required>

            <label>Дата рождения</label>
            <input type="date" name="birth_date" required>

            <label>Телефон</label>
            <input type="text" name="phone" required>

            <label>E-mail</label>
            <input type="email" name="email" required>

            <button type="submit">Зарегистрироваться</button>
        </form>

        <a href="login.php">Уже есть аккаунт? Войти</a>
    </div>
</body>
</html>
