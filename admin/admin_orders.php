<?php
 include('../includes/config.php'); // Подключение к базе данных

// Запрос для получения списка заказов
$query = "SELECT * FROM orders ORDER BY order_date DESC";
$result = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Заказы</title>
    <link rel="stylesheet" href="admin.css">
</head>
<header>
        <nav>
            <ul>
                <li><a href="../index.php">На сайт</a></li>
                <li><a href="admin_index.php">Товары</a></li>
                <li><a href="users.php">Пользователи</a></li>
                <li><a href="admin_orders.php">Заказы</a></li>
                <li><a href="questions.php">Вопросы</a></li>
            </ul>
        </nav>
    </header>
<body>
    <h1>Список заказов</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Имя</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Адрес</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['order_date'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['phone'] . "</td>";
                echo "<td>" . $row['address'] . "</td>";
                echo "<td>" . $row['total_amount'] . "</td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td><a href='view_order.php?id=" . $row['id'] . "'>Просмотреть</a></td>"; // Ссылка на страницу просмотра деталей заказа
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>