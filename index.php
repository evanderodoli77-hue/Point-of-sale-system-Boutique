<?php
session_start();
if(isset($_SESSION['user'])) header('Location: dashboard.php');
include 'includes/db.php';
$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT id, username, role, password FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = ['id'=>$user['id'],'username'=>$user['username'],'role'=>$user['role']];
        header('Location: dashboard.php'); exit;
    } else $message = 'Invalid credentials';
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>POS Boutique — Login</title><link rel="stylesheet" href="css/style.css"></head>
<body class="center">
  <div class="card">
    <h2>POS Boutique — Login</h2>
    <?php if($message): ?><p class="error"><?=htmlspecialchars($message)?></p><?php endif; ?>
    <form method="post">
      <label>Username<input name="username" required></label>
      <label>Password<input name="password" type="password" required></label>
      <button type="submit">Login</button>
    </form>
    <p class="muted">Default admin: <code>admin</code> / password: <code>admin123</code></p>
  </div>
</body>
</html>
