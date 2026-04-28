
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
					<h1 class="page-header">Form Tambah Vital</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_tambah_vital.php" method="POST">
							<table class="table table-bordered">
							<?php 
							if (isset($_GET['id'])) {
								$id=$_GET['id'];
								$cari = $mysqli->query("SELECT pp.*, r.no_rm FROM pemeriksaan_pasien pp,user u, rawat r  WHERE pp.no_rawat=r.no_rawat AND pp.nip=u.nip AND user_level='bidan' and r.no_rm='$id'");
								$hitung = $cari ->num_rows;
								if ($hitung == 0) {?>
								<H4 class="bg-danger" style="border:solid 1px #333; padding:15px;">Data Asuhan Kebidanan masih kosong. Silakan diisi terlebih dahulu. Pilih tombol "kembali" untuk ke halaman Rekam Medis.</H4>
								<a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>		
								<?php 
								} else {
									$g7=$mysqli->query("SELECT r.no_rm,r.no_rawat, pp.periksapasien_id, pp.tgl_periksa FROM pemeriksaan_pasien pp, user u, rawat r
												WHERE NOT EXISTS (SELECT periksapasien_id FROM dtl_pemeriksaan_pasien dp WHERE dp.periksapasien_id=pp.periksapasien_id)
												AND r.no_rm ='$id' AND u.nip=pp.nip AND u.user_level='bidan' AND r.no_rawat=pp.no_rawat  order by tgl_periksa desc ");
									$g8=$g7->fetch_array();
									$hitung1 = $g7->num_rows;
									if ($hitung1 > 0) {
										$time = date("H:i:s",strtotime($g8['tgl_periksa'])); 
										if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('06:00:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s", strtotime('10:00:00')))) {
											$ketwaktu = "pagi";
										} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('10:01:00'))) && (date("H:i:s", strtotime($time)) <=  date("H:i:s",strtotime('14:00:00')))) {
											$ketwaktu = 'siang';
										} else if ((date("H:i:s", strtotime($time)) >= date("H:i:s", strtotime('14:01:00'))) && (date("H:i:s", strtotime($time)) <= date("H:i:s",strtotime('20:00:00')))) {
											$ketwaktu = 'sore';
										} else {
											$ketwaktu = 'malam';
										}
									?>	
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="hidden" class="form-control" name="periksapasien_id" value="<?php echo $g8["periksapasien_id"]; ?>" readonly >
										<input type="number" class="form-control" name="no_rm" value="<?php echo $g8["no_rm"]; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rawat" value="<?php echo $g8["no_rawat"]; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label " >Tanggal</label></td>
									<td  class="">
										<input  type="datetime" class="form-control"  name="tgl_periksa"  value="<?php echo $g8["tgl_periksa"]; ?>" readonly >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Waktu</label></td>
									<td class="">
										<input type="txt" name="waktu" class="form-control" value="<?php echo $ketwaktu; ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Nafas</label></td>
									<td class="">
										<input type="number" name="nafas" class="form-control" min="10" placeholder="Nafas" required>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Nadi</label></td>
									<td class="">
										<input type="number" name="nadi" class="form-control" min="50" placeholder="Nadi" required>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Suhu</label></td>
									<td class="">
										<input type="text" name="suhu" class="form-control" min="30" placeholder="Suhu" required>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Berat Badan</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="bb" min="1"  placeholder="Berat Badan" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Tekanan Darah Systole</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="tds" min="70"  placeholder="Tekanan Darah Sistolik" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Tekanan Darah Diastole</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="tdd" min="50"  placeholder="Tekanan Darah Diastolik" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Makanan Per Oral</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="mpo"   placeholder="Makanan Per Oral" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Perenteral</label></td>
									<td class="">
										<input  type="radio" name="perenteral"  value="Y" required> Ya
										<input  type="radio" name="perenteral"  value="T" required> Tidak
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Urine</label></td>
									<td class="">
										<input  type="radio" name="urine"  value="Y" required> Ya
										<input  type="radio" name="urine"  value="T" required> Tidak
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Defekasi</label></td>
									<td class="">
										<input  type="radio" name="defekasi"  value="Y" required> Ya
										<input  type="radio" name="defekasi"  value="T" required> Tidak
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Muntah</label></td>
									<td class="">
										<input  type="radio" name="muntah"  value="Y" required> Ya
										<input  type="radio" name="muntah"  value="T" required> Tidak
									</td>
								</tr>
								<tr class="form-group">
			                        <td>
										<a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
			                        <td class="" class="btn-group">
			                            <input type="submit" name="submit" value="Simpan" class="btn btn-primary dropdown-toggle" />
			                            <input type="reset" value="Hapus"  class="btn btn-danger dropdown-toggle"/>
			                        </td>
			                    </tr>
								<?php
									} else { ?>
									<H4 class="bg-danger" style="border:solid 1px #333; padding:15px;">Data Grafik Vital telah ada. Silakan tambah data Asuhan Kebidanan baru. Pilih tombol "kembali" untuk ke halaman Rekam Medis.</H4>
									<a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
								<?php 
									}
								}	
							}else{
									
									$id=0;
							} 
							?>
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

