<?php

session_start();
include "config/database.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn,
"SELECT * FROM users WHERE username='$username' AND password='$password'");

$data = mysqli_fetch_assoc($query);

if($data){

$_SESSION['login'] = true;
$_SESSION['username'] = $data['username'];

header("location:pelanggan/index.php");

}else{

echo "Login gagal";

}

?>