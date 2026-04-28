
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
	<?php include "../head.php"; ?>

	<body>
		<?php include("../left-head.php"); ?>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Form Tambah Rawat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_tambah_ranap.php" method="POST">
							<table class="table table-bordered">
								<tr class="form-group">
									<td><label  class="control-label" >No RM</label></td>
									<td class="">
										<input type="text" class="form-control" name="no_rm" id="no_rm" placeholder="Nama atau No. Rawat Pasien" required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >No KS/ JPS</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_ks" id="no_ks" placeholder="No KS/ JPS" >
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tanggal Masuk</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="rawat_tgl_msk" value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("d-m-Y H:i:s "); ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Keterangan Masuk</label></td>
									<td class="">
										<textarea class="form-control" name="rawat_ket"  placeholder="Keterangan Masuk" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Kode Ruangan</label></td>
									<td class="">
										<select class="form-control" name="ruangan_id" id="kode" required>
											<option value="">--Pilih Kode Ruangan--</option>
											<?php 
												$data=$mysqli->query("SELECT r.ruangan_kode, r.ruangan_id,r.ruangan_bangsal FROM ruangan r WHERE status = 'Y' order by ruangan_kode");
												while ($rm=$data->fetch_array()) { ?>
												 	
												<option value="<?php echo $rm['ruangan_id']; ?>"><?php echo $rm['ruangan_kode']; ?> -- <?php echo $rm['ruangan_bangsal']; ?></option>
												
											<?php } ?>
										</select>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Anamnesis</label></td>
									<td><textarea class="form-control" name="anamnesis"  placeholder="Anamnesis" required></textarea></td>
								</tr>
								<tr class="form-group">
									<td colspan="2"><h4>Tanda Vital</h4></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Systole</label></td>
									<td><input class="form-control" type="number" name="systole"  placeholder="Systole" min="70"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Diastole</label></td>
									<td><input class="form-control" type="number" name="diastole"  placeholder="Diastole" min="50"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Nadi</label></td>
									<td><input class="form-control" type="number" name="nadi"  placeholder="Nadi" min="50"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Suhu</label></td>
									<td><input class="form-control" type="number" name="suhu"  placeholder="Suhu" min="30" required></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Nafas</label></td>
									<td><input class="form-control" type="number" name="nafas"  placeholder="Nafas" min="10" ></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tinggi Badan</label></td>
									<td><input class="form-control" type="number" name="tb"  placeholder="Tinggi Badan" min="1"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Berat Badan</label></td>
									<td><input class="form-control" type="number" name="bb"  placeholder="Berat Badan" min="1"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Laboratorium</label></td>
									<td><textarea class="form-control" name="lab"  placeholder="Laboratorium" ></textarea></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Rontgen</label></td>
									<td><textarea class="form-control" name="rontgen"  placeholder="Rontgen" ></textarea></td>
								</tr>
								<tr class="form-group">
	                                <td></td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Simpan" class="btn btn-primary dropdown-toggle" />
	                                    <input type="reset" value="Hapus"  class="btn btn-danger dropdown-toggle"/>
	                                </td>
	                            </tr>
	                        </table>						
						</form>
					</div>
				</div>
			</div>		
		</div>				
	<?php include "../footer.php"; ?>
	<script type="text/javascript">
			$(document).ready(function(){
    // this is how to add autocomplete functionality in a textbox
    // source:'results.php' - where it will pass the search term and generates the JSON data
    // minLength:1 - how many characters user enters in order to start search
				$('#no_rm').autocomplete({
					source:'search.php',
					minLength:1,
					select: function(event, ui){
            // just in case you want to see the ID
						var accountVal = ui.item.value;
						console.log(accountVal);
            // now set the label in the textbox
						var accountText = ui.item.label;
						$('#no_rm').val(accountText);
						return false;
					},
					focus: function( event, ui ) {
            // this is to prevent showing an ID in the textbox instead of name
            // when the user tries to select using the up/down arrow of his keyboard
						$( "#no_rm" ).val( ui.item.label );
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
