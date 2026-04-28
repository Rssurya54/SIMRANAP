	<div class="row">
		<div class="col-xs-12">
			<div class="panel">
				<form method="POST">
					<label  class="control-label" >Bulan</label>
						<select name="bulan2">
							<option value="">--Pilih Bulan--</option>
							<?php 
							$bulan2=array("","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
							for ($k=1; $k <=12 ; $k++) { 
								?>
							<option value="<?php echo "$k"; ?>" <?php 
							if (isset($_POST['bulan2'])) {
								if ($_POST['bulan2']==$k) {
												echo "selected";
								} 	
							} else{
							}?>> <?php echo $bulan2[$k] ?></option>
							<?php  }?>		
						</select>
					<label  class="control-label" >Tahun</label>
						<select value="tahun2" >
							<option value="">--Pilih Tahun--</option>
							<?php  
							for ($l=date('Y'); $l >=date('Y')-5 ; $l-=1) { 
								?>
							<option value="<?php echo "$i"; ?>" <?php 
							if (isset($_POST['tahun2'])) {
								if ($_POST['tahun2']==$l) {
									echo "selected";
								}	 	
							} else{

							}?>> <?php echo $l ?></option>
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
				<table class="table table-striped table-bordered"  width="75%" style="background: gray; border-color:black;">
		    		<thead>
			        	<tr>
			        		<th>No</th>
				            <th>Jenis Kelamin</th>
				            <th>Jumlah Kunjungan</th>
			        	</tr>
			    	</thead>
			    	<tbody> 
			    		<?php  
			    			if (!empty($_POST['bulan2']) AND !empty($_POST['tahun2'])) {
			    				$bulan2=$_POST['bulan2'];
			    				$tahun2=$_POST['tahun2'];
			    				$h3 = $mysqli->query("SELECT a.*, b.jenis_kelamin, count(a.no_rm) AS jumlah FROM pasien b inner join rawat a on a.no_rm = b.no_rm  WHERE MONTH(rawat_tgl_msk)='$bulan2'AND YEAR(rawat_tgl_msk)='$tahun2' GROUP BY jenis_kelamin") or die($mysqli->error.__LINE__);
			    			}		    		
			    			elseif (!empty($_POST['bulan2'])) {
								$bulan2=$_POST['bulan2'];	
								$h3 = $mysqli->query("SELECT a.*, b.jenis_kelamin, count(a.no_rm) AS jumlah FROM pasien b inner join rawat a on a.no_rm = b.no_rm WHERE MONTH(rawat_tgl_msk)='$bulan2' GROUP BY jenis_kelamin") or die($mysqli->error.__LINE__);	    						
			    			}elseif (!empty($_POST['tahun2'])) {
			    				$tahun2=$_POST['tahun2'];	
			    				$h3 = $mysqli->query("SELECT a.*, b.jenis_kelamin, count(a.no_rm) AS jumlah FROM pasien b inner join rawat a on a.no_rm = b.no_rm WHERE YEAR(rawat_tgl_msk)='$tahun2' GROUP BY jenis_kelamin") or die($mysqli->error.__LINE__);
			    			} else {
			    				$h3 = $mysqli->query("SELECT a.*, b.jenis_kelamin, count(a.no_rm) AS jumlah FROM pasien b inner join rawat a on a.no_rm = b.no_rm GROUP BY jenis_kelamin") or die($mysqli->error.__LINE__);
			    			}
			    			$no=1;
			    			while ($data = $h3->fetch_array()) {
			    			?>
			    				<tr>
			    					<td><?php echo $no++; ?></td>
			    					<td><?php if ($data['jenis_kelamin']=='L') { echo "Laki-laki";} else if ($data['jenis_kelamin']=='P'){ echo "Perempuan";} ?></td>
			    					<td><?php echo $data['jumlah']; ?></td>		
			    				</tr>		  
			    					<?php  }?>		
			    	</tbody>
				</table>
			</div>
		</div>
	</div>