<?php
session_start();

if(!isset($_SESSION['admin'])){
  header("Location: admin_login.php");
  exit;
}

$users = file_exists("data/users.txt") ? file("data/users.txt") : [];
$products = file_exists("data/products.txt") ? file("data/products.txt") : [];
$vip = file_exists("data/vip_users.txt") ? file("data/vip_users.txt") : [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Admin - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
  <div class="logo">Deep<span>Store</span> ADMIN</div>
  <nav>
    <a href="index.php">Site</a>
    <a href="logout.php">Sair</a>
  </nav>
</header>

<section class="hero">
  <h1>Painel Administrativo</h1>
  <p>Gerencie usuários, VIP e anúncios.</p>
</section>

<main class="products">

<div class="card">
  <h3>👤 Usuários</h3>
  <p><?= count($users) ?> cadastrados</p>
</div>

<div class="card">
  <h3>📦 Anúncios</h3>
  <p><?= count($products) ?> ativos</p>
</div>

<div class="card">
  <h3>👑 VIP</h3>
  <p><?= count($vip) ?> usuários VIP</p>
</div>

</main>

<section style="padding:30px">

<h2>👑 Tornar usuário VIP</h2>

<form method="post" action="vip_add.php">
  <input name="user" placeholder="Usuário">
  <button class="btn">Adicionar VIP</button>
</form>

<hr style="margin:30px 0">

<h2>📦 Aprovar / Remover anúncios</h2>

<?php
foreach($products as $id=>$p){
  $p = trim($p);
  if(!$p) continue;
  $d = explode("|",$p);
  echo "
  <div class='card'>
    <b>{$d[1]}</b> - R$ {$d[2]}
    <br>
    <a class='btn' href='admin_delete_product.php?id=$id'>Excluir</a>
  </div>
  ";
}
?>

</section>

</body>
</html>