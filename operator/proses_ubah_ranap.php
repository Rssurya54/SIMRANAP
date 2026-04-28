<?php
//panggil file config.php untuk menghubung ke server
include "../koneksi.php";

//tangkap data dari form
$no_ks = $_POST['no_ks'];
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
$no_rawat=$_POST['no_rawat'];



 $g2 = $mysqli->query("UPDATE rawat set no_ks = '$no_ks', rawat_ket = '$rawat_ket', anamnesis = '$anamnesis', systole = '$systole',
 	diastole = '$diastole', nadi = '$nadi', suhu = '$suhu', nafas = '$nafas', tb = '$tb', bb = '$bb' , lab = '$lab', rontgen = '$rontgen'  where no_rawat='$no_rawat' ") ;

if ($g2) {
    echo "<script>alert('ubah data berhasil')
    location.replace('pasien_ranap.php')</script>";
    
}else{
    echo "<script>alert('ubah data gagal')
    location.replace('ubah_ranap.php?ranapid=$no_rawat')</script>";
}
	
?>