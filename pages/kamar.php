<?php
include "../config/database.php";
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

$data = mysqli_query($conn,"SELECT * FROM kamar");
?>

<div class="content">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>
<i class="bi bi-house-door-fill"></i>
Data Kamar
</h4>

</div>

<div class="card-body">

<a href="tambah_kamar.php"
class="btn btn-success mb-3">

<i class="bi bi-plus-circle"></i>
Tambah Kamar

</a>

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Nomor</th>
<th>Tipe</th>
<th>Harga</th>
<th>Status</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nomor_kamar'] ?></td>

<td><?= $row['tipe'] ?></td>

<td>

Rp <?= number_format($row['harga'],0,",",".") ?>

</td>

<td>

<?php

if($row['status']=="Kosong"){

echo "<span class='badge bg-success'>Kosong</span>";

}else{

echo "<span class='badge bg-danger'>Terisi</span>";

}

?>

</td>

<td>

<a
href="edit_kamar.php?id=<?= $row['id_kamar']?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>

<a
href="hapus_kamar.php?id=<?= $row['id_kamar']?>"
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

<?php
include "../includes/footer.php";
?>