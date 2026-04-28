<?php
include "../koneksi.php" ;
if(isset($_GET['userid'])){
	$user_id = $_GET['userid'];

		$h1 = $mysqli->query("DELETE from user where user_id='$user_id'") or die($mysqli->error.__LINE__);
		if ($h1){
		    echo "<script>alert('Data Berhasil Dihapus ')
		    location.replace('manajemen_user.php')</script>";
		}else{
		    echo "<script>alert('Data Gagal Dihapus ')
		    location.replace('manajemen_user.php')</script>";
		}
	}	

 ?>