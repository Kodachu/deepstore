<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>VIP - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
<style>
.vip-box{
  max-width:900px;
  margin:40px auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:25px;
}
.vip-card{
  background:#0b1220;
  padding:30px;
  border-radius:18px;
  text-align:center;
}
.vip-card h2{color:gold}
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
  <h1>Planos VIP</h1>
  <p>Destaque seus produtos no DeepStore</p>
</section>

<div class="vip-box">

<div class="vip-card">
<h2>VIP Bronze</h2>
<p>Destaque básico</p>
<p class="price">R$ 19</p>
<a class="btn" href="#">Assinar</a>
</div>

<div class="vip-card">
<h2>VIP Gold</h2>
<p>Mais visibilidade</p>
<p class="price">R$ 39</p>
<a class="btn" href="#">Assinar</a>
</div>

<div class="vip-card">
<h2>VIP Black</h2>
<p>Topo da página</p>
<p class="price">R$ 79</p>
<a class="btn" href="#">Assinar</a>
</div>

</div>

</body>
</html>