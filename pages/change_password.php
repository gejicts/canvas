<?php
session_start();
include '../includes/config.php';

$error = '';
$success = '';

$id = $_SESSION['id'];
$query = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hash = $user['password'];
    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];
    $newConfirm = $_POST['new_password_confirm'];

    if (password_verify($oldPassword, $hash)) {
        if ($newPassword !== $newConfirm) {
            $error = 'Пароли не совпадают';
        } else {
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $query = "UPDATE users SET password='$newPasswordHash' WHERE id='$id'";
            if (mysqli_query($conn, $query)) {
                $success = 'Пароль успешно изменен!';
            } else {
                $error = 'Ошибка при изменении пароля: ' . mysqli_error($conn);
            }
        }
    } else {
        $error = 'Неправильный старый пароль';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Изменить пароль</title>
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
    <h1>Изменить пароль</h1>

    <?php if ($error): ?>
        <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-message"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="profile-form">
        <div class="profile-item">
            <label for="old_password">Старый пароль:</label>
            <input type="password" id="old_password" name="old_password" required>
        </div>
        <div class="profile-item">
            <label for="new_password">Новый пароль:</label>
            <input type="password" id="new_password" name="new_password" required>
        </div>
        <div class="profile-item">
            <label for="new_password_confirm">Подтвердите новый пароль:</label>
            <input type="password" id="new_password_confirm" name="new_password_confirm" required>
        </div>
        <button type="submit">Изменить пароль</button>
    </form>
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