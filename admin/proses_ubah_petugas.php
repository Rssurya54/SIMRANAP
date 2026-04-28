<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$nip = $_POST['nip'];
$petugas_jabatan = $_POST['petugas_jabatan'];
$petugas_status = $_POST['petugas_status'];




$h3 = $mysqli->query("UPDATE petugas_medis set petugas_jabatan='$petugas_jabatan',petugas_status='$petugas_status' where nip='$nip'") or die($mysqli->error.__LINE__);

if ($h3) {
    echo "<script>alert('ubah data berhasil')
    location.replace('manajemen_petugas.php')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_petugas.php')</script>";
}
	
?>