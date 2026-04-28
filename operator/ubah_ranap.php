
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
		<?php include("../left-head.php"); ?>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Form Ubah Rawat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<?php
							$no_rawat = $_GET['ranapid'];
							$g0 = $mysqli->query("SELECT r.*, ru.* FROM rawat r inner join ruangan ru on r.ruangan_id = ru.ruangan_id WHERE r.no_rawat='$no_rawat'");
							$data1 = $g0->fetch_array();		
						?>
						<form class="form-horizontal" action="proses_ubah_ranap.php" method="POST">
							<table class="table table-bordered">
								<tr class="form-group">
									<td><label  class="control-label" >No RM</label></td>
									<td class="">
										<input type="text" class="form-control" name="no_rm" value="<?php echo $data1['no_rm']; ?>"  readonly >
										<input type="hidden" class="form-control" name="no_rawat" value="<?php echo $data1['no_rawat']; ?>"  readonly >
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >No KS/ JPS</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_ks" value="<?php echo $data1['no_ks']; ?>" placeholder="No KS/ JPS"  >
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tanggal Masuk</label></td>
									<td class="">
										<input type="datetime" class="form-control" name="rawat_tgl_msk"  value="<?php echo $data1['rawat_tgl_msk']; ?>" readonly >
									</td>
								</tr>
								
								<tr class="form-group">
									<td><label class="control-label">Keterangan Masuk</label></td>
									<td class="">
										<textarea class="form-control" name="rawat_ket" ><?php echo $data1['rawat_ket']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Kode Ruangan</label></td>
									<td class="">
										<input type="text" class="form-control" name="ruangan_kode" value="<?php echo $data1['ruangan_kode']; ?>"  readonly >
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Anamnesis</label></td>
									<td><textarea class="form-control" name="anamnesis"  placeholder="Anamnesis" required><?php echo $data1['anamnesis']; ?></textarea></td>
								</tr>
								<tr class="form-group">
									<td colspan="2"><h4>Tanda Vital</h4></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Systole</label></td>
									<td><input class="form-control" type="number" name="systole"  placeholder="Systole" min="70" value="<?php echo $data1['systole']; ?>"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Diastole</label></td>
									<td><input class="form-control" type="number" name="diastole"  placeholder="Diastole" min="50" value="<?php echo $data1['diastole']; ?>"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Nadi</label></td>
									<td><input class="form-control" type="number" name="nadi"  placeholder="Nadi" min="50" value="<?php echo $data1['nadi']; ?>"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Suhu</label></td>
									<td><input class="form-control" type="number" name="suhu"  placeholder="Suhu" min="30" value="<?php echo $data1['suhu']; ?>" required></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Nafas</label></td>
									<td><input class="form-control" type="number" name="nafas"  placeholder="Nafas" min="10" value="<?php echo $data1['nafas']; ?>"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tinggi Badan</label></td>
									<td><input class="form-control" type="number" name="tb"  placeholder="Tinggi Badan" min="1" value="<?php echo $data1['tb']; ?>"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Berat Badan</label></td>
									<td><input class="form-control" type="number" name="bb"  placeholder="Berat Badan" min="1" value="<?php echo $data1['bb']; ?>"></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Laboratorium</label></td>
									<td><textarea class="form-control" name="lab"  placeholder="Laboratorium" value="<?php echo $data1['lab']; ?>"></textarea></td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Rontgen</label></td>
									<td><textarea class="form-control" name="rontgen"  placeholder="Rontgen" value="<?php echo $data1['rontgen']; ?>"></textarea></td>
								</tr>
								<tr class="form-group">
	                                <td></td>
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
	<?php include "../footer.php"; ?>
	</body>
</html>
<?php
    }
?>
