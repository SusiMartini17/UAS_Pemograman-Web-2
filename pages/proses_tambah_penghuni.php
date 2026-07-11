<?php
include '../config/database.php';

$id_kamar = $_POST['id_kamar'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];
$tgl = $_POST['tgl_masuk'];

mysqli_query($conn,"
INSERT INTO penghuni
(id_kamar,nama,jk,no_hp,alamat,tgl_masuk)
VALUES
('$id_kamar','$nama','$jk','$no_hp','$alamat','$tgl')
");

// Update status kamar menjadi Terisi
mysqli_query($conn,"
UPDATE kamar
SET status='Terisi'
WHERE id_kamar='$id_kamar'
");

header("Location: penghuni.php");
exit;
?>