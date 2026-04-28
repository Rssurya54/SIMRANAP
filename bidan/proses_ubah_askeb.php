<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$periksapasien_id = $_POST['periksapasien_id'];
$data = $_POST['data'];
$tindakan = $_POST['tindakan'];
$rawat =	$_POST['rawat'];
$idpasien = $_POST['idpasien'];



$g2 = $mysqli->query("UPDATE pemeriksaan_pasien set data = '$data', tindakan = '$tindakan'where periksapasien_id='$periksapasien_id'");

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_bidan.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_askeb.php?askebid=$askeb_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
	
?>