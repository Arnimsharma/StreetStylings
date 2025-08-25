<?php
session_start();
require __DIR__ . '/config.php';

// Handle adding to cart (redirect to add_to_cart.php)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['size'], $_POST['color'])) {
    header('Location: add_to_cart.php');
    exit;
}

// Fetch cart items
$cart = cart_get();
$items = [];
$total = 0;

foreach ($cart as $key => $qty) {
    list($pid, $size, $color) = explode('|', $key);
    $pid = (int)$pid;
    $p = get_product($pdo, $pid);
    if (!$p || !in_array($size, $p['sizes']) || !in_array($color, $p['colors'])) {
        cart_remove($pid, $size, $color);
        error_log("Removed invalid cart item: ID=$pid, Size=$size, Color=$color");
        continue;
    }
    $line_total = (int)$p['price_cents'] * (int)$qty;
    $total += $line_total;
    $items[] = [
        'p' => $p,
        'qty' => $qty,
        'size' => $size,
        'color' => $color,
        'line_total' => $line_total
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Street Stylings</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #ffffff; }
        .header { 
            background: #1e3a8a; 
            position: sticky; 
            top: 0; 
            z-index: 30; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
            padding: 1rem 0; 
        }
        .brand { 
            font-size: 2.25rem; 
            font-weight: 800; 
            color: #ffffff; 
            text-decoration: none; 
            transition: color 0.3s ease; 
        }
        .brand:hover { color: #f43f5e; }
        .search { 
            display: flex; 
            align-items: center; 
            width: 100%; 
            max-width: 500px; 
            background: #ffffff; 
            border-radius: 9999px; 
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); 
        }
        .search input { 
            background: transparent; 
            border: none; 
            padding: 0.75rem 1.5rem; 
            width: 100%; 
            font-size: 1rem; 
            color: #1e3a8a; 
        }
        .search input:focus { outline: none; box-shadow: inset 0 0 0 2px #f43f5e; }
        .search input::placeholder { color: #6b7280; }
        .search button { 
            background: #f43f5e; 
            color: #ffffff; 
            padding: 0.75rem 1.5rem; 
            border-radius: 9999px; 
            border: none; 
            transition: background 0.3s ease; 
        }
        .search button:hover { background: #e11d48; }
        .nav-link { 
            color: #ffffff; 
            font-weight: 600; 
            font-size: 1rem; 
            text-decoration: none; 
            padding: 0.5rem 1.25rem; 
            border-radius: 9999px; 
            background: #374151; 
            transition: background 0.3s ease, transform 0.3s ease; 
            display: flex; 
            align-items: center; 
        }
        .nav-link:hover { background: #f43f5e; transform: translateY(-2px); }
        .alert { 
            padding: 1rem; 
            border-radius: 8px; 
            margin-bottom: 1rem; 
            font-weight: 600; 
        }
        .alert.success { 
            background: #d1fae5; 
            color: #065f46; 
        }
        .alert.error { 
            background: #fee2e2; 
            color: #991b1b; 
        }
        .btn { 
            background: #f43f5e; 
            color: #ffffff; 
            font-weight: 600; 
            border-radius: 9999px; 
            padding: 0.75rem 1.5rem; 
            transition: all 0.3s ease; 
            text-align: center; 
            display: inline-block; 
            border: none; 
            cursor: pointer; 
        }
        .btn:hover { 
            background: #e11d48; 
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); 
        }
        .btn.secondary { 
            background: #6b7280; 
        }
        .btn.secondary:hover { 
            background: #4b5563; 
        }
        .fade-in { animation: fadeIn 0.8s ease-in; }
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(15px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 1.5rem; 
        }
        th, td { 
            padding: 1rem; 
            text-align: left; 
            border-bottom: 1px solid #e5e7eb; 
        }
        th { 
            background: #f9fafb; 
            font-weight: 600; 
            color: #1e3a8a; 
        }
        @media (max-width: 640px) {
            .brand { font-size: 1.75rem; }
            .search { max-width: 100%; }
            .nav-link { font-size: 0.9rem; padding: 0.5rem 1rem; }
            th, td { font-size: 0.9rem; padding: 0.5rem; }
        }
    </style>
</head>
<body class="bg-white">
    <?php include '_header.php'; ?>
    <section class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 fade-in">Your Cart</h1>
        <?php if (isset($_GET['added'])): ?>
            <div class="alert success fade-in">Item added to cart.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_item'): ?>
            <div class="alert error fade-in">Invalid product or variant selected.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_input'): ?>
            <div class="alert error fade-in">Invalid input provided.</div>
        <?php endif; ?>
        <?php if (!$items): ?>
            <p class="text-gray-600 fade-in">Your cart is empty. <a class="btn secondary" href="index.php">Continue Shopping</a></p>
        <?php else: ?>
            <table class="fade-in">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Variant</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $it): $p = $it['p']; ?>
                        <tr>
                            <td class="flex items-center">
                                <img src="<?= htmlspecialchars($p['image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-16 h-16 object-cover rounded-lg border border-gray-200 mr-4">
                                <div class="font-semibold text-gray-800"><?= htmlspecialchars($p['name']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($it['size']) ?> / <?= htmlspecialchars($it['color']) ?></td>
                            <td>
                                <form action="update_cart.php" method="post" class="flex items-center">
                                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="size" value="<?= htmlspecialchars($it['size']) ?>">
                                    <input type="hidden" name="color" value="<?= htmlspecialchars($it['color']) ?>">
                                    <input type="number" name="qty" min="0" value="<?= (int)$it['qty'] ?>" class="w-20 p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-fuchsia-600">
                                    <button class="btn ml-2" type="submit">Update</button>
                                </form>
                            </td>
                            <td><?= money_fmt((int)$p['price_cents']) ?></td>
                            <td><?= money_fmt((int)$it['line_total']) ?></td>
                            <td>
                                <form action="remove_from_cart.php" method="post">
                                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="size" value="<?= htmlspecialchars($it['size']) ?>">
                                    <input type="hidden" name="color" value="<?= htmlspecialchars($it['color']) ?>">
                                    <button class="btn secondary" type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="flex justify-between items-center mt-6 fade-in">
                <div class="text-xl font-semibold text-fuchsia-600">Subtotal: <?= money_fmt((int)$total) ?></div>
                <a class="btn" href="checkout.php">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </section>
    <?php include '_footer.php'; ?>
</body>
</html>