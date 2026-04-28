<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$dtlobat_id = $_POST['dtlobat_id'];
$dosis= $_POST['dosis'];
$jumlah= $_POST['jumlah'];
$idpasien = $_POST['idpasien'];
$rawat =	$_POST['rawat'];



$g2 = $mysqli->query("UPDATE dtl_obat_pasien set dosis = '$dosis', jumlah = '$jumlah' where dtlobat_id='$dtlobat_id'") or die($mysqli->error.__LINE__);

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_resep.php?resepid=$dtlobat_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
	
?>