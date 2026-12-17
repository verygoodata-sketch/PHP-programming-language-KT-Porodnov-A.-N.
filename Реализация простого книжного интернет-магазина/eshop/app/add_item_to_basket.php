<?php

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: /catalog');
    exit;
}

try {
    Eshop::addItemToBasket($id);
    header('Location: /basket');
    exit;
} catch (Throwable $e) {
    http_response_code(400);
    echo 'Не удалось добавить книгу: ';
    echo htmlspecialchars($e->getMessage());
}
