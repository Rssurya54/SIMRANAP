
				<div class="row">	
	                <div class="col-xs-12" >
	                	<div class="panel" >
							<form method="post" action="" >
								<td>
									<label class="control-label">Tangal awal</label>
									<input type="date"   id="tgl_awal3" name="tgl_awal3">
							
								
									<label class="control-label" >Tangal akhir</label>
									<input type="date"   id="tgl_akhir3" name="tgl_akhir3">
								
								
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
			            			<th style="text-align:center;">Ringkasan</th>
			            			<th style="text-align:center;">Keadaan Pulang</th>
			            			<th style="text-align:center;">NIP</th>
			            			<th style="text-align:center;">Lihat</th>
			            			<th style="text-align:center;">ubah</th>
			            			<th style="text-align:center;">Hapus</th>
		        				</tr>
		    				</thead>
		    				<tbody> 
		    					<?php 
		    					if (!empty($_POST['tgl_awal3']) AND !empty($_POST['tgl_akhir3'])) {
									$tgl_awal3=$_POST['tgl_awal3'];
									$tgl_akhir3=$_POST['tgl_akhir3'];
									$cari = $mysqli->query("SELECT rp.*,u.user_level,r.no_rm FROM  resume_pasien rp, user u, rawat r WHERE rp.no_rawat=r.no_rawat AND rp.nip=u.nip AND u.user_level='dokter' AND DATE_FORMAT(tgl_resume, '%Y-%m-%d') between '$tgl_awal3' and '$tgl_akhir3' and r.no_rm='$id' order by  tgl_resume DESC ");
									$hitung = $cari ->num_rows;
								} else if(!empty($_POST['tgl_awal3']) AND empty($_POST['tgl_akhir3'])) {
									$tgl_awal3=$_POST['tgl_awal3'];
									$cari = $mysqli->query("SELECT rp.*,u.user_level,r.no_rm FROM  resume_pasien rp, user u, rawat r WHERE rp.no_rawat=r.no_rawat AND rp.nip=u.nip AND u.user_level='dokter'  AND DATE_FORMAT(tgl_resume, '%Y-%m-%d') >= '$tgl_awal3' AND r.no_rm='$id' order by  tgl_resume DESC ");
									$hitung = $cari ->num_rows;
								} elseif (empty($_POST['tgl_awal3']) AND !empty($_POST['tgl_akhir3'])) {
									$tgl_akhir3=$_POST['tgl_akhir3'];
									$cari = $mysqli->query("SELECT rp.*,u.user_level,r.no_rm FROM  resume_pasien rp, user u, rawat r WHERE rp.no_rawat=r.no_rawat AND rp.nip=u.nip AND u.user_level='dokter'  AND DATE_FORMAT(tgl_resume, '%Y-%m-%d') <= '$tgl_akhir3' AND r.no_rm='$id' order by  tgl_resume DESC ");
									$hitung = $cari ->num_rows;
								} else{
									$cari = $mysqli->query("SELECT rp.*,u.user_level,r.no_rm FROM  resume_pasien rp, user u, rawat r WHERE rp.no_rawat=r.no_rawat AND rp.nip=u.nip AND u.user_level='dokter'  AND r.no_rm='$id' order by  tgl_resume DESC  ");
									//$cari = $mysqli->query("SELECT a.*,b.* FROM pemeriksaan_pasien a inner join dtl_pemeriksaan_pasien b on (a.periksapasien_id=b.periksapasien_id) inner join user c on (a.nip=c.nip) where c.user_level='bidan' and no_rm='$id'  ");
									$hitung = $cari ->num_rows;
								}  	    					
		    					//$k1 = $mysqli->query("SELECT * FROM resume_pasien where no_rm=$id ") or die($mysqli->error.__LINE__);
		    					$no=1;
		    					while ($data = $cari->fetch_array()) {
		    						$tgl_resume = $data['tgl_resume'];
										?>
		    						<tr>
		    							<td style="text-align:center;"><?php echo $no++; ?></td>
		    							<td style="text-align:center;"><?php echo date('d-m-Y', strtotime($tgl_resume)); ?></td>
		    							<td><?php echo $data['ringkasan']; ?></td>
		    							<td style="text-align:center;"><?php echo $data['keadaan_plg']; ?></td>
		    							<td style="text-align:center;"><?php echo $data['nip']; ?></td>

		    							
		    							<?php $user=$_GET['id'];
		    							 echo "<td>
		    							 			<center><a class='btn btn-primary btn-xs '  href='lihat_resume.php?respasid=$data[respas_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-eye-open'></i></a></center></td>
		    							 		<td><center><a class='btn btn-info btn-xs '  href='ubah_resume.php?respasid=$data[respas_id]&idpasien=$user&rawat=$_GET[rawat]'><i class='glyphicon glyphicon-edit'></i></a></center></td>
	                							<td><center><a class='btn btn-danger btn-xs ' href='hapus_resume.php?respasid=$data[respas_id]&idpasien=$user&rawat=$_GET[rawat] 'onclick='return konfirmasi()';'> <i class='glyphicon glyphicon-trash'></i></a></center></td>" ?>
		    						</tr>			  
		    					<?php } ?>
		    				</tbody>
							</table>
	            		</div>
	            	</div>
	            </div>		