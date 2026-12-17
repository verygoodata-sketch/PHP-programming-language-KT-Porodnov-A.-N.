<?php

// Первичную регистрацию разрешаем только с локального компьютера.
$remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($remoteAddress, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Первичная регистрация доступна только локально.');
}

if (Eshop::hasAdmins()) {
    http_response_code(403);
    exit('Первичный администратор уже создан. Регистрация закрыта.');
}
?>

<h1>Создание первого администратора</h1>

<p>Эта форма доступна только до создания первой учётной записи.</p>

<form action="/save-first-admin" method="post">
    <div>
        <label>Логин:</label>
        <input type="text" name="login" minlength="3"
               maxlength="100" required>
    </div>

    <div>
        <label>Пароль:</label>
        <input type="password" name="password"
               minlength="12" required>
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" maxlength="255" required>
    </div>

    <div>
        <input type="submit" value="Создать администратора">
    </div>
</form>
