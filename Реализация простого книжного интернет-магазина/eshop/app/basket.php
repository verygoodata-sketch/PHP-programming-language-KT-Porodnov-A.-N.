<?php
$items = Eshop::getItemsFromBasket();
$total = 0;
?>

<p>Вернуться в <a href="/catalog">каталог</a></p>

<h1>Ваша корзина</h1>

<?php
$rows = [];

foreach ($items as $item) {
    $book = $item['book'];
    $quantity = $item['quantity'];

    $sum = $book->price * $quantity;
    $total += $sum;

    $rows[] = [
        'book' => $book,
        'quantity' => $quantity,
        'sum' => $sum
    ];
}
?>

<?php if (empty($rows)): ?>

    <p>Ваша корзина пока пуста.</p>

<?php else: ?>

    <table>
        <tr>
            <th>N п/п</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена, руб.</th>
            <th>Количество</th>
            <th>Сумма, руб.</th>
            <th>Удалить</th>
        </tr>

        <?php foreach ($rows as $index => $row): ?>
            <?php $book = $row['book']; ?>

            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($book->title) ?></td>
                <td><?= htmlspecialchars($book->author) ?></td>
                <td><?= $book->pubyear ?></td>
                <td><?= number_format($book->price, 2, ',', ' ') ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= number_format($row['sum'], 2, ',', ' ') ?></td>
                <td>
                    <a href="/remove_item_from_basket?id=<?= $book->id ?>">
                        Удалить
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>
        Всего товаров в корзине:
        <?= Basket::getCount() ?>
    </p>

    <p>
        Всего товаров в корзине на сумму:
        <b><?= number_format($total, 2, ',', ' ') ?> руб.</b>
    </p>

    <div style="text-align:center">
        <input
            type="button"
            value="Оформить заказ!"
            onclick="location.href='/create_order'"
        />
    </div>

<?php endif; ?>
