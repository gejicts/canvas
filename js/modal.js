// Получаем элементы модального окна и кнопки
const modal = document.getElementById("orderModal");
const btn = document.getElementById("checkout-button");
const span = document.querySelector(".close");

// При нажатии на кнопку открываем модальное окно
btn.onclick = function () {
    modal.style.display = "block";
}

// При нажатии на элемент <span> (x) закрываем модальное окно
span.onclick = function () {
    modal.style.display = "none";
}

// При нажатии в любое место вне модального окна закрываем его
window.onclick = function (event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}


document.getElementById('orderForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Предотвращаем стандартную отправку формы

    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const address = document.getElementById('address').value;
    const cart = getCart(); // Получаем текущую корзину

    // Отправляем данные на сервер (PHP)
    fetch('../includes/process_order.php', { // Создайте этот файл
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            name: name,
            email: email,
            phone: phone,
            address: address,
            cart: cart,
            total_amount: document.getElementById('cart-total').textContent // Отправляем общую сумму
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Заказ успешно оформлен!');
            localStorage.removeItem('cart'); // Очищаем корзину
            updateCartCount();
            displayCart(); // Обновляем отображение корзины
            // Закрыть модальное окно (если необходимо)
            document.getElementById('orderModal').style.display = 'none';
        } else {
            alert('Ошибка при оформлении заказа: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Произошла ошибка при отправке запроса.');
    });
});