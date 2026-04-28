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
					<h1 class="page-header">Form Tambah User</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_tambah_user.php" method="POST">								
								<tr class="form-group">
									<td class=""><label  class="control-label" >Username</label></td>
									<td class="">
										<input type="text" class="form-control"  name="username" placeholder="username" required>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >Password</label></td>
									<td class="">
										<input type="password" class="form-control"  name="password" placeholder="password" required>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >User Level</label></td> 
									<td class="">
										<input  type="radio" name="user_level"  value="admin" required> Admin 
										<input  type="radio" name="user_level"  value="operator" required> Operator 
										<input  type="radio" name="user_level"  value="dokter" required> Dokter <br>
										<input  type="radio" name="user_level"  value="bidan" required> Bidan 
										<input  type="radio" name="user_level"  value="perawat" required> Perawat <br>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >NIP</label></td>
									<td class="">
										<select class="form-control" name="nip" required>
											<option value="">--Pilih NIP--</option>
										<?php 
										$data=$mysqli->query("SELECT * FROM  petugas_medis where petugas_status='aktif'");
										while ($petugas=$data->fetch_array()) { ?>
										 	
										<option value="<?php echo $petugas['nip']; ?>"><?php echo $petugas['nip']; ?> - <?php echo $petugas['petugas_nama']; ?> : <?php echo $petugas['petugas_jabatan']; ?></option>
											
										<?php } ?>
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

