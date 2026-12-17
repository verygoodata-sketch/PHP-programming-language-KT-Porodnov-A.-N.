
<?php

class Eshop
{
    private static ?PDO $db = null;

    /**
     * Инициализация подключения к базе данных.
     */
    public static function init(array $config): void
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $config['HOST'],
            $config['NAME']
        );

        self::$db = new PDO(
            $dsn,
            $config['USER'],
            $config['PASS'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    /**
     * Возвращает подключение к базе данных.
     */
    public static function getConnection(): PDO
    {
        if (self::$db === null) {
            throw new RuntimeException(
                'Соединение с базой данных не инициализировано.'
            );
        }

        return self::$db;
    }

    /**
     * Добавляет книгу в каталог.
     */
    public static function addItemToCatalog(Book $book): void
    {
        $stmt = self::getConnection()->prepare(
            'CALL spAddItemToCatalog(?, ?, ?, ?)'
        );

        $stmt->execute([
            $book->title,
            $book->author,
            $book->price,
            $book->pubyear
        ]);

        $stmt->closeCursor();
    }

    /**
     * Получает все книги из каталога.
     *
     * @return Generator<Book>
     */
    public static function getItemsFromCatalog(): Generator
    {
        $stmt = self::getConnection()->query(
            'CALL spGetCatalog()'
        );

        try {
            while ($row = $stmt->fetch()) {
                yield new Book(
                    $row['title'],
                    $row['author'],
                    (float)$row['price'],
                    (int)$row['pubyear'],
                    (int)$row['id']
                );
            }
        } finally {
            $stmt->closeCursor();
        }
    }

    /**
     * Добавляет книгу в корзину.
     */
    public static function addItemToBasket(int $id): void
    {
        $stmt = self::getConnection()->prepare(
            'SELECT id FROM catalog WHERE id = ?'
        );

        $stmt->execute([$id]);
        $exists = $stmt->fetchColumn();
        $stmt->closeCursor();

        if (!$exists) {
            throw new InvalidArgumentException('Книга не найдена.');
        }

        Basket::add($id);
    }

    /**
     * Удаляет книгу из корзины.
     */
    public static function removeItemFromBasket(int $id): void
    {
        Basket::remove($id);
    }

    /**
     * Получает книги из корзины.
     *
     * @return Generator
     */
    public static function getItemsFromBasket(): Generator
    {
        $basket = Basket::create();
        $quantities = [];

        foreach ($basket as $id => $quantity) {
            if ($id !== 'order-id') {
                $quantities[(int)$id] = $quantity;
            }
        }

        if (empty($quantities)) {
            return;
        }

        $json = json_encode(
            array_keys($quantities),
            JSON_THROW_ON_ERROR
        );

        $stmt = self::getConnection()->prepare(
            'CALL spGetItemsForBasket(?)'
        );

        $stmt->execute([$json]);

        try {
            while ($row = $stmt->fetch()) {
                yield [
                    'book' => new Book(
                        $row['title'],
                        $row['author'],
                        (float)$row['price'],
                        (int)$row['pubyear'],
                        (int)$row['id']
                    ),
                    'quantity' => $quantities[(int)$row['id']]
                ];
            }
        } finally {
            $stmt->closeCursor();
        }
    }

    /**
     * Сохраняет заказ и его товары.
     */
    public static function saveOrder(Order $order): void
    {
        if (empty($order->items)) {
            throw new RuntimeException('Корзина пуста.');
        }

        $db = self::getConnection();

        try {
            $db->beginTransaction();

            $stmt = $db->prepare(
                'CALL spSaveOrder(?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $order->id,
                $order->customer,
                $order->email,
                $order->phone,
                $order->address
            ]);

            $stmt->closeCursor();

            $stmt = $db->prepare(
                'CALL spSaveOrderedItems(?, ?, ?)'
            );

            foreach ($order->items as $itemId => $quantity) {
                if (
                    !is_int($itemId) ||
                    $itemId < 1 ||
                    !is_int($quantity) ||
                    $quantity < 1
                ) {
                    throw new RuntimeException(
                        'Некорректные данные товара в корзине.'
                    );
                }

                $stmt->execute([
                    $order->id,
                    $itemId,
                    $quantity
                ]);

                $stmt->closeCursor();
            }

            $db->commit();

            Basket::clear();

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Получает все оформленные заказы.
     *
     * @return array<Order>
     */
    public static function getOrders(): array
    {
        $stmt = self::getConnection()->query(
            'CALL spGetOrders()'
        );

        $orders = [];

        while ($row = $stmt->fetch()) {
            $orders[] = new Order(
                $row['customer'],
                $row['email'],
                $row['phone'],
                $row['address'],
                $row['order_id'],
                [],
                $row['created']
            );
        }

        $stmt->closeCursor();

        return $orders;
    }

    /**
     * Получает товары конкретного заказа.
     *
     * @return Generator
     */
    public static function getOrderedItems(string $orderId): Generator
    {
        $stmt = self::getConnection()->prepare(
            'CALL spGetOrderedItems(?)'
        );

        $stmt->execute([$orderId]);

        try {
            while ($row = $stmt->fetch()) {
                yield [
                    'book' => new Book(
                        $row['title'],
                        $row['author'],
                        (float)$row['price'],
                        (int)$row['pubyear'],
                        (int)$row['id']
                    ),
                    'quantity' => (int)$row['quantity']
                ];
            }
        } finally {
            $stmt->closeCursor();
        }
    }


    /**
     * Создаёт безопасный хеш пароля.
     */
    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Добавляет администратора в базу данных.
     */
    public static function userAdd(User $user): void
    {
        if (self::userExists($user->login, $user->email)) {
            throw new RuntimeException(
                'Такой логин или email уже используется.'
            );
        }

        $passwordHash = self::createHash($user->password);

        $stmt = self::getConnection()->prepare(
            'CALL spSaveAdmin(?, ?, ?)'
        );

        $stmt->execute([
            $user->login,
            $passwordHash,
            $user->email
        ]);

        $stmt->closeCursor();
    }

    /**
     * Получает администратора по логину.
     */
    public static function userGet(User $user): User
    {
        $stmt = self::getConnection()->prepare(
            'CALL spGetAdmin(?)'
        );

        $stmt->execute([$user->login]);

        try {
            $row = $stmt->fetch();
        } finally {
            $stmt->closeCursor();
        }

        if (!$row) {
            throw new UnexpectedValueException(
                'Пользователь не найден.'
            );
        }

        return new User(
            $row['login'],
            $row['password_hash'],
            $row['email'],
            (int)$row['id'],
            $row['created']
        );
    }

    /**
     * Проверяет логин и пароль администратора.
     */
    public static function userCheck(User $user): bool
    {
        try {
            $storedUser = self::userGet($user);
        } catch (UnexpectedValueException $e) {
            return false;
        }

        return password_verify(
            $user->password,
            $storedUser->password
        );
    }

    /**
     * Проверяет, существует ли хотя бы один администратор.
     */
    public static function hasAdmins(): bool
    {
        $stmt = self::getConnection()->query(
            'SELECT COUNT(*) FROM admins'
        );

        return (int)$stmt->fetchColumn() > 0;
    }


    /**
     * Проверяет, авторизован ли администратор.
     */
    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']['id']);
    }

    /**
     * Выполняет вход администратора.
     */
    public static function logIn(User $user): bool
    {
        if (!self::userCheck($user)) {
            return false;
        }

        $storedUser = self::userGet($user);

        session_regenerate_id(true);

        $_SESSION['admin'] = [
            'id' => $storedUser->id,
            'login' => $storedUser->login,
            'email' => $storedUser->email
        ];

        return true;
    }

    /**
     * Выполняет выход администратора.
     */
    public static function logOut(): void
    {
        unset($_SESSION['admin']);
        session_regenerate_id(true);
    }

        /**
     * Проверяет, занят ли логин или email.
     */
    public static function userExists(string $login, string $email): bool
    {
        $stmt = self::getConnection()->prepare(
            'SELECT COUNT(*) FROM admins
             WHERE login = ? OR email = ?'
        );

        $stmt->execute([$login, $email]);

        $exists = (int)$stmt->fetchColumn() > 0;
        $stmt->closeCursor();

        return $exists;
    }

    /**
     * Проверяет CSRF-токен.
     */
    public static function checkCsrfToken(?string $token): bool
    {
        return isset($_SESSION['csrf_token']) &&
            is_string($token) &&
            hash_equals($_SESSION['csrf_token'], $token);
    }

}
