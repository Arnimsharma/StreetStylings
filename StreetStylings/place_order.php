<?php
require __DIR__ . '/config.php';
$cart = cart_get();
if (!$cart) { header('Location: index.php'); exit; }

$name = trim($_POST['customer_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$zip = trim($_POST['zip'] ?? '');
if (!$name || !$email || !$phone || !$address || !$city || !$zip) {
  header('Location: checkout.php'); exit;
}

$total = 0;
$lineItems = [];
foreach ($cart as $key => $qty) {
  list($pid, $size, $color) = explode('|', $key);
  $p = get_product($pdo, (int)$pid);
  if (!$p) continue;
  $unit = (int)$p['price_cents'];
  $line = $unit * (int)$qty;
  $total += $line;
  $lineItems[] = ['product_id'=>$p['id'],'size'=>$size,'color'=>$color,'qty'=>$qty,'unit'=>$unit];
}

$pdo->beginTransaction();
try {
  $ins = $pdo->prepare("INSERT INTO orders (customer_name,email,phone,address,city,zip,total_cents,created_at) VALUES (?,?,?,?,?,?,?,?)");
  $ins->execute([$name,$email,$phone,$address,$city,$zip,$total,date('c')]);
  $order_id = (int)$pdo->lastInsertId();
  $insItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, size, color, qty, unit_price_cents) VALUES (?,?,?,?,?,?)");
  foreach ($lineItems as $li) {
    $insItem->execute([$order_id,$li['product_id'],$li['size'],$li['color'],$li['qty'],$li['unit']]);
  }
  $pdo->commit();
  cart_clear();
  header('Location: order_success.php?id=' . $order_id);
  exit;
} catch (Exception $e) {
  $pdo->rollBack();
  die('Order failed: ' . $e->getMessage());
}
