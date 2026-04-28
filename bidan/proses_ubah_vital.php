<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('index.php')</script><br/>";
    }
//tangkap data dari form
$catpas_id = $_POST['catpas_id'];
$catpas_nafas = $_POST['catpas_nafas'];
$catpas_nadi = $_POST['catpas_nadi'];
$catpas_suhu = $_POST['catpas_suhu'];
$catpas_bb = $_POST['catpas_bb'];
$catpas_tds= $_POST['catpas_tds'];
$catpas_tdd = $_POST['catpas_tdd'];
$catpas_mpo = $_POST['catpas_mpo'];
$catpas_perenteral = $_POST['catpas_perenteral'];
$catpas_urine = $_POST['catpas_urine'];
$catpas_defekasi = $_POST['catpas_defekasi'];
$catpas_muntah = $_POST['catpas_muntah'];
$idpasien = $_POST['idpasien'];
$rawat =    $_POST['rawat'];

//simpan data ke database
	$g4 = $mysqli->query("UPDATE catatan_pasien set catpas_nafas = '$catpas_nafas',catpas_nadi = '$catpas_nadi',catpas_suhu = '$catpas_suhu', catpas_bb = '$catpas_bb', catpas_tds = '$catpas_tds', catpas_tdd = '$catpas_tdd', catpas_mpo = '$catpas_mpo', catpas_perenteral = '$catpas_perenteral', catpas_urine = '$catpas_urine', catpas_defekasi = '$catpas_defekasi', catpas_muntah = '$catpas_muntah' where catpas_id='$catpas_id'");

if ($g4) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_bidan.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_vital.php?bhpid=$bhp_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
?>
	
