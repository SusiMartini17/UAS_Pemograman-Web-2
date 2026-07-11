<?php
include '../config/database.php';

$id_penghuni = $_POST['id_penghuni'];
$bulan       = $_POST['bulan'];
$tanggal     = $_POST['tanggal'];
$jumlah      = $_POST['jumlah'];
$status      = $_POST['status'];

$sql = "INSERT INTO pembayaran
(id_penghuni, bulan, tanggal, jumlah, status)
VALUES
('$id_penghuni',
'$bulan',
'$tanggal',
'$jumlah',
'$status')";

if(mysqli_query($conn,$sql)){
    header("Location: pembayaran.php");
    exit;
}else{
    die("ERROR : ".mysqli_error($conn));
}