<?php
session_start();
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['size'], $_POST['color'])) {
    $pid = (int)$_POST['product_id'];
    $size = trim((string)$_POST['size']);
    $color = trim((string)$_POST['color']);

    $product = get_product($pdo, $pid);
    if ($product && in_array($size, $product['sizes']) && in_array($color, $product['colors'])) {
        cart_remove($pid, $size, $color);
        header('Location: cart.php');
        exit;
    } else {
        error_log("Invalid remove: ID=$pid, Size=$size, Color=$color");
        header('Location: cart.php?error=invalid_item');
        exit;
    }
}

header('Location: cart.php?error=invalid_input');
exit;
?>