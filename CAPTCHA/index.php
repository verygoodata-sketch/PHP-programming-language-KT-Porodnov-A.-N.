<?php
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userInput = trim($_POST['captcha'] ?? '');
    $correctCaptcha = $_SESSION['captcha'] ?? '';

    if (
        $correctCaptcha !== '' &&
        strtolower($userInput) === $correctCaptcha
    ) {
        $message = 'Правильно!';
    } else {
        $message = 'Неправильно!';
    }

    unset($_SESSION['captcha']);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<body>

    <h1>Регистрация</h1>

    <form method="POST">
        <img src="captcha.php" alt="CAPTCHA">
        <br><br>

        <label for="captcha">Введите строку с картинки:</label>
        <input type="text" name="captcha" id="captcha" required>

        <button type="submit">OK</button>
    </form>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

</body>
</html>
