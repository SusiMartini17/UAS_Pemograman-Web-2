<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

$data = mysqli_query($conn,"
SELECT pembayaran.*, penghuni.nama
FROM pembayaran
JOIN penghuni
ON pembayaran.id_penghuni=penghuni.id_penghuni
");
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-primary text-white d-flex justify-content-between">

<h4>
<i class="bi bi-cash-stack"></i>
Data Pembayaran
</h4>

<a href="tambah_pembayaran.php" class="btn btn-success">
<i class="bi bi-plus-circle"></i>
Tambah Pembayaran
</a>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Nama</th>
<th>Bulan</th>
<th>Tanggal</th>
<th>Jumlah</th>
<th>Status</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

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

<td>

<a href="edit_pembayaran.php?id=<?= $row['id_bayar'] ?>"
class="btn btn-warning btn-sm">

    <i class="bi bi-pencil"></i>

</a>

<a href="hapus_pembayaran.php?id=<?= $row['id_bayar'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">

    <i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>