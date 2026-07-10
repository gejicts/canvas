<?php
session_start();
 include('../includes/config.php');

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password-reg'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $bdate = trim($_POST['bdate']);
    $confirm = $_POST['password-reg2'];


    if (empty($password) || empty($name) || empty($email) || empty($bdate) || empty($confirm)) {
        $error_message = "Пожалуйста, заполните все поля.";
    } else {
      if ($password != $confirm) {
            $error_message = "Пароли не совпадают.";
        } else {

        $query = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $error_message = "Пользователь с таким логином уже существует.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users SET 
                      password='$hashed_password', 
                      name='$name', 
                      email='$email',
                      bdate='$bdate'";

            if (mysqli_query($conn, $query)) {
                $error_message = "Регистрация прошла успешно!";
            } else {
                $error_message = "Ошибка при регистрации: " . mysqli_error($conn);
            }
        }
    }
}}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/registr.css">
    <link rel="icon" href="../img/favicon.png">
    <title>Вход/Регистрация</title>
</head>
<body>
    <div class="header">
        <div class="icons">
            <div></div>
            <img src="../img/logo.svg" alt="Логотип">
            <div class="profil">
               
            </div>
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

    <div class="container-boxes">

        <div class="registration">
            <h1>Регистрация</h1>
            <?php if ($error_message && isset($_POST['register'])): ?>
                <div class="error notification"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <form class="form-registration" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="text" name="name" placeholder="Имя" required><br>
                <input type="email" name="email" placeholder="Почта" required><br>
                <input type="date" name="bdate" value="Дата рождения" required><br>
                <input type="password" name="password-reg" placeholder="Пароль" required><br>
                <input type="password" name="password-reg2" placeholder="Повтор пароль" required><br>
                <button type="submit" class="btn" name="register">Зарегистрироваться</button>
            </form>
        </div>

    </div>

    <div class="footer" id="footer">
        <div class="nav-footer">
            <a href="../index.php">Главная</a>
            <a href="../index.php">О компании</a>
            <a href="../pages/catalog.php">Каталог</a>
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