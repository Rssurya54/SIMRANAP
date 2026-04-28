<?php 
include '../koneksi.php';
if(isset($_GET['pakaiobat'])){
	$php_id = $_GET['pakaiobat'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];
		
		$g3 = $mysqli->query("DELETE from pemakaian_obat where pakaiobat_id='$php_id'");
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('pengobatan.php?id=$idpasien&rawat=$rawat')</script>";
		}	
}



 ?>