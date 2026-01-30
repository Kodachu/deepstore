<?php
session_start();

$products = file_exists("data/products.txt") ? file("data/products.txt") : [];

$q = $_GET['q'] ?? "";
$cidade = $_GET['cidade'] ?? "";
$regiao = $_GET['regiao'] ?? "";
$categoria = $_GET['categoria'] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>DeepStore PRO</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
  <div class="logo">Deep<span>Store</span></div>

  <form method="get" class="search">
    <input type="text" name="q" placeholder="Produto..." value="<?= htmlspecialchars($q) ?>">
    <input type="text" name="cidade" placeholder="Cidade..." value="<?= htmlspecialchars($cidade) ?>">

    <select name="regiao">
      <option value="">Região</option>
      <option <?= $regiao=="Norte"?"selected":"" ?>>Norte</option>
      <option <?= $regiao=="Nordeste"?"selected":"" ?>>Nordeste</option>
      <option <?= $regiao=="Centro-Oeste"?"selected":"" ?>>Centro-Oeste</option>
      <option <?= $regiao=="Sudeste"?"selected":"" ?>>Sudeste</option>
      <option <?= $regiao=="Sul"?"selected":"" ?>>Sul</option>
    </select>

    <select name="categoria">
      <option value="">Categoria</option>
      <option <?= $categoria=="Eletrônicos"?"selected":"" ?>>Eletrônicos</option>
      <option <?= $categoria=="Veículos"?"selected":"" ?>>Veículos</option>
      <option <?= $categoria=="Imóveis"?"selected":"" ?>>Imóveis</option>
      <option <?= $categoria=="Serviços"?"selected":"" ?>>Serviços</option>
      <option <?= $categoria=="Games"?"selected":"" ?>>Games</option>
    </select>

    <button>Buscar</button>
  </form>

  <nav>
    <?php if(isset($_SESSION['user'])): ?>
      <a href="dashboard.php">Menu Usuario</a>
      <a href="cart.php">🛒</a>
      <a href="logout.php">Sair</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Registrar</a>
    <?php endif; ?>
  </nav>
</header>

<section class="hero">
  <h1>DeepStore PRO</h1>
  <p>Compre, venda e destaque seus anúncios no marketplace moderno.</p>
</section>

<main class="products">

<?php
$found = false;

foreach($products as $id => $p){
  $p = trim($p);
  if(!$p) continue;

  // user|title|price|desc|photo|vip|status|cidade|regiao|categoria
  $d = array_pad(explode("|",$p),10,"");

  [$user,$title,$price,$desc,$photo,$vip,$status,$pcidade,$pregiao,$pcategoria] = $d;

  if($status != 1) continue;
  if($q && stripos($title,$q) === false) continue;
  if($cidade && stripos($pcidade,$cidade) === false) continue;
  if($regiao && $pregiao != $regiao) continue;
  if($categoria && $pcategoria != $categoria) continue;

  $found = true;

  echo "
  <div class='card'>
    <img src='uploads/$photo' alt='$title'>
    <h3>$title</h3>
    <small>$pcidade • $pcategoria</small>
    <p class='price'>R$ $price</p>
    <a href='product.php?id=$id' class='btn'>Ver anúncio</a>
  </div>
  ";
}

if(!$found){
  echo "<p style='grid-column:1/-1;text-align:center;color:#aaa'>Nenhum anúncio encontrado.</p>";
}
?>

</main>

<footer style="text-align:center;padding:25px;color:#666">
© <?= date("Y") ?> DeepStore PRO
</footer>

</body>
</html>