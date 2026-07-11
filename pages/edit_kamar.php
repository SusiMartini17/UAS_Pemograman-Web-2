<?php
include "../config/database.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar='$id'");
$row = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nomor = $_POST['nomor_kamar'];
    $tipe = $_POST['tipe'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE kamar SET

        nomor_kamar='$nomor',
        tipe='$tipe',
        harga='$harga',
        status='$status'

        WHERE id_kamar='$id'
    ");

    echo "
    <script>

        alert('Data berhasil diupdate');

        window.location='kamar.php';

    </script>
    ";
}

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-warning text-dark">

<h4>

<i class="bi bi-pencil-square"></i>

Edit Data Kamar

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
value="<?= $row['nomor_kamar']; ?>"
required>

</div>

<div class="mb-3">

<label>Tipe</label>

<select
name="tipe"
class="form-select">

<option
<?= ($row['tipe']=="Standar")?"selected":""; ?>>

Standar

</option>

<option
<?= ($row['tipe']=="VIP")?"selected":""; ?>>

VIP

</option>

</select>

</div>

<div class="mb-3">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
value="<?= $row['harga']; ?>"
required>

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option
<?= ($row['status']=="Kosong")?"selected":""; ?>>

Kosong

</option>

<option
<?= ($row['status']=="Terisi")?"selected":""; ?>>

Terisi

</option>

</select>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

<i class="bi bi-save"></i>

Update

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