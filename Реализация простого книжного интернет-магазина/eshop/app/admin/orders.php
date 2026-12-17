
<h1>Поступившие заказы</h1>

<p><a href="/admin">Назад в админку</a></p>

<?php
$orders = Eshop::getOrders();
$hasOrders = false;
?>

<?php foreach ($orders as $order): ?>
    <?php
    $hasOrders = true;
    $items = Eshop::getOrderedItems($order->id);
    $total = 0;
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

    <hr>

    <h2>Заказ: <?= htmlspecialchars($order->id) ?></h2>

    <p>
        <b>Заказчик:</b>
        <?= htmlspecialchars($order->customer) ?>
    </p>

    <p>
        <b>Email:</b>
        <?= htmlspecialchars($order->email) ?>
    </p>

    <p>
        <b>Телефон:</b>
        <?= htmlspecialchars($order->phone) ?>
    </p>

    <p>
        <b>Адрес доставки:</b>
        <?= nl2br(htmlspecialchars($order->address)) ?>
    </p>

    <p>
        <b>Дата размещения заказа:</b>
        <?= htmlspecialchars($order->created ?? '') ?>
    </p>

    <h3>Купленные товары:</h3>

    <table>
        <tr>
            <th>N п/п</th>
            <th>Название</th>
            <th>Автор</th>
            <th>Год издания</th>
            <th>Цена, руб.</th>
            <th>Количество</th>
            <th>Сумма, руб.</th>
        </tr>

        <?php foreach ($rows as $index => $row): ?>
            <?php $book = $row['book']; ?>

            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($book->title) ?></td>
                <td><?= htmlspecialchars($book->author) ?></td>
                <td><?= $book->pubyear ?></td>
                <td>
                    <?= number_format($book->price, 2, ',', ' ') ?>
                </td>
                <td><?= $row['quantity'] ?></td>
                <td>
                    <?= number_format($row['sum'], 2, ',', ' ') ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>
        <b>
            Всего товаров в заказе на сумму:
            <?= number_format($total, 2, ',', ' ') ?> руб.
        </b>
    </p>

<?php endforeach; ?>

<?php if (!$hasOrders): ?>
    <p>Пока заказов нет.</p>
<?php endif; ?>
