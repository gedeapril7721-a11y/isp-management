<?php

include "../config/database.php";

$bulan  = isset($_GET['bulan']) ? $_GET['bulan'] : "";
$format = isset($_GET['format']) ? $_GET['format'] : "excel";

if($bulan != ""){
$data = mysqli_query($conn,"SELECT * FROM pelanggan WHERE MONTH(tanggal)='$bulan'");
}else{
$data = mysqli_query($conn,"SELECT * FROM pelanggan");
}


if($format == "excel"){

header("Content-Type: application/vnd-ms-excel");

if($bulan != ""){
header("Content-Disposition: attachment; filename=laporan_pelanggan_bulan_$bulan.xls");
}else{
header("Content-Disposition: attachment; filename=laporan_semua_pelanggan.xls");
}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Pelanggan</title>

<style>

table{
border-collapse:collapse;
width:100%;
}

table, th, td{
border:1px solid black;
padding:8px;
}

th{
background:#f2f2f2;
}

</style>

</head>

<body>

<h3>Laporan Data Pelanggan</h3>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Paket</th>
<th>Kecepatan</th>
<th>Status</th>
<th>Tanggal</th>
</tr>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['alamat']; ?></td>

<td>Rp <?= number_format($row['paket']); ?></td>

<td><?= $row['kecepatan']; ?> Mbps</td>

<td><?= $row['status']; ?></td>

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

</tr>

<?php } ?>

</table>

<?php
// jika format pdf tampilkan tombol print
if($format == "pdf"){
echo "<script>window.print()</script>";
}
?>

</body>
</html>