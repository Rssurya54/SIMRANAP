<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form

$user_id = $_POST['user_id'];
//$username = $_POST['username'];
$user_level = $_POST['user_level'];




// $h=$mysqli->query("SELECT username FROM user where username='$_POST[username]'");
// 	$ah2=$h->num_rows;
// 	if ($ah2 ==0) {
		$h2 = $mysqli->query("UPDATE user set user_level ='$user_level' where user_id='$user_id'") or die($mysqli->error.__LINE__);

		if ($h2) {
		    echo "<script>alert('ubah data berhasil')
		    location.replace('manajemen_user.php')</script>";
		    
		}else{
		    echo "<script>alert('ubah data gagal')
		    location.replace('ubah_user.php')</script>";
		}
	// }else{
	// 	echo "<script>alert('Maaf, Username Sudah digunakan ')
	// 	    location.replace('ubah_user.php?userid=$user_id')</script>";
	// }
	
?>