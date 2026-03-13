<?php

include "../config/database.php";

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$paket = $_POST['paket'];
$kecepatan = $_POST['kecepatan'];
$status = $_POST['status'];
$tanggal = $_POST['tanggal'];

mysqli_query($conn,
"INSERT INTO pelanggan (nama,alamat,paket,kecepatan,status,tanggal)
VALUES ('$nama','$alamat','$paket','$kecepatan','$status','$tanggal')");

header("location:index.php");

?>