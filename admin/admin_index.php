<?php
 include('../includes/config.php');

$notif = '';

//добавление новых данных
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Обработка загрузки файла
    $target_dir = "../img/"; // Папка для хранения загруженных изображений
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Проверка, является ли файл изображением
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check === false) {
        $notif = "Файл не является изображением.";
        $uploadOk = 0;
    }

    // Проверка размера файла (например, ограничение до 5 МБ)
    if ($_FILES["image"]["size"] > 5000000) {
        $notif = "Файл слишком большой. Максимальный размер - 5 МБ.";
        $uploadOk = 0;
    }

    // Разрешить только определенные типы файлов (jpg, png, jpeg, gif)
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        $notif = "Разрешены только файлы JPG, JPEG, PNG и GIF.";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        $notif = "Файл не был загружен.";
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $target_file; // Сохраняем путь к файлу в переменной
            $query = "INSERT INTO products SET 
                        name='$name', 
                        price='$price', 
                        image='$image', 
                        category='$category'";

            if (mysqli_query($conn, $query)) {
                $notif =  "Данные успешно добавлены";
                header("Location: admin_index.php");
                exit();
            } else {
                $notif = "Ошибка при добавлении данных: " . mysqli_error($conn);
            }
        } else {
            $notif = "Произошла ошибка при загрузке файла.";
        }
    }
}

//удаление
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM products WHERE id = '$id'");
    header("Location: admin_index.php");
    exit();
}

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
                <li><a href="#">Товары</a></li>
                <li><a href="users.php">Пользователи</a></li>
                <li><a href="admin_orders.php">Заказы</a></li>
                <li><a href="questions.php">Вопросы</a></li>
            </ul>
        </nav>
    </header>
<body>
<section class="new-data">
        <h1>Добавить новые данные:</h1>
    <form method="POST" action="" enctype="multipart/form-data">
    <label for="name">Название:</label><br>
        <input name="name" required><br><br>
        <label for="price">Цена:</label><br>
        <input name="price" required><br><br>
        <label for="image">Фото:</label><br>
        <input type="file" name="image" required><br><br>  
        <label for="category">Категория:</label><br>
        <input name="category" required><br><br>
        <input type="submit" value='Добавить'>
    </form>
    <h2 class><?php echo $notif; ?></h2>
    </section>
    <section class="products">
        <h1>Товары</h1>
    <table>
        <thead>
            <tr>
                <td>id</td>
                <td>Название</td>
                <td>Цена</td>
                <td>Фото</td>
                <td>Категория</td>
            </tr>
        </thead>
        </tbody>
            <?php 
            $query = "SELECT * FROM products";
            $result = mysqli_query($conn, $query) or die(mysqli_error($conn));
            if($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['name'] . "</td>";
                        echo "<td>" . $row['price'] . "</td>";
                        echo "<td><img src='" . $row['image'] . "' width='50'></td>";  // Используем тег <img>
                        echo "<td>" . $row['category'] . "</td>";
                        echo "<td> <a href='edit_products.php?id=" . $row['id'] . "'>Редактировать</a></td>"; 
                        echo "<td> <a href='?id=" . $row['id'] . "'>Удалить</a></td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>
</body>
</html>