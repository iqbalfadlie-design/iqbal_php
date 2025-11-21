<?php
include 'conf/koneksi.php';
session_start();

if (isset($_SESSION['id_user'])) {
    $id_barang=$_GET['id_barang'];

$data_barang = mysqli_query($koneksi,"select*from barang where id_barang='$id_barang'");
$b = mysqli_fetch_array($data_barang);

$nama_barang = $b['nama_barang'];

$harga = $b['harga_sewa'];

$id_user = $_SESSION['id_user'];

mysqli_query($koneksi,"insert into keranjang values('','$id_barang','$nama_barang','$harga','$id_user','cart')");
header("location:index.php?page=cart");

} else {
    header("location:index.php?msg=unlogin");
}




?>