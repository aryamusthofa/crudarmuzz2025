<?php
include 'koneksi.php';
$query = "SELECT * FROM tb_barang";
$hasil = mysqli_query($koneksi, $query);
?>
<p><a href="form_tambah.php">+ Tambah Data</a></p>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['harga']; ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td>
                <a href="form_edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                <a href="proses_hapus.php?id=<?php echo $row['id']; ?>">Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>