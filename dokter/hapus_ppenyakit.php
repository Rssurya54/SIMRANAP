<?php 
include '../koneksi.php';
if(isset($_GET['cppid'])){
	$cpp_id = $_GET['cppid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];
		
		$g3 = $mysqli->query("DELETE from pemeriksaan_pasien where periksapasien_id='$cpp_id'") or die($mysqli->error.__LINE__);
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}	
}



 ?>