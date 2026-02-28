<?php
include 'koneksi.php';
$id = $_GET['id'];
$query = "SELECT * FROM tb_barang WHERE id = '$id'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);
?>
<form action="proses_edit.php" method="post">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>" />
    Nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>" /><br />
    Harga: <input type="text" name="harga" value="<?php echo $data['harga']; ?>" /><br />
    Stok: <input type="text" name="stok" value="<?php echo $data['stok']; ?>" /><br />
    <input type="submit" value="Update" />
</form>