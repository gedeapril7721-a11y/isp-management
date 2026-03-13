<?php

include "../config/database.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$paket = $_POST['paket'];
$kecepatan = $_POST['kecepatan'];
$status = $_POST['status'];

mysqli_query($conn,
"UPDATE pelanggan 
SET nama='$nama',
alamat='$alamat',
paket='$paket',
kecepatan='$kecepatan',
status='$status'
WHERE id='$id'");

header("location:index.php");

?>