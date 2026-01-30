<?php
session_start();
if(!isset($_SESSION['user'])){
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];
$user = $_SESSION['user'];
$file = "data/chat_$id.txt";

if($_POST){
  $msg = strip_tags($_POST['msg']);
  file_put_contents($file,"$user|$msg\n",FILE_APPEND);
}

$chat = file_exists($file)?file($file):[];
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Chat</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="dashboard.php">Dashboard</a>
</nav>
</header>

<div class="chat-box">

<h3>Chat do produto</h3>

<?php foreach($chat as $c):
list($u,$m)=explode("|",$c);
$class = $u==$user?"me":"";
?>
<div class="msg <?=$class?>">
<b><?=$u?></b>: <?=$m?>
</div>
<?php endforeach; ?>

<form method="post">
<input name="msg" placeholder="Digite sua mensagem">
<button>Enviar</button>
</form>

</div>

</body>
</html>