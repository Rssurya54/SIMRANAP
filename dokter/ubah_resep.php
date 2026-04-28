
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
					<h1 class="page-header">Form Ubah Resep Obat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						
							<form class="form-horizontal" action="proses_ubah_resep.php" method="POST">
								<table class="table table-bordered">
								<?php
				
									$resep_id = $_GET['resepid'];
									$idpasien=$_GET['idpasien'];
									$rawat=$_GET['rawat'];
									$g7 = $mysqli->query("SELECT dl.*,op.*,o.nama_obat,r.no_rm FROM dtl_obat_pasien dl, obat_pasien op,user u,obat o, rawat r
									WHERE op.no_rawat=r.no_rawat AND op.nip=u.nip AND op.obatpasien_id = dl.obatpasien_id AND  dl.obat_id = o.obat_id AND u.user_level='dokter' AND dl.dtlobat_id = $resep_id");
									$data = $g7->fetch_array();
									$tgl_obat = $data['tgl_obat'];
									
								?>
								<tr class="form-group">
									<input type="hidden" name="dtlobat_id" value="<?php echo $data['dtlobat_id']; ?>" />
									<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
									<input name="rawat" value="<?php echo $rawat; ?>" type="hidden">
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $data['no_rm']; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $data['no_rawat']; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Tanggal/ jam</label></td>
									<td  class="">
										<input  type="datetime" class="form-control"  name="tgl_obat"  value="<?php echo date('d-m-Y H:i:s', strtotime($tgl_obat)); ?>" disabled >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Nama Obat</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="obat_id"  value="<?php echo $data['nama_obat']; ?>" disabled >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Dosis</label></td>
									<td  class="">
										<input  type="text" class="form-control"  name="dosis" value="<?php echo $data['dosis']; ?>"  required >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Jumlah</label></td>
									<td  class="">
										<input  type="number" class="form-control"  name="jumlah"  value="<?php echo $data['jumlah']; ?>" min="1" required >
									</td>
								</tr>
							
								<tr class="form-group">
	                                <td>
									<a href="rmp_dokter.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Ubah" class="btn btn-primary dropdown-toggle" />
	                                    
	                                 </td>
	                            </tr>
							</table>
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

