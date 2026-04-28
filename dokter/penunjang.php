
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
			        				<th style="width: 50px;text-align:center;">No</th>
						            <th style="text-align:center;">Tanggal</th>
						            <th style="text-align:center;">Jam</th>
						            <th style="text-align:center;">NIP</th>
						            <th style="width: 100px;text-align:center;" >Lihat</th>
						            <th style="width: 100px;text-align:center;">Ubah</th>
						            <th style="width: 100px;text-align:center;">Hapus</th>



			        			</tr>
			    			</thead>
			    			<tbody> 
			    				<?php 
			    				//$nip =$_SESSION['nip']; 
			    					if (!empty($_POST['tgl_awal2']) AND !empty($_POST['tgl_akhir2'])) {
						    		$tgl_awal=$_POST['tgl_awal2'];
									$tgl_akhir=$_POST['tgl_akhir2'];
									$cari = $mysqli->query("SELECT lp.*,dl.*, u.user_level FROM lab_pasien lp, dtl_lab dl, user u, rawat r WHERE lp.lab_id=dl.lab_id AND lp.no_rawat=r.no_rawat AND lp.nip=u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_lab, '%Y-%m-%d') between '$tgl_awal' AND '$tgl_akhir' and r.no_rm='$id' ");
									$hitung = $cari ->num_rows;
									} else if(!empty($_POST['tgl_awal2']) AND empty($_POST['tgl_akhir2'])) {
									$tgl_awal=$_POST['tgl_awal2'];
									
									$cari = $mysqli->query("SELECT lp.*,dl.*, u.user_level FROM lab_pasien lp, dtl_lab dl, user u , rawat r WHERE lp.lab_id=dl.lab_id AND lp.no_rawat=r.no_rawat AND lp.nip=u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_lab, '%Y-%m-%d') >= '$tgl_awal' AND r.no_rm='$id' ");
									$hitung = $cari ->num_rows;
									} elseif (empty($_POST['tgl_awal2']) AND !empty($_POST['tgl_akhir2'])) {	
									$tgl_akhir=$_POST['tgl_akhir2'];
									$cari = $mysqli->query("SELECT lp.*,dl.*, u.user_level FROM lab_pasien lp, dtl_lab dl, user u , rawat r WHERE lp.lab_id=dl.lab_id AND lp.no_rawat=r.no_rawat AND lp.nip=u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_lab, '%Y-%m-%d') <= '$tgl_akhir' and r.no_rm='$id' ");
									$hitung = $cari ->num_rows;
									} else{
									$cari = $mysqli->query("SELECT lp.*,dl.*, u.user_level FROM lab_pasien lp, dtl_lab dl, user u , rawat r WHERE lp.lab_id=dl.lab_id AND lp.no_rawat=r.no_rawat AND lp.nip=u.nip AND u.user_level='dokter' and r.no_rm=$id" );
									$hitung = $cari ->num_rows;
									}  	
				    			//$k1 = $mysqli->query("SELECT a.*,b.* FROM lab_pasien a inner join dtl_lab b on (a.lab_id=b.lab_id) where a.nip=$nip and no_rm=$id") or die($mysqli->error.__LINE__);
				    			
				    			$no=1;
				    			while ($data = $cari->fetch_array()) {
				    			$lab_tgl = $data['tgl_lab'];
										?>
								<tr>
									<td style="text-align:center;"><?php echo $no++; ?></td>
									<td style="text-align:center;"><?php echo date('d-m-Y', strtotime($lab_tgl)); ?></td>
									<td style="text-align:center;"><?php echo date('H:i:s', strtotime($lab_tgl)) ?></td> 
				    				<td style="text-align:center;"><?php echo $data['nip']; ?></a></td>
				    				<?php $user=$_GET['id'];
			    							 echo "<td>
			    							 		<center><a class='btn btn-primary btn-xs '  href='lihat_penunjang.php?ppid=$data[dtllab_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-eye-open'></i></a></center></td>
			    									<td><center><a class='btn btn-info btn-xs ' href='ubah_penunjang.php?ppid=$data[dtllab_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-edit'></i></a></center></td>
		                							<td><center><a class='btn btn-danger btn-xs ' href='hapus_penunjang.php?ppid=$data[dtllab_id]&idpasien=$user&rawat=$_GET[rawat] 'onclick='return konfirmasi()';'><i class='glyphicon glyphicon-trash'></i></a></center></td>" ?>
			    				</tr>		  
			    				<?php } ?>
			    			</tbody>
						</table>
	            	</div>
	            </div>
	        </div>		