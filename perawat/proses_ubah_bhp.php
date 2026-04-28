<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$bhp_id = $_POST['dtlobat_id'];
$jumlah = $_POST['jumlah'];
$idpasien = $_POST['idpasien'];
$rawat= $_POST['rawat'];

$jumlah=implode("", $jumlah);
$g3 = $mysqli->query("UPDATE dtl_obat_pasien set jumlah = '$jumlah' where dtlobat_id ='$bhp_id'") or die($mysqli->error.__LINE__);

if ($g3) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_perawat.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_bhp.php?bhpid=$bhp_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
	
?>