<?php include 'includes/header.php'; include 'includes/db.php';
// Basic CRUD for products (no heavy validation - expand later)
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])){
  if($_POST['action']==='add'){
    $name=$_POST['name']; $price=$_POST['price']; $qty=$_POST['qty']; $cat=$_POST['category']; $thresh=$_POST['low_stock_threshold']?:5;
    $imgPath='uploads/product-images/default.png';
    if(isset($_FILES['image']) && $_FILES['image']['tmp_name']){
      $ext=pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
      $new='uploads/product-images/'.time().'.'.$ext; move_uploaded_file($_FILES['image']['tmp_name'],$new); $imgPath=$new;
    }
    $stmt=$pdo->prepare("INSERT INTO products (name,price,qty,category,image,low_stock_threshold) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$name,$price,$qty,$cat,$imgPath,$thresh]);
  }
  if($_POST['action']==='delete' && is_admin()){
    $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$_POST['id']]);
  }
  if($_POST['action']==='edit'){
    $stmt=$pdo->prepare("UPDATE products SET name=?,price=?,qty=?,category=?,low_stock_threshold=? WHERE id=?");
    $stmt->execute([$_POST['name'],$_POST['price'],$_POST['qty'],$_POST['category'],$_POST['low_stock_threshold'],$_POST['id']]);
  }
  header('Location: products.php'); exit;
}
$products=$pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<h1>Products</h1>
<div class="card">
  <h3>Add product</h3>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    <label>Name<input name="name" required></label>
    <label>Category<select name="category"><option>Shirts</option><option>Trousers</option><option>Jackets</option><option>Shoes</option></select></label>
    <label>Price<input name="price" type="number" step="0.01" required></label>
    <label>Qty<input name="qty" type="number" value="0" required></label>
    <label>Low stock threshold<input name="low_stock_threshold" type="number" value="5"></label>
    <label>Image<input type="file" name="image" accept="image/*"></label>
    <button type="submit">Add</button>
  </form>
</div>
<div class="card"><h3>All products</h3>
  <table class="table"><thead><tr><th>ID</th><th>Name</th><th>Cat</th><th>Price</th><th>Qty</th><th>Action</th></tr></thead><tbody>
  <?php foreach($products as $prod): ?>
    <tr><td><?=$prod['id']?></td><td><?=htmlspecialchars($prod['name'])?></td><td><?=htmlspecialchars($prod['category'])?></td><td><?=number_format($prod['price'],2)?></td><td><?=$prod['qty']?></td>
    <td>
      <form method="post" style="display:inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$prod['id']?>"><?php if(is_admin()): ?><button class="danger">Delete</button><?php endif; ?></form>
      <button onclick="prefillEdit(<?=json_encode($prod)?>)" type="button">Edit</button>
    </td></tr>
  <?php endforeach; ?>
  </tbody></table>
</div>

<div id="editModal" class="modal"><div class="modal-card"><h3>Edit product</h3>
  <form method="post"><input type="hidden" name="action" value="edit"><input name="id" id="e_id">
    <label>Name<input id="e_name" name="name"></label>
    <label>Category<select id="e_category" name="category"><option>Shirts</option><option>Trousers</option><option>Jackets</option><option>Shoes</option></select></label>
    <label>Price<input id="e_price" name="price" type="number" step="0.01"></label>
    <label>Qty<input id="e_qty" name="qty" type="number"></label>
    <label>Low stock threshold<input id="e_low" name="low_stock_threshold" type="number"></label>
    <button type="submit">Save</button> <button type="button" onclick="closeEdit()">Cancel</button>
  </form>
</div></div>

<?php include 'includes/footer.php'; ?>