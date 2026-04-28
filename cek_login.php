<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);
$login    = $_GET['login'];

if($login=='in'){
	$cek = $mysqli->query("SELECT a.*,b.* FROM petugas_medis b inner join user a on a.nip = b.nip WHERE username='$username' AND password='$password'");
if($cek->num_rows >= 1){//jika berhasil akan bernilai 1
	$c                          = $cek->fetch_array();
	$_SESSION['nip']            = $c['nip'];
	$_SESSION['userid']         = $c['user_id'];
	$_SESSION['password']       = $c['password'];
	$_SESSION['username']       = $c['username'];
	$_SESSION['user_level']     = $c['user_level'];
	$_SESSION['petugas_status'] =$c['petugas_status'];
	$_SESSION['petugas_nama'] =$c['petugas_nama'];

	if($c['user_level']=="admin" && $c['petugas_status']=="aktif"){
		header("location:admin/berandaadmin.php");
	}
	else if($c['user_level']=="admin" && $c['petugas_status']=="tidak aktif"){?>
		<script type="text/javascript">
			alert("Maaf Status Petugas Sedang Tidak Aktif");
			document.location="index.php";
		</script>
		<?php
	}
	else if($c['user_level']=="dokter" && $c['petugas_status']=="aktif"){
		header("location:dokter/berandadokter.php");
	} 
	else if($c['user_level']=="dokter" && $c['petugas_status']=="tidak aktif"){?>
		<script type="text/javascript">
			alert("Maaf Status Petugas Sedang Tidak Aktif");
			document.location="index.php";
		</script>
		<?php
	}
	else if($c['user_level']=="perawat" && $c['petugas_status']=="aktif"){
		header("location:perawat/berandaperawat.php");
	}
	else if($c['user_level']=="perawat" && $c['petugas_status']=="tidak aktif"){?>
		<script type="text/javascript">
			alert("Maaf Status Petugas Sedang Tidak Aktif");
			document.location="index.php";
		</script>
		<?php
	}
	else if($c['user_level']=="bidan" && $c['petugas_status']=="aktif"){
		header("location:bidan/berandabidan.php");
	}
	else if($c['user_level']=="bidan" && $c['petugas_status']=="tidak aktif"){?>
		<script type="text/javascript">
			alert("Maaf Status Petugas Sedang Tidak Aktif");
			document.location="index.php";
		</script>
		<?php
	}
	else if($c['user_level']=="operator" && $c['petugas_status']=="aktif"){
		header("location:operator/berandaoperator.php");
	}
	else if($c['user_level']=="operator" && $c['petugas_status']=="tidak aktif"){?>
		<script type="text/javascript">
			alert("Maaf Status Petugas Sedang Tidak Aktif");
			document.location="index.php";
		</script>
		<?php
	}
} else {
	?>
	<script type="text/javascript">
		alert("username dan password tidak sesuai");
		document.location="index.php";
	</script>
	
	<?php
}
} else if ($login=='out') {
session_destroy(); //mengakhiri session
header("location:index.php");
}
?>