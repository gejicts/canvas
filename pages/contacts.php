<?php
session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/contacts.css">
    <link rel="icon" href="../img/favicon.png">
    <title>Каталог</title>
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
                    <a href="login.php"><img src="../img/icon1.svg" alt="#"></a>
                    <div class="profile-dropdown">
                        <img src="../img/icon2.svg" alt="#">
                        <div class="dropdown-content">
                            <p>Зерегистрируйтесь</p>
                           
                        </div>
                    </div>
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

    <main class="contacts-main">
        <section id="contacts">
            <h2>Контактная информация</h2>
            <div class="contacts-info">
                <div class="contact-item">
                    <h3>Наш адрес</h3>
                    <p>г. Москва, ул. Ленина, д. 1</p>
                </div>
                <div class="contact-item">
                    <h3>Телефон</h3>
                    <p>+7 (934) 643-63-85</p>
                    <p>+7 (926) 987-65-43</p>
                </div>
                <div class="contact-item">
                    <h3>Email</h3>
                    <p>canvascompany@gmail.com</p>
                    
                </div>
            </div>
        </section>
    </main>

    <div class="footer" id="footer">
    <div class="nav-footer">
          <a href="../index.php">Главная</a>
          <a href="../index.php#about-us">О компании</a>
          <a href="catalog.php">Каталог</a>
          <a href="login.php">Вход</a>
        </div>
        <div class="contacts">
          <h3>Чем мы можем помочь?</h3>
          <p>canvascompany@gmail.com</p>
          <p>+7 (934) 643-63-85</p>
        </div>
      </div>

</body>
</html>