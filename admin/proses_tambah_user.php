<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$username = $_POST['username'];
$password = md5($_POST['password']);
$user_level = $_POST['user_level'];
$nip = $_POST['nip'];



if ($username!='' && $password!='' && $user_level!=''  && $nip!='') {

$h=$mysqli->query("SELECT username FROM user where username='$_POST[username]'");
	$ah2=$h->num_rows;
	if ($ah2 ==0) {
//simpan data ke database
			$h2 = $mysqli->query("INSERT into user(username,password,user_level,nip) values('$username','$password','$user_level','$nip')");
			if ($h2) {
				 echo "<script>alert('tambah data berhasil')
			    location.replace('manajemen_user.php')</script>";
			} else {
				echo "<script>alert('tambah data gagal ditambah')
			    location.replace('tambah_user.php?')</script>";
			}
	}else{
		echo "<script>alert('Maaf, Username Sudah digunakan ')
		    location.replace('tambah_user.php?')</script>";
	}	
}
	
?>