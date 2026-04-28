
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
					<h1 class="page-header">Daftar Rawat Pasien</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<a  href="tambah_ranap.php"><button type="submit" class="btn btn-primary">Tambah Data</button></a>
						<a href="pasien_ranap.php" class="btn btn-primary ">Tampil Semua Data Rawat</a>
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
		        					<th style="text-align:center;">No RM</th>
		        					<th style="text-align:center;">No KS/ JPS</th>
		        					<th style="text-align:center;">Nama Pasien</th>
			            			<th style="width: 100px;text-align:center;">Tgl Masuk</th>
			            			<th style="width: 100px;text-align:center;">Tgl Keluar</th>
			            			<th style="width: 100px;text-align:center;">Keterangan Masuk</th>
			            			<th style="width: 100px;text-align:center;">Kode Ruangan</th>
			            			<th style="text-align:center;">Bangsal</th>
			            			<!-- <th style="text-align:center;">Anamnesis</th>
			            			<th style="text-align:center;">Vitalsen</th> -->
			            			<th style="text-align:center;">Ubah</th>
			            			<th style="text-align:center;">Hapus</th>
		        				</tr>
		    				</thead>
		    				<tbody> 
		    					<?php  
		    					$no=1;
		    					$p4 = $mysqli->query("SELECT ru.*,r.no_rawat,r.nip,r.no_ks,r.rawat_ket,r.no_rm, p.nama_pasien, DATE_FORMAT(t.tagihan_tgl, '%d-%m-%Y') as tgl_keluar,  DATE_FORMAT(rawat_tgl_msk, '%d-%m-%Y') as tgl_masuk
													FROM ruangan ru inner join rawat r on (ru.ruangan_id = r.ruangan_id) left join tagihan t on (t.no_rawat=r.no_rawat)
													inner join pasien p on (p.no_rm = r.no_rm) ORDER BY rawat_tgl_msk DESC ");
		    					while ($data = $p4->fetch_array()) {
		    							// $tgl_msk = $data['rawat_tgl_msk'];
		    							// $tgl_klr = $data['rawat_tgl_klr'];
		    						?>
		    						<tr>
		    							<td style="text-align:center;"><?php echo $no++;?></td>
		    							<td style="text-align:center;"><?php echo $data['no_rm'];?></td>
		    							<td style="text-align:center;"><?php echo $data['no_ks'];?></td>
		    							<td><?php echo $data['nama_pasien'];?> </td>
		    							<td style="text-align:center;"><?php  echo $data['tgl_masuk'];;?></td>
		    							<td style="text-align:center;"><?php  echo $data['tgl_keluar'];;?></td>
		    							<td><?php echo $data['rawat_ket'];?></td>
		    							<td style="text-align:center;"><?php echo $data['ruangan_kode'];?></td>
		    							<td style="text-align:center;"><?php echo $data['ruangan_bangsal'];?></td>
		    							<?php
		    							echo "
		    							<td style='text-align:center;'><a class='btn btn-info btn-xs'  href='ubah_ranap.php?ranapid=$data[no_rawat]'> <i class='glyphicon glyphicon-edit'></i></a></td>
	                					<td style='text-align:center;'><a class='btn btn-danger btn-xs' href='hapus_ranap.php?ranapid=$data[no_rawat] 'onclick='return konfirmasi()';'>  <i class='glyphicon glyphicon-trash'></i></a></td>"?>
		    						</tr>	
		    							  
		    					<?php }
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


