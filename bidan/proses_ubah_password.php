<?php
include "../koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('../index.php')</script><br/>";
    }

//tangkap data dari form
//$user_id = $_POST['user_id'];
$user=$_SESSION['userid'];
$passwlama = $_POST['passwlama'];
$passwbaru = md5($_POST['passwbaru']);

if (md5($passwlama) != $_SESSION['password']) {
	echo "<script>alert('password lama anda tidak sesuai')
	location.replace('ubah_password.php')</script>";
} else {
	$h2 = $mysqli->query("UPDATE user set password='$passwbaru' where user_id=$user") or die($mysqli->error.__LINE__);
	if ($h2) {
		echo "<script>alert('ubah data berhasil')
		location.replace('ubah_password.php')</script>";

	}else{
		echo "<script>alert('ubah data gagal')
		location.replace('ubah_password.php')</script>";
	}
}
?>