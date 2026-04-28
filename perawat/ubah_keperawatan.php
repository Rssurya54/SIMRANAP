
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
					<h1 class="page-header">Form Ubah Keperawatan</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_ubah_keperawatan.php" method="POST">
								<?php
								$dokper_id = $_GET['keperawatanid'];
								$idpasien=$_GET['idpasien'];
								$rawat=$_GET['rawat'];
								$g8 = $mysqli->query("SELECT pp.*,r.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE  pp.nip = u.nip AND pp.no_rawat=r.no_rawat AND u.user_level='perawat' AND  periksapasien_id = $dokper_id");
								$data = $g8->fetch_array();	
								?>	
								<tr class="form-group">
									<input type="hidden" name="periksapasien_id" value="<?php echo $data['periksapasien_id']; ?>" />
									<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
									<input name="rawat" value="<?php echo $rawat; ?>" type="hidden">
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $data['no_rm']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rawat" value="<?php echo $data['no_rawat']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label " >Tanggal/ jam</label></td>
									<td  class="">
										<input  type="datetime" class="form-control"  name="tgl_obat"  value="<?php echo $data['tgl_periksa']; ?>" disabled >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Data</label></td>
									<td class="">
										<textarea class="form-control" name="data" placeholder="Data" required><?php echo $data['data']; ?></textarea>
									</td>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Action</label></td>
									<td class="">
										<textarea class="form-control" name="pemeriksaan" placeholder="Action" required><?php echo $data['pemeriksaan']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Respon</label></td>
									<td class="">
										<textarea class="form-control" name="tindakan" placeholder="Respon" required><?php echo $data['tindakan']; ?></textarea>
									</td>
								</tr>								
								<tr class="form-group">
		                            <td>
										<a href="rmp_perawat.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
		                            <td class="" class="btn-group">
		                                <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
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

