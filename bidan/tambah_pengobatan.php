<?php
session_start();
if(empty($_SESSION['username'])){
	echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
	location.replace('../index.php')</script><br/>";
}else{
	include "../koneksi.php"; ?>
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<?php include("../head.php"); ?>
		<script>
			function addMore() {
				var data = document.getElementById("tanggal_resep").value;
				var no_rm = document.getElementById("no_rm").value
				$.ajax({
					url: "form_tambah_pengobatan.php",
					type: "POST",
					data: {data:data, id:no_rm},
					success: function(result){
						$("<div>").load("form_tambah_pengobatan.php", function() {
							$("#product").append(result);
						});
					}
				});
			}
			function deleteRow() {
				$('tr.product-item').each(function(index, item){
					jQuery(':checkbox', this).each(function () {
						if ($(this).is(':checked')) {
							$(item).remove();
						}
					});
				});
			}
		</script>
		<script>
			function view_input(data){
				var no_rm = document.getElementById("no_rm").value
				$.ajax({
					url: "form_pengobatan.php",
					type: "POST",
					data: {data:data, id:no_rm},
					success: function(result){
						$("<div>").load("form_pengobatan.php", function() {
							$("#view").html(result);
						});
					}
				});
			}
		</script>
	</head>
	<body>
		<?php include("../left-head.php"); ?>
		<div id="page-wrapper" style="min-height: 588px;">
			<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Form Tambah Pengobatan</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form name="frmProduct" method="post" action="proses_tambah_pengobatan.php">
							<table class="table ">
							<?php 
							if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$g7=$mysqli->query("SELECT * FROM rawat where no_rm = $id ");
									$g8=$g7->fetch_array();
							}else{
								$id=0;
							}?>
								<tr class="form-group">
									<td class=""><label class="control-label" >No. RM</label></td>
									<td class="">
										<input type="text" class="form-control" name="no_rm" id="no_rm" value="<?php echo $g8["no_rm"]; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="text" name="no_rawat" class="form-control" value="<?php echo $g8['no_rawat']; ?>" readonly>
									</td>
								</tr>
								
								<tr colspan="3" class="form-group">
									<table class="example" width="100%">
										<thead>
											<th>Tanggal Resep</th>
											<th>Nama Dokter</th>
											<th>Nama Obat</th>
											<th>Dosis</th>
											<th>Jumlah Pemberian</th>
											<th>Jumlah Pakai</th>
											<th>Jumlah Sisa</th>
										</thead>
										<tbody>
											<?php
											$g9=$mysqli->query("SELECT no_rawat FROM rawat where no_rm = '$id'");
											$g10=$g9->fetch_array();
											$sql=$mysqli->query("SELECT op.tgl_obat,pm.petugas_nama,o.nama_obat, dtl.dosis, dtl.jumlah,po.dtlobat_id
													from obat_pasien op right join dtl_obat_pasien dtl on (op.obatpasien_id=dtl.obatpasien_id) 
													left join obat o on (o.obat_id=dtl.obat_id)
													left join petugas_medis pm on (pm.nip=op.nip)
													left join pemakaian_obat po on (po.dtlobat_id=dtl.dtlobat_id)
													left join rawat r on (po.no_rawat=r.no_rawat)
													where op.no_rawat = '$g10[no_rawat]' group by po.dtlobat_id, pm.nip");
											while ($data=$sql->fetch_array()) { 
												$sql2=$mysqli->query("SELECT SUM(po.jml_pakai) as jmlh_pakai from pemakaian_obat po  
													where po.no_rawat='$g10[no_rawat]' and po.dtlobat_id = '$data[dtlobat_id]' ");
													$data2=$sql2->fetch_array();
													if ($data2['jmlh_pakai']== NULL) {
														$jumlah=0;

													}
													else {
														$jumlah=$data2['jmlh_pakai'];
													}
													$sisa=$data['jumlah']-$jumlah;
													?>
												<tr>
													
													<td><?php echo $data['tgl_obat']; ?></td>
													<td><?php echo $data['petugas_nama']; ?></td>
													<td><?php echo $data['nama_obat']; ?></td>
													<td><?php echo $data['dosis']; ?></td>
													<td><?php echo $data['jumlah']; ?></td>
													<td><?php echo $jumlah; ?></td>
													<td><?php echo $sisa; ?></td>
													
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
								</tr>
								<br>
								<tr class="form-group">
									<td class=""><label class="control-label" >Tanggal Resep</label></td>
									<td class="">
										<select class="form-control" name="tanggal_resep" id="tanggal_resep" onChange="view_input(this.value)">
											<option value="">--Pilih Tanggal--</option>
											<?php 
											$data=$mysqli->query("SELECT tgl_obat, op.nip, petugas_nama, dp.obat_id, jumlah, SUM(jml_pakai) AS jml_pakai
												FROM obat_pasien op, dtl_obat_pasien dp LEFT JOIN pemakaian_obat po ON dp.`dtlobat_id`=po.`dtlobat_id`, petugas_medis pm, USER u, pasien p, obat o 
												WHERE dp.`obat_id`=o.`obat_id` AND p.no_rm=op.`no_rm` AND op.`obatpasien_id`=dp.`obatpasien_id` AND op.`nip`=u.`nip` AND u.`nip`=pm.nip 
												AND user_level = 'dokter' AND op.no_rm='$_GET[id]' AND op.no_rawat=  '$g10[no_rawat]'
												GROUP BY op.nip, tgl_obat 
												HAVING ((jumlah-SUM(jml_pakai)) IS NULL OR (jumlah-SUM(jml_pakai)) <> 0)
												ORDER BY tgl_obat ");
											while ($rm=$data->fetch_array()) { ?>
												<option value="<?php echo $rm['tgl_obat'].','.$rm['nip']; ?>"><?php echo $rm['tgl_obat']." - ".$rm['petugas_nama']; ?></option>
												<?php 
											} ?>
										</select>
									</td>
								</tr>

								<?php 
									$data=$mysqli->query("SELECT DATE_FORMAT(tgl_obat, '%Y-%m-%d') AS tgl_obat, op.nip AS nip, petugas_nama, dp.obat_id AS obat_id, jumlah, SUM(jml_pakai) AS jml_pakai
												FROM obat_pasien op, dtl_obat_pasien dp LEFT JOIN pemakaian_obat po ON dp.`dtlobat_id`=po.`dtlobat_id`, petugas_medis pm, USER u, pasien p, obat o 
												WHERE dp.`obat_id`=o.`obat_id` AND p.no_rm=op.`no_rm` AND op.`obatpasien_id`=dp.`obatpasien_id` AND op.`nip`=u.`nip` AND u.`nip`=pm.nip AND user_level = 'dokter'  
												AND user_level = 'dokter' AND op.no_rm='$_GET[id]'  
												GROUP BY op.nip, DATE_FORMAT(tgl_obat, '%Y-%m-%d') 
												HAVING ((jumlah-SUM(jml_pakai)) IS NULL OR (jumlah-SUM(jml_pakai)) <> 0)
												ORDER BY DATE_FORMAT(tgl_obat, '%Y-%m-%d')");
									$rm=$data->fetch_array();
									if (empty($rm)) {?>
										<H4>Resep Obat masih kosong atau telah habis. Silakan dokter untuk mengisi resep terlebih dahulu. Pilih tombol "kembali" untuk ke halaman Rekam Medis.</H4>
												<a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
								<?php	}

								 ?>


								<table class="table" id="view">
									
								</table>
							</table>
						</form>
					</div>
				</div>		
			</div>
		</div>					
	</div>
	<?php include "../footer.php";?>
</body>
</html>
<?php
}
?>