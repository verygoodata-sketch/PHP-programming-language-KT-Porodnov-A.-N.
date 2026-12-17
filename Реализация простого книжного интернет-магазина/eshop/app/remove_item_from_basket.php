<?php

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header('Location: /basket');
    exit;
}

Eshop::removeItemFromBasket($id);

header('Location: /basket');
exit;
