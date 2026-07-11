<?php
include "../config/database.php";

$id = $_GET['id'];

// Ambil id kamar penghuni yang akan dihapus
$data = mysqli_query($conn, "
SELECT id_kamar
FROM penghuni
WHERE id_penghuni='$id'
");

$row = mysqli_fetch_assoc($data);

$id_kamar = $row['id_kamar'];

// Hapus penghuni
mysqli_query($conn, "
DELETE FROM penghuni
WHERE id_penghuni='$id'
");

// Ubah status kamar menjadi Kosong
mysqli_query($conn, "
UPDATE kamar
SET status='Kosong'
WHERE id_kamar='$id_kamar'
");

header("Location: penghuni.php");
exit;
?>