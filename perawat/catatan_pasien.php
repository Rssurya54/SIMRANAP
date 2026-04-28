<div class="row">	
	<div class="col-xs-12" >
		<div class="panel" >
			<form method="post" action="" >
				<td>
					<label class="control-label">Tangal awal</label>
					<input type="date"   id="tgl_awal" name="tgl_awal6">
			
				
					<label class="control-label" >Tangal akhir</label>
					<input type="date"   id="tgl_akhir" name="tgl_akhir6">
				
				
					<input  class="btn btn-primary" type="submit" value="Filter">
				</td> 
			</form>
		</div>
	    <div class="panel">	
			<table class="example" class="display compact" cellspacing="0" width="100%">
			    <thead>
			        <tr>
			        	<th>No</th>
				        <th>Tanggal</th>
				        <th>Lihat</th>
			        </tr>
			    </thead>
			    <tbody> 
			    	 
			    	<?php 
			    	if (!empty($_POST['tgl_awal6']) AND !empty($_POST['tgl_akhir6'])) {
						$tgl_awal=$_POST['tgl_awal6'];
						$tgl_akhir=$_POST['tgl_akhir6'];
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_periksa, '%Y-%m-%d') AS tgl_periksa FROM user u,rawat r left join pemeriksaan_pasien pp on (r.no_rawat = pp.no_rawat) left join dtl_pemeriksaan_pasien dl on (pp.periksapasien_id=dl.periksapasien_id) where pp.nip=u.nip AND u.user_level='perawat' AND tgl_periksa between '$tgl_awal' and '$tgl_akhir' and r.no_rm='$id' group by tgl_periksa ");
						$hitung = $cari ->num_rows;
					} else if(!empty($_POST['tgl_awal6']) AND empty($_POST['tgl_akhir6'])) {
						$tgl_awal=$_POST['tgl_awal6'];
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_periksa, '%Y-%m-%d') AS tgl_periksa FROM user u,rawat r left join pemeriksaan_pasien pp on (r.no_rawat = pp.no_rawat) left join dtl_pemeriksaan_pasien dl on (pp.periksapasien_id=dl.periksapasien_id) where pp.nip=u.nip AND u.user_level='perawat' AND tgl_periksa >= '$tgl_awal' AND r.no_rm='$id' group by tgl_periksa ");
						$hitung = $cari ->num_rows;
					} elseif (!empty($_POST['tgl_akhir6'])) {
						$tgl_akhir=$_POST['tgl_akhir6'];
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_periksa, '%Y-%m-%d') AS tgl_periksa FROM user u,rawat r left join pemeriksaan_pasien pp on (r.no_rawat = pp.no_rawat) left join dtl_pemeriksaan_pasien dl on (pp.periksapasien_id=dl.periksapasien_id) where pp.nip=u.nip AND u.user_level='perawat' AND tgl_periksa <= '$tgl_akhir' and r.no_rm='$id' group by tgl_periksa ");
						$hitung = $cari ->num_rows;
					} else{
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_periksa, '%Y-%m-%d') AS tgl_periksa FROM user u,rawat r left join pemeriksaan_pasien pp on (r.no_rawat = pp.no_rawat) left join dtl_pemeriksaan_pasien dl on (pp.periksapasien_id=dl.periksapasien_id) where pp.nip=u.nip AND u.user_level='perawat' and r.no_rm=$id order by tgl_periksa desc ");
						    		$hitung = $cari ->num_rows;
					}
			    	// $nip=$_SESSION['nip'];
			    	// $k5 = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_periksa, '%Y-%m-%d') AS tgl_periksa FROM user u,rawat r left join pemeriksaan_pasien pp on (r.no_rawat = pp.no_rawat) left join dtl_pemeriksaan_pasien dl on (pp.periksapasien_id=dl.periksapasien_id) where pp.nip=u.nip AND u.user_level='perawat' and r.no_rm=$id order by tgl_periksa desc") or die($mysqli->error.__LINE__);
			    	$no=1;
			    	while ($data = $cari->fetch_array()) { 
			    		$catpas_tgl = $data['tgl_periksa'];
			    		$tgl= date('d-m-Y', strtotime($catpas_tgl));
			    		?>
			    	<tr>
			    		<td><?php echo $no++; ?></td>
			    		<td><?php echo $tgl; ?></td>
			    		<?php $user=$_GET['id'];
			    			echo "<td><a class='btn btn-info btn-xs' href='lihat_catatan.php?tgl=$tgl&id=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-eye-open'></i></a></td>" ?>
			    	</tr>		  
			    <?php } ?>
			    </tbody>
			</table>
	    </div>
	</div>
</div>		