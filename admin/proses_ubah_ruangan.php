<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
//tangkap data dari form
$ruangan_id = $_POST['ruangan_id'];
$ruangan_nama = $_POST['ruangan_nama'];
$ruangan_kode = $_POST['ruangan_kode'];
$ruangan_bangsal = $_POST['ruangan_bangsal'];
// echo "select ruangan_kode, ruangan_nama from ruangan where ruangan_kode='$ruangan_kode' and ruangan_nama='$ruangan_nama' and ruangan_id <> $ruangan_id";
$h=$mysqli->query("SELECT ruangan_kode, ruangan_nama from ruangan where ruangan_kode='$ruangan_kode' and ruangan_nama='$ruangan_nama' and ruangan_id <> $ruangan_id");
	$ah1=$h->num_rows;
	if ($ah1 == 0) {
		$h1 = $mysqli->query("UPDATE ruangan set ruangan_nama ='$ruangan_nama', ruangan_kode='$ruangan_kode',ruangan_bangsal='$ruangan_bangsal' where ruangan_id='$ruangan_id'") or die($mysqli->error.__LINE__);

		if ($h1) {
		    echo "<script>alert('ubah data berhasil')
		    location.replace('manajemen_ruangan.php')</script>";
		    
		}else{
		    echo "<script>alert('ubah data gagal')
		    location.replace('ubah_ruangan.php?ruanganid=$ruangan_id.php)</script>";
		}
	}else{
		echo "<script>alert('Maaf, kode ruangan sudah digunakan ')
		    location.replace('ubah_ruangan.php?ruanganid=$ruangan_id')</script>";
}
?>