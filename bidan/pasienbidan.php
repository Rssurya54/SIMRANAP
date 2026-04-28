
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
						$g7=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
						AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
						$g8=$g7->fetch_array();
					}else{
						$id=0;
					} 
				?>	
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Daftar Pasien Rawat Inap</h1>
				</div>
			</div>	
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<a href="pasienbidan_all.php" class="btn btn-primary ">Tampil Semua Data Rawat</a>
					</div>
				</div>
			</div>
			<div class="row">	
	            <div class="col-xs-12" >
	               	<div class="panel">	
						<table class="example" class="display compact" border="" cellspacing="0"  width="100%">
			    			<thead>
			        			<tr>
			        				<th style="text-align:center;">No</th>
						            <th style="text-align:center;">No RM</th>
						            <th style="text-align:center;">Nama Pasien</th>
						            <th style="text-align:center;">Tgl Masuk</th>
						            <th style="text-align:center;">Tgl Keluar</th>
						            <!-- <th style="text-align:center;">Keterangan Masuk</th>
						            <th style="text-align:center;">Kode Ruangan</th> -->
						            <th style="text-align:center;">Anamnesis</th>
						            <th style="text-align:center;">Tanda Vital</th>
						            <th style="text-align:center;">Lihat</th>
			        			</tr>
			    			</thead>
			    			<tbody> 
			    				<?php  	
				    			$k1 = $mysqli->query("SELECT ru.*,r.*, p.nama_pasien, DATE_FORMAT(t.tagihan_tgl, '%d-%m-%Y') as tgl_keluar,  DATE_FORMAT(rawat_tgl_msk, '%d-%m-%Y') as tgl_masuk
													FROM ruangan ru inner join rawat r on (ru.ruangan_id = r.ruangan_id) left join tagihan t on (t.no_rawat=r.no_rawat)
													inner join pasien p on (p.no_rm = r.no_rm) WHERE status_kunjungan='1' AND ruangan_bangsal='bersalin' AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) ORDER BY rawat_tgl_msk DESC  ") or die($mysqli->error.__LINE__);
				    			$no=1;
				    			while ($data = $k1->fetch_array()) {
				    				$u_id=$data['no_rm'];
				    				$u_rawat=$data['no_rawat'];
				    			?>
				    			<tr>
				    				<td><?php echo $no++; ?></td>
				    				<td><?php echo $data['no_rm']; ?></a></td>
				    				<td><?php echo $data['nama_pasien']; ?></td>
				    				<td><?php echo $data['tgl_masuk']; ?></td>
				    				<td><?php echo $data['tgl_keluar']; ?></td>
				    				<td><?php echo $data['anamnesis']; ?></td>
									<td>Systole :<?php echo $data['systole']; ?>, Diastole :<?php echo $data['diastole']; ?>Nadi :<?php echo $data['nadi']; ?>, Suhu :<?php echo $data['suhu']; ?>, Nafas :<?php echo $data['nafas']; ?><br>
										Tinggi Badan :<?php echo $data['tb']; ?>, Berat Badan :<?php echo $data['bb']; ?><br>
										Laboratorium :<?php echo $data['tb']; ?><br>
										Rontgen :<?php echo $data['bb']; ?><br>
									</td>
				    				<td style="text-align:center;"> <a href="rmp_bidan.php?id=<?php echo $u_id  ; ?>&rawat=<?php echo $u_rawat; ?> " class='glyphicon glyphicon-eye-open'></a>
				    				</td>
				    			</tr>	
				    							  
				    			<?php } ?>
			    			</tbody>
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
