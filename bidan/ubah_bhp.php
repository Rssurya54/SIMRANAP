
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
					<h1 class="page-header">Form Ubah Obat dan Bahan Habis Pakai</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<table class="table table-bordered">				
							<form class="form-horizontal" action="proses_ubah_bhp.php" method="POST">							
							<?php				
							$bhp_id = $_GET['bhpid'];
							$idpasien=$_GET['idpasien'];
							$rawat=$_GET['rawat'];
							$g5 = $mysqli->query("SELECT dp.*,op.*,o.nama_obat,r.no_rm FROM dtl_obat_pasien dp, obat_pasien op, obat o , user u, rawat r WHERE op.no_rawat=r.no_rawat AND dp.obatpasien_id = op.obatpasien_id AND dp.obat_id = o.obat_id AND op.nip = u.nip AND u.user_level='bidan' and dp.dtlobat_id = $bhp_id");
							$data = $g5->fetch_array();					
							?>	
							<tr class="form-group">
								<input type="hidden" name="dtlobat_id" value="<?php echo $data['dtlobat_id']; ?>" />
								<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
								<input name="rawat" value="<?php echo $rawat; ?>" type="hidden">
							</tr>
							<tr class="form-group">
								<td class=""><label  class="control-label" >No. RM</label></td>
								<td class="">
									<input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rm']; ?>" readonly>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label  class="control-label" >No. Rawat</label></td>
								<td class="">
									<input  type="text" class="form-control"  name="no_rawat" value="<?php echo $data['no_rawat']; ?>" readonly>
								</td>
							</tr>
							<tr class="form-group">
								<td class=""><label class="control-label" >Tanggal/ jam</label></td>
								<td  class="">
									<input  type="datetime" class="form-control"  name="tgl_obat" value="<?php echo $data['tgl_obat']; ?>" readonly>
								</td>
							</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >Nama Obat/Bahan</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="obat_id[]" value="<?php echo $data['nama_obat']; ?>" disabled>
										
									</td>
								</tr>
								<tr>
									<td><label  class="control-label" >Jumlah</label></td></td>
									<td class="">
										<input  type="number" class="form-control"  name="jumlah[]" min="1"  placeholder="Jumlah" value="<?php echo $data['jumlah']; ?>">
									</td>
								</tr>
								
								
								
								<tr class="form-group">
		                            <td>
										<a href="rmp_bidan.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
		                            <td class="" class="btn-group">
		                                <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
		                                 <!-- <input type="reset" value="Reset"  class="btn btn-default dropdown-toggle"/> -->
		                            </td>
		                        </tr>						
						</form>
					</table>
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

