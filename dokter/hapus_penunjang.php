<?php 
include '../koneksi.php';
global $mysqli;
if(isset($_GET['ppid'])){
	$pp_id = $_GET['ppid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];
		
		$g3 = $mysqli->query("DELETE from dtl_lab where dtllab_id='$pp_id'") or die($mysqli->error.__LINE__);
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}	
}



 ?>