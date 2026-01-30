<?php
session_start();
$msg = "";

if($_POST){
  $user = trim($_POST['user'] ?? "");
  $pass = trim($_POST['pass'] ?? "");

  // ADMIN FIXO
  if($user === "admin" && $pass === "123456"){
    $_SESSION['user'] = $user;
    $_SESSION['admin'] = true;
    header("Location: dashboard.php");
    exit;
  }

  // USUÁRIOS CADASTRADOS
  if(file_exists("data/users.txt")){
    $users = file("data/users.txt", FILE_IGNORE_NEW_LINES);

    foreach($users as $u){
      if(!$u) continue;

      list($uUser,$uPass,$uName,$uEmail,$uPhone,$uVip) = array_pad(explode("|",$u),6,"");

      if($uUser === $user && password_verify($pass,$uPass)){
        $_SESSION['user'] = $uUser;
        $_SESSION['name'] = $uName;
        $_SESSION['vip']  = $uVip;

        header("Location: dashboard.php");
        exit;
      }
    }
  }

  $msg = "Usuário ou senha inválidos";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="index.php">Inicio</a>
<a href="register.php">Registrar</a>
</nav>
</header>

<section class="hero">
<h1>Entrar</h1>
<p>Acesse sua conta</p>
</section>

<main class="products" style="max-width:420px;margin:auto">
<div class="card">

<?php if($msg) echo "<p style='color:gold;text-align:center'>$msg</p>"; ?>

<form method="post">
<input name="user" placeholder="Usuário" required>
<input type="password" name="pass" placeholder="Senha" required>
<button class="btn">Entrar</button>
</form>

</div>
</main>

</body>
</html>