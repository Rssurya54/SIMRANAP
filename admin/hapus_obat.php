<?php
include "../koneksi.php" ;
if(isset($_GET['kode'])){
	$obat_id = $_GET['kode'];

		$q1=$mysqli->query("SELECT obat_id from dtl_obat_pasien where obat_id='$obat_id'");
		if($q1->fetch_array()){
			echo "<script>alert('Maaf, Data Obat sedang digunakan ');
			   location.replace('manajemen_obat.php')</script>";
			}else {
				$h1 = $mysqli->query("DELETE from obat where obat_id='$obat_id'") or die($mysqli->error.__LINE__);
			if ($h1){
			    echo "<script>alert('Data Berhasil Dihapus ')
			    location.replace('manajemen_obat.php')</script>";
			}else{
			    echo "<script>alert('Data Gagal Dihapus ')
			    location.replace('manajemen_obat.php')</script>";
			}
		}
	}	

 ?>