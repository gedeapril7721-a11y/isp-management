<?php

include "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM pelanggan WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

include "../layout/header.php";

?>

<h4>Edit Data Pelanggan</h4>

<form method="POST" action="update.php">

<input type="hidden" name="id" value="<?= $d['id']; ?>">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" value="<?= $d['nama']; ?>" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<input type="text" name="alamat" value="<?= $d['alamat']; ?>" class="form-control" required>
</div>

<div class="mb-3">
<label>Paket Internet</label>
<select name="paket" class="form-control" required>

<option value="250000" <?= $d['paket']==250000 ? 'selected':'' ?>>250.000</option>
<option value="500000" <?= $d['paket']==500000 ? 'selected':'' ?>>500.000</option>
<option value="750000" <?= $d['paket']==750000 ? 'selected':'' ?>>750.000</option>

</select>
</div>

<div class="mb-3">
<label>Kecepatan Internet</label>
<select name="kecepatan" class="form-control" required>

<option value="50" <?= $d['kecepatan']==50 ? 'selected':'' ?>>50 Mbps</option>
<option value="100" <?= $d['kecepatan']==100 ? 'selected':'' ?>>100 Mbps</option>
<option value="150" <?= $d['kecepatan']==150 ? 'selected':'' ?>>150 Mbps</option>

</select>
</div>

<div class="mb-3">
<label>Status Pelanggan</label>
<select name="status" class="form-control" required>

<option value="aktif" <?= $d['status']=="aktif" ? 'selected':'' ?>>Aktif</option>
<option value="berhenti" <?= $d['status']=="berhenti" ? 'selected':'' ?>>Berhenti</option>

</select>
</div>

<button class="btn btn-primary">Update Data</button>

<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php include "../layout/footer.php"; ?>