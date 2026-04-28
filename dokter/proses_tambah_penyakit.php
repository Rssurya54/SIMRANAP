
<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('../index.php')</script><br/>";
    }
//tangkap data dari form
$nip =$_SESSION['nip'];
$no_rm = $_POST['no_rm'];
$no_rawat = $_POST['no_rawat'];
$tgl = $_POST['tgl_periksa'];
$tgl_periksa=date('Y-m-d H:i:s', strtotime($tgl));
$data = $_POST['data'];
$pemeriksaan = $_POST['pemeriksaan'];
$tindakan = $_POST['tindakan'];
$diagnosis = $_POST['diagnosis'];

// print ($nip =$_SESSION['nip']);
// print ($no_rm = $_POST['no_rm']);
// print ($data = $_POST['data']);

if ($no_rawat!='' && $tgl_periksa!='' &&  $data!='' && $pemeriksaan!='' && $tindakan!='' && $diagnosis!='' ) {

//simpan data ke database
	$g1 =$mysqli->query("INSERT into pemeriksaan_pasien (no_rawat, nip, tgl_periksa,data,pemeriksaan,tindakan,diagnosis) values('$no_rawat','$nip','$tgl_periksa','$data','$pemeriksaan','$tindakan','$diagnosis')") or die($mysqli->error.__LINE__);

	if ($g1) {
		 echo "<script>alert('tambah data berhasil')
	    location.replace('rmp_dokter.php?id=$no_rm&rawat=$no_rawat')</script>";
	} else {
		echo "<script>alert('tambah data gagal ditambah')
	    location.replace('tambah_ppenyakit.php?id=$no_rm&rawat=$no_rawat')</script>";
	}
}
	
?>