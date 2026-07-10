<?php
    $host = "localhost";
    $user = "root";
    $passw = "root";
    $db_name = "furniture_shop";

    $conn = new mysqli($host, $user, $passw, $db_name);

    if ($conn -> connect_error) {
        die("Ошибка: " . $conn -> connect_error);
    }

  
    $conn->set_charset("utf8mb4"); 
?>