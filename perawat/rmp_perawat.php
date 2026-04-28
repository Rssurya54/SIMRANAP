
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
				<?php 
					if (isset($_GET['id'])) {
						$id=$_GET['id'];
						$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
						$g8=$g7->fetch_array();
						$tgl_lahir = $g8['tgl_lahir'];
					}else{
						$id=0;
					} 
				?>		
				<div class="row">
					<div class="col-xs-12">
						<h1 class="page-header">Rekam Medis  </h1>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-6">
						<div class="panel">
							<table class="table">
								<form>
									<tr class="form-group">
										<td class="col-xs-3">NO RM</td>
										<td>:</td> 
										<td class="col-xs-3"><?php echo $g8["no_rm"]; ?></td>
									</tr>
									<tr class="form-group">
										<td class="col-xs-3">No KTP</td>
										<td>:</td> 
										<td class="col-xs-3"><?php echo $g8["no_ktp"]; ?></td>
									</tr>
									<!-- <tr class="form-group">
										<td class="col-xs-3">No KS/ JPS</td>
										<td>:</td> 
										<td class="col-xs-3"><?php //echo $g8["no_ktp"]; ?></td>
									</tr> -->
									<tr class="form-group">
									    <td class="col-xs-3">Nama Pasien</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php echo $g8["nama_pasien"]; ?></td>
									</tr>
									<tr class="form-group">
									    <td class="col-xs-3">Jenis Kelamin</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php if ($g8['jenis_kelamin']=='L') { echo "Laki-laki";} else if ($g8['jenis_kelamin']=='P'){ echo "Perempuan";} ?></td>
									</tr>
									<tr class="form-group">
									    <td class="col-xs-3">Tanggal Lahir</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php echo date('d-m-Y', strtotime($tgl_lahir)); ?></td>
									</tr>
									<tr class="form-group">
										<td class="col-xs-3">Pekerjaan</td>
										<td>:</td>
										<td class="col-xs-3"><?php echo $g8["pekerjaan"]; ?></td>
									</tr>
									<tr class="form-group">
									    <td class="col-xs-3">Agama</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php echo $g8["agama"]; ?></td>
									</tr>
									<tr class="form-group">
									    <td class="col-xs-3">Domisili</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php echo $g8["domisili"]; ?></td>
									</tr>
									<tr class="form-group">
									    <td class="col-xs-3">Alamat</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php echo $g8["alamat"]; ?></td>
									</tr>
									<tr class="form-group">
									    <td class="col-xs-3">Kepala Keluarga Pasien</td>
									    <td>:</td>
									    <td class="col-xs-3"><?php echo $g8["kpl_keluarga"]; ?></td>
									</tr>           	
								</form>
							</table>
						</div>
					</div>
				</div>
				 
				<div class="row">
					<div class="col-xs-12">
						<div class="panel">
							<ul class="nav nav-tabs">
								<li class="active"><a href="#1" data-toggle="tab">Dokumentasi Keperawatan</a></li>
								<li><a href="#2" data-toggle="tab">Obat dan BHP</a></li>
								<li><a href="#3" data-toggle="tab">Grafik Vital</a></li>
								<li><a href="#4" data-toggle="tab">Penggunaan Obat</a></li>								
								<li><a href="#5" data-toggle="tab">Pengobatan Harian</a></li>
								<li><a href="#6" data-toggle="tab">Catatan Pasien</a></li>
							</ul>
						</div>
						<div class="tab-content">
							<div class="tab-pane fade active in" id="1">
								<div class="row">
									<div class="col-xs-5">
										<div class="panel">
										<?php 
										if (isset($_GET['id'])) {
											$id=$_GET['id'];
											$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
											$g8=$g7->fetch_array();

											$cari = $mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
													AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
											$hitung = $cari ->num_rows;
										//$data=$cari->fetch_array();
												if ($hitung == 0) {?>
													<a  href="cetak_keperawatan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-info"><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>
												<?php 
												} else {?>										
													<a  href="tambah_keperawatan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-primary"><i class='glyphicon glyphicon-plus'></i> Tambah Data</button></a>
													<a  href="cetak_keperawatan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-info"><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>
												<?php
												}
										}else{
											$id=0;
										} ?>											
										</div>
									</div>
								</div>
								<?php include "../perawat/keperawatan.php" ?>
							</div>
							<div class="tab-pane fade" id="2">
								<div class="row">
									<div class="col-xs-5">
										<div class="panel">
										<?php 
										if (isset($_GET['id'])) {
											$id=$_GET['id'];
											$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
											$g8=$g7->fetch_array();

											$cari = $mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
													AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
											$hitung = $cari ->num_rows;
										//$data=$cari->fetch_array();
											if ($hitung == 0) {?>
												<a  href="cetak_bhp.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-info"><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>											
												<?php 
											} else {?>										
												<a  href="tambah_bhp.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-primary"><i class='glyphicon glyphicon-plus'></i> Tambah Data</button></a>	
												<a  href="cetak_bhp.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-info"><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>											
										<?php
											}
										}else{	
											$id=0;
										} ?>
										</div>
									</div>
								</div>
								 <?php include "../perawat/bhp.php" ?>
							</div>
							<div class="tab-pane fade" id="3">
								<div class="row">
									<div class="col-xs-5">
										<div class="panel">
										<?php 
										if (isset($_GET['id'])) {
											$id=$_GET['id'];
											$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
											$g8=$g7->fetch_array();

											$cari = $mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
													AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
											$hitung = $cari ->num_rows;
										//$data=$cari->fetch_array();
											if ($hitung == 0) {
												 
											} else {?>										
												<a  href="tambah_vital.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-primary"><i class='glyphicon glyphicon-plus'></i>Tambah Data</button></a>
											<?php
											}
										}else{	
											$id=0;
										} ?>
										</div>
									</div>
								</div>
								<?php include "../perawat/grafik_vital.php" ?>
							</div>
							<div class="tab-pane fade" id="4">
								<div class="row">
									<div class="col-xs-5">
										<div class="panel">
										<?php 
										if (isset($_GET['id'])) {
											$id=$_GET['id'];
											$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
											$g8=$g7->fetch_array();

											$cari = $mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
													AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
											$hitung = $cari ->num_rows;
										//$data=$cari->fetch_array();
											if ($hitung == 0) {
												 
											} else {?>										
												<a  href="tambah_pengobatan.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-primary"><i class='glyphicon glyphicon-plus'></i>Tambah Data</button></a>	
											<?php
											}
										}else{	
											$id=0;
										} ?>
										</div>
									</div>
								</div>
								<?php include "../perawat/pengobatan.php" ?>
							</div>
							
							<div class="tab-pane fade" id="5">
								
								<?php include "../perawat/pengobatan_harian.php" ?>
							</div>
							<div class="tab-pane fade" id="6">
								<?php include "../perawat/catatan_pasien.php" ?>
							</div>
							<!--<div class="tab-pane fade" id="7">
								
								<?php //include "../bidan/riwayat_pasien.php" ?>
							</div>-->
							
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
