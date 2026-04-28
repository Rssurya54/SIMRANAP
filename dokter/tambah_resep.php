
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
	<?php include("../head.php"); ?>
	<body>
		<?php include("../left-head.php"); ?>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Form Tambah Resep Obat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form name="frmProduct" method="post" action="proses_tambah_resep.php">
							<table class="table ">
								<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$g7=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
										AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id  ");
									$g8=$g7->fetch_array();
								}else{
									$id=0;
								}?>
								<tr class="form-group">
									<td class=""><label class="control-label" >No. RM</label></td>
									<td class="">
										<input type="text" class="form-control"  name="no_rm" id="no_rm" value="<?php echo $g8["no_rm"]; ?>" readonly>
									</td>
								</tr>
								
								<tr class="form-group">
									<td class=""><label class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="text" class="form-control" name="no_rawat" value="<?php echo $g8["no_rawat"]; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="" >Tanggal/ jam</label></td>
									<td  class="">
										<!-- <input  type="datetime-local" class="form-control"  name="tgl_obat" >  -->
										<input  type="text" class="form-control"  name="tgl_obat" value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("d-m-Y H:i:s "); ?>" readonly>
									</td>
								</tr>
							
								
								<tbody id="product">
								<tr class="form-group" >
									<th class="">&nbsp;</th>
									<th class=""><label class="control-label" >Nama Obat/Bahan</label></th>
									<th class=""><label class="control-label" >Dosis</label></th>
									<th class=""><label class="control-label" >Jumlah</label></th>
								</tr>
									<?php require_once("form_resep.php") ?>
								</tbody>
								<tr class="form-group">
									<td>
										<input type="button" name="add_item" value="Tambah" onClick="addMore();" class="btn btn-primary "/>
										<input type="button" name="del_item" value="Hapus" onClick="deleteRow();" class="btn btn-danger "/>
										<span class="success"><?php if(isset($message)) { echo $message; }?></span>
									</td>
								</tr>
								<tr >
									<td>
										<a href="rmp_dokter.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
										<td><input type="submit" name="submit" value="Simpan" class="btn btn-primary " />
											<input type="reset" value="Hapus"  class="btn btn-danger "/></td>
								</tr>
							</table>
						</form>
					</div>
				</div>
			</div>		
		</div>
		<?php include "../footer.php" ?>
		<script>
			function addMore() {
				$("<tr>").load("form_resep.php", function() {
					$("#product").append($(this).html());
					$('.kode_obat').autocomplete({
						source:'search.php?id='+document.getElementById("no_rm").value,
					});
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
		<script type="text/javascript">
			$(function(){
				$('.kode_obat').autocomplete({
					source:'search.php?id='+document.getElementById("no_rm").value,
					minLength:1,
					select: function(event, ui){
						var accountVal = ui.item.value;
						console.log(accountVal);
						var accountText = ui.item.label;
						$('#kode_obat').val(accountText);
						return false;
					},
					focus: function( event, ui ) {
						$( "#kode_obat" ).val( ui.item.label );
						return false;
					},
				});
			});
		</script>
	</body>
</html>
<?php
    }
?>

