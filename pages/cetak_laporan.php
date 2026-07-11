<?php
include "../config/database.php";

$bulan = "";

if(isset($_GET['bulan']) && $_GET['bulan'] != ""){

    $bulan = $_GET['bulan'];

    $query = mysqli_query($conn,"
    SELECT pembayaran.*, penghuni.nama, kamar.nomor_kamar
    FROM pembayaran
    JOIN penghuni
    ON pembayaran.id_penghuni=penghuni.id_penghuni
    JOIN kamar
    ON penghuni.id_kamar=kamar.id_kamar
    WHERE pembayaran.bulan='$bulan'
    ");

}else{

    $query = mysqli_query($conn,"
    SELECT pembayaran.*, penghuni.nama, kamar.nomor_kamar
    FROM pembayaran
    JOIN penghuni
    ON pembayaran.id_penghuni=penghuni.id_penghuni
    JOIN kamar
    ON penghuni.id_kamar=kamar.id_kamar
    ");

}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Laporan Pembayaran</title>

<style>

body{

font-family:Arial;

margin:40px;

}

h2{

text-align:center;

}

table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}

table,th,td{

border:1px solid black;

}

th,td{

padding:10px;

text-align:center;

}

th{

background:#0d6efd;

color:white;

}

.total{

font-size:18px;

font-weight:bold;

margin-top:20px;

text-align:right;

}

</style>

</head>

<body>

<h2>

LAPORAN PEMBAYARAN KOSTEASE

</h2>

<?php

if($bulan!=""){

echo "<p><strong>Bulan :</strong> $bulan</p>";

}

?>

<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>Kamar</th>
<th>Bulan</th>
<th>Tanggal</th>
<th>Jumlah</th>
<th>Status</th>

</tr>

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

<td><?= $row['status'] ?></td>

</tr>

<?php } ?>

</table>

<div class="total">

Total Pembayaran :

Rp <?= number_format($total,0,",",".") ?>

</div>

<script>

window.print();

</script>

</body>

</html>