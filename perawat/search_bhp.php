<?php
include "../koneksi.php";

$search = $_REQUEST['term'];

$sql =$mysqli->query("select obat_id, nama_obat, kode_obat from obat where (kode_obat LIKE '%$search%' or nama_obat LIKE '%$search%')");

$num = $sql->num_rows;
if ($num > 0) {
	while($r = $sql->fetch_array()) {
		$data[] = $r['kode_obat']." - ".$r['nama_obat'];
	}
	echo json_encode($data);
} else {
	die();
}
?>