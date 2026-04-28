<?php
include "../koneksi.php";

$search = $_REQUEST['term'];

$sql =$mysqli->query("select nama_pasien, no_rm from pasien where status_kunjungan='0' and  (no_rm LIKE '%$search%' or nama_pasien LIKE '%$search%')");

$num = $sql->num_rows;
if ($num > 0) {
	while($r = $sql->fetch_array()) {
		$data[] = $r['no_rm']."-".$r['nama_pasien'];
	}
	echo json_encode($data);
} else {
	die();
}
?>