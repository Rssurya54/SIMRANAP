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
$no_rawat=$_POST['no_rawat'];
$tgl = $_POST['tgl_periksa'];
$tgl_periksa=date('Y-m-d H:i:s', strtotime($tgl));
$pemeriksaan= $_POST['pemeriksaan'];
$data = $_POST['data'];
$tindakan = $_POST['tindakan'];



if ($no_rm!='' && $tgl_periksa!=''  && $data!='' && $pemeriksaan!='' && $tindakan!='') {

//simpan data ke database
	$g1 =$mysqli->query("INSERT into pemeriksaan_pasien(no_rawat,nip,tgl_periksa,data,pemeriksaan,tindakan) values('$no_rawat','$nip','$tgl_periksa','$data','$pemeriksaan','$tindakan')");

	if ($g1) {
		 echo "<script>alert('tambah data berhasil')
	    location.replace('rmp_perawat.php?id=$no_rm&rawat=$no_rawat')</script>";
	} else {
		echo "<script>alert('data gagal ditambah')
	    location.replace('tambah_keperawatan.php?id=$no_rm&rawat=$no_rawat')</script>";
	}
}
	
?>