<?php
session_start();

if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}

$user = $_SESSION['user'];
$name = $_SESSION['name'] ?? $user;
$vip  = $_SESSION['vip'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Dashboard - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="index.php">Inicio</a>
<a href="dashboard.php">Menu Usuario</a>
<a href="logout.php">Sair</a>
</nav>
</header>

<section class="hero">
<h1>Olá, <?= htmlspecialchars($name) ?> <?= $vip ? "👑 VIP" : "" ?></h1>
<p>Painel do cliente DeepStore</p>
</section>

<main class="products">

<div class="card">
<h3>📦 Anunciar</h3>
<p>Publique seus produtos no marketplace.</p>
<a class="btn" href="post.php">Criar anúncio</a>
</div>

<div class="card">
<h3>📋 Meus anúncios</h3>
<p>Veja, edite ou apague seus produtos.</p>
<a class="btn" href="my_ads.php">Conferir anúncios</a>
</div>

<div class="card">
<h3>💬 Chats</h3>
<p>Converse com compradores.</p>
<a class="btn" href="chats.php">Abrir chats</a>
</div>

<div class="card">
<h3>👑 VIP</h3>
<p>Destaque seus anúncios.</p>
<a class="btn" href="vip.php">Área VIP</a>
</div>

<div class="card">
<h3>🚪 Logout</h3>
<p>Sair da sua conta.</p>
<a class="btn" href="logout.php">Sair</a>
</div>

</main>

<footer style="text-align:center;padding:30px;color:#666">
© <?= date("Y") ?> DeepStore
</footer>

</body>
</html>