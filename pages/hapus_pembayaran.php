<?php

include '../config/database.php';

$id = $_GET['id'];

mysqli_query($conn,"
DELETE FROM pembayaran
WHERE id_bayar='$id'
");

header("Location:pembayaran.php");
exit;