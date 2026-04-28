<div class="row">	
	<div class="col-xs-12" >
		<div class="panel" >
			<form method="post" action="" >
				<td>
					<label class="control-label">Tangal awal</label>
					<input type="date"   id="tgl_awal" name="tgl_awal">
					<label class="control-label" >Tangal akhir</label>
					<input type="date"   id="tgl_akhir" name="tgl_akhir">
					<input  class="btn btn-primary" type="submit" value="Filter">
				</td> 
			</form>
		</div>
	    <div class="panel">	
			<table class="example" class="display compact" cellspacing="0" width="100%">
		    	<thead>
		        	<tr>
		        		<th style="text-align:center;">No</th>
			            <th style="text-align:center;">Tanggal</th>
			            <th style="text-align:center;">jam</th>
			            <th style="text-align:center;">Anamnesis</th>
			            <th style="text-align:center;">Pemeriksaan</th>
			            <th style="text-align:center;">Tindakan</th>
			            <th style="text-align:center;">Diagnosis</th>
			            <th style="text-align:center;">NIP</th>
						<th style="text-align:center;">Ubah</th>
						<th style="text-align:center;">Hapus</th>
		        	</tr>
		    	</thead>
		    	<tbody> 
		    	<?php
		    		$nip =$_SESSION['nip']; 
					if (!empty($_POST['tgl_awal']) AND !empty($_POST['tgl_akhir'])) {
						$tgl_awal=$_POST['tgl_awal'];
						$tgl_akhir=$_POST['tgl_akhir'];
						$_SESSION['tgl_cpp_awal']= $_POST['tgl_awal'];
						$_SESSION['tgl_cpp_akhir']= $_POST['tgl_akhir'];
						$cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_periksa, '%Y-%m-%d') between '$tgl_awal' AND '$tgl_akhir' AND r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					} else if(!empty($_POST['tgl_awal']) AND empty($_POST['tgl_akhir'])) {
						$tgl_awal=$_POST['tgl_awal'];
						$_SESSION['tgl_cpp_awal']= $_POST['tgl_awal'];
						$cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_periksa, '%Y-%m-%d') >= '$tgl_awal' AND r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					} elseif (empty($_POST['tgl_awal']) AND !empty($_POST['tgl_akhir'])) {
						$tgl_akhir=$_POST['tgl_akhir'];
						$_SESSION['tgl_cpp_akhir']= $_POST['tgl_akhir'];
						$cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_periksa, '%Y-%m-%d') <= '$tgl_akhir' AND r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					} else{
						$cari = $mysqli->query("SELECT pp.* FROM pemeriksaan_pasien pp, user u, rawat r WHERE pp.no_rawat=r.no_rawat AND pp.nip = u.nip AND u.user_level='dokter' AND r.no_rm='$id' order by  tgl_periksa DESC ");
						$hitung = $cari ->num_rows;
					}
		    			$no=1;
		    		while ($data = $cari->fetch_array()) {
		    			$tgl_periksa = $data['tgl_periksa'];
					?>
					<tr>
						<td style="text-align:center;"><?php echo $no++; ?></td>
						<td style="text-align:center;"><?php echo date('d-m-Y', strtotime($tgl_periksa)); ?></td>
						<td style="text-align:center;"><?php echo date('H:i:s', strtotime($tgl_periksa)) ?></td> 
						<td><?php echo $data['data']; ?></td>
		    			<td><?php echo $data['pemeriksaan']; ?></td>
		    			<td><?php echo $data['tindakan']; ?></td>
		    			<td><?php echo $data['diagnosis']; ?></td>
		    			<td style="text-align:center;"><?php echo $data['nip']; ?></td>
		    			<?php $user=$_GET['id'];
		    			echo "<td><center><a  class='btn btn-info btn-xs ' href='ubah_ppenyakit.php?cppid=$data[periksapasien_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-edit'></i></a> </center></td>
	                		<td><center><a  class='btn btn-danger btn-xs ' href='hapus_ppenyakit.php?cppid=$data[periksapasien_id]&idpasien=$user&rawat=$_GET[rawat] 'onclick='return konfirmasi()';'><i class='glyphicon glyphicon-trash'></i></a></center></td>" ?>
		    		</tr>			  
		    		<?php } ?>
		    	</tbody>
			</table>
	    </div>
	</div>
</div>		
			