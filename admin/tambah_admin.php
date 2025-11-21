<?php
include '../conf/koneksi.php';

$nama = trim(mysqli_real_escape_string($koneksi,$_POST['nama']));
$email = trim(mysqli_real_escape_string($koneksi,$_POST['email']));
$hp = trim(mysqli_real_escape_string($koneksi,$_POST['hp']));
$jenkel = trim(mysqli_real_escape_string($koneksi,$_POST['jenkel']));
$alamat = trim(mysqli_real_escape_string($koneksi,$_POST['alamat']));
$password = trim(mysqli_real_escape_string($koneksi,md5($_POST['password'])));
$rules = 'admin';

mysqli_query($koneksi,"insert into user values('','$nama','$email','$hp','$jenkel','$alamat','$passsword','$rules')");

header("location:index.php?page=admin&msg=add");
?>

