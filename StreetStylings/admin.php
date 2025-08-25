<?php include '_header.php';
$pass = $_GET['pass'] ?? '';
$ok = $pass === 'admin123';
if (!$ok) { echo '<p>For demo, add <code>?pass=admin123</code> to view orders.</p>'; include '_footer.php'; exit; }
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Orders</h1>
<table>
  <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>When</th></tr></thead>
  <tbody>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td><?= htmlspecialchars($o['customer_name']) ?> (<?= htmlspecialchars($o['email']) ?>)</td>
        <td><?= money_fmt((int)$o['total_cents']) ?></td>
        <td><?= htmlspecialchars($o['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include '_footer.php'; ?>
