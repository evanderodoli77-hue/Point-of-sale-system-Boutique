<?php include 'includes/header.php'; include 'includes/db.php';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])){
  if($_POST['action']==='add'){ $stmt=$pdo->prepare("INSERT INTO customers (name, contact) VALUES (?,?)"); $stmt->execute([$_POST['name'],$_POST['contact']]); }
  if($_POST['action']==='delete' && is_admin()){ $pdo->prepare("DELETE FROM customers WHERE id=?")->execute([$_POST['id']]); }
  header('Location: customers.php'); exit;
}
$customers=$pdo->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll();
?>
<h1>Customers</h1>
<div class="card"><h3>Add customer</h3>
<form method="post"><input type="hidden" name="action" value="add"><label>Name<input name="name" required></label><label>Contact<input name="contact"></label><button>Add</button></form></div>
<div class="card"><h3>All customers</h3><ul><?php foreach($customers as $c): ?><li><?=htmlspecialchars($c['name'])?> — <?=htmlspecialchars($c['contact'])?> <?php if(is_admin()): ?><form method="post" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$c['id']?>"><button class="danger">Delete</button></form><?php endif; ?></li><?php endforeach; ?></ul></div>
<?php include 'includes/footer.php'; ?>