
<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('../index.php')</script><br/>";
    }
$nip =$_SESSION['nip'];
$no_rawat = $_POST['no_rawat'];
$no_rm = $_POST['no_rm'];
$tgl= $_POST['tgl_lab'];
$tgl_lab = date('Y-m-d H:i:s', strtotime($tgl));
if ($no_rm!='' && $tgl_lab!='' ) {
//simpan data ke database
$g1=$mysqli->query("INSERT INTO lab_pasien (no_rawat,nip,tgl_lab)
     	  			  VALUES('$no_rawat','$nip','$tgl_lab')");
	if ($g1) {
		$lab_id = mysqli_insert_id($mysqli);

		if (isset($_POST['darah'])) {
		$darahs = "";
			foreach ($_POST['darah'] as $key => $darah) {
			$darahs =$darahs.$darah.",";
			}
		} else {
			$darahs='';
		}
		if (isset($_POST['urin'])) {
			$urins = "";
			foreach ($_POST['urin'] as $key => $urin) {
			$urins =$urins.$urin.",";
			}
		} else {
			$urins='';
		} 
		if (isset($_POST['faeces'])) {
			$faeces = $_POST['faeces'];	
		} else {
			$faeces='';
		} 
		if (isset($_POST['sputum'])) {
			$sputum = $_POST['sputum'];	
		} else {
			$sputum='';
		} 
		if (isset($_POST['secret'])) {
			$secret = $_POST['secret'];	
		} else {
			$secret='';
		} 
		if (isset($_POST['kd'])) {
			$kds = "";
			foreach ($_POST['kd'] as $key => $kd) {
			$kds =$kds.$kd.",";
			}
		} else {
			$kds='';
		}
		if (isset($_POST['rontgen'])) {
			$rontgens = "";
			foreach ($_POST['rontgen'] as $key => $rontgen) {
			$rontgens =$rontgens.$rontgen.",";
			}
		} else {
			$rontgens='';
		}
		if (isset($_POST['usg'])) {
			$usg = $_POST['usg'];	
		} else {
			$usg='';
		} 
	}
	$g6 =$mysqli->query("INSERT into dtl_lab values('','$lab_id','$darahs','$urins','$faeces','$sputum','$secret','$kds','$rontgens','$usg')");

	if ($g6) {
		 echo "<script>alert('tambah data berhasil')
	    location.replace('rmp_dokter.php?id=$no_rm&rawat=$no_rawat')</script>";
	} else {
		echo "<script>alert('tambah data gagal ditambah')
	    location.replace('tambah_ppenunjang.php?id=$no_rm&rawat=$no_rawat')</script>";
	}
}
	
?>