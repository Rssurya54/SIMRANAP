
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
					<h1 class="page-header">Daftar Ruangan</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form action="tambah_ruangan.php"><button type="submit" class="btn btn-primary">Tambah Data</button></form>
					</div>
				</div>
			</div>
			<div class="row">	
	            <div class="col-xs-12" >
	                <div class="panel">	
						<table class="example" class="display compact" cellspacing="0" width="100%">
		    				<thead>
			        			<tr>
			        				<th style="text-align:center;">No</th>
				            		<th style="text-align:center;">Nama Ruangan</th>
				            		<th style="text-align:center;">Kode Ruangan</th>
				            		<th style="text-align:center;">Bangsal</th>
				            		<th style="text-align:center;">Ubah</th>
				            		<th style="text-align:center;">Hapus</th>
			        			</tr>
		    				</thead>
		    				<tbody> 
		    					<?php  	
			    					$h1 = $mysqli->query("SELECT * FROM ruangan ") or die($mysqli->error.__LINE__);
			    					$no=1;
			    					while ($data = $h1->fetch_array()) {
			    						?>
		    						<tr>
		    							<td style="text-align:center;"><?php echo $no++; ?></td>
		    							<td style="text-align:center;"><?php echo $data['ruangan_nama']; ?></td>
		    							<td style="text-align:center;"><?php echo $data['ruangan_kode']; ?></td>
		    							<td style="text-align:center;"><?php echo $data['ruangan_bangsal']; ?></td>
		    							<?php echo "
		    								<td><center><a class='btn btn-info btn-xs' href='ubah_ruangan.php?ruanganid=$data[ruangan_id]'> <i class='glyphicon glyphicon-edit'></i></a></center></td>
		                					<td><center><a class='btn btn-danger btn-xs' href='hapus_ruangan.php?ruanganid=$data[ruangan_id] 'onclick='return konfirmasi()';'>  <i class='glyphicon glyphicon-trash'></i></a></center></td>"; 
	                						?>
	                					
		    						</tr>			  
		    					<?php  }?>				    						
		    				</tbody>
						</table>
	            	</div>
	            </div>
	        </div>		
		</div>
		<?php include "../footer.php"; ?>
		
	</body>
</html>
<?php
    }
?>


