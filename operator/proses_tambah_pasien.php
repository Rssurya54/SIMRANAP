
<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$no_rm = $_POST['no_rm'];
$no_ktp = $_POST['no_ktp'];
$nama_pasien = $_POST['nama_pasien'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$tgl_lahir = $_POST['tgl_lahir'];
$pekerjaan = $_POST['pekerjaan'];
$agama = $_POST['agama'];
$domisili = $_POST['domisili'];
$alamat = $_POST['alamat'];
$kpl_keluarga = $_POST['kpl_keluarga'];
$no_hp = $_POST['no_hp'];


if ($no_rm!='' && $nama_pasien!='' && $jenis_kelamin!='' && $tgl_lahir!='' && $pekerjaan!='' && $agama!='' && $alamat!='' && $kpl_keluarga!='') {
	$p=$mysqli->query("SELECT no_rm FROM pasien where no_rm=$no_rm");
	$ap=$p->num_rows;

	if ($ap ==0) {
		$p1 = $mysqli->query("INSERT into pasien values('$no_rm','$no_ktp','$nama_pasien','$jenis_kelamin','$tgl_lahir','$pekerjaan','$agama','$domisili','$alamat','$kpl_keluarga','$no_hp' ,'0')") or die($mysqli->error.__LINE__);
			if ($p1) {
				 echo "<script>alert('tambah data berhasil')
			    location.replace('pendaftaran_pasien.php?message=success')</script>";
			} else {
				echo "<script>alert('tambah data gagal ditambah')
			    location.replace('tambah_pasien.php?message=failed')</script>";
			}
	}else{
		echo "<script>alert('Maaf, No RM Pasien Sudah Ada ')
		    location.replace('tambah_pasien.php?message=failed')</script>";
	}	
}
?>
	
