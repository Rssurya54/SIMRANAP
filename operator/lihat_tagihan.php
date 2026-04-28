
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
					<h1 class="page-header">Detail Tagihan Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<a  href="cetak_tagihan.php?tagihanid=<?php echo $_GET['tagihanid']; ?>"><button type="submit" class="btn btn-primary"><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>
						<br>
						<br>
						<form class="form-horizontal" action="" method="POST">
							<table class="table table-bordered">
							<?php
								if (isset($_GET['tagihanid'])) {
									$tagihanid = $_GET['tagihanid'];
									$g8 = $mysqli->query("SELECT *, replace(replace(replace(format(total,0), '.','|'),',', '.'),'|',',') as total_tagihan FROM tagihan t, dtl_tagihan dt, rawat r WHERE r.no_rawat=t.no_rawat AND t.tagihan_id=dt.tagihan_id AND t.tagihan_id = $tagihanid");
									$data = $g8->fetch_array();
									}else{
										$tagihanid=0;
									} 
							?>
							<tr class="">
								<input type="hidden" name="tagihan_id" value="<?php echo $data['tagihan_id']; ?>" />
							</tr>
							<tr class="">
								<td><label  class="control-label" >No. RM</label></td>
								<td class="">
									<input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rm']; ?>" readonly>
								</td>
							</tr>
							<tr class="">
								<td><label  class="control-label" >No. Rawat</label></td>
								<td class="">
									<input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rawat']; ?>" readonly>
								</td>
							</tr>
							<tr class="">
								<td class=""><label class="control-label" >Tanggal</label></td>
								<td  class="">
									<input  type="datetime" class="form-control"  name=""  value="<?php echo date('d-m-Y', strtotime ($data['tagihan_tgl'])); ?>"readonly>
								</td>
							</tr>
							<tr class="">
								<td class=""><label class="control-label" >Total Tagihan</label></td>
								<td  class="">
									<input  type="number" class="form-control"  name=""  value="<?php echo $data['total_tagihan']; ?>"readonly>
								</td>
							</tr>
							</table>
							<table  class="table table-bordered">
								<thead>
									<th>Rincian</th>
									<th>Harga</th>
								</thead>
								<tbody>
									<?php 
									$g8 = $mysqli->query("SELECT * FROM tagihan t, dtl_tagihan dt, rawat r WHERE r.no_rawat=t.no_rawat AND t.tagihan_id=dt.tagihan_id AND t.tagihan_id = $tagihanid");
									while ($data = $g8->fetch_array()) {
										?>
								    <tr >
								    	<td><?php echo $data['keterangan']; ?></td>
					    				<td><?php echo $data['subtotal']; ?></td>	
								    </tr>
								</tbody>
								
							<?php } ?>
							</table>
							<a href="tagihan.php" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
						</form>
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


