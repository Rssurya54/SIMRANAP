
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
					<h1 class="page-header">Form Tambah Resume Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_tambah_resume.php" method="POST">
							<table class="table table-bordered">
							<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$g7=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
										AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id  ");
									$g8=$g7->fetch_array();
								}else{
									$id=0;
								} 
							?>	
								<tr class="form-group">
									<td><label  class="control-label" >No RM</label></td>
									<td class="">
										<input type="text" class="form-control" name="no_rm" value="<?php echo $g8["no_rm"]; ?>" readonly>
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
										<input  type="text" class="form-control"  name="tgl_resume" value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("d-m-Y H:i:s "); ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Ringkasan</label></td>
									<td class="">
										<textarea class="form-control" name="ringkasan" placeholder="Ringkasan" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Riwayat Singkat</label></td>
									<td class="">
										
										<textarea class="form-control" name="riwayat" placeholder="Riwayat Singkat" required></textarea>
									</td>
										
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Hasil Laboratorium</label></td>
									<td class="">
										<textarea class="form-control" name="hasil_lab" placeholder="Hasil Laboratorium" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Terapi</label></td>
									<td class="">
										<textarea class="form-control" name="terapi" placeholder="Terapi yang diberikan" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Catatan</label></td>
									<td class="">
										<textarea class="form-control" name="catatan" placeholder="Catatan yang diperlukan" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Keadaan Pulang</label></td>
									<td class="">
										<input  type="radio"  name="keadaan_plg"  value="sembuh" required> Sembuh
										<input  type="radio"  name="keadaan_plg"  value="meninggal" required> Meninggal 
										<input  type="radio"  name="keadaan_plg"  value="rujuk" required> Rujuk ke RS
										<input  type="radio"  name="keadaan_plg"  value="perbaikan" required> Ada Perbaikan
										<input  type="radio"  name="keadaan_plg"  value="pulangpaksa" required> Pulang Paksa
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Diagnosis Akhir <br>(dahak/kompilasi)</label></td>
									<td class="">
										<textarea class="form-control" name="diagnosis_akhir" placeholder="Diagnosis Akhir (dahak/kompilasi)" required></textarea>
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



