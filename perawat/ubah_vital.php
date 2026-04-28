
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
					<h1 class="page-header">Form Ubah Vital</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_ubah_vital.php" method="POST">
								<?php
									$catpas_id = $_GET['catpasid'];
									$idpasien=$_GET['idpasien'];
									$rawat=$_GET['rawat'];
									$g8 = $mysqli->query("SELECT a.no_rm,b.periksapasien_id as c,b.tgl_periksa,b.nip,c.*, user u 
									FROM pasien a left join pemeriksaan_pasien b on (a.no_rm = b.no_rm) left join dtl_pemeriksaan_pasien c on (b.periksapasien_id=c.periksapasien_id) 
									where b.nip=u.nip and u.user_level='bidan'  and c.dtlperiksa_id=$catpas_id order by tgl_periksa desc");
									$data = $g8->fetch_array();	
									
								?>
								<tr class="form-group">
									<input type="hidden" name="dtlperiksa_id" value="<?php echo $data['dtlperiksa_id']; ?>" />
									<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
									<input name="rawat" value="<?php echo $rawat; ?>" type="hidden">
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $data["no_rm"]; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label " >Tanggal</label></td>
									<td  class="">
										<input  type="datetime" class="form-control"  name="tgl"  required value="<?php echo $data["tgl_periksa"]; ?>" readonly>
									</td>
								</tr>
								
								<tr class="form-group">
									<td class=""><label class=" control-label" >Nafas</label></td>
									<td class="">
										<input type="number" class="form-control" name="nafas" min="10" value="<?php echo $data["nafas"]; ?>" >
									</td>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Nadi</label></td>
									<td class="">
										<input type="number" class="form-control" name="nadi" min="50" value="<?php echo $data["nadi"]; ?>" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Suhu</label></td>
									<td class="">
										<input type="number" class="form-control" name="nafas" min="30" value="<?php echo $data["suhu"]; ?>" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Berat Badan</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="catpas_bb" min="1"  placeholder="Berat Badan" required value="<?php echo $data['bb']; ?>">
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Tekanan Darah Systole</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="catpas_tds" min="70"  placeholder="Tekanan Darah Sistolik" required value="<?php echo $data['tds']; ?>">
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Tekanan Darah Diastole</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="catpas_tdd" min="50"  placeholder="Tekanan Darah Diastolik" required value="<?php echo $data['tdd']; ?>">
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Makanan Per Oral</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="mpo"   placeholder="Makanan Per Oral" required value="<?php echo $data['mpo']; ?>">
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Perenteral</label></td>
									<td class="">
										<input  type="radio" name="perenteral"  value="Y" <?=$data['perenteral'] == 'Y' ? ' checked="checked"' : '';?>required> YA
										<input  type="radio" name="perenteral"  value="T" <?=$data['perenteral'] == 'T' ? ' checked="checked"' : '';?>required> TIDAK
										
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Urine</label></td>
									<td class="">
										<!-- <input  type="text" class="form-control"  name="catpas_urine"   placeholder="Urine" required> -->
										<input  type="radio" name="urine"  value="Y" <?=$data['urine'] == 'Y' ? ' checked="checked"' : '';?>required> YA
										<input  type="radio" name="urine"  value="T" <?=$data['urine'] == 'T' ? ' checked="checked"' : '';?>required> TIDAK
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Defekasi</label></td>
									<td class="">
										<!-- <input  type="text" class="form-control"  name="catpas_depekasi"   placeholder="Urine" required> -->
										<input  type="radio" name="defekasi"  value="Y"<?=$data['defekasi'] == 'Y' ? ' checked="checked"' : '';?> required> YA
										<input  type="radio" name="defekasi"  value="T" <?=$data['defekasi'] == 'T' ? ' checked="checked"' : '';?>required> TIDAK
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Muntah</label></td>
									<td class="">
										<!-- <input  type="text" class="form-control"  name="catpas_depekasi"   placeholder="Urine" required> -->
										<input  type="radio" name="muntah"  value="Y" <?=$data['muntah'] == 'Y' ? ' checked="checked"' : '';?>required > YA
										<input  type="radio" name="muntah"  value="T" <?=$data['muntah'] == 'T' ? ' checked="checked"' : '';?>required> TIDAK
									</td>
								</tr>
								<tr claDs="form-group">
	                                <td>
										<a href="rmp_perawat.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
	                                   <!--  <input type="reset" value="Reset"  class="btn btn-danger dropdown-toggle"/> -->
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

