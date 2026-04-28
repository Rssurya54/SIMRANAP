	    	
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form method="POST">
								<label  class="control-label" >Bulan</label>
								<select name="bulan1">
									<option value="">--Pilih Bulan--</option>
									<?php 
									$bulan1=array("","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
									for ($i=1; $i <=12 ; $i++) { 

										?>
										<option value="<?php echo "$i"; ?>" <?php 
										if (isset($_POST['bulan1'])) {
											if ($_POST['bulan1']==$i) {
												echo "selected";
											}
										 	
										} else{

										}?>> <?php echo $bulan1[$i] ?>
									</option>
									<?php  }?>
									
								</select>
								<label  class="control-label" >Tahun</label>
								<select value="tahun1" >
									<option value="">--Pilih Tahun--</option>
									<?php  
									for ($j=date('Y'); $j >=date('Y')-5 ; $j-=1) { 
										?>
									<option value="<?php echo "$i"; ?>" <?php 
										if (isset($_POST['tahun1'])) {
											if ($_POST['tahun1']==$j) {
												echo "selected";
											}
										 	
										} else{

										}?>> <?php echo $j ?>
									</option>
									<?php }?>

								</select>
								<input type="submit"  class="btn btn-info btn-xs" value="Filter" name="simpan">
						</form>
					</div>
				</div>
			</div>	
			<div class="row">
				<div class="col-xs-12">
						<div class="panel">
							<table class="table table-striped table-bordered"  width="75%" style="background: gray;border-color:black;">
		    					<thead>
			        				<tr>
			        					<th>No</th>
				            			<th>Jenis Pasien</th>
				            			<th>Jumlah Kunjungan</th>
			        				</tr>
			    				</thead>
			    				<tbody> 
			    					<?php  
			    					if (!empty($_POST['bulan1']) AND !empty($_POST['tahun1'])) {
			    						$bulan1=$_POST['bulan1'];
			    						$tahun1=$_POST['tahun1'];

			    						$h3 = $mysqli->query("SELECT a.*, b.ruangan_bangsal , count(no_rawat) AS jumlah1 FROM ruangan b inner join rawat a on a.ruangan_id = b.ruangan_id WHERE MONTH(rawat_tgl_msk)='$bulan1'AND YEAR(rawat_tgl_msk)='$tahun1' GROUP BY ruangan_bangsal") or die($mysqli->error.__LINE__);
			    					}
			    					elseif (!empty($_POST['bulan1'])) {
										$bulan1=$_POST['bulan1'];	
										$h3 = $mysqli->query("SELECT a.*, b.ruangan_bangsal, count(no_rawat) AS jumlah1 FROM ruangan b inner join rawat a on a.ruangan_id = b.ruangan_id WHERE MONTH(rawat_tgl_msk)='$bulan1' GROUP BY ruangan_bangsal") or die($mysqli->error.__LINE__);	    						
			    					}elseif (!empty($_POST['tahun1'])) {
			    						$tahun1=$_POST['tahun1'];	
			    						$h3 = $mysqli->query("SELECT a.*, b.ruangan_bangsal, count(no_rawat) AS jumlah1 FROM ruangan b inner join rawat a on a.ruangan_id = b.ruangan_id WHERE YEAR(rawat_tgl_msk)='$tahun1' GROUP BY ruangan_bangsal") or die($mysqli->error.__LINE__);
			    					} else {
			    						$h3 = $mysqli->query("SELECT a.*, b.ruangan_bangsal, count(no_rawat) AS jumlah1 FROM ruangan b inner join rawat a on a.ruangan_id = b.ruangan_id GROUP BY ruangan_bangsal") or die($mysqli->error.__LINE__);
			    					}
			    					$no=1;
			    					while ($data = $h3->fetch_array()) {
			    						?>
			    						<tr>
			    							<td><?php echo $no++; ?></td>
			    							<td><?php echo $data['ruangan_bangsal']; ?></td>
			    							<td><?php echo $data['jumlah1']; ?></td>
			    							
		                					</td>
			    						</tr>
			    							  
			    					<?php  }?>
			    					
			    				</tbody>
							</table>
						</div>
					</div>
				</div>