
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
					<h1 class="page-header">Form Ubah User</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<?php
						$user_id = $_GET['userid'];
						$query = "SELECT a.user_id, a.username, a.password, a.user_level, a.nip, b.petugas_nama, b.petugas_jabatan FROM petugas_medis b inner join user a on a.nip=b.nip WHERE user_id = $user_id";
						$h2 = $mysqli->query($query) or die($mysqli->error.__LINE__);
						$data = $h2->fetch_array();
						?>	
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_ubah_user.php" method="POST">
								<tr class="form-group">
									<input type="hidden" name="user_id" value="<?php echo $data['user_id']; ?>" />
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >Username</label></td>
									<td class="">
										<input type="text" class="form-control"  name="username"  required value="<?php echo $data['username']; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >Level User </label></td> 
									<td class="">
										<input  type="radio" name="user_level"  value="admin" <?=$data['user_level'] == 'admin' ? ' checked="checked"' : '';?>> Admin 
										<input  type="radio" name="user_level"  value="operator" <?=$data['user_level'] == 'operato' ? ' checked="checked"' : '';?>> Operator 
										<input  type="radio" name="user_level"  value="dokter" <?=$data['user_level'] == 'dokter' ? ' checked="checked"' : '';?>> Dokter <br>
										<input  type="radio" name="user_level"  value="bidan" <?=$data['user_level'] == 'bidan' ? ' checked="checked"' : '';?>> Bidan 
										<input  type="radio" name="user_level"  value="perawat" <?=$data['user_level'] == 'perawat' ? ' checked="checked"' : '';?>> Perawat <br>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >NIP</label></td>
									<td class="">
										<input type="text" class="form-control"  name="nip" disabled value="<?php echo $data['nip']; ?> - <?php echo $data['petugas_nama']; ?> : <?php echo $data['petugas_jabatan']; ?>" disabled>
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



