<?php
include 'conf/koneksi.php';
$id_keranjang = $_GET['id_keranjang'];
mysqli_query($koneksi, "delete from keranjang where id_keranjang='$id_keranjang'");
header("location:index.php?page=cart")
?>