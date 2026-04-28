<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$nama_obat = $_POST['nama_obat'];
$kode_obat = $_POST['kode_obat'];

$satuan_obat = $_POST['satuan_obat'];





if ($kode_obat!='' && $nama_obat!='' && $satuan_obat!='' ) {
	$h=$mysqli->query("SELECT kode_obat FROM obat where kode_obat='$_POST[kode_obat]'");
	$ah1=$h->num_rows;
	if ($ah1 ==0) {
//simpan data ke database
		$h1 = $mysqli->query("INSERT into obat values('','$kode_obat','$nama_obat','$satuan_obat')") or die($mysqli->error.__LINE__);

		if ($h1) {
			 echo "<script>alert('tambah data berhasil')
		    location.replace('manajemen_obat.php?message=success')</script>";
		} else {
			echo "<script>alert('tambah data gagal ditambah')
		    location.replace('tambah_obat?message=failed')</script>";
		}
	}else{
		echo "<script>alert('Maaf, kode obat sudah digunakan ')
		    location.replace('tambah_obat.php?message=failed')</script>";
	}	
}
	
?>