<?php
?>

<h1>Добавить товар в каталог</h1>

<p><a href="/admin">Назад в админку</a></p>

<form action="/admin/save_item_to_catalog" method="post">
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div>
        <label for="title">Название:</label>
        <input
            type="text"
            id="title"
            name="title"
            maxlength="255"
            size="50"
            required
        >
    </div>

    <div>
        <label for="author">Автор:</label>
        <input
            type="text"
            id="author"
            name="author"
            maxlength="255"
            size="50"
            required
        >
    </div>

    <div>
        <label for="pubyear">Год издания:</label>
        <input
            type="number"
            id="pubyear"
            name="pubyear"
            min="1"
            max="<?= date('Y') ?>"
            required
        >
    </div>

    <div>
        <label for="price">Цена (руб.):</label>
        <input
            type="number"
            id="price"
            name="price"
            min="0.01"
            step="0.01"
            required
        >
    </div>

    <div>
        <input type="submit" value="Добавить">
    </div>
</form>

