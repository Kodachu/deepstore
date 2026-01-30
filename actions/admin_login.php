<?php
session_start();

$user=$_POST['user']??'';
$pass=$_POST['pass']??'';

$admins=file("../data/admins.txt");

foreach($admins as $a){
  list($lu,$lp)=explode("|",trim($a));
  if($user==$lu && $pass==$lp){
    $_SESSION['admin']=$lu;
    header("Location: ../admin.php");
    exit;
  }
}

echo "Admin inválido.";