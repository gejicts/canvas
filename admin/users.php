<?php
 include('../includes/config.php');

 $query = "SELECT * FROM users";
 $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель</title>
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
    <section class="products">
        <h1>Таблица пользователей</h1>
    <table>
        <thead>
            <tr>
                <td>id</td>
                <td>Имя</td>
                <td>Фамилия</td>
                <td>Почта</td>
                <td>Дата рождения</td>
            </tr>
        </thead>
        </tbody>
            <?php 
            if($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['surname'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['bdate'] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>
    </section>
</body>
</html>