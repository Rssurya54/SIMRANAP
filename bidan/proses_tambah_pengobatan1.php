<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
session_start();
if(empty($_SESSION['username'])){
	echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
	location.replace('../index.php')</script><br/>";
}
//tangkap data dari form
$nip =$_SESSION['nip'];
$no_rm = $_POST['no_rm'];
$tgl= $_POST['tgl_pakai'];
$tgl_pakai =date('Y-m-d H:i:s', strtotime($tgl));
$no_rawat = $_POST['no_rawat'];
// $waktu = $_POST['waktu'];
// $jml_pakai = $_POST['jml_pakai'];
// $idpasien = $_POST['idpasien'];

$time = date("H:i:s",strtotime($tgl_pakai)); 
//echo date("H:i:s", strtotime('09:00:00'));
if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('06:00:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s", strtotime('10:00:00')))) {
	$ketwaktu = "pagi";
} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('10:01:00'))) && (date("H:i:s", strtotime($time)) <=  date("H:i:s",strtotime('14:00:00')))) {
	$ketwaktu = 'siang';
} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('14:01:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s",strtotime('20:00:00')))) {
	$ketwaktu = 'sore';
} else {
	$ketwaktu = 'malam';
}
$itemCount = count($_POST["dtlobat_id"]);
$itemValues=0;

$query = "INSERT INTO pemakaian_obat (dtlobat_id,nip,tgl_pakai,waktu,no_rawat,jml_pakai) VALUES ";
$queryValue = "";
for($i=0;$i<$itemCount;$i++) {
	if(!empty($_POST["dtlobat_id"][$i]) || !empty($_POST["jml_pakai"][$i])) {
		$itemValues++;
		if($queryValue!="") $queryValue .= ",";
		$queryValue .= "('".$_POST["dtlobat_id"][$i]."', '".$nip."', '".$tgl_pakai."', '".$ketwaktu."','".$no_rawat."', '".$_POST['jml_pakai'][$i]."')";
	}
}

$sql = $query.$queryValue;
if($itemValues!=0) {
	$result = $mysqli->query($sql);
	if(!empty($result)) {
		echo "<script>alert('tambah data berhasil')
		location.replace('rmp_bidan.php?id=$no_rm&rawat=$no_rawat')</script>";
	} else {
		echo "<script>alert('tambah data gagal ditambah')
		location.replace('rmp_bidan.php?id=$no_rm&rawat=$no_rawat')
		</script>";
	}
}


?>

