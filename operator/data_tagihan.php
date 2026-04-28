<?php
include "../koneksi.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$no_rawat=$_POST['no_rawat'];
	
	$query = "SELECT DATE_FORMAT(NOW(), '%Y-%m-%d') AS tgl_keluar, DATE_FORMAT(rawat_tgl_msk, '%Y-%m-%d') AS tgl_masuk, DATEDIFF(DATE_FORMAT(NOW(), '%Y-%m-%d'), rawat_tgl_msk) AS jumlah FROM rawat WHERE no_rawat = '".$no_rawat."'";
	$result = $mysqli->query($query) or die('Query failed: ' . mysql_error());
	$row = $result->fetch_array();
	echo json_encode($row);
}
?>