<?php if (Basket::getCount() === 0): ?>

    <h1>Корзина пуста</h1>
    <p>
        Сначала добавьте книги в
        <a href="/catalog">каталог</a>.
    </p>

<?php else: ?>

    <h1>Оформление заказа</h1>

    <p>
        Вернуться в <a href="/basket">корзину</a>
    </p>

    <form action="/save_order" method="post">
        <div>
            <label>Заказчик:</label>
            <input
                type="text"
                name="customer"
                size="50"
                maxlength="255"
                required
            />
        </div>

        <div>
            <label>Email заказчика:</label>
            <input
                type="email"
                name="email"
                size="50"
                maxlength="255"
                required
            />
        </div>

        <div>
            <label>Телефон для связи:</label>
            <input
                type="tel"
                name="phone"
                size="50"
                maxlength="50"
                required
            />
        </div>

        <div>
            <label>Адрес доставки:</label>
            <input
                type="text"
                name="address"
                size="50"
                maxlength="2000"
                required
            />
        </div>

        <div>
            <input type="submit" value="Заказать" />
        </div>
    </form>

<?php endif; ?>
