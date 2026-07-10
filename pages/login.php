<?php
session_start();
 include('../includes/config.php');

$error_message = "";


// Обработка логина 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $login = trim($_POST["email-log"]); 
    $password = $_POST["password-log"];

    if (empty($login) || empty($password)) {
        $error_message = "Пожалуйста, заполните логин и пароль.";
    } else {
        $stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $db_email, $hashed_password, $role);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['loggedin'] = true; 
                $_SESSION["id"] = $id;
                $_SESSION["email"] = $db_email;
                $_SESSION["role"] = $role;

                 if ($role == "admin") {
                    header("location: ../admin/admin_index.php");
                    exit();
                } else {
                    header("location: ../index.php");
                    exit();
                }

            } else {
                $error_message = "Неверный пароль.";
            }
        } else {
            $error_message = "Пользователь не найден.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                <a href="../pages/basket.php"><img src="../img/icon2.svg" alt="#"></a>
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

        <div class="login">
            <h1>Вход</h1>
            <?php if ($error_message && isset($_POST['login'])): ?>
                <div class="error notification"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <form class="form-login" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="email" name="email-log" placeholder="Почта" required><br>
                <input type="password" name="password-log" placeholder="Пароль" required><br>
                <button type="submit" class="btn" name="login">Войти</button><br><br>
                <a href="register.php">Зарегистрироваться</a>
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