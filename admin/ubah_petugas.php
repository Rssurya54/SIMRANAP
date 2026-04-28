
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
					<h1 class="page-header">Form Ubah Petugas</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<?php
						$nip = $_GET['petugasnip'];
						$query = "SELECT * FROM petugas_medis WHERE nip = $nip";
						$h3 = $mysqli->query($query) or die($mysqli->error.__LINE__);
						$data = $h3->fetch_array();
						
						?>
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_ubah_petugas.php" method="POST">
								<tr class="form-group">
									<td><label  class="control-label" >NIP</label></td>
									<td class="">
										<input type="int" class="form-control"  name="nip"  required value="<?php echo $data['nip']; ?>" readonly >
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >Nama Petugas</label></td>
									<td class="">
										<input type="text" class="form-control"  name="petugas_nama" required value="<?php echo $data['petugas_nama']; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >Jabatan </label></td>
									<td class="">
										<input type="text" class="form-control"  name="petugas_jabatan" required value="<?php echo $data['petugas_jabatan']; ?>">
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Status</label></td>
									<td class="">
										<input  type="radio" name="petugas_status"  value="aktif" <?=$data['petugas_status'] == 'aktif' ? ' checked="checked"' : '';?>> Aktif
										<input  type="radio" name="petugas_status"  value="tidak aktif" <?=$data['petugas_status'] == 'tidak aktif' ? ' checked="checked"' : '';?>> Tidak Aktif
									</td>
								</tr>
								<tr class="form-group">
		                            <td></td>
		                            <td class="" class="btn-group">
		                                 <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
		                               <!--  <input type="reset" value="Hapus"  class="btn btn-default dropdown-toggle"/> -->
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

