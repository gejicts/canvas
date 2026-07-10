<?php
 include('../includes/config.php');

$notif = '';

// Проверка, был ли передан ID пользователя
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $customer = mysqli_fetch_assoc($result);
    } else {
        $notif = "не найдено";
    }
}

// Обработка отправки формы редактирования
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];

    // Обработка загрузки нового файла
    if ($_FILES['image']['name'] != "") {
        $target_dir = "../img/";  // Папка для хранения загруженных изображений
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if($check === false) {
            $notif = "Файл не является изображением.";
            $uploadOk = 0;
        }

        if ($_FILES["image"]["size"] > 5000000) {
            $notif = "Файл слишком большой. Максимальный размер - 5 МБ.";
            $uploadOk = 0;
        }

        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif" ) {
            $notif = "Разрешены только файлы JPG, JPEG, PNG и GIF.";
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            $notif = "Файл не был загружен.";
        } else {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $target_file; 
                $query = "UPDATE products SET 
                            name='$name', 
                            price='$price', 
                            image='$image', 
                            category='$category'
                WHERE id = '$id'";
                if (mysqli_query($conn, $query)) {
                    $notif = "Данные изменены";
                    header("Location: admin_index.php");
                  exit();
                }
            } else {
                $notif = "Ошибка при загрузке нового файла.";
            }
        }
    } else { // Если новое изображение не загружено
        $query = "UPDATE products SET 
                    name='$name', 
                    price='$price',
                    category='$category'
        WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            $notif = "Данные изменены";
            header("Location: admin_index.php");
          exit();
        }
    }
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
                <li><a href="admin_index.php">Товары</a></li>
                <li><a href="users.php">Пользователи</a></li>
                <li><a href="admin_orders.php">Заказы</a></li>
                <li><a href="questions.php">Вопросы</a></li>
            </ul>
        </nav>
    </header>

<body>
<section class="products">
    <h2>Редактирование</h2>

    <?php if (isset($customer)): ?>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $customer['id']; ?>">
            <label for="name">Название:</label>
            <input type="text" name="name" value="<?php echo $customer['name']; ?>" required><br><br>

            <label for="price">Цена:</label>
            <input type="text" name="price" value="<?php echo $customer['price']; ?>" required><br><br>

            <label for="image">Фото:</label>
            <input type="file" name="image" required><br><br>

            <label for="category">Категория:</label>
            <input type="text" name="category" value="<?php echo $customer['category']; ?>" required><br><br>

            <button type="submit" name="update">Сохранить</button>
        </form>
    <?php else: ?>
        <h2 class><?php echo $notif; ?></h2>
    <?php endif; ?>
    </section>
</body>

</html>