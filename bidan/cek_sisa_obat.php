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
$sql2=$mysqli->query("SELECT SUM(po.jml_pakai) AS jmlh_pakai FROM pemakaian_obat po RIGHT JOIN dtl_obat_pasien dp ON po.dtlobat_id=dp.dtlobat_id, obat_pasien op WHERE op.`obatpasien_id`=dp.`obatpasien_id` AND op.no_rawat='$no_rawat' and po.dtlobat_id = '$dtlobat_id' ");
$data=$sql2->fetch_array();
$sql_jumlah=$mysqli->query("SELECT jumlah FROM dtl_obat_pasien WHERE dtlobat_id = '$dtlobat_id'");
$data_jumlah=$sql_jumlah->fetch_array();

if(empty($data['jmlh_pakai'])) {
	$jmlh_pakai=0;
} else {
	$jmlh_pakai=$data['jmlh_pakai'];
}
$jumlah_pakai = $jmlh_pakai+$jumlah;
if ($jumlah <= 0 || $jumlah_pakai >  $data_jumlah['jumlah']) {
	echo '&#10005';//melebihi sisa
} else {
	echo '&#10003';//cukup
}
?>