<div class="row">	
	<div class="col-xs-12" >
		<div class="panel" >
			<form method="post" action="" >
				<td>
					<label class="control-label">Tangal awal</label>
						<input type="date"    id="tgl_awal1" name="tgl_awal1">
					<label class="control-label" >Tangal akhir</label>
						<input type="date"    id="tgl_akhir1" name="tgl_akhir1">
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
			            <th>Nama Bahan</th>
			            <th>Jumlah</th>
			            <th>NIP</th>
			            <th><center>Ubah</center></th>
				        <th><center>Hapus</center></th>
		        	</tr>
		    	</thead>
		    	<tbody> 
		    		<?php 
		    		// $nip =$_SESSION['nip'];  
		    		// echo $nip;
			     	if (!empty($_POST['tgl_awal1']) AND !empty($_POST['tgl_akhir1'])) {
						$tgl_awal=$_POST['tgl_awal1'];
						$tgl_akhir=$_POST['tgl_akhir1'];
						$_SESSION['tgl_bhp_awal']= $_POST['tgl_awal1'];
					    $_SESSION['tgl_bhp_akhir']= $_POST['tgl_akhir1'];
						$cari = $mysqli->query("SELECT dp.*,op.*,o.nama_obat FROM dtl_obat_pasien dp, obat_pasien op, obat o , user u, rawat r WHERE op.no_rawat=r.no_rawat AND dp.obatpasien_id = op.obatpasien_id AND dp.obat_id = o.obat_id AND op.nip = u.nip AND u.user_level='perawat' AND DATE_FORMAT(tgl_obat, '%Y-%m-%d') between '$tgl_awal' AND '$tgl_akhir' AND r.no_rm='$id' order by  tgl_obat DESC ");
						$hitung = $cari ->num_rows;
					} else if(!empty($_POST['tgl_awal1']) AND empty($_POST['tgl_akhir1'])) {
						$tgl_awal=$_POST['tgl_awal1'];
						$_SESSION['tgl_bhp_awal']= $_POST['tgl_awal1'];
						$cari = $mysqli->query("SELECT dp.*,op.*,o.nama_obat FROM dtl_obat_pasien dp, obat_pasien op, obat o , user u, rawat r WHERE op.no_rawat=r.no_rawat AND dp.obatpasien_id = op.obatpasien_id AND dp.obat_id = o.obat_id AND op.nip = u.nip AND u.user_level='perawat' AND DATE_FORMAT(tgl_obat, '%Y-%m-%d') >= '$tgl_awal' AND r.no_rm='$id' order by  tgl_obat DESC ");
						$hitung = $cari ->num_rows;
					} elseif (empty($_POST['tgl_awal1']) AND !empty($_POST['tgl_akhir1'])) {
						$tgl_akhir=$_POST['tgl_akhir1'];
						$_SESSION['tgl_bhp_akhir']= $_POST['tgl_akhir1'];
						$cari = $mysqli->query("SELECT dp.*,op.*,o.nama_obat FROM dtl_obat_pasien dp, obat_pasien op, obat o , user u, rawat r WHERE op.no_rawat=r.no_rawat AND dp.obatpasien_id = op.obatpasien_id AND dp.obat_id = o.obat_id AND op.nip = u.nip AND u.user_level='perawat' AND DATE_FORMAT(tgl_obat, '%Y-%m-%d') <= '$tgl_akhir' AND r.no_rm='$id' order by  tgl_obat DESC ");
						$hitung = $cari ->num_rows;
					} else{
						$cari = $mysqli->query("SELECT dp.*,op.*,o.nama_obat FROM dtl_obat_pasien dp, obat_pasien op, obat o , user u, rawat r WHERE op.no_rawat=r.no_rawat AND dp.obatpasien_id = op.obatpasien_id AND dp.obat_id = o.obat_id AND op.nip = u.nip AND u.user_level='perawat' AND r.no_rm='$id' order by  tgl_obat DESC ");
						$hitung = $cari ->num_rows;
					} 
			    	$no=1;
			    	while ($data = $cari->fetch_array()) {
			    	$tgl_obat = $data['tgl_obat'];
					?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo date('d-m-Y', strtotime($tgl_obat)); ?></td>
						<td><?php echo date('H:i:s', strtotime($tgl_obat)) ?></td> 
			    		<td><?php echo $data['nama_obat']; ?></td>
			    		<td><?php echo $data['jumlah']; ?></td>	
			    		<td><?php echo $data['nip']; ?></td>				
			    		<?php $user=$_GET['id'];
			    			echo "<td><center><a class='btn btn-info btn-xs' href='ubah_bhp.php?bhpid=$data[dtlobat_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-edit'></i></a></center></td>
		                			<td><center><a class='btn btn-danger btn-xs' href='hapus_bhp.php?bhpid=$data[dtlobat_id]&idpasien=$user&rawat=$_GET[rawat] 'onclick='return konfirmasi()';'><i class='glyphicon glyphicon-trash'></i> </a></center></td>" ?>
			    	</tr>		    							  
			    	<?php } ?>
		    	</tbody>
			</table>
	    </div>
	</div>
</div>