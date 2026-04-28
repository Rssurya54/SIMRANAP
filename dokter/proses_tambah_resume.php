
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
$tgl = $_POST['tgl_resume'];
$respas_tgl = date('Y-m-d H:i:s', strtotime($tgl));
$respas_ringkasan = $_POST['ringkasan'];
$respas_riwayat = $_POST['riwayat'];
$respas_lab = $_POST['hasil_lab'];
$respas_terapi = $_POST['terapi'];
$respas_catatan = $_POST['catatan'];
$respas_keadaan = $_POST['keadaan_plg'];
$respas_diagnosis = $_POST['diagnosis_akhir'];




if ($no_rm!='' && $no_rawat!='' && $respas_tgl!='' && $respas_ringkasan!='' && $respas_riwayat!='' && $respas_lab!='' && $respas_terapi!='' && $respas_catatan!='' && $respas_keadaan!='' && $respas_diagnosis!='' ) {

	

//simpan data ke database
	$g1 =$mysqli->query("INSERT into resume_pasien(nip,no_rawat,tgl_resume,ringkasan,riwayat,hasil_lab,terapi,catatan,keadaan_plg,diagnosis_akhir) 
		values('$nip','$no_rawat','$respas_tgl','$respas_ringkasan','$respas_riwayat','$respas_lab','$respas_terapi','$respas_catatan','$respas_keadaan','$respas_diagnosis')") or die($mysqli->error.__LINE__);

	if ($g1) {
		 echo "<script>alert('tambah data berhasil')
	    location.replace('rmp_dokter.php?id=$no_rm&rawat=$no_rawat')</script>";
	} else {
		echo "<script>alert('tambah data gagal ditambah')
	    location.replace('tambah_resume.php?id=$no_rm&rawat=$no_rawat')</script>";
	}
}
	
?>