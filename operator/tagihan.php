
<?php
    session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('../index.php')</script><br/>";
    }else{

	    					include "../koneksi.php" ;
?>
<!DOCTYPE html>
<html lang="en">
	<?php include("../head.php"); ?>
	<body>
		<?php include("../left-head.php"); ?>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Daftar Tagihan Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<a  href="tambah_tagihan.php"><button type="submit" class="btn btn-primary">Tambah Data</button></a>
					</div>
				</div>
			</div>	
					
			<div class="row">	
	            <div class="col-xs-12" >
	               	<div class="panel">	
						<table class="example" class="display compact" cellspacing="0" width="100%">
	    					<thead>
	        				<tr>
	        					<tr>
	        					<th style="width: 20px;text-align:center;">No</th>
	        					<th style="width: 60px;text-align:center;">Tanggal</th>
		            			<th style="width: 60px;text-align:center;">No Rawat</th>
		            			<th style="width: 60px;text-align:center;">No RM</th>
		            			<th style="width: 100px;text-align:center;">Nama Pasien</th>
		            			<th style="width: 100px;text-align:center;">Total</th>
		            			<th style="width: 60px;text-align:center;">Lihat</th>
		            			<th style="width: 60px;text-align:center;">Hapus</th>
	        				</tr>
	    				</thead>
	    				<tbody> 
	    					<?php  
	    					
	    					$p1 = $mysqli->query("SELECT a.*,b.*,c.nama_pasien FROM rawat b inner join tagihan a on (a.no_rawat = b.no_rawat) inner join pasien c on (b.no_rm =c.no_rm) ORDER BY tagihan_tgl DESC") or die($mysqli->error.__LINE__);
	    					$no=1;
	    					while ($data = $p1->fetch_array()) {
	    							$id=$data['no_rm'];
	    							$tgl = $data['tagihan_tgl'];
	    						?>
	    						<tr>
	    							<td style="text-align:center;"><?php  echo $no++;?></td>
	    							<td style="text-align:center;"><?php echo date('d-m-Y', strtotime($tgl)); ?></td>
		    						<td style="text-align:center;"><?php echo $data['no_rawat'];?></td>
		    						<td style="text-align:center;"><?php echo $data['no_rm'];?></td>
		    						<td><?php echo $data['nama_pasien'];?></td>
	    							<td><?php echo $data['total'];?></td>
	    							<?php 
		    						echo "<td><a class='btn btn-primary btn-xs' href='lihat_tagihan.php?tagihanid=$data[tagihan_id]'><i class='glyphicon glyphicon-eye-open'></i> </a></td>
	                					<td><a class='btn btn-danger btn-xs' href='hapus_tagihan.php?tagihanid=$data[tagihan_id] 'onclick='return konfirmasi()';'> <i class='glyphicon glyphicon-trash'></i> </a></td>"?>
	    						</tr>	
	    					<?php  
	    					}
	    					?>

	    				</tbody>
						</table>
	            	</div>
	            </div>    	
			</div>		
		</div>				
	<?php include("../footer.php"); ?>
	</body>
</html>
<?php
    }
?>
