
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
					<h1 class="page-header">Form Ubah Obat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
					<?php
						$obat_id = $_GET['kode'];
						$query = "SELECT * FROM obat WHERE obat_id = $obat_id";
						$h3 = $mysqli->query($query) or die($mysqli->error.__LINE__);
						$data = $h3->fetch_array();
						
					?>
						<table class="table table-bordered">
						<form class="form-horizontal" action="proses_ubah_obat.php" method="POST">
							<tr class="form-group">
								<input type="hidden" name="obat_id" value="<?php echo $data['obat_id']; ?>" />
								
							</tr>
							<tr class="form-group">
								<td><label  class="control-label" >Kode Obat</label></td>
								<td class="">
									<input type="text" class="form-control"  name="kode_obat"   value="<?php echo $data['kode_obat']; ?>" readonly >
								</td>
							</tr>
							<tr class="form-group">
								<td><label  class="control-label" >Nama Obat</label></td>
								<td class="">
									<input type="text" class="form-control"  name="nama_obat" value="<?php echo $data['nama_obat']; ?>" required >
								</td>
							</tr>
							<tr class="form-group">
								<td><label  class="control-label" >Satuan </label></td>
								<td class="">
									<select class="form-control"  name="satuan_obat" required >	
										<option value="<?php echo $data['satuan_obat']; ?>"><?php echo $data['satuan_obat']; ?></option>							
										<option value="">--Pilih Satuan--</option>
										<option value="AMP">AMPUL</option>
										<option value="BTL">BOTOL</option>
										<option value="KAP">KAPSUL</option>
										<option value="KTK">KOTAK</option>
										<option value="KTK">ML</option>
										<option value="POT">POT</option>
										<option value="SET">SET</option>
										<option value="TAB">TABLET</option>
										<option value="TUBE">TUBE</option>		
										<option value="SUPP">SUPP</option>										
										<option value="VIAL">VIAL</option>
									</select>
								</td>
							</tr>
							<tr class="form-group">
	                            <td></td>
	                            <td class="" class="btn-group">
	                                 <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
	                                <!-- <input type="reset" value="Hapus"  class="btn btn-default dropdown-toggle"/> -->
	                            </td>
	                        </tr>				
						</form>
					</table>
					</div>
				</div>
			</div>		
		</div>
		<?php include("../footer.php"); ?>
	</body>
</html>
<?php
    }
?>

