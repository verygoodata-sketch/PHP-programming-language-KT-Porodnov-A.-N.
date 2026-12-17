<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /catalog');
    exit;
}

$customer = trim($_POST['customer'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

$errors = [];

if ($customer === '' || mb_strlen($customer) > 255) {
    $errors[] = 'Укажите корректное имя заказчика.';
}

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    mb_strlen($email) > 255
) {
    $errors[] = 'Укажите корректный email.';
}

if ($phone === '' || mb_strlen($phone) > 50) {
    $errors[] = 'Укажите корректный телефон.';
}

if ($address === '' || mb_strlen($address) > 2000) {
    $errors[] = 'Укажите адрес доставки.';
}

if (Basket::getCount() === 0) {
    $errors[] = 'Корзина пуста.';
}

if (!empty($errors)) {
    http_response_code(400);

    echo '<h1>Не удалось оформить заказ</h1>';

    foreach ($errors as $error) {
        echo '<p>' . htmlspecialchars($error) . '</p>';
    }

    echo '<p><a href="/create_order">Вернуться к оформлению</a></p>';
    exit;
}

try {
    $basket = Basket::create();
    unset($basket['order-id']);

    $order = new Order(
        $customer,
        $email,
        $phone,
        $address,
        Basket::getOrderId(),
        $basket
    );

    Eshop::saveOrder($order);

    echo '<h1>Заказ успешно оформлен!</h1>';
    echo '<p>Спасибо за покупку, ' .
        htmlspecialchars($customer) . '!</p>';
    echo '<p><a href="/catalog">Вернуться в каталог</a></p>';

} catch (Throwable $e) {
    http_response_code(500);

    echo '<h1>Ошибка при сохранении заказа</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p><a href="/basket">Вернуться в корзину</a></p>';
}
