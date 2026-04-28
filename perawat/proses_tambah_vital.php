<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('../index.php')</script><br/>";
    }
//tangkap data dari form
$no_rm = $_POST['no_rm'];
$no_rawat = $_POST['no_rawat'];
$periksapasien_id = $_POST['periksapasien_id'];
$catpas_nafas = $_POST['nafas'];
$catpas_nadi = $_POST['nadi'];
$catpas_suhu = $_POST['suhu'];
$catpas_bb = $_POST['bb'];
$catpas_waktu = $_POST['waktu'];
$catpas_tds= $_POST['tds'];
$catpas_tdd = $_POST['tdd'];
$catpas_mpo = $_POST['mpo'];
$catpas_perenteral = $_POST['perenteral'];
$catpas_urine = $_POST['urine'];
$catpas_defekasi = $_POST['defekasi'];
$catpas_muntah = $_POST['muntah'];


	$g3 =$mysqli->query("INSERT into dtl_pemeriksaan_pasien  values('','$periksapasien_id','$catpas_nafas','$catpas_nadi','$catpas_suhu','$catpas_bb','$catpas_tds','$catpas_tdd','$catpas_mpo','$catpas_perenteral','$catpas_urine','$catpas_defekasi','$catpas_muntah','$catpas_waktu')") or die($mysqli->error.__LINE__);
	if ($g3) {
		 echo "<script>alert('tambah data berhasil')
	    location.replace('rmp_perawat.php?id=$no_rm&rawat=$no_rawat')</script>";
	} else {
		echo "<script>alert('tambah data gagal ditambah')
	    location.replace('tambah_vital.php?id=$no_rm&rawat=$no_rawat')</script>";
	}


//simpan data ke database
	
//}
?>
	
