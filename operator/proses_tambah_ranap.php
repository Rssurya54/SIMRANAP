
<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('index.php')</script><br/>";
    }
//tangkap data dari form
// $no_rawat = $_POST['no_rawat'];
$data = explode( '-', $_POST['no_rm'] );
$no_rm = $data[0];
$nama_pasien = $data[1];
$nip =$_SESSION['nip'];
$ruangan_id=$_POST['ruangan_id'];
$tgl = $_POST['rawat_tgl_msk'];
$no_ks = $_POST['no_ks'];
$rawat_tgl_msk=date('Y-m-d H:i:s', strtotime($tgl));
$rawat_ket = $_POST['rawat_ket'];
$anamnesis = $_POST['anamnesis'];
$systole = $_POST['systole'];
$diastole = $_POST['diastole'];
$nadi = $_POST['nadi'];
$suhu = $_POST['suhu'];
$nafas = $_POST['nafas'];
$tb= $_POST['tb'];
$bb = $_POST['bb'];
$lab = $_POST['lab'];
$rontgen = $_POST['rontgen'];


// if ( $no_rm!='' && $rawat_tgl_msk!=''  && $rawat_ket!=''&& $ruangan_id!=''  ) {
	$p2 = $mysqli->query("INSERT into rawat( no_rm,nip, ruangan_id,no_ks, rawat_tgl_msk, rawat_ket, anamnesis, systole, diastole,nadi,suhu,nafas,tb,bb,lab,rontgen) 
		values('$no_rm','$nip','$ruangan_id','$no_ks','$rawat_tgl_msk','$rawat_ket','$anamnesis','$systole','$diastole','$nadi','$suhu','$nafas','$tb','$bb','$lab','$rontgen')");
		if ($p2) {
			$p3=$mysqli->query("UPDATE pasien SET status_kunjungan='1' where no_rm='$no_rm'");
			$p4=$mysqli->query("UPDATE ruangan SET status='N' where ruangan_id='$ruangan_id'");
				 echo "<script>alert('tambah data berhasil')
			    location.replace('pasien_ranap.php?message=success')</script>";
		} else {
				echo "<script>alert('tambah data gagal ditambah')
			    location.replace('tambah_ranap.php')</script>";
		} 
 	// } 
?>
	
