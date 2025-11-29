<?php include 'includes/header.php'; include 'includes/db.php';
// basic daily & monthly report
$today = date('Y-m-d');
$daily = $pdo->prepare("SELECT IFNULL(SUM(total_amount),0) as total, COUNT(*) as orders FROM sales WHERE DATE(created_at)=?");
$daily->execute([$today]); $d = $daily->fetch();
$month = date('Y-m');
$monthly = $pdo->prepare("SELECT IFNULL(SUM(total_amount),0) as total, COUNT(*) as orders FROM sales WHERE DATE_FORMAT(created_at, '%Y-%m')=?");
$monthly->execute([$month]); $m = $monthly->fetch();
$best = $pdo->query("SELECT p.name, SUM(si.qty) as qty_sold FROM sale_items si JOIN products p ON p.id=si.product_id GROUP BY si.product_id ORDER BY qty_sold DESC LIMIT 10")->fetchAll();
?>
<h1>Reports</h1>
<div class="grid">
  <div class="card">Today's Sales<br><strong>KES <?=number_format($d['total'],2)?></strong><div><?=$d['orders']?> orders</div></div>
  <div class="card">This month<br><strong>KES <?=number_format($m['total'],2)?></strong><div><?=$m['orders']?> orders</div></div>
</div>
<div class="card"><h3>Best selling</h3><ol><?php foreach($best as $b): ?><li><?=htmlspecialchars($b['name'])?> — <?=$b['qty_sold']?></li><?php endforeach; ?></ol></div>
<?php include 'includes/footer.php'; ?>