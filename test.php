
<?php
    session_start();
    if(empty($_SESSION['username'])){
        echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    	location.replace('./index.php')</script><br/>";
    }else{

	    					include "./koneksi.php" ;
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<style type="text/css" title="currentStyle">
		   @import "../media/css/demo_table_jui.css";
		   @import "../media/css/jquery-ui-1.8.4.custom.css";
		 </style>
		<link rel="stylesheet" type="text/css" href="../media/css/jquery.dataTables.css">
		<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="../bootstrap/css/sb-admin.css">
		
		<title>SIMRANAP</title>
		
	</head>
	<body>
		<div id="wrapper">
			<div  class="container">
				<div id="header" class="row">
					<div class="logo" >
			        	<img src="../img/logo1.png" >
			        </div>
			        <div class="col-xs-12 line">	
			        	<div class="col-xs-9 ">
							<span id="date"></span>
						    <span id="clock"></span>
						</div>
			        	<div class="col-xs-2 " >
			        		<span class="pull-right">
						    	<?php if ($_SESSION['user_level']=="admin") {
								    echo "Admin";
								}else if ($_SESSION['user_level']=="operator") {
								    echo "Operator";
								}else if ($_SESSION['user_level']=="bidan") {
								    echo "Bidan";
								}else if ($_SESSION['user_level']=="perawat") {
								    echo "Perawat";
								}else if ($_SESSION['user_level']=="dokter") {
								    echo "Dokter";
								} ?>
							</span>
						</div>
			        	<div class="col-xs-1">
			        		<span class="pull-right"><a href="../log_out.php" onclick="return confirm('Apakah ingin Log Out?')">Log Out</a></span>
			        	</div>
			        </div>	
			    </div>
			</div>
			<div class=" navbar-default sidebar" role="navigation">
				<div class="sidebar-nav navbar-collapse">
			        <ul class="nav in" id="side-menu">
			            <li><a href="berandaadmin.php">Beranda</a></li>
	                    <li><a href="manajemen_user.php">Manajemen User</a></li>
	                    <li><a href="manajemen_petugas.php">Manajemen Petugas</a></li>
	                    <li><a href="manajemen_ruangan.php">Manajemen Ruangan</a></li>
	                    <li><a href="manajemen_obat.php">Manajemen Obat</a></li>
	                    <li><a href="manajemen_bhp.php">Manajemen B H P</a></li>
	                    <li><a href="manajemen_laporan.php">Manajemen Laporan</a></li>	                    
			        </ul>
	            </div>
	        </div>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Daftar Bahan Habis Pakai (BHP)</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form action="tambah_bahan.php"><button type="submit" class="btn btn-primary">Tambah Data</button></form>
					</div>
				</div>
			</div>
			<div class="row">	
	            <div class="col-xs-12" >
	                <div class="panel">	
						<table id="example" class="display compact" cellspacing="0" width="100%">
	    					<thead>
		        				<tr>
		        					<th>No</th>
			            			<th>Kode Bahan</th>
			            			<th>Nama Bahan</th>
			            			<th>Satuan</th>
			            			<th>Harga Per Satuan</th>
			            			<th>Jumlah</th>
			            			<th>aksi</th>
		        				</tr>
		    				</thead>
		    				<tbody> 
		    					<?php  
		    					$h3 = $mysqli->query("SELECT * FROM bahan_pakai ") or die($mysqli->error.__LINE__);
		    					$no=1;
		    					while ($data = $h3->fetch_array()) {
		    						?>
		    						<tr>
		    							<td><?php echo $no++; ?></td>
		    							<td><?php echo $data['kode_bahan']; ?></td>
		    							<td><?php echo $data['nama_bahan']; ?></td>
		    							<td><?php echo $data['satuan_bahan']; ?></td>
		    							<td><?php echo $data['harga_bahan']; ?></td>
		    							<td><?php echo $data['jml_bahan']; ?></td>
		    							<td><?php echo "
		    								<a class='btn btn-info btn-xs' href='ubah_bahan.php?bahan=$data[bahan_id]'> <i class='glyphicon glyphicon-edit'></i></a>
	                						<a class='btn btn-danger btn-xs' href='hapus_bahan.php?bahan=$data[bahan_id] 'onclick='return konfirmasi()';'>  <i class='glyphicon glyphicon-trash'></i></a>
		    							"; 
	                						?>
	                					</td>
		    						</tr>
		    							  
		    					<?php  }?>
		    					
		    				</tbody>
						</table>
	            	</div>
	            </div>
	        </div>		
		</div>
		<div class="footer" class="row">
			<tr>
				<td>
					<center>Copyright &copy; SIK | All rights reserved 2014/2015</center>
				</td>
			</tr>
		</div>					
	</div>
		<script type="text/javascript" language="javascript" src="../media/js/jquery.js" ></script>
		<script type="text/javascript" language="javascript" src="../media/js/clock.js" ></script>
		<script type="text/javascript" language="javascript" src="../media/js/jquery.dataTables.js"></script>
		<script type="text/javascript">
		$(document).ready(function() {
    		$('#example') .dataTable({
    			"bJQueryUI" : true,
    			"sPaginationType" : "full_numbers"
    		});
    		startclock()
		} );
		</script>
		<script type="text/javascript">
		function konfirmasi()
			 {
			 tanya = confirm("Anda Yakin Akan Menghapus Data ?");
			 if (tanya == true) return true;
			 else return false;
			 }
		</script>
		
	</body>
</html>
<?php
    }
?>



