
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
					<h1 class="page-header">Form Ubah Ruangan</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<?php
						$ruangan_id = $_GET['ruanganid'];
						$query = "SELECT * FROM ruangan WHERE ruangan_id = $ruangan_id";
						$h1 = $mysqli->query($query) or die($mysqli->error.__LINE__);
						$data = $h1->fetch_array();
						?>	
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_ubah_ruangan.php" method="POST">
								<tr class="form-group">
									<input type="hidden" name="ruangan_id" value="<?php echo $data['ruangan_id']; ?>" />
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >Nama Ruangan</label></td>
									<td class="">
										<input type="text" class="form-control"  name="ruangan_nama" value="<?php echo $data['ruangan_nama']; ?>"/>
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >Kode Ruangan</label></td>
									<td class="">
										<input type="text" class="form-control"  name="ruangan_kode" value="<?php echo $data['ruangan_kode']; ?> "/>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Bangsal</label></td>
									<td class="">
										<input  type="radio" name="ruangan_bangsal"  value="umum" <?=$data['ruangan_bangsal'] == 'umum' ? ' checked="checked"' : '';?> > Umum 
										<input  type="radio" name="ruangan_bangsal"  value="bersalin" <?=$data['ruangan_bangsal'] == 'bersalin' ? ' checked="checked"' : '';?> > Bersalin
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


