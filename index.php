<?php include "layout/header.php"; ?>

<form method="POST" action="pelanggan/create.php">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" required>
</div>

<div class="mb-3">
<label>Alamat</label>
<input type="text" name="alamat" class="form-control" required>
</div>

<div class="mb-3">
<label>Paket Internet</label>
<select name="paket" class="form-control" required>

<option value="">-- Pilih Paket --</option>

<option value="250000">Paket 250.000</option>
<option value="500000">Paket 500.000</option>
<option value="750000">Paket 750.000</option>

</select>
</div>

<div class="mb-3">
<label>Kecepatan Internet</label>
<select name="kecepatan" class="form-control" required>

<option value="">-- Pilih Kecepatan --</option>

<option value="50">50 Mbps</option>
<option value="100">100 Mbps</option>
<option value="150">150 Mbps</option>

</select>
</div>

<div class="mb-3">
<label>Status Pelanggan</label>
<select name="status" class="form-control" required>

<option value="">-- Pilih Status --</option>

<option value="aktif">Aktif</option>
<option value="berhenti">Berhenti</option>

</select>
</div>
<div class="mb-3">

<label>Tanggal Berlangganan</label>

<input type="date" name="tanggal" class="form-control" required>

</div>

<button class="btn btn-success">Tambah Pelanggan</button>

<a href="pelanggan/index.php" class="btn btn-primary">
Lihat Data Pelanggan
</a>

</form>

<?php include "layout/footer.php"; ?>