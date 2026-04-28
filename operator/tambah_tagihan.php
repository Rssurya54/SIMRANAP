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
		<?php include "../head.php"; ?>
		<script type="text/JavaScript">
			function get_data(data){
				//$("#tgl_masuk").val(data);
				$.ajax({
					url: "data_tagihan.php",
					type: "POST",
					data: {no_rawat:data},
					dataType: "json",
					success: function(result){
						$("#tgl_masuk").val(result["tgl_masuk"]);
						$("#tgl_keluar").val(result["tgl_keluar"]);
						$("#lama_rawat").val(result["jumlah"]);
					}
				});
			}

			function addMore() {

				$("<tr>").load("form_tagihan.php", function() {
					$("#product").append($(this).html());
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
			function total_rawat() {
				var hari = document.getElementById("lama_rawat").value;
				var harga = document.getElementById("harga").value;
				var total_rawat = hari * harga;
				$("#sub_total_rawat").val(total_rawat);
			}
		</script>
	</head>
	<body>
		<?php include("../left-head.php"); ?>
		<div id="page-wrapper" style="min-height: 588px;">
			<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Form Tambah Tagihan</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form name="frmProduct" method="post" action="proses_tambah_tagihan.php">
							<table class="table ">
								<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];

									$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");

									$g8=$g7->fetch_array();
								}else{						
									$id=0;
								} ?>
								<tr class="form-group">
									<td><label  class="control-label" >No Rawat</label></td>
									<td class="">
										<select class="form-control" name="no_rawat" id="no_rawat" onChange="get_data(this.value)">
											<option value="">--Pilih Nomer Rawat--</option>
											<?php 
											$data=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat)");
											while ($rm=$data->fetch_array()) { ?>
												<option value="<?php echo $rm['no_rawat']; ?>"><?php echo $rm['no_rawat']; ?> : <?php echo $rm['nama_pasien']; ?> - <?php echo $rm['no_rm'];?></option>
												<?php 
											} ?>
										</select>
									</td>
								</tr>
								<tr class="form-group">
									<td class="" colspan="3"><label class="control-label" >1. RAWAT INAP</label></td>
								</tr>
								<tr class="form-group">
									<td class="">
										<input type="hidden" name="rincian[]" value="Rawat inap" />
										<input type="text" class="form-control" name="tgl_masuk" id="tgl_masuk"  placeholder="Tanggal Masuk" readonly>
									</td>
									<td class="">
										<input type="text" class="form-control" name="tgl_keluar" id="tgl_keluar" value="" placeholder="Tanggal Keluar" readonly>
									</td>
									<td class="">
										<input type="text" class="form-control" name="lama_rawat" id="lama_rawat" value="" placeholder="Lama Rawat" readonly>
									</td>
									<td class="">
										<!-- <input type="number" class="form-control" name="harga" id="harga" onkeyUp="total_rawat()" placeholder="Harga" > -->
										<select class="form-control" name="harga" id="harga" onChange="total_rawat()">
											<option value="">Pilih Harga</option>
											<option value="44000">44000</option>
											<option value="36000">36000</option>
										</select>
									</td>
									<td class="">
										<input type="text" class="form-control" name="subtotal[]" id="sub_total_rawat" placeholder="Jumlah" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class="" colspan="3"><label class="control-label" >2. RINCIAN PASIEN</label></td>
								</tr>
								<tbody id="product">
									<tr class="form-group" >
										<th class="">&nbsp;</th>
										<th colspan="2"><label class="control-label" >Tagihan Tambahan</label></th>
										<th class=""><label class="control-label" >Harga</label></th>
									</tr>
									<?php require_once("form_tagihan.php") ?>
								</tbody>
								<tr class="form-group">
									<td><input type="button" name="add_item" value="Tambah" onClick="addMore();" class="btn btn-primary "/>
										<input type="button" name="del_item" value="Hapus" onClick="deleteRow();" class="btn btn-danger "/>
										<span class="success"><?php if(isset($message)) { echo $message; }?></span>
									</td>
								</tr>
								<tr >
									<td>
									</td>
									<td><input type="submit" name="submit" value="Simpan" class="btn btn-primary " />
										<input type="reset" value="Reset"  class="btn btn-danger "/></td>
									</tr>
								</table>
							</form>
						</div>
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