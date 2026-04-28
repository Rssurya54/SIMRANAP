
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
					<h1 class="page-header">Detail Rawat</h1>
				</div>
			</div>		
			<div class="row">	
	            <div class="col-xs-12" >
	               	<div class="panel">	
						<table class="table" cellspacing="1" width="50%">
							<?php 
								if (isset($_GET['ranapid'])) {
									$rawat_id=$_GET['ranapid'];
									$g7=$mysqli->query("SELECT a.rawat_id, a.no_rm,a.rawat_tgl_msk, a.rawat_tgl_klr, a.rawat_ket,b.ruangan_nama, b.ruangan_kode, b.ruangan_bangsal FROM rawat a inner join ruangan b on a.ruangan_id = b.ruangan_id WHERE rawat_id=$rawat_id");
									$data=$g7->fetch_array();
								}else{
									$rawat_id=0;
								} 
							?>
							<tr class="form-group">
									<td><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="text" class="form-control"  value="<?php echo $data['no_rm']; ?>"  disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tanggal Masuk</label></td>
									<td class="">
										<input type="date" class="form-control"   value="<?php echo $data['rawat_tgl_msk']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tanggal Keluar</label></td>
									<td class="">
										<input type="date" class="form-control"  value="<?php echo $data['rawat_tgl_klr']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Keterangan Masuk</label></td>
									<td class="">
										<textarea class="form-control" disabled><?php echo $data['rawat_ket']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Nama Ruangan</label></td>
									<td class="">
										<input type="text" class="form-control"  value="<?php echo $data['ruangan_nama']; ?>"disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Kode ruangan</label></td>
									<td  class="">
										<input type="text" class="form-control" value="<?php echo $data['ruangan_kode']; ?>"disabled>
									</td>

								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Bangsal</label></td>
									<td class="">
										<input type="text" class="form-control" value="<?php echo $data['ruangan_bangsal']; ?>"disabled>
									</td>
								</tr>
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


