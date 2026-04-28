<?php
//panggil file config.php untuk menghubung ke server
include "koneksi.php";
session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('index.php')</script><br/>";
    }
//tangkap data dari form
$nip =$_SESSION['nip'];
$no_rm = $_POST['no_rm'];
$tgl = $_POST['tgl_obat'];
$tgl_obat=date('Y-m-d H:i:s', strtotime($tgl));

$no_rawat = $_POST['no_rawat'];

if ($no_rm!='' && $tgl_obat!='' ) {

//simpan data ke database
$g1=$mysqli->query("INSERT INTO obat_pasien (no_rawat,nip,tgl_obat)
     	  			  VALUES('$no_rawat','$nip','$tgl_obat')");
		
		if($g1) {	// $conn = mysql_connect("localhost","root","");
	// mysql_select_db("phppot_examples",$conn);
	$obatpasien_id = mysqli_insert_id($mysqli);


	$itemCount = count($_POST["kode_obat"]);
	$itemValues=0;
	//$query = "INSERT INTO item (item_name,item_price) VALUES ";
	$queryValue = "";
	for($i=0;$i<$itemCount;$i++) {
		if(!empty($_POST["kode_obat"][$i]) || !empty($_POST["item_name"][$i]) || !empty($_POST["item_price"][$i])) {
			$itemValues++;
			if($queryValue!="") {
				$queryValue .= ",";
			}
			$value=$_POST["kode_obat"][$i];
			$data = explode( ' - ', $value );
			$kode_obat = $data[0];
			$nama_obat = $data[1];
			$id = $mysqli->query("select obat_id from obat where kode_obat = '$kode_obat'");
			$obat_id=$id->fetch_array();

			$dosis=$_POST["item_name"][$i];
			$jumlah = $_POST["item_price"][$i];
			$g4=$mysqli->query("INSERT into dtl_obat_pasien (obatpasien_id,obat_id,dosis,jumlah) values('$obatpasien_id','$obat_id[obat_id]','$dosis','$jumlah')") or die($mysqli->error.__LINE__);
			//$queryValue .= "('" . $_POST["pilih_index"][$i] . "','" . $_POST["item_name"][$i] . "','" . $_POST["item_price"][$i] . "')";
		}
		if ($g4) {
			echo "<script>alert('tambah data berhasil')
			location.replace('rmp_dokter.php?id=$no_rm&rawat=$no_rawat')</script>";				
		}else {
			echo "<script>alert('data gagal ditambah')
			location.replace('tambah_resep.php?id=$no_rm&rawat=$no_rawat')</script>";	
		}	
				
	}
	$result = $queryValue;
	
 	} 
	
}
	
?>