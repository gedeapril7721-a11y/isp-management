<?php
session_start();

if(!isset($_SESSION['login'])){
header("location:../login.php");
exit;
}

include "../config/database.php";
include "../layout/header.php";
require_once "../models/PelangganModel.php";

$limit = 20;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$start = ($page - 1) * $limit;

$search = isset($_GET['search']) ? $_GET['search'] : "";

if($search != ""){

$data = mysqli_query($conn,"
SELECT * FROM pelanggan
WHERE nama LIKE '%$search%'
OR alamat LIKE '%$search%'
LIMIT $start,$limit
");

$totalData = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total FROM pelanggan
WHERE nama LIKE '%$search%'
OR alamat LIKE '%$search%'
"));

}else{

$model = new PelangganModel($conn);

$data = $model->getAll($start,$limit);

$totalData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pelanggan"));

}

$totalData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pelanggan"));

$totalPages = ceil($totalData['total'] / $limit);


$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pelanggan"));
$aktif = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as aktif FROM pelanggan WHERE status='aktif'"));
$berhenti = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as berhenti FROM pelanggan WHERE status='berhenti'"));

?>

<div class="row mb-4">

<div class="col-md-4">
<div class="card bg-primary text-white shadow">
<div class="card-body">
<h5>Total Pelanggan</h5>
<h2><?= $total['total']; ?></h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-success text-white shadow">
<div class="card-body">
<h5>Pelanggan Aktif</h5>
<h2><?= $aktif['aktif']; ?></h2>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card bg-danger text-white shadow">
<div class="card-body">
<h5>Pelanggan Berhenti</h5>
<h2><?= $berhenti['berhenti']; ?></h2>
</div>
</div>
</div>

</div>


<div class="d-flex justify-content-between align-items-center mb-3">

<div>

<a href="../index.php" class="btn btn-success">
<i class="bi bi-person-plus"></i> Tambah Pelanggan
</a>

</div>

<div>

<form method="GET" class="d-flex">

<input type="text"
name="search"
class="form-control"
placeholder="Cari pelanggan..."
value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>"
style="width:250px;">

<button class="btn btn-primary ms-2">
<i class="bi bi-search"></i>
</button>

</form>

</div>

</div>


<!-- EXPORT FILTER -->

<form method="GET" action="export.php" class="mb-3 d-flex gap-2 align-items-center">

<div class="position-relative">

<select name="bulan" class="form-control pe-4" style="width:200px">

<option value="">Semua Bulan</option>
<option value="01">Januari</option>
<option value="02">Februari</option>
<option value="03">Maret</option>
<option value="04">April</option>
<option value="05">Mei</option>
<option value="06">Juni</option>
<option value="07">Juli</option>
<option value="08">Agustus</option>
<option value="09">September</option>
<option value="10">Oktober</option>
<option value="11">November</option>
<option value="12">Desember</option>

</select>

<i class="bi bi-chevron-down position-absolute"
style="right:10px; top:10px;"></i>

</div>


<div class="position-relative">

<select name="format" class="form-control pe-4" style="width:170px">

<option value="excel">Export Excel</option>
<option value="pdf">Export PDF</option>

</select>

<i class="bi bi-chevron-down position-absolute"
style="right:10px; top:10px;"></i>

</div>


<button class="btn btn-primary">
<i class="bi bi-download"></i> Export
</button>

</form>


<table id="tabelPelanggan" class="table table-striped table-hover table-bordered">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Nama</th>
<th>Alamat</th>
<th>Paket</th>
<th>Kecepatan</th>
<th>Status</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = $start + 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['nama']; ?></td>

<td><?= $row['alamat']; ?></td>

<td>Rp <?= number_format($row['paket']); ?></td>

<td><?= $row['kecepatan']; ?> Mbps</td>

<td>

<?php if($row['status']=="aktif"){ ?>

<span class="badge bg-success">Aktif</span>

<?php } else { ?>

<span class="badge bg-danger">Berhenti</span>

<?php } ?>

</td>

<td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>

<td>

<div class="d-flex gap-2">

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Apakah yakin ingin menghapus pelanggan ini?')">
<i class="bi bi-trash"></i>
</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<nav class="mt-3">

<ul class="pagination justify-content-center">

<?php for($i=1;$i<=$totalPages;$i++){ ?>

<li class="page-item <?= ($i==$page)?'active':'' ?>">

<a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>">
<?= $i ?>
</a>

</li>

<?php } ?>

</ul>

</nav>


<script>

document.getElementById("searchInput").addEventListener("keyup", function(){

let filter = this.value.toLowerCase();
let rows = document.querySelectorAll("#tabelPelanggan tbody tr");

rows.forEach(function(row){

let text = row.textContent.toLowerCase();

if(text.includes(filter)){
row.style.display="";
}else{
row.style.display="none";
}

});

});

</script>


<?php include "../layout/footer.php"; ?>