<?php
include "../config/database.php";

if(isset($_POST['simpan'])){

    $nomor = $_POST['nomor_kamar'];
    $tipe  = $_POST['tipe'];
    $harga = $_POST['harga'];
    $status= $_POST['status'];

    mysqli_query($conn,"INSERT INTO kamar
    (nomor_kamar,tipe,harga,status)
    VALUES
    ('$nomor','$tipe','$harga','$status')");

    echo "<script>
            alert('Data berhasil disimpan');
            window.location='kamar.php';
          </script>";
}
?>

<?php
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h4>

<i class="bi bi-plus-circle"></i>

Tambah Data Kamar

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nomor Kamar</label>

<input
type="text"
name="nomor_kamar"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tipe</label>

<select
name="tipe"
class="form-select">

<option>Standar</option>
<option>VIP</option>

</select>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option>Kosong</option>
<option>Terisi</option>

</select>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="bi bi-save"></i>

Simpan

</button>

<a
href="kamar.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

<?php
include "../includes/footer.php";
?>