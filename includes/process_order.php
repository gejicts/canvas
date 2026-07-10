<?php
include('../includes/config.php');

header('Content-Type: application/json'); // Устанавливаем заголовок для JSON-ответа

$response = array('success' => false, 'message' => ''); // Массив для ответа

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $name = mysqli_real_escape_string($conn, $data['name']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $phone = mysqli_real_escape_string($conn, $data['phone']);
    $address = mysqli_real_escape_string($conn, $data['address']);
    $cart = $data['cart'];
    $total_amount = floatval($data['total_amount']);  // Преобразуем в число с плавающей точкой

    // 1. Вставляем данные в таблицу orders
    $sql_order = "INSERT INTO orders (name, email, phone, address, total_amount) VALUES ('$name', '$email', '$phone', '$address', $total_amount)";

    if (mysqli_query($conn, $sql_order)) {
        $order_id = mysqli_insert_id($conn); // Получаем ID только что созданного заказа

        // 2. Вставляем данные о товарах в таблицу order_items
        foreach ($cart as $item) {
            $product_id = mysqli_real_escape_string($conn, $item['productId']); // Используем productId из корзины
            $quantity = intval($item['quantity']);
            $price = floatval($item['product']['price']); // Берем цену из объекта товара
            //Исправленный запрос
            $sql_order_items = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, '$product_id', $quantity, $price)";
            if (!mysqli_query($conn, $sql_order_items)) {
                $response['message'] = "Ошибка при добавлении товаров в заказ: " . mysqli_error($conn);
                echo json_encode($response);
                exit; // Прекращаем выполнение скрипта при ошибке
            }
        }

        $response['success'] = true;
        $response['message'] = "Заказ успешно оформлен!";
    } else {
        $response['message'] = "Ошибка при оформлении заказа: " . mysqli_error($conn);
    }

    echo json_encode($response); // Отправляем JSON-ответ
} else {
    $response['message'] = "Неверный метод запроса.";
    echo json_encode($response);
}
?>