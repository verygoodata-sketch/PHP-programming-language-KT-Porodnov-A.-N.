<?php

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (Eshop::isAdmin()) {
        header('Location: /admin');
        exit;
    }

    require 'enter.php';
    return;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается.');
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (!Eshop::checkCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Ошибка безопасности: недействительный CSRF-токен.');
}

if ($login === '' || $password === '') {
    echo '<h1>Заполните все поля.</h1>';
    require 'enter.php';
    return;
}

try {
    $user = new User($login, $password);

    if (Eshop::logIn($user)) {
        header('Location: /admin');
        exit;
    }

    echo '<h1>Неверный логин или пароль.</h1>';
    require 'enter.php';

} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Ошибка при входе. Попробуйте позже.</h1>';
}
