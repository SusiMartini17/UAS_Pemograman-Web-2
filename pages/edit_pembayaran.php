<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM pembayaran
WHERE id_bayar='$id'
");

$row = mysqli_fetch_assoc($data);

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
<i class="bi bi-pencil-square"></i>
Edit Pembayaran
</h4>

</div>

<div class="card-body">

<form action="proses_edit_pembayaran.php" method="POST">

<input
type="hidden"
name="id_bayar"
value="<?= $row['id_bayar']; ?>">

<div class="mb-3">

<label>Penghuni</label>

<select
name="id_penghuni"
class="form-control"
required>

<?php
while($p=mysqli_fetch_assoc($penghuni)){
?>

<option
value="<?= $p['id_penghuni']; ?>"
<?= ($row['id_penghuni']==$p['id_penghuni']) ? "selected" : "" ?>>

<?= $p['nama']; ?> (<?= $p['nomor_kamar']; ?>)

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
value="<?= $row['bulan']; ?>"
required>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
value="<?= $row['tanggal']; ?>"
required>

</div>

<div class="mb-3">

<label>Jumlah</label>

<input
type="number"
name="jumlah"
class="form-control"
value="<?= $row['jumlah']; ?>"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Lunas"
<?= $row['status']=="Lunas"?"selected":"";?>>

Lunas

</option>

<option value="Belum Lunas"
<?= $row['status']=="Belum Lunas"?"selected":"";?>>

Belum Lunas

</option>

</select>

</div>

<button class="btn btn-success">

<i class="bi bi-check-circle"></i>

Update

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