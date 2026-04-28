<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$pakaiobat_id = $_POST['pakaiobat_id'];
//$no_rawat = $_POST['no_rawat'];
$dtlobat_id = $_POST['dtlobat_id'];
$jmlh_pakai = $_POST['jml_pakai'];
$idpasien = $_POST['idpasien'];
$rawat =	$_POST['rawat'];
$cek=$mysqli->query("SELECT jml_pakai+$jmlh_pakai as jml_baru from pemakaian_obat 
	where no_rawat='$rawat' AND dtlobat_id ='$dtlobat_id' AND pakaiobat_id<>'$pakaiobat_id'");
$cek2=$mysqli->query("SELECT jumlah FROM dtl_obat_pasien WHERE dtlobat_id='$dtlobat_id'");
$data=$cek->fetch_array();
$data2=$cek2->fetch_array();
//echo "$data[jml_baru]  $data2[jumlah]";
if ($data['jml_baru']>$data2['jumlah']) {
	echo "<script>alert('Jumlah Obat Melebihi Resep')
    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
}  else {


		$g4 = $mysqli->query("UPDATE pemakaian_obat set jml_pakai = '$jmlh_pakai' where pakaiobat_id='$pakaiobat_id'") or die($mysqli->error.__LINE__);

		if ($g4) {
		    echo "<script>alert('ubah data berhasil')
		    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
		    
		}else{
		    echo "<script>alert('ubah data gagal')
		    location.replace('ubah_pengobatan.php?pakaiobat=$pakaipbat_id&idpasien=$idpasien&rawat=$rawat')</script>";
		}
	}
?>