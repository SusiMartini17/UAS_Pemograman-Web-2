<?php
include "../config/database.php";
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"
SELECT * FROM penghuni
WHERE id_penghuni='$id'
");

$p = mysqli_fetch_assoc($data);

$kamar = mysqli_query($conn,"
SELECT * FROM kamar
");
?>

<div class="content">

<div class="container-fluid">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h3>

<i class="bi bi-pencil-square"></i>

Edit Penghuni

</h3>

</div>

<div class="card-body">

<form action="update_penghuni.php" method="POST">

<input
type="hidden"
name="id_penghuni"
value="<?= $p['id_penghuni']; ?>">

<div class="mb-3">

<label>Pilih Kamar</label>

<select
name="id_kamar"
class="form-control">

<?php
while($k=mysqli_fetch_assoc($kamar)){
?>

<option
value="<?= $k['id_kamar']; ?>"

<?=($k['id_kamar']==$p['id_kamar'])?'selected':'';?>>

<?= $k['nomor_kamar']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $p['nama']; ?>">

</div>

<div class="mb-3">

<label>Jenis Kelamin</label>

<select
name="jk"
class="form-control">

<option <?=($p['jk']=="Laki-laki")?"selected":"";?>>
Laki-laki
</option>

<option <?=($p['jk']=="Perempuan")?"selected":"";?>>
Perempuan
</option>

</select>

</div>

<div class="mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control"
value="<?= $p['no_hp']; ?>">

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"><?= $p['alamat']; ?></textarea>

</div>

<div class="mb-3">

<label>Tanggal Masuk</label>

<input
type="date"
name="tgl_masuk"
class="form-control"
value="<?= $p['tgl_masuk']; ?>">

</div>

<button class="btn btn-success">

<i class="bi bi-save"></i>

Update

</button>

<a
href="penghuni.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php
include "../includes/footer.php";
?>