<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$pp_id = $_POST['dtllab_id'];
$rawat =	$_POST['rawat'];
if (isset($_POST['darah'])) {
	
	$darahs = "";
		foreach ($_POST['darah'] as $key => $darah) {
		$darahs =$darahs.$darah.",";
		}

		//$darahs = substr($darahs, 0, -2);
} else {
	$darahs='';
}
 if (isset($_POST['urine'])) {
	
	$urins = "";
		foreach ($_POST['urine'] as $key => $urin) {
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
$idpasien = $_POST['idpasien'];


$g2 = $mysqli->query("UPDATE dtl_lab set darah = '$darahs', urine = '$urins', faeces = '$faeces', sputum = '$sputum', secret = '$secret', kd = '$kds', rontgen = '$rontgens', usg = '$usg' where dtllab_id='$pp_id'");

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('rmp_dokter.php?id=$idpasien&rawat=$rawat')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_penunjang.php?respasid=$respas_id&idpasien=$idpasien&rawat=$rawat')</script>";
}
	
?>