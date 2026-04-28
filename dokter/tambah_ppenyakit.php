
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
					<h1 class="page-header">Form Tambah Perjalanan Penyakit</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_tambah_penyakit.php" method="POST">
							<table class="table table-bordered">
								<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$g7=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
										AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id  ");
									$g8=$g7->fetch_array();
								}else{
									$id=0;
								}?>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $g8["no_rm"]; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >No Rawat</label></td>
									<td class="">
										<input type="text" class="form-control" name="no_rawat" value="<?php echo $g8['no_rawat']; ?>"  readonly >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Tanggal/ jam</label></td>
									<td  class="">
										<input  type="text" class="form-control"  name="tgl_periksa" value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("d-m-Y H:i:s "); ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Anamnesis</label></td>
									<td class="">
										<textarea class="form-control" name="data" placeholder="Anamnesis" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Pemeriksaan</label></td>
									<td class="">
										<textarea class="form-control" name="pemeriksaan" placeholder="Pemeriksaan" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label">Tindakan</label></td>
									<td class="">
										<textarea class="form-control" name="tindakan" placeholder="Tindakan" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label">Diagnosis</label></td>
									<td class="">
										<textarea class="form-control" name="diagnosis" placeholder="Diagnosis" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
	                                <td>
										<a href="rmp_dokter.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Simpan" class="btn btn-primary dropdown-toggle" />
	                                    <input type="reset" value="Hapus"  class="btn btn-danger dropdown-toggle"/>
	                                 </td>
	                            </tr>
							</table>
						</form>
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

