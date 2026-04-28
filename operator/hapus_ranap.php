<?php 
include '../koneksi.php';
if(isset($_GET['ranapid'])){
	$no_rawat = $_GET['ranapid'];
		$p1 = $mysqli->query("SELECT no_rm, no_rawat, ruangan_id FROM rawat where no_rawat='$no_rawat' ") or die($mysqli->error.__LINE__);
	    $data = $p1->fetch_array();
		$g3 = $mysqli->query("DELETE from rawat  where no_rawat='$no_rawat'") or die($mysqli->error.__LINE__);
		if ($g3){
			$p3=$mysqli->query("UPDATE ruangan SET status='Y' where ruangan_id='$data[ruangan_id]' ");
			$sql1=$mysqli->query("UPDATE pasien SET status_kunjungan='0' where no_rm='$data[no_rm]'");
			
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('pasien_ranap.php')</script>";
		}else{
		     echo "<script>alert('Data Gagal Dihapus ')
		     location.replace('pasien_ranap.php')</script>";
		}	
}



 ?>