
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
					<h1 class="page-header">Kunjungan Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<h3 class="page-header">Berdasarkan Jenis Pasien</h1>
						<?php include "../operator/laporan_jp.php" ?>
						<h3 class="page-header">Berdasarkan Jenis Kelamin</h1>
						<?php include "../operator/laporan_jk.php" ?>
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

