<!DOCTYPE html>
<html lang="en">
	<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<style type="text/css" title="currentStyle">
			@import "media/css/demo_table_jui.css";
			@import "media/css/jquery-ui-1.8.4.custom.css";
		</style>
		<link rel="stylesheet" type="text/css" href="media/css/jquery.dataTables.css">
		<link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="bootstrap/css/sb-admin.css">
		
		<title>SIMRANAP</title>
		<div class="logo" >
			<img  src="img/simranap.png" >
		</div>
		
	</head>
	<body>
		<div id="wrapper">
			<div  class="container">
				<div id="header" class="row">
			        <div class="col-xs-12 line">	
			        	<div class="col-xs-9 ">
							<span id="date"></span>
						    <span id="clock"></span>
						</div>
			        </div>	
			    </div>
			</div>
			<div class="form-login sidebar">
		        <form method="POST" action="cek_login.php?login=in">
	                <div class="form-group"> 
	                    <label class="">Username</label>
	                    <div class="">
	                          <input type="text" class="form-control"  name="username" placeholder="Username" >
	                    </div>
	                </div>
	                <div class="form-group">
	                <label class="">Password</label>
	                    <div class="">
	                        <input type="password" class="form-control"  name="password" placeholder="Password">
	                    </div>
	                </div>
		            <div class="form-group">
		                <div class="">
		                    <button type="submit" class="btn btn-primary">Login<i class="glyphicon glyphicon-log-in"></i></button>
		                </div>
		            </div>
		        </form>
			</div>
	    <div id="page-wrapper" style="min-height: 588px; margin-batton:20px;">
	    	
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Daftar Pasien Rawat Inap</h1>
				</div>
			</div>		
			<div class="row">	
	            <div class="col-xs-12" >
	               	<div class="panel">	
						<table class="example" class="display compact " border="" cellspacing="0" width="100%" >
			    			<thead>
			        			<tr>
			        				<th style="text-align:center;">No</th>
						            <th style="text-align:center;">No RM</th>
						            <th style="text-align:center;">Nama Pasien</th>
						            <th style="text-align:center;">Tgl Masuk</th>
						            <th style="text-align:center;">Keterangan Masuk</th>
						            <th style="text-align:center;">Kode Ruangan</tH>
						            <th style="text-align:center;">Bangsal</tH>
			        			</tr>
			    			</thead>
			    			<tbody> 
			    				<?php  	
			    				include "koneksi.php";
				    			$k1 = $mysqli->query("SELECT ru.*,r.*, p.nama_pasien, DATE_FORMAT(t.tagihan_tgl, '%d-%m-%Y') as tgl_keluar,  DATE_FORMAT(rawat_tgl_msk, '%d-%m-%Y') as tgl_masuk
													FROM ruangan ru inner join rawat r on (ru.ruangan_id = r.ruangan_id) left join tagihan t on (t.no_rawat=r.no_rawat)
													inner join pasien p on (p.no_rm = r.no_rm) WHERE NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) ORDER BY rawat_tgl_msk DESC  ") or die($mysqli->error.__LINE__);
				    			$no=1;
				    			while ($data = $k1->fetch_array()) {
				    				$u_id=$data['no_rm'];
				    			?>
				    			<tr>
				    				<td style="text-align:center;"><?php echo $no++; ?></td>
				    				<td style="text-align:center;"><?php echo $data['no_rm']; ?></a></td>
				    				<td ><?php echo $data['nama_pasien']; ?></td>
				    				<td style="text-align:center;"><?php echo $data['tgl_masuk']; ?></td>
				    				<td ><?php echo $data['rawat_ket']; ?></td>
									<td style="text-align:center;"><?php echo $data['ruangan_kode']; ?></td>
									<td style="text-align:center;"><?php echo $data['ruangan_bangsal']; ?></td>
				    			</tr>	
				    							  
				    			<?php } ?>
			    			</tbody>
						</table>
	            	</div>
	            </div>    	
			</div>
		</div>
		<div class="footer" class="row">
			<tr><td><center>Copyright &copy; SIK | All rights reserved 2016/2017</center></td> </tr>
		</div>
	</div>

<script type="text/javascript" language="javascript" src="media/js/jquery-1.12.4.min.js" ></script>
<script type="text/javascript" language="javascript" src="media/js/clock.js" ></script>
<script type="text/javascript" language="javascript" src="media/js/jquery.dataTables.js"></script>
<script type="text/javascript" language="javascript" src="bootstrap/js/bootstrap.js"></script>
<script type='text/javascript' src="media/js/jquery-ui/jquery-ui.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
		$('.example') .dataTable({
			"bJQueryUI" : true,
			"sPaginationType" : "full_numbers"
		});
		startclock()
	} );
</script>
	</body>
</html>
