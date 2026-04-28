<?php
include "../koneksi.php";
session_start();
if(empty($_SESSION['username'])){
	echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
	location.replace('../index.php')</script><br/>";
}

$no_rawat=$_POST["no_rawat"];
$tgl_pakai = $_POST["tgl"];
$resep= explode(',', $_POST['tgl_resep']);

$tgl_resep= $resep[0];
$nip= $resep[1];
//$waktu = $_POST["waktu"];
$time = date("H:i:s",strtotime($tgl_pakai)); 
$tgl=date("d-m-Y", strtotime($tgl_pakai));
if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('06:00:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s", strtotime('10:00:00')))) {
	$ketwaktu = "pagi";
} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('10:01:00'))) && (date("H:i:s", strtotime($time)) <=  date("H:i:s",strtotime('14:00:00')))) {
	$ketwaktu = 'siang';
} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('14:01:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s",strtotime('20:00:00')))) {
	$ketwaktu = 'sore';
} else {
	$ketwaktu = 'malam';
}

//echo $ketwaktu;
$sql=$mysqli->query("SELECT waktu FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r 
	WHERE po.dtlobat_id=dp.dtlobat_id AND op.obatpasien_id=dp.obatpasien_id AND op.no_rawat=r.no_rawat
	 AND op.no_rawat=$no_rawat AND date_format(tgl_pakai,'%d-%m-%Y')='$tgl' AND tgl_obat='$tgl_resep' ");

$count_data=$sql->num_rows;
$data= array();
while ($sql1=$sql->fetch_array()){
	$data[]['waktu']=$sql1['waktu'];
}
$hasil=0;
for ($i=0; $i<$count_data; $i++) {
	if ($data[$i]['waktu'] == $ketwaktu) {
		$hasil = 1;
		break;
	} else{
		$hasil = 0;
	}
}
if ($hasil == 1) {
	echo "&#10005";//waktu telah ada.
} else {
	echo "&#10003";//oke
}
?>