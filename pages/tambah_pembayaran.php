<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

$penghuni = mysqli_query($conn,"
SELECT penghuni.id_penghuni,
penghuni.nama,
kamar.nomor_kamar
FROM penghuni
JOIN kamar
ON penghuni.id_kamar=kamar.id_kamar
");
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>
<i class="bi bi-cash-stack"></i>
Tambah Pembayaran
</h4>

</div>

<div class="card-body">

<form action="proses_tambah_pembayaran.php" method="POST">

<div class="mb-3">

<label>Penghuni</label>

<select
name="id_penghuni"
class="form-control"
required>

<option value="">-- Pilih Penghuni --</option>

<?php
while($p=mysqli_fetch_assoc($penghuni)){
?>

<option value="<?= $p['id_penghuni']; ?>">

<?= $p['nama']; ?>

(<?= $p['nomor_kamar']; ?>)

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Bulan</label>

<input
type="month"
name="bulan"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jumlah Pembayaran</label>

<input
type="number"
name="jumlah"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Lunas">
Lunas
</option>

<option value="Belum Lunas">
Belum Lunas
</option>

</select>

</div>

<button
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Simpan

</button>

<a
href="pembayaran.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>