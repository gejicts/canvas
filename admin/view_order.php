<?php
 include('../includes/config.php');

$order_id = $_GET['id']; // Получаем ID заказа из GET-параметра

// Запрос для получения информации о заказе
$query_order = "SELECT * FROM orders WHERE id = " . $order_id;
$result_order = mysqli_query($conn, $query_order) or die(mysqli_error($conn));
$order = mysqli_fetch_assoc($result_order);

// Запрос для получения товаров в заказе
$query_items = "SELECT oi.*, p.name AS product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $order_id;
$result_items = mysqli_query($conn, $query_items) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Детали заказа</title>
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
    <h1>Детали заказа #<?php echo $order['id']; ?></h1>

    <p><b>Дата заказа:</b> <?php echo $order['order_date']; ?></p>
    <p><b>Имя:</b> <?php echo $order['name']; ?></p>
    <p><b>Email:</b> <?php echo $order['email']; ?></p>
    <p><b>Телефон:</b> <?php echo $order['phone']; ?></p>
    <p><b>Адрес:</b> <?php echo $order['address']; ?></p>
    <p><b>Сумма заказа:</b> <?php echo $order['total_amount']; ?></p>
    <p><b>Статус:</b> <?php echo $order['status']; ?></p>

    <h2>Товары в заказе:</h2>

    <table>
        <thead>
            <tr>
                <th>Товар</th>
                <th>Количество</th>
                <th>Цена</th>
                <th>Сумма</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            while ($item = mysqli_fetch_assoc($result_items)) {
                $item_total = $item['quantity'] * $item['price'];
                $total += $item_total;
                echo "<tr>";
                echo "<td>" . $item['product_name'] . "</td>";
                echo "<td>" . $item['quantity'] . "</td>";
                echo "<td>" . $item['price'] . "</td>";
                echo "<td>" . $item_total . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><b>Итого:</b></td>
                <td><?php echo $total; ?></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>