<?php include 'auth.php'; ?>
<!doctype html><html><head><meta charset="utf-8"><title>POS Boutique</title><link rel="stylesheet" href="css/style.css"><script src="js/script.js" defer></script></head><body>
<header class="topbar"><div class="brand">POS Boutique</div><nav>
  <a href="dashboard.php">Dashboard</a>
  <a href="products.php">Products</a>
  <a href="sales.php">New Sale</a>
  <a href="customers.php">Customers</a>
  <a href="reports.php">Reports</a>
  <a href="settings.php">Settings</a>
  <a href="logout.php" class="danger">Logout (<?=htmlspecialchars($_SESSION['user']['username'])?>)</a>
</nav></header>
<main class="container">
