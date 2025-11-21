<?php
include '../conf/koneksi.php';

$nama = trim(mysqli_real_escape_string($koneksi,$_POST['nama']));
$berat = trim(mysqli_real_escape_string($koneksi,$_POST['berat']));
$deskripsi = trim(mysqli_real_escape_string($koneksi,$_POST['deskripsi']));
$stok = trim(mysqli_real_escape_string($koneksi,$_POST['stok']));
$harga = trim(mysqli_real_escape_string($koneksi,$_POST['harga']));

$rand = rand(101,999);
$ekstensi =  array('jpg','jpeg');
$filename = $_FILES['foto']['name'];
$ukuran = $_FILES['foto']['size'];
$ext = pathinfo($filename, PATHINFO_EXTENSION);
 
if(!in_array($ext,$ekstensi) ) {
	header("location:index.php?page=barang&msg=ekstensi");
}else{
	if($ukuran < 244070){		
		$image = $rand.'_'.$filename;
		move_uploaded_file($_FILES['foto']['tmp_name'], '../produk/'.$rand.'_'.$filename);
		mysqli_query($koneksi, "INSERT INTO barang VALUES('','$nama','$berat','$deskripsi','$stok','$harga','$image')");
		header("location:index.php?page=barang&msg=add");
	}else{
		header("location:index.php?page=barang&msg=ukuran");
	}
}

?>