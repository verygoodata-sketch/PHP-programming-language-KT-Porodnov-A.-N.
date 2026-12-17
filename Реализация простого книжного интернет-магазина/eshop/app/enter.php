
<h1>Вход в админку</h1>

<p>Вернуться в <a href="/catalog">каталог</a></p>

<form action="/login" method="post">
    <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >
    <div>
        <label>Логин:</label>
        <input type="text" name="login" maxlength="100" required>
    </div>

    <div>
        <label>Пароль:</label>
        <input type="password" name="password" required>
    </div>

    <div>
        <input type="submit" value="Войти">
    </div>
</form>
