<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="hero">
<h1>Admin Login</h1>
</section>

<main class="products" style="max-width:400px;margin:auto">
<div class="card">
<form action="actions/admin_login.php" method="post">
<input name="user" placeholder="Admin">
<input type="password" name="pass" placeholder="Senha">
<button class="btn">Entrar</button>
</form>
</div>
</main>

</body>
</html>