<?php
session_start();

if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}

$msg = "";

if($_POST){
  $title = trim($_POST['title']);
  $desc  = trim($_POST['desc']);
  $price = trim($_POST['price']);
  $city  = trim($_POST['city']);
  $cat   = trim($_POST['cat']);

  if($title && $price){

    $imgs = [];

    for($i=1;$i<=3;$i++){
      if(!empty($_FILES["img$i"]["name"])){
        $name = time()."_".$i."_".basename($_FILES["img$i"]["name"]);
        move_uploaded_file($_FILES["img$i"]["tmp_name"], "uploads/$name");
        $imgs[] = $name;
      }
    }

    $img1 = $imgs[0] ?? "";
    $img2 = $imgs[1] ?? "";
    $img3 = $imgs[2] ?? "";

    $line = $_SESSION['user']."|$title|$price|$desc|$img1,$img2,$img3|$city|$cat|1\n";
    file_put_contents("data/products.txt", $line, FILE_APPEND);

    $msg = "✅ Anúncio publicado com sucesso!";
  } else {
    $msg = "❌ Preencha título e valor.";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Novo anúncio - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
<a href="logout.php">Sair</a>
</nav>
</header>

<section class="hero">
<h1>📦 Criar anúncio</h1>
<p>Publique seu produto no DeepStore</p>
</section>

<main class="products" style="max-width:520px;margin:auto">

<div class="card">

<?php if($msg) echo "<p style='text-align:center;color:gold'>$msg</p>"; ?>

<form method="post" enctype="multipart/form-data">

<input name="title" placeholder="Título do produto" required>

<textarea name="desc" placeholder="Descrição detalhada" style="width:100%;padding:10px;border-radius:10px;margin:6px 0"></textarea>

<input name="price" placeholder="Valor (R$)" required>

<input name="city" placeholder="Localização / Cidade">

<input name="cat" placeholder="Categoria">

<p style="font-size:13px;color:#aaa">Imagens (até 3)</p>
<input type="file" name="img1">
<input type="file" name="img2">
<input type="file" name="img3">

<button class="btn">Publicar anúncio</button>

</form>

</div>

</main>

</body>
</html>