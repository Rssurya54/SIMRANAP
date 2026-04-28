<?php
include "../koneksi.php";

$search = $_REQUEST['term'];

$sql =$mysqli->query("SELECT * FROM obat ob WHERE NOT EXISTS (				
	SELECT op.nip AS nip, dp.obat_id AS obat_id, nama_obat,dp.dtlobat_id, jumlah
	FROM dtl_obat_pasien dp LEFT JOIN pemakaian_obat po ON dp.`dtlobat_id`=po.`dtlobat_id`, USER u, rawat r, obat o, obat_pasien op
	WHERE dp.`obat_id`=o.`obat_id` AND r.no_rawat=op.no_rawat AND op.obatpasien_id=dp.obatpasien_id AND op.`nip`=u.`nip` AND user_level = 'dokter'  
	AND r.no_rm='$_GET[id]' AND ob.`obat_id`=o.`obat_id`
	GROUP BY op.nip, dp.obat_id, DATE_FORMAT(tgl_obat, '%Y-%m-%d') 
	HAVING ((jumlah-SUM(jml_pakai)) IS NULL OR (jumlah-SUM(jml_pakai)) <> 0)
	ORDER BY DATE_FORMAT(tgl_obat, '%Y-%m-%d')) AND (kode_obat LIKE '%$search%' OR nama_obat LIKE '%$search%')");
//echo json_encode ($_GET['id']);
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