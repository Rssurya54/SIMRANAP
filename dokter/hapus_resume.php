<?php 
include '../koneksi.php';
if(isset($_GET['respasid'])){
	$respas_id = $_GET['respasid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];
		
		$g3 = $mysqli->query("DELETE from resume_pasien where respas_id='$respas_id'") or die($mysqli->error.__LINE__);
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}	
}



 ?>