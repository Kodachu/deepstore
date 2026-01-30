<?php
session_start();

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

$users = file("../data/users.txt");

foreach($users as $u){
  list($lu,$lp) = explode("|",trim($u));
  if($user==$lu && $pass==$lp){
    $_SESSION['user']=$lu;
    header("Location: ../dashboard.php");
    exit;
  }
}

echo "Login inválido.";