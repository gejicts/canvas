<?php
session_start(); 
include '../includes/config.php';

// Получаем email пользователя из сессии
$email = $_SESSION["email"];

// Запрос к базе данных для получения информации о пользователе
$query = "SELECT name, surname, bdate FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name = htmlspecialchars($row["name"]); 
    $surname = htmlspecialchars($row["surname"]); 
    $bdate = htmlspecialchars($row["bdate"]); 
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль пользователя</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="icon" href="img/favicon.png">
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
                        <a href="../pages/profile.php"><img src="../img/icon1.svg" alt="#"></a>
                        <div class="dropdown-content">
                            <p>Email: ' . $email . '</p>
                            <a class="logout" href="../logout.php">Выйти</a>
                        </div>
                    </div>
                    <a href="../pages/basket.php"><img src="../img/icon2.svg" alt="#"></a>
                </div>';
            } else {
                // Пользователь не авторизован
                echo '
                <div class="profil">
                    <a href="../pages/login.php"><img src="../img/icon1.svg" alt="#"></a>
                    <a href="../pages/basket.php"><img src="../img/icon2.svg" alt="#"></a>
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
        <h1>Личный кабинет</h1>
        <div class="profile-info">
            <div class="profile-item">
                <label>Имя:</label>
                <span><?php echo $name; ?></span>
            </div>
            <div class="profile-item">
                <label>Фамилия:</label>
                <span><?php echo $surname; ?></span>
            </div>
            <div class="profile-item">
                <label>Email:</label>
                <span><?php echo $email; ?></span>
            </div>
            <div class="profile-item">
                <label>Дата рождения:</label>
                <span><?php echo $bdate; ?></span>
            </div>
        </div>
        <a href="change_password.php"><button type="submit">Изменить пароль</button></a><br><br>
        <a href="edit_profile.php"><button type="submit">Редактировать профиль</button></a>
    </div>

<div class="footer">
    <div class="nav-footer">
    <a href="../index.php">Главная</a>
          <a href="../index.php#about-us">О компании</a>
          <a href="catalog.php">Каталог</a>
          <a href="register-login.php">Вход</a>
    </div>
    <div class="contacts">
        <h3>Чем мы можем помочь?</h3>
        <p>canvascompany@gmail.com</p>
        <p>+7 (934) 643-63-85</p>
    </div>
</div>

</body>
</html>