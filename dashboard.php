<?php include 'includes/header.php'; include 'includes/db.php';
// Quick metrics
$totalSales = $pdo->query("SELECT IFNULL(SUM(total_amount),0) FROM sales")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM sales")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE qty <= low_stock_threshold")->fetchColumn();
$productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
?>
<h1>Dashboard</h1>
<div class="grid">
  <div class="card">Total Sales<br><strong>KES <?=number_format($totalSales,2)?></strong></div>
  <div class="card">Orders<br><strong><?=$totalOrders?></strong></div>
  <div class="card">Products<br><strong><?=$productsCount?></strong></div>
  <div class="card">Low stock alerts<br><strong><?=$lowStock?></strong></div>
</div>
<section><h2>Latest Products</h2>
<?php $p = $pdo->query("SELECT id, name, price, qty, category FROM products ORDER BY id DESC LIMIT 6")->fetchAll();
if($p): ?>
  <div class="product-list"><?php foreach($p as $prod): ?>
    <div class="product"><strong><?=htmlspecialchars($prod['name'])?></strong><div><?=htmlspecialchars($prod['category'])?></div><div>KES <?=number_format($prod['price'],2)?></div><div>Stock <?=$prod['qty']?></div></div>
  <?php endforeach; ?></div>
<?php else: ?><p>No products yet.</p><?php endif; ?></section>
<?php include 'includes/footer.php'; ?>