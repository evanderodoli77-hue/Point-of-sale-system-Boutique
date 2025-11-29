<?php include 'includes/header.php'; include 'includes/db.php';
// simple settings stored in table 'settings' as key/value
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['key'])){
  $k=$_POST['key']; $v=$_POST['value'];
  $pdo->prepare("INSERT INTO settings (`key`,`value`) VALUES (?,?) ON DUPLICATE KEY UPDATE `value`=?")->execute([$k,$v,$v]);
  header('Location: settings.php'); exit;
}
$settings = $pdo->query("SELECT `key`,`value` FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<h1>Settings</h1>
<div class="card"><form method="post"><label>Business name<input name="value" value="<?=htmlspecialchars($settings['business_name']??'POS Boutique')?>" /><input type="hidden" name="key" value="business_name"><button>Save</button></form></div>
<div class="card"><form method="post"><label>Tax percent<input name="value" value="<?=htmlspecialchars($settings['tax_percent']??'0')?>" /><input type="hidden" name="key" value="tax_percent"><button>Save</button></form></div>
<?php include 'includes/footer.php'; ?>