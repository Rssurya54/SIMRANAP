<?php 
include '../koneksi.php';
if(isset($_GET['keperawatanid'])){
	$dokper_id = $_GET['keperawatanid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];

	$q1=$mysqli->query("SELECT periksapasien_id from dtl_pemeriksaan_pasien where periksapasien_id='$dokper_id'");
	if($q1->fetch_array()){
		echo "<script>alert('Maaf, Data pemeriksaan sedang digunakan ');
			   location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
	}else {
		$g3 = $mysqli->query("DELETE from pemeriksaan_pasien where periksapasien_id='$dokper_id'");
		if ($g3){
			echo "<script>alert('Data Berhasil Dihapus ')
			location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
			echo "<script>alert('Data Gagal Dihapus ')
			location.replace('keperawatan.php?id=$idpasien&rawat=$rawat')</script>";
		}
	}
}
?>