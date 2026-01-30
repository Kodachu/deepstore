<?php
$msg = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $user  = trim($_POST["user"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $pass  = trim($_POST["pass"] ?? "");
    $pass2 = trim($_POST["pass2"] ?? "");

    if ($name && $user && $email && $phone && $pass && $pass2) {

        if ($pass !== $pass2) {
            $msg = "As senhas não coincidem.";
            $type = "error";
            goto end;
        }

        if (!is_dir("data")) mkdir("data");

        $file = "data/users.txt";
        if (!file_exists($file)) file_put_contents($file, "");

        $users = file($file, FILE_IGNORE_NEW_LINES);

        foreach ($users as $u) {
            list($savedUser) = explode("|", $u);
            if ($savedUser === $user) {
                $msg = "Usuário já existe!";
                $type = "error";
                goto end;
            }
        }

        $hash = password_hash($pass, PASSWORD_DEFAULT);
        file_put_contents($file, "$user|$hash|$name|$email|$phone|0\n", FILE_APPEND);

        $msg = "Conta criada com sucesso!";
        $type = "success";
    } else {
        $msg = "Preencha todos os campos.";
        $type = "error";
    }
}
end:
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Registrar - DeepStore</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/style.css">
<style>
.notice{
  padding:10px;
  border-radius:8px;
  margin-bottom:10px;
  text-align:center;
  font-weight:600;
}
.success{background:#1f8f4a;color:white}
.error{background:#a83232;color:white}
</style>
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="index.php">Inicio</a>
<a href="login.php">Login</a>
</nav>
</header>

<section class="hero">
<h1>Criar conta</h1>
<p>Entre para o DeepStore</p>
</section>

<main class="products" style="max-width:420px;margin:auto">
<div class="card">

<?php if($msg): ?>
<div class="notice <?= $type ?>"><?= $msg ?></div>
<?php endif; ?>

<form method="post">
<input name="name" placeholder="Nome completo" required>
<input name="user" placeholder="Usuário" required>
<input name="email" type="email" placeholder="Email" required>
<input name="phone" placeholder="Telefone para contato" required>
<input type="password" name="pass" placeholder="Senha" required>
<input type="password" name="pass2" placeholder="Confirmar senha" required>
<button class="btn">Registrar</button>
</form>

</div>
</main>

<script>
setTimeout(()=>{
  const n=document.querySelector(".notice");
  if(n) n.style.display="none";
},4000);
</script>

</body>
</html>