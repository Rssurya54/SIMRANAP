<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$keperawatan_id = $_POST['periksapasien_id'];
$data = $_POST['data'];
$pemeriksaan = $_POST['pemeriksaan'];
$tindakan = $_POST['tindakan'];
$idpasien = $_POST['idpasien'];
$rawat = $_POST['rawat'];

$g2 = $mysqli->query("UPDATE pemeriksaan_pasien set data = '$data', pemeriksaan = '$pemeriksaan', tindakan = '$tindakan' where periksapasien_id='$keperawatan_id'") or die($mysqli->error.__LINE__);

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_keperawatan.php?keperawatanid=$keperawatan_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
	
?>