<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "db_master2";
$koneksi = mysqli_connect($host, $user, $password, $database);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
/*
// Tampilkan pesan jika koneksi berhasil
echo "Koneksi berhasil";
// Tutup koneksi
$conn->close();
*/

?>