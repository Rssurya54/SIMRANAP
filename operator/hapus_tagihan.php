<?php 
include '../koneksi.php';
if(isset($_GET['tagihanid'])){
	$tagihan_id = $_GET['tagihanid'];
		
		$g3 = $mysqli->query("DELETE from tagihan where tagihan_id='$tagihan_id'") or die($mysqli->error.__LINE__);
		if ($g3){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('tagihan.php')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('tagihan.php')</script>";
		}	
}



 ?>