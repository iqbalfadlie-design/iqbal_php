<?php
include '../conf/koneksi.php';

$id_user= trim(mysqli_real_escape_string($koneksi,$_POST['id_user']));
$nama = trim(mysqli_real_escape_string($koneksi,$_POST['nama']));
$email = trim(mysqli_real_escape_string($koneksi,$_POST['email']));
$hp = trim(mysqli_real_escape_string($koneksi,$_POST['hp']));
$jenkel = trim(mysqli_real_escape_string($koneksi,$_POST['jenkel']));
$alamat = trim(mysqli_real_escape_string($koneksi,$_POST['alamat']));


mysqli_query($koneksi,"update user set nama_user='$nama',
email='$email',
no_hp='$hp',
jenkel='$jenkel'
,alamat='$alamat' where id_user='$id_user'
");

header("location:index.php?page=admin&msg=change");
?>