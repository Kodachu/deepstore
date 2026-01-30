<?php
$user=$_POST['user']??'';
$pass=$_POST['pass']??'';

file_put_contents("../data/users.txt","$user|$pass\n",FILE_APPEND);

header("Location: ../login.php");