<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['review_text'])) {
    $app_id = $_POST['application_id'];
    $text = $_POST['review_text'];
    mysqli_query($connect, "INSERT INTO reviews (application_id, user_id, text)
        VALUES ($app_id, $user_id, '$text')");
}

$apps = mysqli_query($connect, "SELECT * FROM applications WHERE user_id=$user_id ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — Пассажирам.РФ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page">
        <h1>Пассажирам.РФ</h1>
        <h2>Личный кабинет</h2>
        <p>Привет, <?= $_SESSION['login'] ?>!</p>

        <div class="slider">
            <img src="images/image.jpeg" class="slide" alt="">
            <img src="images/image (1).jpeg" class="slide" alt="">
            <img src="images/image (2).jpeg" class="slide" alt="">
            <img src="images/image (3).jpeg" class="slide" alt="">
            <button type="button" class="prev">Назад</button>
            <button type="button" class="next">Вперед</button>
        </div>

        <h3>Мои заявки</h3>
        <a href="application.php" class="btn-link">Подать новую заявку</a>

        <?php while ($app = mysqli_fetch_assoc($apps)) { ?>
            <div class="card">
                <p><b>Транспорт:</b> <?= $app['transport'] ?></p>
                <p><b>Дата:</b> <?= date('d.m.Y', strtotime($app['start_date'])) ?></p>
                <p><b>Оплата:</b> <?= $app['payment'] ?></p>
                <p><b>Статус:</b> <?= $app['status'] ?></p>

                <?php if ($app['status'] != 'Новая') { ?>
                    <form method="post">
                        <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                        <textarea name="review_text" placeholder="Ваш отзыв" required></textarea>
                        <button type="submit">Оставить отзыв</button>
                    </form>
                <?php } else { ?>
                    <p class="hint">Отзыв можно оставить после смены статуса администратором</p>
                <?php } ?>
            </div>
        <?php } ?>

        <a href="logout.php">Выйти</a>
    </div>

    <script>
        let num = 0;
        const slides = document.querySelectorAll('.slide');
        function showSlide(n) {
            slides.forEach(s => s.style.display = 'none');
            num = (n + slides.length) % slides.length;
            slides[num].style.display = 'block';
        }
        document.querySelector('.next').onclick = () => showSlide(num + 1);
        document.querySelector('.prev').onclick = () => showSlide(num - 1);
        setInterval(() => showSlide(num + 1), 3000);
        showSlide(0);
    </script>
</body>
</html>
