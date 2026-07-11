<?php

include '../config/database.php';

$id          = $_POST['id_bayar'];
$id_penghuni = $_POST['id_penghuni'];
$bulan       = $_POST['bulan'];
$tanggal     = $_POST['tanggal'];
$jumlah      = $_POST['jumlah'];
$status      = $_POST['status'];

mysqli_query($conn,"
UPDATE pembayaran SET

id_penghuni='$id_penghuni',
bulan='$bulan',
tanggal='$tanggal',
jumlah='$jumlah',
status='$status'

WHERE id_bayar='$id'
");

header("Location:pembayaran.php");
exit;