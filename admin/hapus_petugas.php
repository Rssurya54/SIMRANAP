<?php
include "../koneksi.php" ;
if(isset($_GET['petugasnip'])){
	$nip = $_GET['petugasnip'];

	$q1=$mysqli->query("SELECT p.nip from pemeriksaan_pasien p where p.nip='$nip'");
	$q2=$mysqli->query("SELECT op.nip from obat_pasien op where op.nip='$nip'");
	$q3=$mysqli->query("SELECT po.nip from pemakaian_obat po where po.nip='$nip'");
	$q4=$mysqli->query("SELECT r.nip from rawat r where r.nip='$nip'");
	$q5=$mysqli->query("SELECT rs.nip from resume_pasien rs where rs.nip='$nip'");
	$q6=$mysqli->query("SELECT rs.nip from tagihan t where t.nip='$nip'");
		if($q1->fetch_array()){
			echo "<script>alert('Maaf, Data Petugas sedang digunakan ');
			   location.replace('manajemen_petugas.php')</script>";
		} elseif ($q2->fetch_array()) {
			echo "<script>alert('Maaf, Data Petugas sedang digunakan  ');
			   location.replace('manajemen_petugas.php')</script>";
		} elseif ($q3->fetch_array()) {
			echo "<script>alert('Maaf, Data Petugas sedang digunakan ');
			   location.replace('manajemen_petugas.php')</script>";
		} elseif ($q4->fetch_array()) {
			echo "<script>alert('Maaf, Data Petugas sedang digunakan ');
			   location.replace('manajemen_petugas.php')</script>";
		} elseif ($q5->fetch_array()) {
			echo "<script>alert('Maaf, Data Petugas sedang digunakan ');
			   location.replace('manajemen_petugas.php')</script>";
		} elseif ($q6->fetch_array()) {
			echo "<script>alert('Maaf, Data Petugas sedang digunakan ');
			   location.replace('manajemen_petugas.php')</script>";
		}
		else {
		$h3 = $mysqli->query("DELETE from petugas_medis where nip='$nip'") or die($mysqli->error.__LINE__);
			if ($h3){
			    echo "<script>alert('Data Berhasil Dihapus ')
			    location.replace('manajemen_petugas.php')</script>";
			}else{
			    echo "<script>alert('Data Gagal Dihapus ')
			    location.replace('manajemen_petugas.php')</script>";
			}
		}
	}	

 ?>