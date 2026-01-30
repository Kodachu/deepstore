<?php
session_start();
if(!isset($_SESSION['user'])){
 header("Location: login.php");
 exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Meus chats</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="top">
<div class="logo">Deep<span>Store</span></div>
<nav>
<a href="dashboard.php">Dashboard</a>
</nav>
</header>

<div class="container">
<h2>💬 Seus chats</h2>

<?php
foreach(glob("data/chat_*.txt") as $f){
 $id = preg_replace("/\D/","",$f);
 echo "<a class='btn' href='chat.php?id=$id'>Chat produto #$id</a><br><br>";
}
?>

</div>

</body>
</html>