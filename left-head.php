<?php if ($_SESSION['user_level']=="admin") {
	$text = "Admin";
	$menu = 
	"<li><a href='berandaadmin.php'>Home</a></li>
	<li><a href='manajemen_petugas.php'>Kelola Petugas</a></li>
	 <li><a href='manajemen_user.php'>Kelola User</a></li>
	 <li><a href='manajemen_ruangan.php'>Kelola Ruangan</a></li>
	 <li><a href='manajemen_obat.php'>Kelola Obat dan BHP</a></li>";
}else if ($_SESSION['user_level']=="operator") {
	$text = "Operator";
	$menu = 
	"<li><a href='berandaoperator.php' class='active'>Home</a></li>
	<li><a href='pendaftaran_pasien.php'>Kelola Pasien</a></li>
	<li><a href='pasien_ranap.php'>Kelola Rawat</a></li>
	<li><a href='tagihan.php'>Kelola Tagihan</a></li>
	<li><a href='manajemen_laporan.php'>Kelola Kunjungan</a></li>";
}else if ($_SESSION['user_level']=="bidan") {
	$text = "Bidan";
	$menu =
	"<li><a href='berandabidan.php' class='active'>Home</a></li>
	<li><a href='pasienbidan.php'>Daftar Pasien</a></li>";
}else if ($_SESSION['user_level']=="perawat") {
	$text = "Perawat";
	$menu = 
	"<li><a href='berandaperawat.php' class='active'>Home</a></li>
	<li><a href='pasienperawat.php'>Daftar Pasien</a></li>";
}else if ($_SESSION['user_level']=="dokter") {
	$text = "Dokter";
	$menu =
	"<li><a href='berandadokter.php' class='active'>Home</a></li>
	<li><a href='pasiendokter.php'>Daftar Pasien</a></li>";
} ?>

<div id="wrapper">
	<div  class="container">
		<div id="" class="row">
			<div class="line col-xs-12">	
				<div class="col-xs-9 ">
					<span id="date"></span>
					<span id="clock"></span>
				</div>
				<div class="col-xs-2 " >
					<span class="pull-right">
						<?php echo $text; ?>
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
				<?php echo $menu; ?>
				<li><a href='ubah_password.php'>Ubah Password</a></li>			
			</ul>
		</div>
	</div>