<?php


function rupiah($angka){
	
	$hasil_rupiah = "Rp " . number_format($angka,2,',','.');
	return $hasil_rupiah;
 
}

function cek_login(){
if (! isset($_SESSION['id_user'])) {
	header("location:../login/index.php?msg=unlogin");

}
else {
	if ($_SESSION=='admin') {
		header("location:../admin/index.php");
	} else {
		header("location:../index.php");
	}
	
}

}


function cek_admin(){
if ($_SESSION['rules']!='admin') {
	header("location:../login/index.php?msg=unlogin");

}

}
?>