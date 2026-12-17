<?php

class Basket
{
    private const COOKIE_NAME = 'eshop';

    private static array $items = [];

    /**
     * Инициализация корзины.
     */
    public static function init(): void
    {
        self::read();

        if (empty(self::$items['order-id'])) {
            self::$items = [
                'order-id' => bin2hex(random_bytes(16))
            ];

            self::save();
        }
    }

    /**
     * Чтение корзины из cookie.
     */
    public static function read(): void
    {
        self::$items = [];

        if (!isset($_COOKIE[self::COOKIE_NAME])) {
            return;
        }

        $data = json_decode(
            $_COOKIE[self::COOKIE_NAME],
            true
        );

        if (!is_array($data)) {
            return;
        }

        $orderId = $data['order-id'] ?? null;

        if (
            !is_string($orderId) ||
            !preg_match('/^[a-f0-9]{32}$/', $orderId)
        ) {
            return;
        }

        self::$items['order-id'] = $orderId;

        foreach ($data as $id => $quantity) {
            if (
                $id === 'order-id' ||
                !ctype_digit((string)$id) ||
                (int)$id < 1 ||
                !is_int($quantity) ||
                $quantity < 1 ||
                $quantity > 999
            ) {
                continue;
            }

            self::$items[(int)$id] = $quantity;
        }
    }

    /**
     * Сохранение корзины в cookie.
     */
    public static function save(): void
    {
        $value = json_encode(
            self::$items,
            JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        setcookie(self::COOKIE_NAME, $value, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) &&
                $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);

        $_COOKIE[self::COOKIE_NAME] = $value;
    }

    /**
     * Добавление книги.
     */
    public static function add(int $id): void
    {
        if ($id < 1) {
            throw new InvalidArgumentException('Некорректный ID книги.');
        }

        if (empty(self::$items['order-id'])) {
            self::init();
        }

        self::$items[$id] = min(
            (self::$items[$id] ?? 0) + 1,
            999
        );

        self::save();
    }

    /**
     * Удаление книги из корзины.
     */
    public static function remove(int $id): void
    {
        unset(self::$items[$id]);

        self::save();
    }

    /**
     * Возвращает содержимое корзины.
     */
    public static function create(): array
    {
        return self::$items;
    }

    /**
     * Возвращает идентификатор заказа.
     */
    public static function getOrderId(): string
    {
        return self::$items['order-id'];
    }

    /**
     * Возвращает общее количество книг.
     */
    public static function getCount(): int
    {
        $count = 0;

        foreach (self::$items as $id => $quantity) {
            if ($id !== 'order-id') {
                $count += $quantity;
            }
        }

        return $count;
    }

    /**
     * Полная очистка корзины.
     */
    public static function clear(): void
    {
        self::$items = [
            'order-id' => bin2hex(random_bytes(16))
        ];

        self::save();
    }
}
