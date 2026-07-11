<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

$bulan = "";

if(isset($_GET['bulan'])){
    $bulan = $_GET['bulan'];
    $query = mysqli_query($conn,"
    SELECT pembayaran.*, penghuni.nama, kamar.nomor_kamar
    FROM pembayaran
    JOIN penghuni ON pembayaran.id_penghuni=penghuni.id_penghuni
    JOIN kamar ON penghuni.id_kamar=kamar.id_kamar
    WHERE pembayaran.bulan='$bulan'
    ");
}else{

    $query = mysqli_query($conn,"
    SELECT pembayaran.*, penghuni.nama, kamar.nomor_kamar
    FROM pembayaran
    JOIN penghuni ON pembayaran.id_penghuni=penghuni.id_penghuni
    JOIN kamar ON penghuni.id_kamar=kamar.id_kamar
    ");

}
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>
<i class="bi bi-file-earmark-bar-graph"></i>
Laporan Pembayaran
</h4>

</div>

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-4">

<input
type="month"
name="bulan"
class="form-control">

</div>

<div class="col-md-2">

<button class="btn btn-primary">

<i class="bi bi-search"></i>

Tampilkan

</button>

</div>

<div class="col-md-3">

<a href="cetak_laporan.php?bulan=<?= $bulan ?>"
class="btn btn-success"
target="_blank">

<i class="bi bi-printer"></i>

Cetak

</a>

</div>

</div>

</form>

<br>

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Nama</th>
<th>Kamar</th>
<th>Bulan</th>
<th>Tanggal</th>
<th>Jumlah</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$no=1;
$total=0;

while($row=mysqli_fetch_assoc($query)){

$total += $row['jumlah'];

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['nomor_kamar'] ?></td>

<td><?= $row['bulan'] ?></td>

<td><?= $row['tanggal'] ?></td>

<td>

Rp <?= number_format($row['jumlah'],0,",",".") ?>

</td>

<td>

<?php

if($row['status']=="Lunas"){

echo "<span class='badge bg-success'>Lunas</span>";

}else{

echo "<span class='badge bg-danger'>Belum Lunas</span>";

}

?>

</td>

</tr>

<?php } ?>

</tbody>

<tfoot>

<tr>

<th colspan="5">

Total Pembayaran

</th>

<th colspan="2">

Rp <?= number_format($total,0,",",".") ?>

</th>

</tr>

</tfoot>

</table>

</div>

</div>

</div>

<?php
include '../includes/footer.php';
?>