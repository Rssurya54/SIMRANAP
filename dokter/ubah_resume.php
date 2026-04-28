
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
					<h1 class="page-header">Form Ubah Resume Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						
						<form class="form-horizontal" action="proses_ubah_resume.php" method="POST">
							<table class="table table-bordered">
								<?php
								$respas_id = $_GET['respasid'];
								$idpasien=$_GET['idpasien'];
								$rawat=$_GET['rawat'];
								$g8 = $mysqli->query("SELECT rp.*,r.no_rm FROM resume_pasien rp, rawat r WHERE rp.no_rawat=r.no_rawat AND respas_id = $respas_id");
								$data = $g8->fetch_array();
								$tgl_resume = $data['tgl_resume'];
								?>
								<tr class="form-group">
									<input type="hidden" name="respas_id" value="<?php echo $data['respas_id']; ?>" />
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
									<td><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="no_rawat" value="<?php echo $data['no_rawat']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Tanggal/ jam</label></td>
									<td  class="">
										<input  type="datetime" class="form-control"  name="tgl_lab"  value="<?php echo date('d-m-Y H:i:s', strtotime($tgl_resume)); ?>"disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Ringkasan</label></td>
									<td  class="">
										<textarea class="form-control" name="ringkasan"   required><?php echo $data['ringkasan']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Riwayat</label></td>
									<td class="">
										<textarea class="form-control" name="riwayat"  required ><?php echo $data['riwayat']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Lab</label></td>
									<td class="">
										<textarea class="form-control" name="hasil_lab"  required><?php echo $data['hasil_lab']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Terapi</label></td>
									<td class="">
										<textarea class="form-control" name="terapi"  required><?php echo $data['terapi']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Catatan</label></td>
									<td class="">
										<textarea class="form-control" name="catatan" required><?php echo $data['catatan']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Keadaan Pulang</label></td>
									<td class="">
										<input  type="radio" name="keadaan_plg"  value="sembuh" <?=$data['keadaan_plg'] == 'sembuh' ? ' checked="checked"' : '';?>disabled> Sembuh
										<input  type="radio" name="keadaan_plg"  value="meninggal" <?=$data['keadaan_plg'] == 'meninggal' ? ' checked="checked"' : '';?>disabled> Meninggal 
										<input  type="radio" name="keadaan_plg"  value="rujuk" <?=$data['keadaan_plg'] == 'rujuk' ? ' checked="checked"' : '';?>disabled> Rujuk ke RS
										<input  type="radio" name="keadaan_plg"  value="perbaikan" <?=$data['keadaan_plg'] == 'perbaikan' ? ' checked="checked"' : '';?>disabled> Ada Perbaikan
										<input  type="radio" name="keadaan_plg"  value="pulangpaksa" <?=$data['keadaan_plg'] == 'pulangpaksa' ? ' checked="checked"' : '';?>disabled> Pulang Paksa
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Diagnosis Akhir <br>(dahak/kompilasi)</label></td>
									<td class="">
										<textarea class="form-control" name="diagnosis_akhir" placeholder="Diagnosis Akhir (dahak/kompilasi)" ><?php echo $data['diagnosis_akhir']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
	                               	<td>
										<a href="rmp_dokter.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
	                                   <!--  <input type="reset" value="Reset"  class="btn btn-default dropdown-toggle"/> -->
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


