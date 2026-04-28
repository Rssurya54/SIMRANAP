<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$nip = $_POST['nip'];
$petugas_nama = $_POST['petugas_nama'];
$petugas_jabatan = $_POST['petugas_jabatan'];
$petugas_status = $_POST['petugas_status'];



if ($nip!='' && $petugas_nama!='' && $petugas_jabatan!=''  && $petugas_status!='') {
$h=$mysqli->query("SELECT nip FROM petugas_medis where nip=$nip");
$ah3=$h->num_rows;

	if ($ah3 ==0) {
		$h3 = $mysqli->query("INSERT into petugas_medis values('$nip','$petugas_nama','$petugas_jabatan','$petugas_status')") or die($mysqli->error.__LINE__);

		if ($h3) {
			 echo "<script>alert('tambah data berhasil')
		    location.replace('manajemen_petugas.php?message=success')</script>";
		} else {
			echo "<script>alert('tambah data gagal ditambah')
		    location.replace('tambah_petugas?message=failed')</script>";
		}
	}else{
		echo "<script>alert('Maaf, NIP Petugas sudah ada ')
		    location.replace('tambah_petugas.php?message=failed')</script>";
	}
}

	
?>