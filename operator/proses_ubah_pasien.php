<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form


$nama_pasien = $_POST['nama_pasien'];	
$no_ktp = $_POST['no_ktp'];
$domisili = $_POST['domisili'];
$alamat = $_POST['alamat'];
$no_rm=$_POST['no_rm'];
$pekerjaan = $_POST['pekerjaan'];	
$kpl_keluarga = $_POST['kpl_keluarga'];
$no_hp = $_POST['no_hp'];



$g2 = $mysqli->query("UPDATE pasien set nama_pasien = '$nama_pasien', no_ktp = '$no_ktp', pekerjaan = '$pekerjaan', domisili = '$domisili', alamat = '$alamat', kpl_keluarga = '$kpl_keluarga', no_hp = '$no_hp' where no_rm='$no_rm' ") ;

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('pendaftaran_pasien.php')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_pasien.php?pasienid=$no_rm')</script>";
}
	
?>