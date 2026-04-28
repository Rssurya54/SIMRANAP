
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
					<h1 class="page-header">Form Ubah Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_ubah_pasien.php" method="POST">
							<table class="table table-bordered">
								<?php
									$no_rm = $_GET['pasienid'];
									$g8 = $mysqli->query("SELECT * FROM pasien WHERE no_rm = $no_rm");
									$data = $g8->fetch_array();	
								?>
								<tr class="form-group">
									<td><label  class="control-label" >No RM</label></td>
									<td class="">
										<input type="text" class="form-control"  name="no_rm" value="<?php echo $data["no_rm"]; ?>" placeholder="Nomer Rekam Medis" readonly >
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >No KTP</label></td>
									<td class="">
										<input type="number" class="form-control"  name="no_ktp" value="<?php echo $data["no_ktp"]; ?>" placeholder="No KTP /ASKES/ BPJS/ DLL"  >
									</td>
								</tr>
								<!-- <tr class="form-group">
									<td><label  class="control-label" >No KS/ JPS</label></td>
									<td class="">
										<input type="text" class="form-control"  name="no_ks" value="<?php //echo $data["no_ks"]; ?>" placeholder="No KTP /ASKES/ BPJS/ DLL"  >
									</td>
								</tr> -->
								<tr class="form-group">
									<td><label  class="control-label" >Nama Pasien</label></td>
									<td class="">
										<input type="text" class="form-control"  name="nama_pasien" value="<?php echo $data["nama_pasien"]; ?>"placeholder="Nama Pasien" required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Jenis Kelamin</label></td>
									<td class="">
										<input  type="radio" name="jenis_kelamin"  value="L" <?=$data['jenis_kelamin'] == 'L' ? ' checked="checked"' : '';?> disabled> Laki - laki 
										<input  type="radio" name="jenis_kelamin"  value="P" <?=$data['jenis_kelamin'] == 'P' ? ' checked="checked"' : '';?> disabled> Perempuan
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tanggal Lahir</label></td>
									<td class="">
										<input type="date" class="form-control" name="tgl_lahir" value="<?php echo $data['tgl_lahir']; ?>"  disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Pekerjaan</label></td>
									<td class="">
										<input type="text" class="form-control" name="pekerjaan" placeholder="Pekerjaan Pasien" value="<?php echo $data['pekerjaan']; ?>"required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Agama</label></td>
									<td class="">
										<input  type="radio" name="agama"  value="islam" <?=$data['agama'] == 'islam' ? ' checked="checked"' : '';?> disabled> Islam 
										<input  type="radio" name="agama"  value="kristen" <?=$data['agama'] == 'kristen' ? ' checked="checked"' : '';?> disabled> Kristen
										<input  type="radio" name="agama"  value="protestan" <?=$data['agama'] == 'protestan' ? ' checked="checked"' : '';?> disabled> Protestan 
										<input  type="radio" name="agama"  value="hindu" <?=$data['agama'] == 'hindu' ? ' checked="checked"' : '';?> disabled> Hindu
										<input  type="radio" name="agama"  value="budha" <?=$data['agama'] == 'budha' ? ' checked="checked"' : '';?> disabled> Budha
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Domisili</label></td>
									<td class="">
										<input  type="radio" name="domisili"  value="Dalam Wilayah" <?=$data['domisili'] == 'Dalam Wilayah' ? ' checked="checked"' : '';?> required> Dalam Wilayah
										<input  type="radio" name="domisili"  value="Luar Wilayah" <?=$data['domisili'] == 'Luar Wilayah' ? ' checked="checked"' : '';?>required> Luar Wilayah
										
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Alamat</label></td>
									<td class="">
										<textarea class="form-control" name="alamat" placeholder="Alamat " required ><?php echo $data['alamat']; ?></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Kepala Keluarga</label></td>
									<td  class="">
										<input  type="text" class="form-control"  name="kpl_keluarga" placeholder="Nama Kepala Keluarga " value="<?php echo $data['kpl_keluarga']; ?>" required >
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >No HP</label></td>
									<td  class="">
										<input  type="number" class="form-control"  name="no_hp" placeholder="No HP Kepala Keluarga" value="<?php echo $data['no_hp']; ?>" required>
									</td>
								</tr>
								<tr class="form-group">
		                            <td></td>
		                            <td class="" class="btn-group">
		                                <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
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


