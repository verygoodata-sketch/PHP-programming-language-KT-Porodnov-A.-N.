
<h1>Добавить администратора</h1>

<p><a href="/admin">Назад в админку</a></p>

<form action="/admin/save_user" method="post">
    <input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >  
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
