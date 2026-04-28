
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
	<?php include "../head.php"; ?>
	<body>
		<?php include("../left-head.php"); ?>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Daftar Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<a  href="tambah_pasien.php"><button type="submit" class="btn btn-primary">Tambah Data</button></a>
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
	        					<th style="width: 20px;text-align:center;" >No</th>
		            			<th style="width: 150px;text-align:center;">No RM</th>
		            			<th style="width: 150px;text-align:center;">No KTP</th>
		            			<th style="width: 150px;text-align:center;">Nama Pasien</th>
		            			<th style="width: 40px;text-align:center;">Jenis Kelamin</th>
		            			<th style="text-align:center;">Alamat</th>
		            			<th style="width: 60px;text-align:center;">Lihat</th>
		            			<th style="width: 60px;text-align:center;">Ubah</th>
		            			<th style="width: 60px;text-align:center;">Hapus</th>
	        				</tr>
	    				</thead>
	    				<tbody> 
	    					<?php  
	    					
	    					$p1 = $mysqli->query("SELECT * FROM pasien ") or die($mysqli->error.__LINE__);
	    					$no=1;
	    					while ($data = $p1->fetch_array()) {
	    						echo "<tr>
	    									<td>$no</td>
	    									<td style='text-align:center;'>$data[no_rm]</td>
	    									<td style='text-align:center;'>$data[no_ktp]</td>
	    									<td >$data[nama_pasien]</td>
	    									<td style='text-align:center;'>$data[jenis_kelamin]</td>
	    									<td>$data[alamat]</td>
	    									<td style='text-align:center;'><a class='btn btn-primary btn-xs' href='lihat_pasien.php?pasienid=$data[no_rm]'> <i class='glyphicon glyphicon-eye-open'></i></a></td>
	    									<td style='text-align:center;'><a class='btn btn-info btn-xs' href='ubah_pasien.php?pasienid=$data[no_rm]'> <i class='glyphicon glyphicon-edit'></i></a></td>
                							<td style='text-align:center;'><a class='btn btn-danger btn-xs' href='hapus_pasien.php?pasienid=$data[no_rm] 'onclick='return konfirmasi()';'><i class='glyphicon glyphicon-trash'></i></a></td>
	    							  </tr>"	;
	    							  $no++;
	    					}
	    					?>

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
