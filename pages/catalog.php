<?php
session_start(); 
include '../includes/config.php';

// Получение данных о товарах из базы данных
$products = array();
$sql = "SELECT id, name, price, image, category FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Преобразование данных в JSON для передачи в JavaScript
$products_json = json_encode($products, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/catalog.css">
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
                    $email = htmlspecialchars($_SESSION["email"]); // Получаем email пользователя из сессии и экранируем
                    echo '
                    <div class="profil">
                        <div class="profile-dropdown">
                            <a href="../pages/profile.php"><img src="../img/icon1.svg" alt="#"></a>
                            <div class="dropdown-content">
                                <p>Email: ' . $email . '</p>
                                <a class="logout" href="logout.php">Выйти</a>
                            </div>
                        </div>
                        <a href="basket.php"><img src="../img/icon2.svg" alt="#"></a>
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
                <a href="catalog.php"><li>Каталог</li></a>
                <a href="contacts.php"><li>Контакты</li></a>
                <a href="../index.php#about-us"><li>О компании</li></a>
            </ul>
        </nav>
    </div>

    <main class="catalog-main">
        <section id="catalog">
            <h2>Каталог товаров</h2>
            <div class="filter-container">
                <ul>
                    <li data-category="все" class="active">Все</li>
                    <li data-category="шкафы">Шкафы</li>
                    <li data-category="кресла">Кресла</li>
                    <li data-category="диваны">Диваны</li>
                    <li data-category="столы">Столы</li>
                    <li data-category="тумбы">Тумбы</li>
                </ul>
            </div>
            <div class="product-grid">
                <!-- Здесь будут динамически добавлены товары -->
            </div>
        </section>
    </main>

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
    <script>
    // Объявляем products и инициализируем его данными из PHP
    let products = <?php echo $products_json; ?>;

    document.addEventListener('DOMContentLoaded', () => {
        // Отображение товаров при загрузке страницы
        displayProducts(products);

        // Обновление счетчика в корзине при загрузке страницы
        updateCartCount();
    });
        // Обновление счетчика в корзине при загрузке страницы
        updateCartCount();
    </script>
</body>
</html>