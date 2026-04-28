<div class="row">	
	<div class="col-xs-12" >
		<div class="panel" >
			<form method="post" action="" >
				<td>
					<label class="control-label">Tangal awal</label>
					<input type="date"   id="tgl_awal2" name="tgl_awal2">
			
				
					<label class="control-label" >Tangal akhir</label>
					<input type="date"   id="tgl_akhir2" name="tgl_akhir2">
				
				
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
						<th>Waktu</th>
						<th>Nafas</th>
						<th>Nadi</th>
						<th>Suhu</th>
						<th>BB</th>
						<th>TDS</th>
						<th>TDD</th>
						<th>MPO</th>
						<th>Parenteral</th>
						<th>Urine</th>
						<th>Defekasi</th>
						<th>Muntah</th>
						<th>NIP</th>
						<th>Ubah</th>
						<th>Hapus</th>
			        </tr>
			    </thead>
			    <tbody> 
			    	<?php  	
				    $nip =$_SESSION['nip']; 
			    	if (!empty($_POST['tgl_awal2']) AND !empty($_POST['tgl_akhir2'])) {
						$tgl_awal=$_POST['tgl_awal2'];
						$tgl_akhir=$_POST['tgl_akhir2'];
						$cari = $mysqli->query("SELECT pp.*,dp.* FROM  pemeriksaan_pasien pp , dtl_pemeriksaan_pasien dp, rawat r, user u WHERE pp.no_rawat=r.no_rawat AND pp.periksapasien_id= dp.periksapasien_id AND pp.nip = u.nip AND u.user_level='perawat' AND DATE_FORMAT(tgl_periksa, '%Y-%m-%d') between '$tgl_awal' AND '$tgl_akhir' and r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					} else if(!empty($_POST['tgl_awal2']) AND empty($_POST['tgl_akhir2'])) {
						$tgl_awal=$_POST['tgl_awal2'];
						$cari = $mysqli->query("SELECT pp.*,dp.* FROM  pemeriksaan_pasien pp , dtl_pemeriksaan_pasien dp, rawat r, user u WHERE pp.no_rawat=r.no_rawat AND pp.periksapasien_id= dp.periksapasien_id AND pp.nip = u.nip AND u.user_level='perawat' AND DATE_FORMAT(tgl_periksa, '%Y-%m-%d') >= '$tgl_awal' AND r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					} elseif (empty($_POST['tgl_awal2']) AND !empty($_POST['tgl_akhir2'])) {
						$tgl_akhir=$_POST['tgl_akhir2'];
						$cari = $mysqli->query("SELECT pp.*,dp.* FROM  pemeriksaan_pasien pp , dtl_pemeriksaan_pasien dp, rawat r, user u WHERE pp.no_rawat=r.no_rawat AND pp.periksapasien_id= dp.periksapasien_id AND pp.nip = u.nip AND u.user_level='perawat' AND DATE_FORMAT(tgl_periksa, '%Y-%m-%d') <= '$tgl_akhir' AND r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					} else{
						$cari = $mysqli->query("SELECT pp.*,dp.* FROM  pemeriksaan_pasien pp , dtl_pemeriksaan_pasien dp, rawat r, user u WHERE pp.no_rawat=r.no_rawat AND pp.periksapasien_id= dp.periksapasien_id AND pp.nip = u.nip AND u.user_level='perawat' AND r.no_rm='$id' order by  tgl_periksa DESC  ");
						//$cari = $mysqli->query("SELECT a.*,b.* FROM pemeriksaan_pasien a inner join dtl_pemeriksaan_pasien b on (a.periksapasien_id=b.periksapasien_id) inner join user c on (a.nip=c.nip) where c.user_level='bidan' and no_rm='$id'  ");
						$hitung = $cari ->num_rows;
					} 
				    $no=1;
				    //$cari = $mysqli->query("SELECT a.no_rm,b.periksapasien_id as c,b.tgl_periksa,b.nip,c.* FROM pasien a left join pemeriksaan_pasien b on (a.no_rm = b.no_rm) inner join dtl_pemeriksaan_pasien c on (b.periksapasien_id=c.periksapasien_id) where b.nip=$nip  order by tgl_periksa desc");
	
				    while ($data = $cari->fetch_array()) {
				  	$tgl_periksa = $data['tgl_periksa'];
					?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo date('d-m-Y', strtotime($tgl_periksa)); ?></td>
				    	<td><?php echo $data['waktu']; ?></td>
				    	<td><?php echo $data['nafas']; ?></td>
				    	<td><?php echo $data['nadi']; ?></a></td>
				    	<td><?php echo $data['suhu']; ?></td>
				    	<td><?php if ($data['bb']) {echo $data['bb'];} else {echo '-';} ?></td>
				    	<td><?php if ($data['tds']) {echo $data['tds'];} else {echo '-';} ?></td>
				    	<td><?php if ($data['tdd']) {echo $data['tdd'];} else {echo '-';} ?></td>
				    	<td><?php if ($data['mpo']) {echo $data['mpo'];} else {echo '-';} ?></td>
				    	<td><?php echo $data['perenteral']; ?></td>
				    	<td><?php echo $data['urine']; ?></td>
				    	<td><?php echo $data['defekasi']; ?></td>
				    	<td><?php echo $data['muntah']; ?></td>
				    	<td><?php echo $data['nip']; ?></td>
				    	<?php $user=$_GET['id'];
			    			echo "
			    			<td><a class='btn btn-info btn-xs' href='ubah_vital.php?catpasid=$data[dtlperiksa_id]&idpasien=$user&rawat=$_GET[rawat]'> <i class='glyphicon glyphicon-edit'></i></a></td>
		                	<td><a class='btn btn-danger btn-xs' href='hapus_vital.php?catpasid=$data[dtlperiksa_id]&idpasien=$user&rawat=$_GET[rawat] 'onclick='return konfirmasi()';'><i class='glyphicon glyphicon-trash'></i></a></td>" 
		                ?>
				    </tr>		    							  
				    <?php } ?>
			    </tbody>
			</table>
	    </div>
	</div>
</div>		