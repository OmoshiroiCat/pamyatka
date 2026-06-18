<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $transport = $_POST['transport'];
    $start_date = $_POST['start_date'];
    $payment = $_POST['payment'];
    $user_id = $_SESSION['user_id'];

    if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $start_date)) {
        $error = 'Дата в формате ДД.ММ.ГГГГ';
    } else {
        $parts = explode('.', $start_date);
        $date_for_db = $parts[2] . '-' . $parts[1] . '-' . $parts[0];

        mysqli_query($connect, "INSERT INTO applications (user_id, transport, start_date, payment, status)
            VALUES ($user_id, '$transport', '$date_for_db', '$payment', 'Новая')");
        header('Location: cabinet.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявка — Пассажирам.РФ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page">
        <h1>Пассажирам.РФ</h1>
        <h2>Оформление заявки</h2>

        <?php if ($error != '') { ?>
            <p class="error"><?= $error ?></p>
        <?php } ?>

        <form method="post">
            <label>Вид транспорта</label>
            <select name="transport" required>
                <option value="автобус">Автобус</option>
                <option value="электробус">Электробус</option>
                <option value="трамвай">Трамвай</option>
            </select>

            <label>Дата начала (ДД.ММ.ГГГГ)</label>
            <input type="text" name="start_date" placeholder="01.09.2026" required>

            <label>Способ оплаты</label>
            <select name="payment" required>
                <option value="наличными">Наличными</option>
                <option value="переводом">Переводом</option>
            </select>

            <button type="submit">Отправить</button>
        </form>

        <a href="cabinet.php">В личный кабинет</a>
    </div>
</body>
</html>
