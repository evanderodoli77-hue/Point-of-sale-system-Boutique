<?php include 'includes/header.php'; include 'includes/db.php';
// Simplified sales flow: add items to cart and create sale
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='complete_sale'){
  $items = json_decode($_POST['items'], true);
  $total = floatval($_POST['total']);
  $tax = floatval($_POST['tax']);
  $discount = floatval($_POST['discount']);
  $customer_id = $_POST['customer_id']?:null;
  $stmt=$pdo->prepare("INSERT INTO sales (customer_id, total_amount, tax, discount, created_at) VALUES (?,?,?,?,NOW())");
  $stmt->execute([$customer_id,$total,$tax,$discount]);
  $sale_id = $pdo->lastInsertId();
  $sstmt = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, qty, unit_price) VALUES (?,?,?,?)");
  foreach($items as $it){
    $sstmt->execute([$sale_id,$it['id'],$it['qty'],$it['price']]);
    // reduce stock
    $pdo->prepare("UPDATE products SET qty = qty - ? WHERE id = ?")->execute([$it['qty'],$it['id']]);
  }
  echo json_encode(['status'=>'ok','sale_id'=>$sale_id]); exit;
}
$products = $pdo->query("SELECT id,name,price,qty FROM products WHERE qty>0")->fetchAll();
$customers = $pdo->query("SELECT id,name FROM customers ORDER BY name")->fetchAll();
?>
<h1>New Sale</h1>
<div class="card">
  <div>
    <label>Customer<select id="customer"><?=$customers ? '<option value="">Walk-in</option>' : ''?>
      <?php foreach($customers as $c): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?>
    </select></label>
  </div>
  <div class="grid two">
    <div>
      <h3>Products</h3>
      <div class="product-grid"><?php foreach($products as $p): ?>
        <div class="product-card" data-id="<?=$p['id']?>" data-name="<?=htmlspecialchars($p['name'])?>" data-price="<?=$p['price']?>">
          <strong><?=htmlspecialchars($p['name'])?></strong><div>KES <?=number_format($p['price'],2)?></div><div>Stock <?=$p['qty']?></div>
          <button onclick="addToCart(this)">Add</button>
        </div>
      <?php endforeach; ?></div>
    </div>
    <div>
      <h3>Cart</h3>
      <div id="cart"></div>
      <label>Tax (%)<input id="tax" type="number" value="0"></label>
      <label>Discount (KES)<input id="discount" type="number" value="0"></label>
      <div id="totals"></div>
      <button onclick="completeSale()">Complete Sale</button>
    </div>
  </div>
</div>
<script>
// client side cart behavior
let cart = [];
function addToCart(btn){
  const card = btn.closest('.product-card');
  const id=card.dataset.id, name=card.dataset.name, price=parseFloat(card.dataset.price);
  const found = cart.find(i=>i.id==id);
  if(found) found.qty++;
  else cart.push({id:parseInt(id), name, price, qty:1});
  renderCart();
}
function renderCart(){
  const el = document.getElementById('cart');
  el.innerHTML=cart.map(i=>`<div>${i.name} — ${i.qty} x KES ${i.price.toFixed(2)} <button onclick="mod(${i.id},1)">+</button><button onclick="mod(${i.id},-1)">-</button></div>`).join('');
  recalc();
}
function mod(id, delta){ const it=cart.find(i=>i.id==id); if(!it) return; it.qty+=delta; if(it.qty<=0) cart=cart.filter(i=>i.id!=id); renderCart(); }
function recalc(){
  let subtotal = cart.reduce((s,i)=> s + i.price*i.qty,0);
  let taxPct = parseFloat(document.getElementById('tax').value)||0;
  let discount = parseFloat(document.getElementById('discount').value)||0;
  let tax = subtotal * taxPct/100;
  let total = subtotal + tax - discount;
  document.getElementById('totals').innerText = `Subtotal: KES ${subtotal.toFixed(2)} | Tax: KES ${tax.toFixed(2)} | Discount: KES ${discount.toFixed(2)} | Total: KES ${total.toFixed(2)}`;
}
function completeSale(){
  const items = cart.map(i=>({id:i.id, qty:i.qty, price:i.price}));
  const totalText = document.getElementById('totals').innerText;
  let subtotal = cart.reduce((s,i)=> s + i.price*i.qty,0);
  let taxPct = parseFloat(document.getElementById('tax').value)||0;
  let discount = parseFloat(document.getElementById('discount').value)||0;
  let tax = subtotal * taxPct/100;
  let total = subtotal + tax - discount;
  fetch('sales.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:`action=complete_sale&items=${encodeURIComponent(JSON.stringify(items))}&total=${total}&tax=${tax}&discount=${discount}&customer_id=${document.getElementById('customer').value}`})
    .then(r=>r.json()).then(j=>{ if(j.status==='ok'){ alert('Sale saved: '+j.sale_id); location.reload(); } else alert('Error'); });
}
</script>
<?php include 'includes/footer.php'; ?>