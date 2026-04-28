<div class="row">	
	<div class="col-xs-12" >
		<div class="panel" >
			<form method="post" action="" >
				<td>
					<label class="control-label">Tangal awal</label>
					<input type="date"   id="tgl_awal5" name="tgl_awal5">
					<label class="control-label" >Tangal akhir</label>
					<input type="date"   id="tgl_akhir5" name="tgl_akhir5">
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
				        <th>Jam</th>
				        <th>Waktu</th>
				        <th>Nama Obat</th>
				        <th>jumlah Pakai</th>
				        <th>NIP</th>
				        <th>Ubah</th>
				        <th>Hapus</th>
			        </tr>
			    </thead>
			    <tbody> 
			    	<?php 
			    	$nip=$_SESSION['nip'];
			    	if (!empty($_POST['tgl_awal5']) AND !empty($_POST['tgl_akhir5'])) {
						$tgl_awal=$_POST['tgl_awal5'];
						$tgl_akhir=$_POST['tgl_akhir5'];
						$cari = $mysqli->query("SELECT po.*, o.nama_obat FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, user u, rawat r
							WHERE u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat= r.no_rawat AND u.user_level='perawat' AND DATE_FORMAT(tgl_obat, '%Y-%m-%d') between '$tgl_awal' AND '$tgl_akhir' AND r.no_rm=$id order by tgl_pakai DESC ");
						$hitung = $cari ->num_rows;
					} else if(!empty($_POST['tgl_awal5']) AND empty($_POST['tgl_akhir5'])) {
						$tgl_awal=$_POST['tgl_awal5'];
						$cari = $mysqli->query("SELECT po.*, o.nama_obat FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, user u, rawat r
							WHERE u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat= r.no_rawat AND u.user_level='perawat' AND DATE_FORMAT(tgl_obat, '%Y-%m-%d') >= '$tgl_awal' AND r.no_rm=$id order by tgl_pakai DESC ");
						$hitung = $cari ->num_rows;
					} elseif (empty($_POST['tgl_awal5']) AND !empty($_POST['tgl_akhir5'])) {
						$tgl_akhir=$_POST['tgl_akhir5'];
						$cari = $mysqli->query("SELECT po.*, o.nama_obat FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, user u, rawat r
							WHERE u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat= r.no_rawat AND u.user_level='perawat' AND DATE_FORMAT(tgl_obat, '%Y-%m-%d') <= '$tgl_akhir' AND r.no_rm=$id order by tgl_pakai DESC  ");
						$hitung = $cari ->num_rows;
					} else{
						$cari = $mysqli->query("SELECT po.*, o.nama_obat FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, user u, rawat r
							WHERE u.nip = po.nip AND dp.obat_id=o.obat_id AND dp.dtlobat_id = po.dtlobat_id AND dp.obatpasien_id=op.obatpasien_id AND op.no_rawat= r.no_rawat AND u.user_level='perawat' AND r.no_rm=$id order by tgl_pakai DESC ");
						$hitung = $cari ->num_rows;
					} 
			    	//$cari = $mysqli->query("SELECT po.*, o.nama_obat FROM obat o, pemakaian_obat po, dtl_obat_pasien dp, obat_pasien op, user u where u.nip = po.nip and dp.obat_id=o.obat_id and dp.dtlobat_id = po.dtlobat_id and dp.obatpasien_id=op.obatpasien_id and u.user_level='bidan'  and op.no_rm=$id ");
			    	$no=1;
			    	while ($data = $cari->fetch_array()) {
				    	$tgl_pakai = $data['tgl_pakai'];
				    ?>
			    	<tr>
			    		<td><?php echo $no++; ?></td>
			    		<td><?php echo date('d-m-Y', strtotime($tgl_pakai)); ?></td>
			    		<td><?php echo date('H:i:s', strtotime($tgl_pakai)) ?></td> 
			    		<td><?php echo $data['waktu']; ?></td>
			    		<td><?php echo $data['nama_obat']; ?></td>
			    		<td><?php echo $data['jml_pakai']; ?></td>
	
			    		<td><?php echo $data['nip']; ?></td>
			    		<?php $user=$_GET['id'];
			    			echo "<td><a class='btn btn-info btn-xs' href='ubah_pengobatan.php?pakaiobat=$data[pakaiobat_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-edit'></i></a></td>
		                		<td><a class='btn btn-danger btn-xs' href='hapus_pengobatan.php?pakaiobat=$data[pakaiobat_id]&idpasien=$user&rawat=$_GET[rawat] 'onclick='return konfirmasi()';'> <i class='glyphicon glyphicon-trash'></i></a></td>" ?>
			    	</tr>		  
			    <?php } ?>
			    </tbody>
			</table>
	    </div>
	</div>
</div>		