<?php

include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar='$id'");

echo "
<script>

alert('Data berhasil dihapus');

window.location='kamar.php';

</script>
";

?>