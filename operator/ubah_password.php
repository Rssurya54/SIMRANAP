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
		<?php include "../left-head.php"; ?>
			<div id="page-wrapper" style="min-height: 588px;">
				<div class="row">
					<div class="col-xs-12">
						<h1 class="page-header">Form Ubah Password</h1>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-12">
						<div class="panel">
							<table class="table table-bordered">
								<form class="form-horizontal" action="proses_ubah_password.php" method="POST">
									<tr class="form-group">
										<input type="hidden" name="user_id" value="" />
									</tr>
									<tr class="form-group">
										<td><label  class="control-label" >Username</label></td>
										<td class="">
											<input type="text" class="form-control"  name="username"  required value="<?php echo $_SESSION['username'];?>" readonly>
										</td>
									</tr>
									<tr class="form-group">
										<td><label class="control-label" >Password Lama</label></td>
										<td class="">
											<input type="password" class="form-control" name="passwlama" placeholder="Password Lama" required>
										</td>
									</tr>
									<tr class="form-group">
										<td><label  class="control-label" >Password Baru</label></td>
										<td class="c">
											<input type="password" class="form-control" name="passwbaru" placeholder="Password Baru" required>
										</td>
									</tr>
									<tr class="form-group">
										<td></td>
										<td class="" class="btn-group">
											<input type="submit" name="submit" value="Simpan" class="btn btn-primary dropdown-toggle" />
											<input type="reset" value="Hapus" class="btn btn-danger dropdown-toggle"/>
										</td>
									</tr>
								</form>
							</table>
						</div>
					</div>
				</div>		
			</div>			
		<?php include "../footer.php"; ?>
	</body>
	</html>
	<?php
}
?>