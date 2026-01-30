<?php
session_start();
if(!isset($_SESSION['user'])) header("Location: login.php");

$id=$_GET['id'];
$file="data/chat_$id.txt";

if($_POST){
file_put_contents($file,$_SESSION['user'].": ".$_POST['m']."\n",FILE_APPEND);
}

$msgs=file_exists($file)?file($file):[];
?>
<link rel="stylesheet" href="css/style.css">

<div class="card" style="max-width:500px;margin:40px auto">
<h3>Chat</h3>
<div style="height:200px;overflow:auto">
<?php foreach($msgs as $m) echo "<p>$m</p>"; ?>
</div>
<form method="post">
<input name="m" placeholder="Mensagem">
<button class="btn">Enviar</button>
</form>
</div>