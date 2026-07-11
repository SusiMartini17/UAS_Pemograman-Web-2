<?php
include "../auth/cek_login.php";
include "../config/database.php";

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/sidebar.php";

/* ==========================
   STATISTIK
========================== */

$totalKamar = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM kamar")
);

$totalPenghuni = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM penghuni")
);

$totalPembayaran = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pembayaran")
);

$pendapatan = mysqli_fetch_assoc(
    mysqli_query($conn,"
    SELECT SUM(jumlah) total
    FROM pembayaran
    WHERE status='Lunas'
")
);

$totalPendapatan = $pendapatan['total'] ?? 0;

/* ==========================
   STATUS KAMAR
========================== */

$terisi = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM kamar
WHERE status='Terisi'
"));

$kosong = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM kamar
WHERE status='Kosong'
"));

/* ==========================
   PEMBAYARAN TERBARU
========================== */

$pembayaran = mysqli_query($conn,"
SELECT pembayaran.*,
penghuni.nama,
kamar.nomor_kamar

FROM pembayaran

JOIN penghuni
ON pembayaran.id_penghuni=penghuni.id_penghuni

JOIN kamar
ON penghuni.id_kamar=kamar.id_kamar

ORDER BY pembayaran.id_bayar DESC
LIMIT 5
");
?>

<div class="content">

<div class="container-fluid">

<!-- ========================= -->
<!-- BANNER -->
<!-- ========================= -->

<div class="card shadow border-0 mb-4">

<div class="card-body bg-primary text-white rounded">

<div class="row align-items-center">

<div class="col-lg-8">

<h2>
Selamat Datang Administrator 👋
</h2>

<p class="mt-3">

Kelola data kamar, penghuni,
pembayaran dan laporan
melalui Sistem Informasi KostEase.

</p>

</div>

<div class="col-lg-4 text-center">

<img
src="../assets/img/banner.png"
class="img-fluid"
style="max-height:180px;">

</div>

</div>

</div>

</div>

<!-- ========================= -->
<!-- CARD -->
<!-- ========================= -->

<div class="row">

<div class="col-md-3">

<div class="card shadow text-center mb-4">

<div class="card-body">

<i class="bi bi-house-door-fill fs-1 text-primary"></i>

<h5 class="mt-3">

Total Kamar

</h5>

<h2>

<?= $totalKamar ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center mb-4">

<div class="card-body">

<i class="bi bi-people-fill fs-1 text-success"></i>

<h5 class="mt-3">

Penghuni

</h5>

<h2>

<?= $totalPenghuni ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center mb-4">

<div class="card-body">

<i class="bi bi-wallet2 fs-1 text-warning"></i>

<h5 class="mt-3">

Pembayaran

</h5>

<h2>

<?= $totalPembayaran ?>

</h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card shadow text-center mb-4">

<div class="card-body">

<i class="bi bi-cash-stack fs-1 text-danger"></i>

<h5 class="mt-3">

Pendapatan

</h5>

<h4>

Rp <?= number_format($totalPendapatan,0,",",".") ?>

</h4>

</div>

</div>

</div>

</div>

<!-- ========================= -->
<!-- MENU -->
<!-- ========================= -->

<div class="row mb-4">

<div class="col">

<a href="kamar.php"
class="btn btn-primary w-100">

Tambah Kamar

</a>

</div>

<div class="col">

<a href="penghuni.php"
class="btn btn-success w-100">

Tambah Penghuni

</a>

</div>

<div class="col">

<a href="pembayaran.php"
class="btn btn-warning text-white w-100">

Pembayaran

</a>

</div>

<div class="col">

<a href="laporan.php"
class="btn btn-danger w-100">

Laporan

</a>

</div>

</div>

<!-- ========================= -->
<!-- GRAFIK -->
<!-- ========================= -->

<script>
document.addEventListener("DOMContentLoaded", function () {

    const pembayaran = document.getElementById("chartPembayaran");
    const kamar = document.getElementById("chartKamar");

    if (pembayaran) {
        new Chart(pembayaran, {
            type: "bar",
            data: {
                labels: ["Jan","Feb","Mar","Apr","Mei","Jun","Jul"],
                datasets: [{
                    label: "Pembayaran",
                    data: [10,12,8,14,18,20,16],
                    backgroundColor: "#0d6efd"
                }]
            },
            options: {
                responsive: true
            }
        });
    }

    if (kamar) {
        new Chart(kamar, {
            type: "doughnut",
            data: {
                labels: ["Terisi","Kosong"],
                datasets: [{
                    data: [
                        <?= $terisi ?>,
                        <?= $kosong ?>
                    ],
                    backgroundColor: [
                        "#198754",
                        "#dc3545"
                    ]
                }]
            },
            options: {
                responsive: true
            }
        });
    }

});
</script>

<!-- ========================= -->
<!-- PEMBAYARAN -->
<!-- ========================= -->

<div class="card shadow">

<div class="card-header bg-primary text-white">

Pembayaran Terbaru

</div>

<div class="card-body">

<table class="table table-hover">

<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Kamar</th>
<th>Bulan</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($pembayaran)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['nomor_kamar'] ?></td>

<td><?= $row['bulan'] ?></td>

<td>

<?php
if($row['status']=="Lunas"){
?>

<span class="badge bg-success">

Lunas

</span>

<?php
}else{
?>

<span class="badge bg-danger">

Belum Lunas

</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

new Chart(document.getElementById('chartPembayaran'),{

type:'bar',

data:{

labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul'],

datasets:[{

label:'Pembayaran',

data:[10,12,8,14,18,20,16],

backgroundColor:'#0d6efd'

}]

}

});

new Chart(document.getElementById('chartKamar'),{

type:'doughnut',

data:{

labels:['Terisi','Kosong'],

datasets:[{

data:[
<?= $terisi ?>,
<?= $kosong ?>
],

backgroundColor:[
'#198754',
'#dc3545'
]

}]

}

});

</script>

<?php
include "../includes/footer.php";
?>