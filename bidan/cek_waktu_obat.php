<?php include "../koneksi.php";
$tgl_pakai = $_POST['waktu'];
$resep = explode(',', $_POST['tgl_resep']);
$tgl_resep = $resep[0];
$nip = $resep[1];
$no_rawat = $_POST["id"];
$time = date("H:i:s",strtotime($tgl_pakai));
$date = date('d-m-Y', strtotime($tgl_pakai));

if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('06:00:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s", strtotime('10:00:00')))) {
	$ketwaktu = "pagi";
} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('10:01:00'))) && (date("H:i:s", strtotime($time)) <=  date("H:i:s",strtotime('14:00:00')))) {
	$ketwaktu = 'siang';
} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('14:01:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s",strtotime('20:00:00')))) {
	$ketwaktu = 'sore';
} else {
	$ketwaktu = 'malam';
}

$sql = $mysqli->query("SELECT waktu FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r
	WHERE po.dtlobat_id=dp.dtlobat_id AND op.obatpasien_id=dp.obatpasien_id AND op.no_rawat=r.no_rawat 
	AND op.no_rawat='$no_rawat' AND tgl_obat = '$tgl_resep' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') = '$date'");
$jml_data = $sql->num_rows;
$dataWaktu = array();
while ($data = $sql->fetch_array()) {
	$dataWaktu[]['waktu'] = $data['waktu'];
}
$cek = 0;
for ($i=0; $i<$jml_data; $i++) {
	if ($ketwaktu == $dataWaktu[$i]["waktu"]) {
		$cek = 1;
		break;
	} else {
		$cek = 0;
	}
}

if ($cek == 1) {
	echo '&#10005';//waktu telah ada
} else {
	echo '&#10003';//oke
}
?>