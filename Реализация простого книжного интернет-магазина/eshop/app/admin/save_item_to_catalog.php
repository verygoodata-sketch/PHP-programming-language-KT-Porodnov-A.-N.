<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /admin/add_item_to_catalog');
    exit;
}

if (!Eshop::checkCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Ошибка проверки CSRF-токена.');
}

$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$pubyear = filter_var($_POST['pubyear'] ?? null, FILTER_VALIDATE_INT);
$price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);

if (
    $title === '' ||
    $author === '' ||
    strlen($title) > 255 ||
    strlen($author) > 255 ||
    $pubyear === false ||
    $pubyear < 1 ||
    $pubyear > (int) date('Y') ||
    $price === false ||
    $price <= 0
) {
    http_response_code(400);
    exit('Проверьте правильность заполнения полей.');
}

try {
    $book = new Book(
        $title,
        $author,
        (float) $price,
        (int) $pubyear
    );

    Eshop::addItemToCatalog($book);

    header('Location: /catalog');
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Не удалось добавить книгу: ';
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
