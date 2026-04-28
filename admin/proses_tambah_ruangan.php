<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$ruangan_nama = $_POST['ruangan_nama'];
$ruangan_kode = $_POST['ruangan_kode'];
$ruangan_bangsal = $_POST['ruangan_bangsal'];



if ($ruangan_nama!='' && $ruangan_kode!='' && $ruangan_bangsal!='' ) {
	$h=$mysqli->query("SELECT ruangan_kode FROM ruangan where ruangan_kode='$_POST[ruangan_kode]'");
	$ah1=$h->num_rows;
	if ($ah1 ==0) {
//simpan data ke database
		$h1 = $mysqli->query("INSERT into ruangan values('','$ruangan_nama','$ruangan_kode','$ruangan_bangsal')");

		if ($h1) {
			 echo "<script>alert('tambah data berhasil')
		    location.replace('manajemen_ruangan.php?message=success')</script>";
		} else {
			echo "<script>alert('tambah data gagal ditambah')
		    location.replace('tambah_ruangan?message=failed')</script>";
		}
	}else{
		echo "<script>alert('Maaf, kode ruangan sudah digunakan ')
		    location.replace('tambah_ruangan.php?message=failed')</script>";
	}	
}
	
?>