<?php
session_start();
include '../includes/config.php';

$notif = '';

// Проверяем, передан ли ID пользователя в сессии
if (isset($_SESSION['id'])) {
    $id = $_SESSION['id'];

    $query = "SELECT * FROM users WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $customer = mysqli_fetch_assoc($result);
    } else {
        $notif = "Ошибка при запросе данных пользователя: " . mysqli_error($conn);
    }
} else {
    $notif = "ID пользователя не найден в сессии";
}

// Обработка отправки формы редактирования
if (isset($_POST['update'])) {
    // Получаем ID пользователя из сессии
    $id = $_SESSION['id'];
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $bdate = $_POST['bdate'];

    $query = "UPDATE users SET 
                name='$name', 
                surname='$surname', 
                email='$email', 
                bdate='$bdate'
            WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        $notif = "Данные пользователя успешно изменены!";
        // Обновляем информацию о пользователе после успешного обновления
        $query = "SELECT * FROM users WHERE id = '$id'";
        $result = mysqli_query($conn, $query);
        if ($result) {
            $customer = mysqli_fetch_assoc($result);
        }
    } else {
        $notif = "Ошибка при обновлении данных: " . mysqli_error($conn);
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактирование профиля</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="icon" href="../img/favicon.png">
</head>
<body>

<div class="header">
    <div class="icons">
        <div></div>
        <img src="../img/logo.svg" alt="Логотип">
        <?php
            if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                // Пользователь авторизован
                $email = htmlspecialchars($_SESSION["email"]);
                echo '
                <div class="profil">
                    <div class="profile-dropdown">
                        <div class="dropdown-content">
                            <p>Email: ' . $email . '</p>
                            <a class="logout" href="../logout.php">Выйти</a>
                        </div>
                    </div>
                </div>';
            } else {
                // Пользователь не авторизован
                echo '
                <div class="profil">
                    <a href="../pages/login.php"><img src="" alt="#"></a>
                    <a href="../pages/basket.php"><img src="" alt="#"></a>
                </div>';
            }
            ?>
    </div>
    <nav>
            <ul>
                <a href="../index.php"><li>Главная</li></a>
                <a href="../pages/catalog.php"><li>Каталог</li></a>
                <a href="../pages/contacts.php"><li>Контакты</li></a>
                <a href="../index.php"><li>О компании</li></a>
            </ul>
    </nav>
</div>

<div class="profile-container">
    <h1>Редактировать профиль</h1>

    <?php if ($notif): ?>
        <div class="notification"><?php echo $notif; ?></div>
    <?php endif; ?>

    <?php if (isset($customer)): ?>
        <form method="POST" action="" class="profile-form">
           
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($customer['id']); ?>">

            <div class="profile-item">
                <label for="name">Имя:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
            </div>

            <div class="profile-item">
                <label for="surname">Фамилия:</label>
                <input type="text" id="surname" name="surname" value="<?php echo htmlspecialchars($customer['surname']); ?>">
            </div>

            <div class="profile-item">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
            </div>

            <div class="profile-item">
                <label for="bdate">Дата рождения:</label>
                <input type="date" id="bdate" name="bdate" value="<?php echo htmlspecialchars($customer['bdate']); ?>">
            </div>
           <button type="submit" name="update">Сохранить</button>
        </form>
    <?php else: ?>
        <p class="error-message"><?php echo $notif; ?></p>
    <?php endif; ?>
</div>

<div class="footer">
    <div class="nav-footer">
        <a href="../index.php">Главная</a>
        <a href="../index.php#about-us">О компании</a>
        <a href="../pages/catalog.php">Каталог</a>
        <a href="../pages/register-login.php">Вход</a>
    </div>
    <div class="contacts">
        <h3>Чем мы можем помочь?</h3>
        <p>canvascompany@gmail.com</p>
        <p>+7 (934) 643-64-85</p>
    </div>
</div>

</body>
</html>
<?php
mysqli_close($conn);