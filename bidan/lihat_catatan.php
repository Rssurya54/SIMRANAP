<?php
session_start();
if(empty($_SESSION['username'])){
	echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
	location.replace('../index.php')</script><br/>";
}else{
	include "../koneksi.php" ; ?>
	<!DOCTYPE html>
	<html lang="en">
	<html lang="en">
	<?php include("../head.php"); ?>
	<body>
		<?php include("../left-head.php"); ?>
				<div id="page-wrapper" style="min-height: 588px;">
			<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Catatan Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<?php $user=$_GET['id'];
							
			    			echo "<a  href='cetak_catatan.php?tgl=$_GET[tgl]&id=$user&rawat=$_GET[rawat]'><button type='submit' class='btn btn-primary'><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>" ?>
						<br>
						<br>
						<table class="display compact" cellspacing="0" width="100%" border = "1">
							<?php
						// $rawat=$_GET['rawat'];
							$catat = $_GET['tgl'];
							$idpasien=$_GET['id'];
							$nip = $_SESSION['nip'];
							$waktu = array(
								0 => "pagi",
								1 => "siang", 
								2 => "sore",
								3 => "malam" 
								);
								//echo count($waktu);
							for ($i=0; $i < count($waktu); $i++) {
								$g8 = $mysqli->query("SELECT * FROM pemeriksaan_pasien p, dtl_pemeriksaan_pasien d, user u, rawat r
									WHERE p.periksapasien_id = d.periksapasien_id AND p.no_rawat=r.no_rawat AND DATE_FORMAT(tgl_periksa, '%d-%m-%Y') = '$catat' AND u.user_level = 'bidan' AND u.nip = p.nip AND r.no_rm = $idpasien and waktu='".$waktu[$i]."'");
								$data = $g8->fetch_array();

								if ($data['waktu'] == $waktu[$i]) {
									$data_Nafas[] = $data['nafas'];
									$data_Nadi[] = $data['nadi'];
									$data_Suhu[] = $data['suhu'];
									$data_Berat_badan[] = $data['bb'];
									$data_Tekanan_darah_S[] = $data['tds'];
									$data_Tekanan_darah_D[] = $data['tdd'];
									$data_Makanan_per_oral[] = $data['mpo'];
									$data_Perenteral[] = $data['perenteral'];
									$data_Urine[] = $data['urine'];
									$data_Defekasi[] = $data['defekasi'];
									$data_Muntah[] = $data['muntah'];
								} else {
									$data_Nafas[] = "-";
									$data_Nadi[] = "-";
									$data_Suhu[] = "-";
									$data_Berat_badan[] = "-";
									$data_Tekanan_darah_S[] = "-";
									$data_Tekanan_darah_D[] = "-";
									$data_Makanan_per_oral[] = "-";
									$data_Perenteral[] = "-";
									$data_Urine[] = "-";
									$data_Defekasi[] = "-";
									$data_Muntah[] = "-";
								}
							} 

							$keterangan = array(
								1 => "Nafas",
								2 => "Nadi",
								3 => "Suhu",
								4 => "Berat_badan",
								5 => "Tekanan_darah_S",
								6 => "Tekanan_darah_D",
								7 => "Makanan_per_oral",
								8 => "Perenteral",
								9 => "Urine",
								10 => "Defekasi",
								11 => "Muntah"
								);
							for ($i=1; $i<=count($keterangan); $i++) { 
								$dataTampil[] = array(
									"keterangan" => $keterangan[$i],
									"data" => ${'data_'.$keterangan[$i]}
									);
							} ?>
							<thead>
								<tr>
									<th rowspan="2"><?php echo $_GET['tgl']; ?></th>
									<th colspan="4">Waktu</th>
								</tr>
								<tr>
									<th>Pagi</th>
									<th>Siang</th>
									<th>Sore</th>
									<th>Malam</th>
								</tr>
							</thead>
							<tbody>
								<?php
								for ($i=0; $i<count($dataTampil); $i++) { ?>
									<tr>
										<td><?php echo $dataTampil[$i]['keterangan']; ?></td>
										<td><?php echo $dataTampil[$i]['data'][0]; ?></td>
										<td><?php echo $dataTampil[$i]['data'][1]; ?></td>
										<td><?php echo $dataTampil[$i]['data'][2]; ?></td>
										<td><?php echo $dataTampil[$i]['data'][3]; ?></td>
									</tr>
									<?php 
								} ?>
							</tbody>
						</table>
						<h3>Obat-Obatan</h3>
						<table class="display compact" cellspacing="0" width="100%" border = "1">
							<?php
							$waktu = array(
								0 => "pagi",
								1 => "siang", 
								2 => "sore",
								3 => "malam" 
								);
							$sql_obat = $mysqli->query("SELECT dp.obat_id AS obat_id, nama_obat 
								FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, obat o, rawat r, user u 
								WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND dp.obat_id=o.obat_id 
								AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='bidan' AND r.no_rm='$_GET[id]' 
								AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y')='$_GET[tgl]' GROUP BY dp.obat_id");
							while ($data=$sql_obat->fetch_array()) {
								$data_obat[] = array(
									"obat_id" => $data['obat_id'],
									"nama_obat" => $data['nama_obat']
									);
							}
							if (!empty($data_obat)) {
								
							
								# code...
							
							// var_dump($data_obat); exit;
							for ($i=0; $i<count($waktu); $i++) {
								for ($j=0; $j<count($data_obat); $j++) {
									$sql_detail = $mysqli->query("SELECT waktu, DATE_FORMAT(tgl_pakai, '%H:%i') AS jam 
										FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, obat o, rawat r, user u 
										WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND dp.obat_id=o.obat_id 
										AND op.no_rawat = r.no_rawat AND po.nip=u.nip  AND u.user_level='bidan' AND r.no_rm='$_GET[id]' 
										AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') = '$_GET[tgl]' AND po.waktu ='$waktu[$i]' AND dp.obat_id='".$data_obat[$j]['obat_id']."'");
										$data_detail = $sql_detail->fetch_array();
									if ($data_detail['waktu'] == $waktu[$i]) {
										${'data_'.$data_obat[$j]['obat_id']}[] = '&#10003';
									} else {
										${'data_'.$data_obat[$j]['obat_id']}[] = "-";
									} 
								}
							} 
							for ($i=0; $i<count($data_obat); $i++) {
								$dataTampilObat[] = array(
									"nama_obat" => $data_obat[$i]['nama_obat'],
									"data" => ${'data_'.$data_obat[$i]['obat_id']}
									);
							} 
						}?>  
							<thead>
								<tr>
									<th rowspan="2"><?php echo $_GET['tgl']; ?></th>
									<th colspan="4">Waktu</th>
								</tr>
								<tr>
									<th>Pagi</th>
									<th>Siang</th>
									<th>Sore</th>
									<th>Malam</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if (!empty($dataTampilObat)) {
									# code...
								
									for ($i=0; $i<count($dataTampilObat); $i++) { ?>
										<tr>
											<td><?php echo $dataTampilObat[$i]['nama_obat']; ?></td>
											<td><?php echo $dataTampilObat[$i]['data'][0]; ?></td>
											<td><?php echo $dataTampilObat[$i]['data'][1]; ?></td>
											<td><?php echo $dataTampilObat[$i]['data'][2]; ?></td>
											<td><?php echo $dataTampilObat[$i]['data'][3]; ?></td>
										</tr>
										<?php 
									}
								} ?>
							</tbody> 
						</table>
						<br>
						<a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
					</div>
				</div>
			</div>		
		</div>
		<?php include "../footer.php"; ?>
	</body>
	</html>
	<?php
}
?>