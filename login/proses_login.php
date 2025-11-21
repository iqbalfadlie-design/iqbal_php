<?php
include '../conf/koneksi.php';
session_start();

$email = trim(mysqli_real_escape_string($koneksi,$_POST['email']));
$password = trim(mysqli_real_escape_string($koneksi,md5($_POST['password'])));

$user = mysqli_query($koneksi,"select * from user where email = '$email' and password='$password'");
$users= mysqli_num_rows($user);

if ($users > 0) {
    $u = mysqli_fetch_array($user);
    $_SESSION['id_user'] = $u ['id_user'];
    $_SESSION['nama'] = $u ['nama_user'];
    $_SESSION['rules'] = $u ['rules'];

    if ($_SESSION['rules']=='user') {
        header('location:../index.php?msg=loged');
    } else {
        header('location:../admin/index.php');
    }
    
   
} else {
    header('location:index.php?msg=logfailed');
}

?>