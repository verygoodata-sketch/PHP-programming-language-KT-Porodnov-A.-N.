
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается.');
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$email = trim($_POST['email'] ?? '');

if (!Eshop::checkCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Ошибка безопасности: недействительный CSRF-токен.');
}

if (
    strlen($login) < 3 ||
    strlen($login) > 100 ||
    !preg_match('/^[a-zA-Z0-9_.-]+$/', $login)
) {
    exit('Некорректный логин.');
}

if (strlen($password) < 12) {
    exit('Пароль должен содержать минимум 12 символов.');
}

if (
    strlen($email) > 255 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    exit('Некорректный email.');
}

try {
    $user = new User($login, $password, $email);

    Eshop::userAdd($user);

    echo '<h1>Администратор успешно добавлен!</h1>';
    echo '<p><a href="/admin">Вернуться в админку</a></p>';

} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(409);
        exit('Такой логин или email уже существует.');
    }

    http_response_code(500);
    exit('Ошибка базы данных при создании администратора.');

} catch (Throwable $e) {
    http_response_code(400);
    echo htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
