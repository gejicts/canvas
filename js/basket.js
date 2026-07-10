const productGrid = document.querySelector(".product-grid");
const filterList = document.querySelector(".filter-container ul");
const filterItems = document.querySelectorAll(".filter-container li");

// Функция для сохранения корзины в localStorage
function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount(); // Обновляем счетчик после каждого изменения корзины
}

// Функция для получения корзины из localStorage
function getCart() {
    const cartData = localStorage.getItem('cart');
    return cartData ? JSON.parse(cartData) : [];
}

// Отображение товаров в каталоге
function displayProducts(productsToDisplay) {
    const productGrid = document.querySelector('.product-grid');
    if (!productGrid) {
        console.error("Элемент .product-grid не найден");
        return;
    }
    productGrid.innerHTML = '';

    productsToDisplay.forEach(product => {
        const productCard = document.createElement('div');
        productCard.classList.add('product-card');

        productCard.innerHTML = `
            <img src="${product.image}" alt="${product.name}">
            <h3>${product.name}</h3>
            <p>${product.price} ₽</p>
            <button onclick="addToCart(${product.id}, this)">Добавить в корзину</button>
        `;

        productGrid.appendChild(productCard);
    });
}

// Добавление товара в корзину
function addToCart(productId, button) {
    console.log("productId:", productId);
    console.log("products:", products);
    const product = products.find(p => p.id === String(productId)); // Преобразуем product.id в строку для сравнения
    console.log("product:", product);
    if (!product) {
        console.error("Product not found");
        return;
    }

    let cart = getCart();
    const existingItem = cart.find(item => item.productId === productId);

    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({ productId: productId, quantity: 1, product: product }); // Добавляем объект товара целиком
    }

    saveCart(cart);

    // Меняем текст кнопки
    button.textContent = "Добавлено";
    button.disabled = true;
}

// Отображение товаров в корзине
function displayCart() {
    const cart = getCart();
    const cartList = document.getElementById('cart-list');
    const cartTotalElement = document.getElementById('cart-total');
    const checkoutButton = document.getElementById('checkout-button');
    const emptyCartMessage = document.getElementById('empty-cart-message');

    if (!cartList || !cartTotalElement || !checkoutButton || !emptyCartMessage) {
        console.error("Не найден один из элементов корзины");
        return;
    }

    cartList.innerHTML = '';

    if (cart.length === 0) {
        emptyCartMessage.style.display = 'block';
        cartTotalElement.textContent = '0';
        checkoutButton.disabled = true;
        return;
    } else {
        emptyCartMessage.style.display = 'none';
        checkoutButton.disabled = false;
    }

    let total = 0;

    cart.forEach(item => {
        const product = item.product; // Получаем объект товара из корзины
        const cartItem = document.createElement('div');
        cartItem.classList.add('cart-item');



        cartItem.innerHTML = `
            <img src="${product.image}"" alt="${product.name}">
            <div class="cart-item-details">
            <div class="price">
            <h3>${product.name}</h3>
                <p>${product.price} ₽</p>
            </div>
                <div class="quantity-controls">
                    <button onclick="decreaseQuantity(${product.id}, this)">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="increaseQuantity(${product.id}, this)">+</button>
                </div>
                <button class="remove-item-button" onclick="removeFromCart(${product.id}, this)">Удалить</button>
            </div>
        `;

        cartList.appendChild(cartItem);
    });

    cartTotalElement.textContent = total;
    updateCartTotal();
}

// Увеличение количества товара в корзине
function increaseQuantity(productId, button) { // Добавили button
    let cart = getCart();
    const item = cart.find(item => item.productId === productId); // Важно: используем productId, а не product.id
    if (item) {
        item.quantity++;
        saveCart(cart);

        // Обновляем только отображение количества и итоговую сумму
        const quantitySpan = button.parentNode.querySelector('span');
        if (quantitySpan) {
            quantitySpan.textContent = item.quantity;
        }
        updateCartTotal();
    }
}

// Уменьшение количества товара в корзине
function decreaseQuantity(productId, button) { // Добавили button
    let cart = getCart();
    const item = cart.find(item => item.productId === productId); // Важно: используем productId, а не product.id
    if (item) {
        if (item.quantity > 1) {
            item.quantity--;
            saveCart(cart);

            // Обновляем только отображение количества и итоговую сумму
            const quantitySpan = button.parentNode.querySelector('span');
            if (quantitySpan) {
                quantitySpan.textContent = item.quantity;
            }
            updateCartTotal();

        } else {
            // Если количество 1, можно удалить товар из корзины
            cart = cart.filter(item => item.productId !== productId);  // Важно: используем productId, а не product.id
            saveCart(cart);

            // Удаляем элемент из DOM
            const cartItem = button.closest('.cart-item');
            if (cartItem) {
                cartItem.remove();
            }
            updateCartTotal();

        }
    }
}

// Удаление товара из корзины
function removeFromCart(productId, button) {  // Добавили параметр button
    let cart = getCart();
    cart = cart.filter(item => item.productId !== productId);  // Важно: используем productId, а не product.id
    saveCart(cart);
    //  Удаляем элемент DOM сразу после удаления из корзины
    const cartItem = button.closest('.cart-item');  // Находим ближайший родительский элемент с классом .cart-item
    if (cartItem) {
        cartItem.remove(); // Удаляем элемент из DOM
    }
    updateCartTotal();
}

// Обновление счетчика товаров в корзине (в шапке)
function updateCartCount() {
    const cart = getCart();
    const cartCountElement = document.getElementById('cart-count');

    if (!cartCountElement) {
        return;
    }

    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCountElement.textContent = totalItems;
}

// Функция для мгновенного обновления итоговой суммы
function updateCartTotal() {
    const cart = getCart();
    const cartTotalElement = document.getElementById('cart-total');
    if (!cartTotalElement) return;

    let total = 0;
    cart.forEach(item => {
        total += item.product.price * item.quantity;
    });

    cartTotalElement.textContent = total;
}


// Функция для фильтрации товаров
function filterProducts(category) {
    let filteredProducts = products;

    if (category !== "все") {
        filteredProducts = products.filter(product => product.category === category);
    }

    displayProducts(filteredProducts);
}

// Обработчик кликов по элементам фильтра
filterList.addEventListener("click", (event) => {
    if (event.target.tagName === "LI") {
        // Удаляем класс 'active' у всех элементов фильтра
        filterItems.forEach(item => item.classList.remove("active"));

        // Добавляем класс 'active' к выбранному элементу
        event.target.classList.add("active");

        const selectedCategory = event.target.dataset.category;
        filterProducts(selectedCategory);
    }
});

// Инициализация:  Отображаем корзину, если мы на странице basket.html
document.addEventListener('DOMContentLoaded', () => {
    if (window.location.pathname.includes('basket.php')) {
        displayCart();
    }
     // Отображаем начальный список товаров (все товары)
    updateCartCount(); // Обновляем счетчик корзины при загрузке страницы
});