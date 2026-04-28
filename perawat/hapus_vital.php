<?php 
include '../koneksi.php';
if(isset($_GET['catpasid'])){
	$catpas_id = $_GET['catpasid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];
		
		$g3 = $mysqli->query("DELETE from dtl_pemeriksaan_pasien where dtlperiksa_id='$catpas_id'");
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('grafik_vital.php?id=$idpasien&rawat=$rawat')</script>";
		}	
}



 ?>