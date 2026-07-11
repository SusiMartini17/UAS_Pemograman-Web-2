<?php
include '../config/database.php';
include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

$query = mysqli_query($conn,"
SELECT penghuni.*, kamar.nomor_kamar
FROM penghuni
LEFT JOIN kamar
ON penghuni.id_kamar = kamar.id_kamar
");
?>

<div class="content">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                <i class="bi bi-people-fill"></i>
                Data Penghuni
            </h4>

            <a href="tambah_penghuni.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i>
                Tambah Penghuni
            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Kamar</th>
                        <th>Nama</th>
                        <th>JK</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Tanggal Masuk</th>
                        <th width="150">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)){
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $row['nomor_kamar']; ?></td>

                        <td><?= $row['nama']; ?></td>

                        <td><?= $row['jk']; ?></td>

                        <td><?= $row['no_hp']; ?></td>

                        <td><?= $row['alamat']; ?></td>

                        <td><?= $row['tgl_masuk']; ?></td>

                        <td>

                            <a href="edit_penghuni.php?id=<?= $row['id_penghuni']; ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="hapus_penghuni.php?id=<?= $row['id_penghuni']; ?>"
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
include '../includes/footer.php';
?>