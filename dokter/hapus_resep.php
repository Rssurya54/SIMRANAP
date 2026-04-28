 <?php 
include '../koneksi.php';
if(isset($_GET['resepid'])){
	$resep_id = $_GET['resepid'];
	$idpasien=$_GET['idpasien'];
	$rawat=$_GET['rawat'];

	$q1=$mysqli->query("SELECT dtlobat_id from pemakaian_obat where dtlobat_id='$resep_id'");
	if($q1->fetch_array()){
		echo "<script>alert('Maaf, Data resep sedang digunakan ');
		location.replace('rmp_dokter.php?id=$idpasien')</script>";
	}else {
		$g3 = $mysqli->query("DELETE from dtl_obat_pasien where dtlobat_id ='$resep_id'");
		if ($g3){
			echo "<script>alert('Data Berhasil Dihapus ')
			location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}else{
			   echo "<script>alert('Data Gagal Dihapus ')
			   location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
		}
	}	
}
?>