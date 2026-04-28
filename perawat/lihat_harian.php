<?php
session_start();
if(empty($_SESSION['username'])){
	echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
	location.replace('../index.php')</script><br/>";
}else{
	include "../koneksi.php" ;
	?>
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<?php include "../head.php"; ?>
	</head>
	<body>
		<?php include "../left-head.php"; ?>
			<div id="page-wrapper" style="min-height: 588px;">
				<div class="row">
					<div class="col-xs-12">
						<h1 class="page-header">Pengobatan Harian Pasien</h1>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<div class="panel">
							<?php $user=$_GET['id'];
			    			echo "<a  href='cetak_harian.php?tgl=$_GET[tgl]&id=$user&rawat=$_GET[rawat]'><button type='submit' class='btn btn-primary'><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>" ?>
						<br>
						<br>
							<table class="display compact" cellspacing="0" width="100%" border = "1">
								<?php
								$waktu = array(
									0 => "pagi",
									1 => "siang", 
									2 => "sore",
									3 => "malam" 
									);
								//ambil jenis obat
								$sql_jenis_obat = $mysqli->query("SELECT dp.obat_id AS obat_id,dp.dtlobat_id, nama_obat, dosis 
									FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r, user u 
									WHERE r.no_rawat=op.no_rawat AND u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id 
									AND dp.obatpasien_id=op.obatpasien_id AND u.user_level='perawat' AND r.no_rm='$_GET[id]' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y')='$_GET[tgl]' 
									GROUP BY dp.obat_id ORDER BY nama_obat");

								while ($data=$sql_jenis_obat->fetch_array()) {
									$data_obat[] = array(
										"obat_id" => $data['obat_id'],
										"dtlobat_id"=> $data['dtlobat_id'],
										"nama_obat" => $data['nama_obat'],
										"dosis" => $data["dosis"]
										);
								}
								//ambil detail dari setiap obat id
								if (!empty($data_obat)) {
									for ($i=0; $i<count($data_obat); $i++) {
										$sql_jml_awal = $mysqli->query("SELECT SUM(jumlah) AS jumlah 
											FROM obat o, dtl_obat_pasien dp, obat_pasien op, rawat r, USER u 
											WHERE r.no_rawat=op.no_rawat AND u.nip = op.nip AND dp.obat_id=o.obat_id 
											AND dp.obatpasien_id=op.obatpasien_id AND u.user_level='dokter' AND r.no_rm='$_GET[id]' 
											AND dp.dtlobat_id='".$data_obat[$i]['dtlobat_id']."'
											GROUP BY DATE_FORMAT(tgl_obat, '%d-%m-%Y')");
										$data_awal = $sql_jml_awal->fetch_array();
										$obat_awal[] = $data_awal['jumlah'];
										$sql_jml_pakai = $mysqli->query("SELECT SUM(jml_pakai) AS jml_pakai FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r, USER u 
											WHERE r.no_rawat=op.no_rawat AND u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND r.no_rm='$_GET[id]' AND u.user_level='perawat' AND dp.dtlobat_id='".$data_obat[$i]['dtlobat_id']."' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') BETWEEN DATE_FORMAT(tgl_obat, '%d-%m-%Y') AND '$_GET[tgl]'");
										$data_pakai = $sql_jml_pakai->fetch_array();
										$obat_pakai[] = $data_pakai['jml_pakai'];
									}
									//ambil data waktu
									for ($i=0; $i<count($waktu); $i++) {
										for ($j=0; $j<count($data_obat); $j++) {
											$sql_detail = $mysqli->query("SELECT waktu, DATE_FORMAT(tgl_pakai, '%H:%i') AS jam  FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r, USER u WHERE r.no_rawat=op.no_rawat AND u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND u.user_level='perawat' AND r.no_rm='$_GET[id]' AND DATE_FORMAT(tgl_pakai, '%d-%m-%Y') = '$_GET[tgl]' AND waktu='$waktu[$i]' AND dp.obat_id='".$data_obat[$j]['obat_id']."'");
											$data_detail = $sql_detail->fetch_array();
											if ($data_detail['waktu'] == $waktu[$i]) {
												${'data_'.$data_obat[$j]['obat_id']}[] = $data_detail['jam'];
											} else {
												${'data_'.$data_obat[$j]['obat_id']}[] = "-";
											} 
										}
									} 

									for ($i=0; $i<count($data_obat); $i++) {
										$dataTampil[] = array(
											"nama_obat" => $data_obat[$i]['nama_obat'],
											"jumlah" => $obat_awal[$i],
											"sisa" => $obat_awal[$i]-$obat_pakai[$i],
											"dosis" => $data_obat[$i]['dosis'],
											"data" => ${'data_'.$data_obat[$i]['obat_id']}
											);
									}
								} ?>  
								<thead>
									<tr>
										<th rowspan="2" style="text-align:center;">No</th>
										<th rowspan="2" style="text-align:center;">Nama Obat</th>
										<th rowspan="2" style="text-align:center;">Jumlah</th>
										<th rowspan="2" style="text-align:center;">Dosis</th>
										<th colspan="4"><?php echo $_GET['tgl']; ?></th>
										<th rowspan="2" style="text-align:center;">Sisa</th>
									</tr>
									<tr>
										<th style="text-align:center;">Pagi</th>
										<th style="text-align:center;">Siang</th>
										<th style="text-align:center;">Sore</th>
										<th style="text-align:center;">Malam</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no=1;
									if (!empty($dataTampil)) {
										for ($i=0; $i<count($dataTampil); $i++) { ?>
											<tr>
												<td><?php echo $no++; ?></td>
												<td><?php echo $dataTampil[$i]['nama_obat']; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['jumlah']; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['dosis']; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['data'][0]; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['data'][1]; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['data'][2]; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['data'][3]; ?></td>
												<td style="text-align:center;"><?php echo $dataTampil[$i]['sisa']; ?></td>
											</tr>
											<?php 
										}
									} ?>
								</tbody> 
							</table>
							<br>
							<a href="rmp_perawat.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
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