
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
					<h1 class="page-header">Daftar User</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form action="tambah_user.php"><button type="submit" class="btn btn-primary">Tambah Data</button></form>
					</div>
				</div>
			</div>
			<div class="row">	
	            <div class="col-xs-12" >
	                <div class="panel">	
						<table class="example" class="display compact" cellspacing="0" width="100%">
		    				<thead>
			        			<tr>
			        				<th style="width: 100px;text-align:center;">No</th>
				            		<th style="width: 100px;text-align:center;">Username</th>
				            		<th style="width: 100px;text-align:center;">User level</th>
				            		<th style="width: 100px;text-align:center;">NIP</th>
				            		<th style="width: 100px;text-align:center;">Ubah</th>
				            		<th style="width: 100px;text-align:center;">Hapus</th>
			        			</tr>
			    			</thead>
			    			<tbody> 
		    				<?php  
		    					
		    					$h2 = $mysqli->query("SELECT * FROM user ") or die($mysqli->error.__LINE__);
		    					$no=1;
		    					while ($data = $h2->fetch_array()) {
		    						?>
		    						<tr>
		    							<td style="text-align:center;"><?php echo $no++; ?></td>
		    							<td style="text-align:center;"><?php echo $data['username']; ?></td>
		    							<td style="text-align:center;"><?php echo $data['user_level']; ?></td>
		    							<td style="text-align:center;"><?php echo $data['nip']; ?></td>
		    							<?php echo "
		    								<td><center><a class='btn btn-info btn-xs' href='ubah_user.php?userid=$data[user_id]'> <i class='glyphicon glyphicon-edit'></i></a></center></td>
	                						<td><center><a class='btn btn-danger btn-xs' href='hapus_user.php?userid=$data[user_id] 'onclick='return konfirmasi()';'><i class='glyphicon glyphicon-trash'></i> </a></center></td>"; 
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


