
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
					<h1 class="page-header">Form Tambah Obat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">
						<form class="form-horizontal" action="proses_tambah_obat.php" method="POST">
							<tr class="form-group">
								<td class=""><label  class="control-label" >Kode Obat</label></td>
								<td class="">
									<input type="text" class="form-control"  name="kode_obat" placeholder="Kode Obat" required>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label  class="control-label" >Nama Obat</label></td>
								<td class="">
									<input type="text" class="form-control"  name="nama_obat" placeholder="Nama Obat" required>
								</td>
							</tr>
							<tr class="form-group">
								<td><label  class="control-label" >Satuan </label></td>
								<td class="">
									<select class="form-control" name="satuan_obat" required>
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
	                                    <input type="submit" name="submit" value="Simpan" class="btn btn-primary dropdown-toggle" />
	                                    <input type="reset" value="Hapus"  class="btn btn-danger dropdown-toggle"/>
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

