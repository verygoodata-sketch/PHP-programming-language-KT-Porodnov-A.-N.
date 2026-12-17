
<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается.');
}

$remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($remoteAddress, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Доступ запрещён.');
}

// Повторно проверяем, не создан ли администратор.
if (Eshop::hasAdmins()) {
    http_response_code(403);
    exit('Первичная регистрация уже закрыта.');
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';
$email = trim($_POST['email'] ?? '');

if (
    strlen($login) < 3 ||
    strlen($login) > 100 ||
    !preg_match('/^[a-zA-Z0-9_.-]+$/', $login)
) {
    exit('Некорректный логин. Используй латинские буквы, цифры, точку, дефис или _.');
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

    echo '<h1>Администратор успешно создан!</h1>';
    echo '<p>Первичная регистрация теперь закрыта.</p>';
    echo '<p>Следующий этап — вход в админку.</p>';

} catch (Throwable $e) {
    http_response_code(400);
    echo 'Не удалось создать администратора. Проверьте данные и попробуйте снова.';
}
