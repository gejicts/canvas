<?php
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/basket.css">
    <link rel="icon" href="../img/favicon.png">
    <title>Корзина</title>
</head>
<body>
    <div class="header">
        <div class="icons">
            <div></div>
            <img src="../img/logo.svg" alt="Логотип">
            <?php
                if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                    // Пользователь авторизован
                    $email = htmlspecialchars($_SESSION["email"]); // Получаем email пользователя из сессии и экранируем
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
                        <a href="register-login.php"><img src="../img/icon1.svg" alt="#"></a>
                        <a href="basket.php"><img src="../img/icon2.svg" alt="#"></a>
                    </div>';
                }
                ?>
        </div>
        <nav>
            <ul>
                <a href="../index.php"><li>Главная</li></a>
                <a href="catalog.php"><li>Каталог</li></a>
                <a href="contacts.php"><li>Контакты</li></a>
                <a href="../index.php#about-us"><li>О компании</li></a>
            </ul>
        </nav>
    </div>

    <main class="container-basket"> 
        <section id="cart-items">
            <h1>Товары в корзине</h1>
            <div id="cart-list">
                


                <p id="empty-cart-message">Корзина пуста.</p>
            </div>
        </section>

        <section id="cart-summary">
            <h3>Итого: <span id="cart-total">0</span> ₽</h3>
            <button id="checkout-button" disabled>Оформить заказ</button>
        </section>
    </main>

    <!-- Модальное окно -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Оформление заказа</h2>

        <form id="orderForm">
            <div class="form-group">
                <label for="name">Имя:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="address">Адрес доставки:</label>
                <textarea id="address" name="address" rows="4" required></textarea>
            </div>
            <button type="submit">Подтвердить заказ</button>
        </form>
    </div>
</div>


    <div class="footer" id="footer">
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
      <script src="../js/basket.js"></script>
      <script src="../js/modal.js"></script>
    <script>
        displayCart();
    </script>
</body>
</html>