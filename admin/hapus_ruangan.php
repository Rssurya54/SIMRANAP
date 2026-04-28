<?php
include "../koneksi.php" ;
if(isset($_GET['ruanganid'])){
	$ruangan_id = $_GET['ruanganid'];

		$q1=$mysqli->query("SELECT ruangan_id from rawat where ruangan_id='$ruangan_id'");
		if($q1->fetch_array()){
			echo "<script>alert('Maaf, Data Ruangan sedang digunakan ');
			   location.replace('manajemen_ruangan.php')</script>";
		}else {
		$h1 = $mysqli->query("DELETE from ruangan where ruangan_id='$ruangan_id'") or die($mysqli->error.__LINE__);
			if ($h1){
			    echo "<script>alert('Data Berhasil Dihapus ')
			    location.replace('manajemen_ruangan.php')</script>";
			}else{
			    echo "<script>alert('Data Gagal Dihapus ')
			    location.replace('manajemen_ruangan.php')</script>";
			}
		}	
	}	
 ?>