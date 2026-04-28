<?php
//panggil file config.php untuk menghubung ke server
session_start();
include "../koneksi.php";

//tangkap data dari form
$rincian = $_POST['rincian'];
$sub_total = $_POST['subtotal'];
$no_rawat = $_POST['no_rawat'];
$tagihan_tgl = $_POST['tgl_keluar'];
$nip= $_SESSION['nip'];
$total = 0;
for ($i=0; $i<count($sub_total); $i++) {
	$total = $total + $sub_total[$i];
}
$p1 = $mysqli->query("SELECT no_rm FROM rawat where no_rawat='$no_rawat' ") or die($mysqli->error.__LINE__);
	    					
	    					 $data = $p1->fetch_array();
//echo $total;
$sql=$mysqli->query("INSERT INTO tagihan(nip, no_rawat, tagihan_tgl, total) values('$nip','$no_rawat','$tagihan_tgl','$total')");

// $sql1 = $mysqli->query("SELECT tagihan_id from tagihan where no_rawat = '$no_rawat'");
// $data = $sql1->fetch_array();
$obatpasien_id = mysqli_insert_id($mysqli);
for ($i=0; $i<count($sub_total); $i++) {
	$mysqli->query("INSERT INTO dtl_tagihan(tagihan_id, keterangan, subtotal) values('".$obatpasien_id."', '".$rincian[$i]."', '".$sub_total[$i]."')");
}
	if ($sql) {
		$sql1=$mysqli->query("UPDATE pasien SET status_kunjungan='0' where no_rm='$data[no_rm]'");
		$p4=$mysqli->query("UPDATE ruangan ru, rawat r SET status='Y' where ru.ruangan_id=r.ruangan_id and r.no_rawat='$no_rawat'");
		echo "<script>alert('tambah data berhasil')
		location.replace('tagihan.php?message=success')</script>";
	} else {
		echo "<script>alert('tambah data gagal ditambah)
		location.replace('tambah_tagihan.php?message=failed')</script>";
	}

?>