<?php
session_start();
include 'db.php';

$message = '';

if (!isset($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login'])) {
        if ($_POST['admin_login'] == 'Admin26' && $_POST['admin_password'] == 'Demo20') {
            $_SESSION['admin'] = true;
        } else {
            $message = 'Неверный логин или пароль администратора';
        }
    }

    if (!isset($_SESSION['admin'])) {
        ?>
        <!DOCTYPE html>
        <html lang="ru">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Админ — Пассажирам.РФ</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
            <div class="page">
                <h1>Админ-панель</h1>
                <?php if ($message != '') { ?><p class="error"><?= $message ?></p><?php } ?>
                <form method="post">
                    <label>Логин</label>
                    <input type="text" name="admin_login" required>
                    <label>Пароль</label>
                    <input type="password" name="admin_password" required>
                    <button type="submit">Войти</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

if (isset($_POST['status']) && isset($_POST['app_id'])) {
    $app_id = $_POST['app_id'];
    $status = $_POST['status'];
    mysqli_query($connect, "UPDATE applications SET status='$status' WHERE id=$app_id");
    $message = 'Статус заявки обновлён';
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 3;
$offset = ($page - 1) * $limit;

$where = "WHERE 1=1";
if ($filter != '') {
    $where .= " AND a.status='$filter'";
}

$sql = "SELECT a.*, u.fio, u.login
    FROM applications a
    JOIN users u ON a.user_id = u.id
    $where
    ORDER BY a.$sort
    LIMIT $limit OFFSET $offset";
$list = mysqli_query($connect, $sql);

$total = mysqli_query($connect, "SELECT COUNT(*) as cnt FROM applications a $where");
$total_count = mysqli_fetch_assoc($total)['cnt'];
$pages = ceil($total_count / $limit);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ — Пассажирам.РФ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page">
        <h1>Админ-панель</h1>

        <?php if ($message != '') { ?>
            <p class="ok"><?= $message ?></p>
        <?php } ?>

        <form method="get" class="filters">
            <label>Фильтр по статусу</label>
            <select name="filter" onchange="this.form.submit()">
                <option value="">Все</option>
                <option value="Новая" <?= $filter == 'Новая' ? 'selected' : '' ?>>Новая</option>
                <option value="Идет обучение" <?= $filter == 'Идет обучение' ? 'selected' : '' ?>>Идет обучение</option>
                <option value="Обучение завершено" <?= $filter == 'Обучение завершено' ? 'selected' : '' ?>>Обучение завершено</option>
            </select>

            <label>Сортировка</label>
            <select name="sort" onchange="this.form.submit()">
                <option value="id" <?= $sort == 'id' ? 'selected' : '' ?>>По номеру</option>
                <option value="start_date" <?= $sort == 'start_date' ? 'selected' : '' ?>>По дате</option>
            </select>
        </form>

        <?php while ($row = mysqli_fetch_assoc($list)) { ?>
            <div class="card">
                <p><b>№<?= $row['id'] ?></b> — <?= $row['fio'] ?> (<?= $row['login'] ?>)</p>
                <p><?= $row['transport'] ?>, <?= date('d.m.Y', strtotime($row['start_date'])) ?>, <?= $row['payment'] ?></p>
                <p>Статус: <b><?= $row['status'] ?></b></p>
                <form method="post">
                    <input type="hidden" name="app_id" value="<?= $row['id'] ?>">
                    <select name="status">
                        <option value="Новая">Новая</option>
                        <option value="Идет обучение">Идет обучение</option>
                        <option value="Обучение завершено">Обучение завершено</option>
                    </select>
                    <button type="submit">Сохранить</button>
                </form>
            </div>
        <?php } ?>

        <div class="pages">
            <?php for ($i = 1; $i <= $pages; $i++) { ?>
                <a href="?page=<?= $i ?>&filter=<?= $filter ?>&sort=<?= $sort ?>"><?= $i ?></a>
            <?php } ?>
        </div>

        <a href="logout.php">Выйти</a>
    </div>
</body>
</html>
