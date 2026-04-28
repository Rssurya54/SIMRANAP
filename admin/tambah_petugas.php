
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
					<h1 class="page-header">Form Tambah Petugas</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">
						<form class="form-horizontal" action="proses_tambah_petugas.php" method="POST">
							<tr class="form-group">
								<td class=""><label  class="control-label" >NIP</label></td>
								<td class="">
									<input type="int" class="form-control"  name="nip" placeholder="Nip Petugas" required>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label  class="control-label" >Nama Petugas</label></td>
								<td class="">
									<input type="text" class="form-control"  name="petugas_nama" placeholder="Nama Petugas" required>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label  class="control-label" >Jabatan </label></td>
								<td class="">
									<input type="text" class="form-control"  name="petugas_jabatan" placeholder="Jabatan Petugas" required>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label class="control-label" >Status</label></td>
								<td class="">
									<input  type="radio" name="petugas_status"  value="aktif" required> Aktif
									<input  type="radio" name="petugas_status"  value="tidak aktif" required> Tidak Aktif
									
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

