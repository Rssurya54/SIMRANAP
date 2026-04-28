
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
					<h1 class="page-header">Form Ubah Perjalanan Penyakit</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						
						<form class="form-horizontal" action="proses_ubah_penyakit.php" method="POST">
							<table class="table table-bordered">
						<?php
				
							$cpp_id = $_GET['cppid'];
							$idpasien=$_GET['idpasien'];
							$rawat=$_GET['rawat'];
							$g8 = $mysqli->query("SELECT * FROM pemeriksaan_pasien pp, rawat r WHERE pp.no_rawat=r.no_rawat AND periksapasien_id = $cpp_id");
							$data = $g8->fetch_array();
							$tgl_periksa = $data['tgl_periksa'];
							
						?>
							<tr class="form-group">
								<input type="hidden" name="periksapasien_id" value="<?php echo $data['periksapasien_id']; ?>" />
								<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
								<input name="rawat" value="<?php echo $rawat; ?>" type="hidden">
							</tr>
							<tr class="form-group">
								<td><label  class="control-label" >No. RM</label></td>
								<td class="">
									<input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rm']; ?>" disabled>
								</td>
							</tr>
							<tr class="form-group">
								<td><label  class="control-label" >No. Rawat</label></td>
								<td class="">
									<input  type="text" class="form-control"  name="no_rawat" value="<?php echo $data['no_rawat']; ?>" disabled>
								</td>
							</tr>
							<tr class="form-group">
								<td><label class="control-label" >Tanggal/ jam</label></td>
								<td  class="">
									<input  type="datetime" class="form-control"  name="tgl_periksa"  value="<?php echo date('d-m-Y H:i:s', strtotime($tgl_periksa)); ?>" disabled>
								</td>
							</tr>
							<tr class="form-group">
								<td><label class=" control-label" >Anamnesis</label></td>
								<td class="">
									<textarea class="form-control" name="data"   required><?php echo $data['data']; ?></textarea>
								</td>
							</tr>
							<tr class="form-group">
								<td><label class=" control-label" >Pemeriksaan</label></td>
								<td class="">
									<textarea class="form-control" name="pemeriksaan"  required><?php echo $data['pemeriksaan']; ?></textarea>
								</td>
							</tr>
							<tr class="form-group">
								<td><label class="control-label">Tindakan</label></td>
								<td class="">
									<textarea class="form-control" name="tindakan" required><?php echo $data['tindakan']; ?></textarea>
								</td>
							</tr>
							<tr class="form-group">
								<td><label class="control-label">Diagnosis</label></td>
								<td class="">
									<textarea class="form-control" name="diagnosis" required><?php echo $data['diagnosis']; ?></textarea>
								</td>
							</tr>
							<tr class="form-group">
	                            <td>
									<a href="rmp_dokter.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
								</td>
	                            <td class="" class="btn-group">
	                                <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
	                                    <!-- <input type="reset" value="Reset"  class="btn btn-default dropdown-toggle"/> -->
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


