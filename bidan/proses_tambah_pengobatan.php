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
$tgl_pakai = $_POST['tgl_pakai'];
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

// var_dump($bhp_nama);
//if ($no_rm!='' && $php_tgl!='' && $obat_id!='' && $php_jumlah!='' && $php_jam!='' && $php_waktu!='' && $php_sisa!='' && $php_dosis!=''  ) {
//simpan data ke database
$itemCount = count($_POST["pilih_index"]);
	$itemValues=0;
	//$query = "INSERT INTO item (item_name,item_price) VALUES ";
	$queryValue = "";
	for($i=0;$i<$itemCount;$i++) {
		if(!empty($_POST["pilih_index"][$i])  || !empty($_POST["jml_pakai"][$i])) {
			$itemValues++;
			if($queryValue!="") {
				$queryValue .= ",";
			}
			$value=$_POST["pilih_index"][$i];
			
			$jumlah = $_POST["jml_pakai"][$i];
			$g4=$mysqli->query("INSERT into pemakaian_obat (dtlobat_id,nip,tgl_pakai,waktu,no_rawat,jml_pakai) values('$value','$nip','$tgl_pakai','$ketwaktu','$no_rawat','$jumlah')") or die($mysqli->error.__LINE__);
			//$queryValue .= "('" . $_POST["pilih_index"][$i] . "','"  . $_POST["item_price"][$i] . "')";
		}
	//$g3 =$mysqli->query("INSERT into dtl_obat_pasien(nip,tgl_pakai,jml_pakai) values('$nip','$tgl_pakai','$jml_pakai')") or die($mysqli->error.__LINE__);

				if ($g4) {
					 echo "<script>alert('tambah data berhasil')
				    location.replace('rmp_bidan.php?id=$no_rm')</script>";
				} else {
					echo "<script>alert('tambah data gagal ditambah')
				    location.replace('tambah_pengobatan.php?id=$no_rm')</script>";
				}
 }
?>
	
