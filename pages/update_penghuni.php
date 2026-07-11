<?php
include "../config/database.php";

$id = $_POST['id_penghuni'];
$id_kamar = $_POST['id_kamar'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$no_hp = $_POST['no_hp'];
$alamat = $_POST['alamat'];
$tgl_masuk = $_POST['tgl_masuk'];

mysqli_query($conn,"
UPDATE penghuni
SET
id_kamar='$id_kamar',
nama='$nama',
jk='$jk',
no_hp='$no_hp',
alamat='$alamat',
tgl_masuk='$tgl_masuk'
WHERE id_penghuni='$id'
");

header("Location: penghuni.php");
exit;
?>