<?php
session_start();
$products = file_exists("data/products.txt") ? file("data/products.txt") : [];

if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];

if(isset($_GET['id'])){
  $_SESSION['cart'][] = $_GET['id'];
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Carrinho - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
<style>
.cart-box{max-width:900px;margin:40px auto}
.cart-item{
  background:#0b1220;
  padding:15px;
  border-radius:12px;
  margin-bottom:12px;
  display:flex;
  gap:15px;
}
.cart-item img{width:90px;height:70px;object-fit:cover;border-radius:8px}
</style>
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
</nav>
</header>

<section class="hero">
<h1>Seu Carrinho</h1>
</section>

<div class="cart-box">

<?php
foreach($_SESSION['cart'] as $id){
  if(!isset($products[$id])) continue;
  list($u,$t,$p,$d,$ph)=explode("|",$products[$id]);
  $total += $p;

  echo "<div class='cart-item'>
    <img src='uploads/$ph'>
    <div>
      <h3>$t</h3>
      <p class='price'>R$ $p</p>
    </div>
  </div>";
}
?>

<h2>Total: R$ <?= $total ?></h2>
<a class="btn" href="#">Finalizar compra</a>

</div>

</body>
</html>