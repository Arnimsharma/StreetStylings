<?php
session_start();
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)($_POST['product_id'] ?? 0);
    $size = trim((string)($_POST['size'] ?? ''));
    $color = trim((string)($_POST['color'] ?? ''));
    $qty = (int)($_POST['qty'] ?? 1);

    // Validate inputs
    if ($pid && $size && $color && $qty > 0) {
        $product = get_product($pdo, $pid);
        if ($product && in_array($size, $product['sizes']) && in_array($color, $product['colors'])) {
            cart_add($pid, $size, $color, $qty);
            header('Location: cart.php?added=1');
            exit;
        } else {
            error_log("Invalid product, size, or color: ID=$pid, Size=$size, Color=$color");
            header('Location: cart.php?error=invalid_item');
            exit;
        }
    } else {
        error_log("Invalid input: PID=$pid, Size=$size, Color=$color, Qty=$qty");
        header('Location: cart.php?error=invalid_input');
        exit;
    }
}

header('Location: index.php');
exit;
?>