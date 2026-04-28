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
					url: "form_tambah_pengobatan1.php",
					type: "POST",
					data: {data:data, id:no_rm},
					success: function(result){
						$("<div>").load("form_tambah_pengobatan1.php", function() {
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
				var no_rm = document.getElementById("no_rm").value;
				var no_rawat = document.getElementById("no_rawat").value;
				console.log(no_rm);
				console.log(no_rawat);
				$.ajax({
					url: "form_pengobatan1.php",
					type: "POST",
					data: {data:data, id:no_rm, rawat:no_rawat},
					success: function(result){
						$("<div>").load("form_pengobatan1.php", 
							function() {
							$("#view").html(result);
						});
					}
				});
			}
		</script>
		<script>
			function cek_jml(){
				var jmlh_pakai = document.getElementsByName("jml_pakai[]");
				var dtl_id =document.getElementsByName("dtlobat_id[]");
				var msg =document.getElementsByName("message[]");
				var no_rawat =document.getElementById("no_rawat").value;
				var count_pakai= parseInt(jmlh_pakai.length);
				var jml_pakai=jmlh_pakai[count_pakai-1].value;
				var dtlobat_id=dtl_id[count_pakai-1].value;
				$.ajax({
					url: "cek_sisa_obat.php",
					type: "POST",
					data: {jml:jml_pakai, id:dtlobat_id, no_rawat:no_rawat},
					success: function(result){
						msg[count_pakai-1].innerHTML = result
						if (result == "&#10005") {
							document.getElementById("submit").disabled=true;
						} else{
							document.getElementById("submit").disabled=false;
						} ;
					}
				});
			}
			function cek_waktu(){
				var no_rawat=document.getElementById("no_rawat").value;
				var tgl_pakai=document.getElementById("tgl_pakai").value;
				var tgl_resep=document.getElementById("tanggal_resep").value;
				//var msg =document.getElementsByName("message[]");
				console.log(tgl_pakai);
				$.ajax({
					url: "cek_waktu.php",
					type :"POST",
					data: {tgl:tgl_pakai, no_rawat:no_rawat, tgl_resep:tgl_resep },
					success: function(hasil){
						console.log(hasil);
						//msg[0].innerHTML = hasil;
						//document.getElementById("pesan").value = hasil;
						$("#pesan").html(hasil);
						if (hasil == "&#10005") {
							document.getElementById("submit").disabled=true;
						} else{
							document.getElementById("submit").disabled=false;
						} ;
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
						<form name="frmProduct" method="post" action="proses_tambah_pengobatan1.php">
							<table class="table ">
								<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$cari = $mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
										AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
									$hitung = $cari ->num_rows;
									$data=$cari->fetch_array();
									}else{
									$id=0;
								}?>
								<tr class="form-group">
									<td class=""><label class="control-label" >No. RM</label></td>
									<td class="">
												<input type="text" class="form-control" name="no_rm" id="no_rm" value="<?php echo $data["no_rm"]; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="text" name="no_rawat" id="no_rawat" class="form-control" value="<?php echo $data['no_rawat']; ?>" readonly>
									</td>
								</tr>
								<tr colspan="3" class="form-group">
									<table class="example">
										<thead>
											<th>Tanggal Resep</th>
											<th>Nama Dokter</th>
											<th>Nama Obat</th>
											<th>Dosis</th>
											<th>Jumlah Pemberian</th>
											<th>Jumlah Pakai</th>
											<th>Sisa</th>
										</thead>
										<tbody>
										<?php
											$g9=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
											AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id");
											$g10=$g9->fetch_array();
											$sql=$mysqli->query("SELECT op.tgl_obat,pm.petugas_nama,o.nama_obat, dtl.dosis, dtl.jumlah,po.dtlobat_id
											FROM obat_pasien op RIGHT JOIN dtl_obat_pasien dtl ON (op.obatpasien_id=dtl.obatpasien_id) 
											LEFT JOIN obat o ON (o.obat_id=dtl.obat_id)
											LEFT JOIN petugas_medis pm ON (pm.nip=op.nip)
											LEFT JOIN pemakaian_obat po ON (po.dtlobat_id=dtl.dtlobat_id)
											LEFT JOIN user u ON (u.nip=op.nip)
											WHERE u.user_level = 'dokter' AND op.no_rawat = '$g10[no_rawat]' GROUP BY op.tgl_obat, o.obat_id");
											while ($data=$sql->fetch_array()) { 
											$sql2=$mysqli->query("SELECT SUM(po.jml_pakai) as jmlh_pakai FROM obat_pasien op RIGHT JOIN dtl_obat_pasien dtl ON (op.obatpasien_id=dtl.obatpasien_id) 
											LEFT JOIN obat o ON (o.obat_id=dtl.obat_id)
											LEFT JOIN pemakaian_obat po ON (po.dtlobat_id=dtl.dtlobat_id)  
											WHERE op.no_rawat='$g10[no_rawat]' and po.dtlobat_id = '$data[dtlobat_id]' ");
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
										<?php } ?>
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
											$data=$mysqli->query("SELECT tgl_obat, op.nip AS nip, petugas_nama, dp.obat_id AS obat_id, jumlah, SUM(jml_pakai) AS jml_pakai
											FROM obat_pasien op, dtl_obat_pasien dp LEFT JOIN pemakaian_obat po ON dp.dtlobat_id=po.dtlobat_id, petugas_medis pm, user u, rawat r, obat o 
											WHERE dp.obat_id=o.obat_id AND r.no_rawat=op.no_rawat AND op.obatpasien_id=dp.obatpasien_id AND op.nip=u.nip AND u.nip=pm.nip 
											AND user_level = 'dokter' AND op.no_rawat='$g10[no_rawat]'
											GROUP BY op.nip, tgl_obat 
											HAVING ((jumlah-SUM(jml_pakai)) IS NULL OR (jumlah-SUM(jml_pakai)) <> 0)
											ORDER BY DATE_FORMAT(tgl_obat, '%Y-%m-%d')");
											while ($rm=$data->fetch_array()) { ?>
											<option value="<?php echo $rm['tgl_obat'].','.$rm['nip']; ?>"><?php echo $rm['tgl_obat']." - ".$rm['petugas_nama']; ?></option>
														<?php } ?>
										</select>
									</td>
								</tr>
									<?php 
									$data=$mysqli->query("SELECT tgl_obat AS tgl_obat, op.nip AS nip, petugas_nama, dp.obat_id AS obat_id, jumlah, SUM(jml_pakai) AS jml_pakai 
											FROM obat_pasien op, dtl_obat_pasien dp LEFT JOIN pemakaian_obat po ON dp.`dtlobat_id`=po.`dtlobat_id`, petugas_medis pm, USER u, obat o, rawat r 
											WHERE dp.`obat_id`=o.`obat_id` AND r.`no_rawat`=op.`no_rawat`AND op.`obatpasien_id`=dp.`obatpasien_id` AND op.`nip`=u.`nip` AND u.`nip`=pm.nip 
											AND user_level = 'dokter' AND op.no_rawat='$g10[no_rawat]' GROUP BY op.nip, dp.obat_id, tgl_obat 
											HAVING ((jumlah-SUM(jml_pakai)) IS NULL OR (jumlah-SUM(jml_pakai)) <> 0) ORDER BY DATE_FORMAT(tgl_obat, '%Y-%m-%d')");
									$rm=$data->fetch_array();
									if (empty($rm)) {?>
											<H4 class="bg-danger" style="border:solid 1px #333; padding:15px;">Resep Obat masih kosong atau telah habis. Silakan dokter untuk mengisi resep terlebih dahulu. Pilih tombol "kembali" untuk ke halaman Rekam Medis.</H4>
											<a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
											<?php	
										}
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