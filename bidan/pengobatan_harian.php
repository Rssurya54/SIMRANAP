<div class="row">	
	<div class="col-xs-12" >
		<div class="panel" >
			<form method="post" action="" >
				<td>
					<label class="control-label">Tangal awal</label>
					<input type="date"   id="tgl_awal" name="tgl_awal4">
			
				
					<label class="control-label" >Tangal akhir</label>
					<input type="date"   id="tgl_akhir" name="tgl_akhir4">
				
				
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
			    	if (!empty($_POST['tgl_awal4']) AND !empty($_POST['tgl_akhir4'])) {
						$tgl_awal=$_POST['tgl_awal4'];
						$tgl_akhir=$_POST['tgl_akhir4'];
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_pakai, '%Y-%m-%d') AS tgl_pakai FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r,user u 
			    		WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='bidan' AND tgl_pakai between '$tgl_awal' and '$tgl_akhir' and r.no_rm='$_GET[id]' group by tgl_pakai ");
						$hitung = $cari ->num_rows;
					} else if(!empty($_POST['tgl_awal4']) AND empty($_POST['tgl_akhir4'])) {
						$tgl_awal=$_POST['tgl_awal4'];
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_pakai, '%Y-%m-%d') AS tgl_pakai FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r,user u 
			    		WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='bidan' AND tgl_pakai >= '$tgl_awal' AND r.no_rm='$_GET[id]' group by tgl_pakai ");
						$hitung = $cari ->num_rows;
					} elseif (empty($_POST['tgl_awal4']) AND !empty($_POST['tgl_akhir4'])) {
						$tgl_akhir=$_POST['tgl_akhir4'];
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_pakai, '%Y-%m-%d') AS tgl_pakai FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r,user u 
			    		WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='bidan' AND tgl_pakai <= '$tgl_akhir' and r.no_rm='$_GET[id]' group by tgl_pakai ");
						$hitung = $cari ->num_rows;
					} else{
						$cari = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_pakai, '%Y-%m-%d') AS tgl_pakai FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r,user u 
			    		WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='bidan' AND r.no_rm='$_GET[id]' group by tgl_pakai");
						$hitung = $cari ->num_rows;
					}
			    	// $k5 = $mysqli->query("SELECT DISTINCT DATE_FORMAT(tgl_pakai, '%Y-%m-%d') AS tgl_pakai FROM pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, rawat r,user u 
			    	// 	WHERE po.dtlobat_id=dp.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat=r.no_rawat AND po.nip=u.nip AND u.user_level='bidan' AND r.no_rm='$_GET[id]'") or die($mysqli->error.__LINE__);
					$no=1;
					while ($data = $cari->fetch_array()) { 
						$tgl_pakai = $data['tgl_pakai'];
						$tgl= date('d-m-Y', strtotime($tgl_pakai)); ?>
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo $tgl; ?></td>
							<?php
							echo "<td><a class='btn btn-info btn-xs' href='lihat_harian1.php?tgl=$tgl&id=$_GET[id]&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-eye-open'></i></a></td>" ?>
						</tr>		  
						<?php 
					} ?>
			    </tbody>
			</table>
	    </div>
	</div>
</div>		