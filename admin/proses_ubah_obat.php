<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$obat_id = $_POST['obat_id'];
$nama_obat = $_POST['nama_obat'];
$kode_obat = $_POST['kode_obat'];
$satuan_obat = $_POST['satuan_obat'];

$h=$mysqli->query("SELECT kode_obat FROM obat where kode_obat='$kode_obat'");
	$ah1=$h->num_rows;
	if ($ah1 ==0) {
		$h3 = $mysqli->query("UPDATE obat set nama_obat='$nama_obat', kode_obat='$kode_obat', satuan_obat='$satuan_obat' where obat_id='$obat_id'") or die($mysqli->error.__LINE__);

		if ($h3) {
		    echo "<script>alert('ubah data berhasil')
		    location.replace('manajemen_obat.php')</script>";
		    
		}else{
		    echo "<script>alert('ubah data gagal')
		    location.replace('ubah_obat.php?kode=$obat_id')</script>";
		} 

	}else{
		echo "<script>alert('Maaf, kode obat sudah digunakan ')
		    location.replace('ubah_obat.php?kode=$obat_id')</script>";
	}
?>