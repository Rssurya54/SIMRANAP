<?php 
include '../koneksi.php';
if(isset($_GET['bhpid'])){
	$bhp_id = $_GET['bhpid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];
		
		$g3 = $mysqli->query("DELETE from dtl_obat_pasien where dtlobat_id='$bhp_id'");
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('bhp.php?id=$idpasien&rawat=$rawat')</script>";
		}	
}



 ?>