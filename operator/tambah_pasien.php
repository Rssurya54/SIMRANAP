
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
					<h1 class="page-header">Form Tambah Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_tambah_pasien.php" method="POST">
							<table class="table table-bordered">
								<tr class="form-group">
									<td><label  class="control-label" >No RM</label></td>
									<td class="">
										<input type="number" class="form-control"  name="no_rm" placeholder="Nomer Rekam Medis"  required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label  class="control-label" >No KTP</label></td>
									<td class="">
										<input type="number" class="form-control"  name="no_ktp" placeholder="No KTP "  >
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
										<input type="text" class="form-control"  name="nama_pasien" placeholder="Nama Pasien" required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Jenis Kelamin</label></td>
									<td class="">
										<input  type="radio" name="jenis_kelamin"  value="L" required> Laki-laki
										<input  type="radio" name="jenis_kelamin"  value="P" required> Perempuan
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Tanggal Lahir</label></td>
									<td class="">
										<input type="date" class="form-control" name="tgl_lahir"  required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Pekerjaan</label></td>
									<td class="">
										<input type="text" class="form-control" name="pekerjaan" placeholder="Pekerjaan Pasien" required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Agama</label></td>
									<td class="">
										<input  type="radio" name="agama"  value="islam" required> Islam
										<input  type="radio" name="agama"  value="kristen" required> Kristen
										<input  type="radio" name="agama"  value="protestan" required> Protestan
										<input  type="radio" name="agama"  value="hindu" required> Hindu
										<input  type="radio" name="agama"  value="budha" required> Budha
									</td>
								</tr>
								<tr class="form-group">
									<td><label class=" control-label" >Domisili</label></td>
									<td class="">
										<input  type="radio" name="domisili"  value="Dalam Wilayah" required> Dalam Wilayah
										<input  type="radio" name="domisili"  value="Luar Wilayah" required> Luar Wilayah
										
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label">Alamat</label></td>
									<td class="">
										<textarea class="form-control" name="alamat" placeholder="Alamat Pasien" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >Kepala Keluarga</label></td>
									<td  class="">
										<input  type="text" class="form-control"  name="kpl_keluarga" placeholder="Nama Kepala Keluarga Pasien" required>
									</td>
								</tr>
								<tr class="form-group">
									<td><label class="control-label" >No HP</label></td>
									<td  class="">
										<input  type="number" class="form-control"  name="no_hp" placeholder="No HP Kepala Keluarga" required>
									</td>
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


