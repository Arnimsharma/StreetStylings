<?php
session_start();
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['size'], $_POST['color'], $_POST['qty'])) {
    $pid = (int)$_POST['product_id'];
    $size = trim((string)$_POST['size']);
    $color = trim((string)$_POST['color']);
    $qty = (int)$_POST['qty'];

    $product = get_product($pdo, $pid);
    if ($product && in_array($size, $product['sizes']) && in_array($color, $product['colors'])) {
        cart_set_qty($pid, $size, $color, $qty);
        header('Location: cart.php');
        exit;
    } else {
        error_log("Invalid update: ID=$pid, Size=$size, Color=$color, Qty=$qty");
        header('Location: cart.php?error=invalid_item');
        exit;
    }
}

header('Location: cart.php?error=invalid_input');
exit;
?>