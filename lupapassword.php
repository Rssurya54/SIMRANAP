<?php include "koneksi.php"; 
ini_set('SMTP', 'ssl:smtp.gmail.com');
ini_set("smtp_port", "587")?>
<!DOCTYPE html>
<html lang="en">
<head>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<style type="text/css" title="currentStyle">
		   @import "./media/css/demo_table_jui.css";
		   @import "./media/css/jquery-ui-1.8.4.custom.css";
		 </style>
		<link rel="stylesheet" type="text/css" href="./media/css/font-awesome.min.css">
		<link rel="stylesheet" type="text/css" href="./bootstrap/css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="./bootstrap/css/sb-admin.css">
		
		<title>SIMRANAP</title>
		
	</head>
<body>
	<div id="wrapper">
		<div  class="container">
			<div id="header" class="row">
				<div class="logo" >
					<img src="./img/logo1.png" >
				</div>
				<div class="col-xs-12 line">	
					<div class="col-xs-9 ">
						<span id="date"></span>
						<span id="clock"></span>
					</div>
				</div>	
			</div>
		</div>
		<div id="page-wrapper" style="min-height: 588px; margin:0px;">
			<div class="row">
				<div class="col-md-offset-4 col-md-4" style="margin-top: 50px;">
					<div class="form-login">
						<form method="POST" action="">
							<div class="form-group"> 
								<label class="">Konfirmasi Email Anda</label>
								<div class="">
									<input type="text" class="form-control" name="email" placeholder="email" >
								</div>
							</div>
							<div class="form-group">
								<div class="">
									<a href="index.php" class="btn btn-primary " > &nbsp;Kembali</a>
									<button type="submit" class="btn btn-primary" name="kirim">Kirim</button>
									<p><i>*password baru akan dikirimkan ke email Anda</i></p>
								</div>
							</div>
						</form>
						<?php if(isset($_POST["kirim"])) {
							$sql = $mysqli->query("SELECT password FROM user WHERE email='$_POST[email]'") or die($mysqli->error.__LINE__);
							$data=$sql->fetch_array();
							$passwlama=$data['password'];
							$rows = $sql->num_rows;
							$passw="";
							$passwbaru="";
							if ($rows == 1) {
								$acak='PuskesmasNgemplakSleman';
								for ($i=1; $i<=5; $i++) {
									$passw .=$acak[mt_rand(0, strlen($acak)-1)];
								}
								$passwbaru = $passw.substr($passwlama, 5, 5);
								$encryptbaru=md5($passwbaru);
								$kepada = $_POST["email"]; //alamat email user
								$judul = "Password Anda";
								$dari = "From: Puskesmas Ngemplak I Sleman";
								$pesan = "Password baru Anda untuk login ke website kami : ";
								$pesan .= $passwbaru;
								mail($kepada, $judul, $pesan, $dari);
								$mysqli->query("UPDATE user SET password = '$encryptbaru' WHERE email='$_POST[email]'");
								echo "Sandi telah terkirim ke email Anda";
							} else {
								echo "Email Anda tidak terdaftar";
							}
						} ?>
					</div>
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
		<script type="text/javascript" language="javascript" src="./media/js/jquery.js" ></script>
		<script type="text/javascript" language="javascript" src="./media/js/clock.js" ></script>
		<script type="text/javascript">
		$(document).ready(function() {
    		startclock()
		} );
		</script>
</body>
</html>