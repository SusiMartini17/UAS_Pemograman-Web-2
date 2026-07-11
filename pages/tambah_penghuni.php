<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Ambil data kamar yang masih kosong
$kamar = mysqli_query($conn, "SELECT * FROM kamar WHERE status='Kosong'");
?>

<div class="content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-12">

<div class="card shadow border-0 card-form">

<div class="card-header bg-primary text-white">

<h3 class="mb-0">
<i class="bi bi-person-plus-fill"></i>
Tambah Penghuni
</h3>

</div>

<div class="card-body p-5">

<form action="proses_tambah_penghuni.php" method="POST">

<div class="mb-3">
<label>Pilih Kamar</label>

<select name="id_kamar" class="form-control" required>

<option value="">-- Pilih Kamar --</option>

<?php
while($k=mysqli_fetch_assoc($kamar)){
?>

<option value="<?= $k['id_kamar']; ?>">
<?= $k['nomor_kamar']; ?> -
<?= $k['tipe']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Nama Penghuni
</label>

<input
type="text"
name="nama"
class="form-control rounded-3"
required>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Jenis Kelamin
</label>

<select
name="jk"
class="form-control rounded-3">
</textarea>

<option>Laki-laki</option>
<option>Perempuan</option>

</select>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
No HP
</label>

<input
type="text"
name="no_hp"
class="form-control rounded-3">
</textarea>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Alamat
</label>

<textarea
name="alamat"
class="form-control rounded-3">
</textarea>

</div>

<div class="mb-3">

<label class="form-label fw-semibold">
Tanggal Masuk
</label>

<input
type="date"
name="tgl_masuk"
class="form-control rounded-3">
</textarea>

<div class="text-center mt-4">

<button
class="btn btn-success px-5">

<i class="bi bi-check-circle-fill"></i>

Simpan

</button>

<a
href="penghuni.php"
class="btn btn-secondary px-5 ms-2">

<i class="bi bi-arrow-left-circle"></i>

Kembali

</a>

</div>

</div>

</div>

</div>

<?php
include '../includes/footer.php';
?>