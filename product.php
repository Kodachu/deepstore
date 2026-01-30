<?php
session_start();

$products = file_exists("data/products.txt") ? file("data/products.txt") : [];

$id = $_GET['id'] ?? null;
if($id === null || !isset($products[$id])){
  die("Produto não encontrado.");
}

$p = trim($products[$id]);
list($user,$title,$price,$desc,$photo,$vip,$status) = array_pad(explode("|",$p),7,"");

$users = file_exists("data/users.txt") ? file("data/users.txt") : [];
$tel = "";
$city = "";

foreach($users as $u){
  $u = trim($u);
  if(!$u) continue;
  list($name,$uuser,$pass,$email,$phone,$ucity) = array_pad(explode("|",$u),6,"");
  if($uuser == $user){
    $tel = $phone;
    $city = $ucity;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title) ?> - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="index.php">Inicio</a>
<a href="dashboard.php">Menu Usuario</a>
<a href="cart.php">🛒</a>
</nav>
</header>

<section class="hero">
<h1><?= htmlspecialchars($title) ?></h1>
<p><?= htmlspecialchars($city) ?></p>
</section>

<main class="products" style="max-width:700px;margin:auto">
<div class="card">

<img src="uploads/<?= $photo ?>" style="height:260px;border-radius:12px">

<h2><?= htmlspecialchars($title) ?></h2>
<p class="price">R$ <?= htmlspecialchars($price) ?></p>

<p><?= nl2br(htmlspecialchars($desc)) ?></p>

<hr style="opacity:.2">

<p>👤 Vendedor: <b><?= htmlspecialchars($user) ?></b></p>
<p>📞 Contato: <b><?= htmlspecialchars($tel) ?></b></p>
<p>📍 Cidade: <b><?= htmlspecialchars($city) ?></b></p>

<div style="display:flex;gap:10px;margin-top:15px">
<a class="btn" href="cart.php?add=<?= $id ?>">🛒 Carrinho</a>
<a class="btn" href="chat.php?user=<?= $user ?>">💬 Chat</a>
</div>

</div>
</main>

</body>
</html>