
<?php
    session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('index.php')</script><br/>";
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
					<h1 class="page-header">Form Tambah Ruangan</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">
						<form class="form-horizontal" action="proses_tambah_ruangan.php" method="POST">
							<tr class="form-group">
								<td class=""><label  class="control-label" >Nama Ruangan</label></td>
								<td class="">
									<input type="text" class="form-control"  name="ruangan_nama" placeholder="Nama Ruangan" required>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label  class="control-label" >Kode Ruangan</label></td>
								<td class="">
									<input type="text" class="form-control"  name="ruangan_kode" placeholder="Kode Ruangan" >
								</td>
							</tr>
							
							<tr class="form-group">
								<td><label class=" control-label" >Bangsal</label></td>
								<td class="">
									<input  type="radio" name="ruangan_bangsal"  value="umum" required> Umum
									<input  type="radio" name="ruangan_bangsal"  value="bersalin" required> Bersalin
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

