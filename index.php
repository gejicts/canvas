<?php
session_start(); 
include 'includes/config.php';

$notif = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST["email"];
  $question = $_POST["question"];

  $sql = "INSERT INTO questions (email, question) VALUES ('$email', '$question')";

  if (mysqli_query($conn, $sql)) {
    $notif = 'Вопрос успешно отправлен!';
  } else {
      echo "Ошибка: " . mysqli_error($conn);
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="../img/favicon.png">
    <title>Canvas - магазин мебели</title>
</head>
<body>
<div class="header">
    <div class="icons">
        <div></div>
        <img src="img/logo.svg" alt="Логотип">
        <?php
            if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                // Пользователь авторизован
                $email = htmlspecialchars($_SESSION["email"]); 
                echo '
                <div class="profil">
                    <div class="profile-dropdown">
                        <a href="pages/profile.php"><img src="img/icon1.svg" alt="#"></a>
                        <div class="dropdown-content">
                            <p>Email: ' . $email . '</p>
                            <a class="logout" href="logout.php">Выйти</a>
                        </div>
                    </div>
                    <a href="pages/basket.php"><img src="img/icon2.svg" alt="#"></a>
                </div>';
            } else {
                // Пользователь не авторизован
                echo '
                <div class="profil">
                    <a href="pages/login.php"><img src="img/icon1.svg" alt="#"></a>
                    <div class="profile-dropdown">
                        <img src="img/icon2.svg" alt="#">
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
            <a href="index.php"><li>Главная</li></a>
            <a href="pages/catalog.php"><li>Каталог</li></a>
            <a href="pages/contacts.php"><li>Контакты</li></a>
            <a href="#about-us"><li>О компании</li></a>
        </ul>
    </nav>
</div>

  <div class="slider-container">
    <div class="slider">
      <div class="slide sl1" style="background-color: #EDEDED;">
        <div class="slide-content">
            <div>
                <h1>Мебель, которая делает жизнь удобнее</h1>
                <p>Наша мебель, созданная с любовью к деталям и вниманием к каждому, поможет вам создать неповторимый стиль вашего дома</p>
                <h2>Преобретай прямо сейчас</h2>
                <a class="btn-slide" href="pages/catalog.php">Купить</a>
            </div>
            <div class="slaide-img">
              <img src="img/slide1.png" alt="Изображение 1">
            </div>
        </div>
      </div>
      <div class="slide" style="background-color: #E9E3D7;">
        <div class="slide-content">
            <div>
                <h1>Качество, котормоу можно доверять</h1>
                <p>Canvas - это надежная и стильная мебель, созданная для вашего комфорта на долгие годы</p>
                <h2>Преобретай прямо сейчас</h2>
                <a class="btn-slide" href="pages/catalog.php">Купить</a>
            </div>
            <div class="slaide-img">
              <img src="img/slide2.png" alt="Изображение 2">
            </div>
        </div>
      </div>
      <div class="slide" style="background-color: #CEC6BE;">
        <div class="slide-content">
            <div>
                <h1>Стиль, который говорит за вас</h1>
                <p>Позволяющая воплотить ваши дизайнерские идеи и создать уникальный интерьер, отражающий вашу индивидуальность</p>
                <h2>Преобретай прямо сейчас</h2>
                <a class="btn-slide" href="pages/catalog.php">Купить</a>
            </div>
            <div class="slaide-img">
              <img src="img/slide3.png" alt="Изображение 3">
            </div>
        </div>
      </div>
    </div>

    <button class="slider-arrow slider-arrow-left">&#10094;</button>
    <button class="slider-arrow slider-arrow-right">&#10095;</button>
  </div>
    
  <div class="container-popular">
    <h1>Популярные виды мебели</h1>
    <div class="cards-fornitures">
        <div class="card" style="background-color: #F5F5F5;">
          <h2>Диваны</h2>
          <img class="card1-img" src="img/card1.png" alt="#">
        </div>
        <div class="card" style="background-color: #BDAFA4;">
          <h2>Кресла</h2>
          <img class="card2-img" src="img/card2.png" alt="#">
        </div>
        <div class="card" style="background-color: #E9E3D7;">
          <h2>Тумбы</h2>
          <img class="card3-img" src="img/card3.png" alt="#">
        </div>
    </div>
  </div>

  <div class="about-us" id="about-us">
    <h1>О нас</h1>
    <div class="content-us">
      <div class="card-us-1">
        <h2>Canvas - Ваш холст для жизни</h2>
        <img src="img/img-us.png" alt="">
      </div>
      <div class="card-us-2">
        <p>Мы создаем стильную современную мебель, сочетая минимализм, комфорт и качество для создания уютного дома. Наша команда предлагает широкий ассортимент, вдохновленный последними тенденциями дизайна, и использует только лучшие материалы. Мы верим, что мебель должна отражать вашу индивидуальность и соответствовать современному образу жизни. Canvas - это ваш партнер в создании идеального интерьера, сочетающего стиль, функциональность и доступность.</p>
      </div>
    </div>
  </div>


  <div class="accordion-body">
    <h1>Часто задаваемые вопросы</h1>
    <div class="accordion">
      <div class="container">
        <div class="label">Какие сроки изготовления мебели на заказ?
        </div>
        <div class="content2">Сроки изготовления мебели на заказ зависят от сложности проекта, используемых материалов и загруженности производства. Обычно этот процесс занимает от 2 до 6 недель. Точный срок вам сообщит менеджер после согласования всех деталей заказа и составления спецификации.
        </div>
      </div>
      <hr>
      <div class="container">
        <div class="label">Предоставляете ли вы гарантию на мебель?
        </div>
        <div class="content2">Да, на всю нашу мебель предоставляется гарантия. Срок гарантии составляет 12 месяцев с момента получения заказа. Гарантия распространяется на дефекты материалов и производственные недостатки.
        </div>
      </div>
      <hr>
      <div class="container">
        <div class="label">Как осуществляется доставка и сборка мебели?
        </div>
        <div class="content2">Мы осуществляем доставку мебели по Московской области. Стоимость доставки зависит от габаритов заказа и вашего местоположения. Вы можете выбрать доставку до подъезда или заказать услугу подъема на этаж. Сборку мебели вы можете осуществить самостоятельно, воспользовавшись инструкцией, либо заказать услугу профессиональной сборки у наших специалистов. Стоимость сборки рассчитывается индивидуально. 
        </div>
      </div>
      <hr>
      <div class="container">
        <div class="label">Можно ли увидеть мебель вживую перед заказом?
        </div>
        <div class="content2">Да, конечно! Вы можете посетить наш шоурум, расположенный по адресу г. Москва, ул. Ленина, д. 1. В нашем шоуруме представлены образцы наиболее популярных моделей и материалов. Рекомендуем предварительно позвонить нам, чтобы уточнить наличие интересующей вас модели.
        </div>
      </div>
      <hr>
      <div class="container">
        <div class="label">Какие способы оплаты вы принимаете?
        </div>
        <div class="content2">Мы принимаем оплату наличными, банковскими картами (Visa, Mastercard, Мир), а также банковским переводом на расчетный счет компании. При заказе мебели на заказ, как правило, требуется предоплата. Подробности об условиях оплаты уточняйте у менеджера.
        </div>
      </div>
      <hr>
    </div>
  </div>

    
<div class="question-form-container">
    <div class="question-form">
        <h2>Не увидели ответ на ваш вопрос? Задайте его нам и мы ответим</h2>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Ваш email" required>
            <textarea name="question" placeholder="Ваш вопрос" rows="3" required></textarea>
            <?php echo $notif; ?>
            <button type="submit">Отправить</button>
        </form>
    </div>
</div>

  <div class="footer" id="footer">
    <div class="nav-footer">
      <a href="index.php">Главная</a>
      <a href="#about-us">О компании</a>
      <a href="pages/catalog.php">Каталог</a>
      <a href="pages/register-login.php">Вход</a>
    </div>
    <div class="contacts">
      <h3>Чем мы можем помочь?</h3>
      <p>canvascompany@gmail.com</p>
      <p>+7 (934) 643-63-85</p>
    </div>
  </div>

      <script src="js/javascript.js"></script>
      <script src="js/accordion.js"></script>
</body>
</html>