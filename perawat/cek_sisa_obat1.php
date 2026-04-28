<?php
include "../koneksi.php";
session_start();
if(empty($_SESSION['username'])){
	echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
	location.replace('../index.php')</script><br/>";
}

$dtlobat_id=$_POST["id"];
$jumlah = $_POST["jml"];
$no_rawat = $_POST["no_rawat"];
$pakaiobat_id=$_POST["pakai_obat"];
// $dtlobat_id=48;
// $jumlah = 2;
// $no_rawat = 13;
// $pakaiobat_id=16;
$sql2=$mysqli->query("SELECT jml_pakai+$jumlah as jml_baru from pemakaian_obat 
	where no_rawat='$no_rawat' AND dtlobat_id ='$dtlobat_id' ");
$data=$sql2->fetch_array();
$sql3=$mysqli->query("SELECT jumlah FROM dtl_obat_pasien WHERE dtlobat_id = '$dtlobat_id'");
$data3=$sql3->fetch_array();

$jumlah_pakai = $data3['jumlah']-$data['jml_baru'];
// echo "$jumlah_pakai";
// echo $data['jml_baru'];
// echo $data3['jumlah'];

if ($data['jml_baru']>$data3['jumlah']) {
	echo '&#10005';//melebihi sisa
} else {
	echo '&#10003';//cukup
}

?>