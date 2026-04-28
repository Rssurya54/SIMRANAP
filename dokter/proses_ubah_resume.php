<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$respas_id = $_POST['respas_id'];
$ringkasan = $_POST['ringkasan'];
$riwayat = $_POST['riwayat'];
$lab = $_POST['hasil_lab'];
$terapi = $_POST['terapi'];
$catatan = $_POST['catatan'];
$diagnosis = $_POST['diagnosis_akhir'];
$idpasien = $_POST['idpasien'];
$rawat =	$_POST['rawat'];


$g2 = $mysqli->query("UPDATE resume_pasien set ringkasan = '$ringkasan', riwayat = '$riwayat', hasil_lab = '$lab', terapi = '$terapi', catatan = '$catatan', diagnosis_akhir = '$diagnosis' where respas_id='$respas_id'") or die($mysqli->error.__LINE__);

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_resume.php?respasid=$respas_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
	
?>