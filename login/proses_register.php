<?php
include '../conf/koneksi.php';

$nama = trim(mysqli_real_escape_string($koneksi,$_POST['nama']));
$email = trim(mysqli_real_escape_string($koneksi,$_POST['email']));
$hp = trim(mysqli_real_escape_string($koneksi,$_POST['hp']));

$password = trim(mysqli_real_escape_string($koneksi,md5($_POST['password'])));
$rules = 'user';

$cek_email = mysqli_query($koneksi, "select * from user where email='$email'");
$cek_email_ = mysqli_num_rows($cek_email);
$cek_hp = mysqli_query($koneksi, "select * from user where no_hp='$hp'");
$cek_hp_ = mysqli_num_rows($cek_hp);


if ($cek_email_ > 0 ) {
    header("location:register.php?msg=email");
} else {
    if ($cek_hp_ > 0) {
        header("location:register.php?msg=hp");
    } else {
        mysqli_query($koneksi,"insert into user values('','$nama','$email','$hp','','','$password','$rules')");
        header("location:index.php?msg=register");
    }
    
}


?>