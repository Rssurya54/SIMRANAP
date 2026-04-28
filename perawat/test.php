
<?php
    // session_start();
    // if(empty($_SESSION['username'])){
    //     echo "<script>alert('Anda Belum Login!! Silakan Login terlebih dahulu')
    // 	location.replace('../index.php')</script><br/>";
    // }else{

	    					include "../koneksi.php" ;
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
			        	<li><a href="berandabidan.php" class="active"><i class="glyphicon glyphicon-home" ></i> &nbsp;Beranda</a></li>
	                    <li><a href="pasienbidan.php"><i class="glyphicon glyphicon-list-alt"></i> &nbsp;Daftar Pasien</a></li>
	                    <li><a href="rmp_bidan.php?id=<?php echo $_GET['id']; ?>" ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a></li>	                    

			        </ul>
	            </div>
	        </div>
	    <div id="page-wrapper" style="min-height: 588px;">
	    	<div class="row">
				<div class="col-xs-12">
					<h1 class="page-header">Form Tambah Bahan Habis pakai</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-7">
					<div class="panel">
						<table class="table table-bordered">
							<form class="form-horizontal" action="proses_tambah_bhp.php" method="POST">
							<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$g7=$mysqli->query("SELECT * FROM pasien where no_rm = $id ");
									$g8=$g7->fetch_array();
								}else{
									
									$id=0;
								} 
							?>	
							<!-- <input id="idf" value="1" type="hidden" />
							<p>  No RM : <input name="no_rm" type="text" id="nama" size="40" > </p>
							<p>  Tanggal : <input name="bhp_tgl" type="date" id="nama" size="8"> </p>
							<button type="button"  onclick="tambahHobi(); return false;">Tambah obat</button>
							<div id="divHobi"></div>
							<button type ="submit">Simpan</button>	 -->
							

						</form>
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
		 <!-- <script type="text/javascript" language="javascript" src="../media/js/jquery-3.1.0.min.js" ></script> -->
		<script type="text/javascript" language="javascript" src="../media/js/clock.js" ></script>
		<script type="text/javascript">
		$(document).ready(function() {
    		startclock()
		} );
		</script>
		<script type="text/javascript">
		// function tambahHobi() {
  //   		var idf = document.getElementById("idf").value;
		// 	var stre;
		// 	stre="<p id='srow" + idf + "'><input type='text' size='40' name='obat_id[]' placeholder='masuskan obat' /> <input type='text' size='30' name='dosis[]' placeholder=dosis' /><input type='number' size='30' name='jumlah[]' placeholder='jumlah' /> <a href='#' style=\"color:#3399FD;\" onclick='hapusElemen(\"#srow" + idf + "\"); return false;'>Hapus</a></p>";
  //   		$("#divHobi").append(stre);	
  //   		idf = (idf-1) + 2;
  //   		document.getElementById("idf").value = idf;
		// }
		// function hapusElemen(idf) {
	 //    		$(idf).remove();
		// 	}
			    var i = 1;

	            function additem() {

	            	jQuery.ajax({
					    type: "POST",
					    url: 'get_option.php',
					    dataType: 'json',
					    
					    success: function (dataoption) {
			                  
			            	console.log(dataoption[0]);
			            	dataoption.shift();
					//      menentukan target append
			                var itemlist = document.getElementById('itemlist');
			                
					//      membuat element

			                var row = document.createElement('tr');
			                row.setAttribute('class','form-group');
			                var nama = document.createElement('td');
			                nama.setAttribute('class','');
			                var jumlah = document.createElement('td');
			                jumlah.setAttribute('class','');
			                var jumlah = document.createElement('td');
			                jumlah.setAttribute('class','');
			                var aksi = document.createElement('td');

			                console.log(nama);

					//      meng append element
			                itemlist.appendChild(row);
			                row.appendChild(nama);
			                row.appendChild(nama);
			                row.appendChild(jumlah);
			                row.appendChild(aksi);

			    	//      var min = 12,
							//     max = 100,
							//     select = document.getElementById('selectElementId');

							// for (var i = min; i<=max; i++){
							//     var opt = document.createElement('option');
							//     opt.value = i;
							//     opt.innerHTML = i;
							//     select.appendChild(opt);
							// }
							
							

					//      membuat element input
			                var obat_id = document.createElement('select');
			                obat_id.setAttribute('class', 'form-control');
			                obat_id.setAttribute('name', 'obat_id[]');
			                var obat_id_option = document.createElement('option');
		                	obat_id_option.value="";
							obat_id_option.innerHTML="--Pilih Obat/Bahan--";
							
							obat_id.appendChild(obat_id_option);

			                $.each(dataoption, function(key, value){
			                	console.log(value)
								var obat_id_option = document.createElement('option');
			                	obat_id_option.setAttribute('value', value.obat_id);
			                	obat_id_option.innerHTML = value.nama_obat;
								
								obat_id.appendChild(obat_id_option);
								
							});

			                var bhp_jumlah = document.createElement('input');
			                bhp_jumlah.setAttribute('type', 'number','min');
			                bhp_jumlah.setAttribute('min', '1');
			                bhp_jumlah.setAttribute('class', 'form-control');
			                bhp_jumlah.setAttribute('name', 'bhp_jumlah[]');
			                bhp_jumlah.setAttribute('placeholder', 'Jumlah');
			                var bhp_jumlah = document.createElement('input');
			                bhp_jumlah.setAttribute('type', 'number','min');
			                bhp_jumlah.setAttribute('min', '1');
			                bhp_jumlah.setAttribute('class', 'form-control');
			                bhp_jumlah.setAttribute('name', 'bhp_jumlah[]');
			                bhp_jumlah.setAttribute('placeholder', 'Jumlah');
			                
			                
			                var hapus = document.createElement('col-xs-3');

					//      meng append element input
			                nama.appendChild(obat_id);
			                jumlah.appendChild(bhp_jumlah);
			                jumlah.appendChild(bhp_jumlah);
			                aksi.appendChild(hapus);

			                hapus.innerHTML = '<button class="btn btn-small btn-default"><i class="glyphicon glyphicon-trash"></i></button>';
					//      membuat aksi delete element
			                hapus.onclick = function () {
			                    row.parentNode.removeChild(row);
			                };

			                i++;
			            }
					});


	            };
	        
  //       </script>
	</body>
</html>

