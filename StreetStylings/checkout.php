<?php include '_header.php';
$cart = cart_get();
if (!$cart) { echo '<p>Your cart is empty. <a class="btn" href="index.php">Shop now</a></p>'; include '_footer.php'; exit; }
$total = 0;
foreach ($cart as $key => $qty) {
  list($pid) = explode('|', $key);
  $p = get_product($pdo, (int)$pid);
  if ($p) $total += (int)$p['price_cents'] * (int)$qty;
}
?>
<h1>Checkout</h1>
<form action="place_order.php" method="post" class="row">
  <fieldset>
    <legend>Contact</legend>
    <label>Full name<input name="customer_name" required></label>
    <label>Email<input type="email" name="email" required></label>
    <label>Phone<input name="phone" required></label>
  </fieldset>
  <fieldset>
    <legend>Shipping</legend>
    <label>Address<input name="address" required></label>
    <label>City<input name="city" required></label>
    <label>ZIP<input name="zip" required></label>
  </fieldset>
  <fieldset style="grid-column:1 / -1">
    <legend>Payment</legend>
    <p style="color:#c7d3df">This demo uses <strong>Cash on Delivery</strong> (no online payment). Your order will be saved in the database.</p>
  </fieldset>
  <div style="grid-column:1 / -1" class="flex" >
    <div class="price">Order total: <?= money_fmt((int)$total) ?></div>
    <button class="btn primary" type="submit">Place order</button>
  </div>
</form>
<?php include '_footer.php'; ?>
