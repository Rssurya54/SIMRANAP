<?php 
include '../koneksi.php';
if(isset($_GET['pasienid'])){
	$no_rm = $_GET['pasienid'];
		
		$g3 = $mysqli->query("DELETE from pasien where no_rm='$no_rm'") or die($mysqli->error.__LINE__);
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('pendaftaran_pasien.php?')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('pendaftaran_pasien.php?')</script>";
		}	
}



 ?>