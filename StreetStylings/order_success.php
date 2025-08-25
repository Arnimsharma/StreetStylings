<?php include '_header.php'; 
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<?php if(!$order): ?>
  <p>Order not found.</p>
<?php else: ?>
  <h1>Thank you! 🎉</h1>
  <p>Your order <strong>#<?= (int)$order['id'] ?></strong> has been placed. We sent a confirmation (demo) to <?= htmlspecialchars($order['email']) ?>.</p>
  <hr>
  <p><a class="btn" href="index.php">Continue shopping</a></p>
<?php endif; ?>
<?php include '_footer.php'; ?>
