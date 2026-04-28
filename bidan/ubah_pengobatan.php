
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
					<h1 class="page-header">Form Ubah Penggunaan Obat</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<form class="form-horizontal" action="proses_ubah_pengobatan.php" method="POST">	
							<table class="table table-bordered">						
							<?php				
							$php_id = $_GET['pakaiobat'];
							$idpasien=$_GET['idpasien'];
							$rawat=$_GET['rawat'];
							$g5 = $mysqli->query("SELECT po.*,r.*,u.user_level,o.nama_obat FROM pemakaian_obat po, rawat r, user u, dtl_obat_pasien dtl, obat o 
							WHERE po.no_rawat = r.no_rawat AND u.nip=po.nip AND po.dtlobat_id=dtl.dtlobat_id AND dtl.obat_id=o.obat_id AND u.user_level='bidan' AND po.pakaiobat_id = $php_id");
							$data = $g5->fetch_array();						
							?>	
								<tr class="form-group">
									<input type="hidden" name="pakaiobat_id" id="pakaiobat_id" value="<?php echo $data['pakaiobat_id']; ?>" />
									<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
									<input name="rawat" id="rawat" value="<?php echo $rawat; ?>" type="hidden">
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="no_rm" value="<?php echo $data['no_rm']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. Rawat</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="no_rawat" id="no_rawat" value="<?php echo $data['no_rawat']; ?>" disabled>
										<!-- <input  type="hidden" class="form-control"  name="norawat"  value="<?php //echo $data['no_rawat']; ?>" > -->
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >Tanggal/ Jam</label></td>
									<td class="">
										<input  type="datetime" class="form-control"  name="tgl_pakai" value="<?php echo $data['tgl_pakai']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >Nama Obat</label></td>
									<td class="">
										<input type="hidden" name="dtlobat_id" id="dtlobat_id" value="<?php echo $data['dtlobat_id']; ?>" />
										<input  type="text" class="form-control"  name="nama_obat" value="<?php echo $data['nama_obat']; ?>" disabled>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >Jumlah Obat</label></td>
									<td class="">
										<input  type="number" class="form-control"  name="jml_pakai" id="jml_pakai" min="1" onchange="cek_jml();" onkeyup="cek_jml();" value="<?php echo $data['jml_pakai']; ?>" >
										<label name="message" id="message"></label>
										
									</td>
								</tr>
								<tr class="form-group">
			                        <td>
										<a href="rmp_bidan.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
			                        <td class="" class="btn-group">
			                            <input type="submit" name="submit" value="Ubah" id="submit" class="btn btn-primary dropdown-toggle" />
			                                <!--  <input type="reset" value="Reset"  class="btn btn-default dropdown-toggle"/> -->
			                        </td>
			                    </tr>
							</table>
						</form>
					</div>
				</div>
			</div>		
		</div>				
	<?php include "../footer.php" ?>
	<script type="text/javascript">
	function cek_jml(){
				var jml_pakai = document.getElementById("jml_pakai").value;
				console.log(jml_pakai);
				console.log(no_rawat);

				var pakai_obat = document.getElementById("pakaiobat_id").value;
				console.log(dtlobat_id);				
				var dtlobat_id =document.getElementById("dtlobat_id").value;
				var msg =document.getElementById("message").value;
				var no_rawat =document.getElementById("no_rawat").value;
				//var count_pakai= parseInt(jmlh_pakai.length);
				// var jml_pakai=jmlh_pakai[count_pakai-1].value;
				//var dtlobat_id=dtl_id[count_pakai-1].value;
				$.ajax({
					url: "cek_sisa_obat1.php",
					type: "POST",
					data: {jml:jml_pakai, id:dtlobat_id, no_rawat:no_rawat, pakai_obat:pakai_obat},
					success: function(result){
						console.log(result);
						$("#message").html(result);
						if (result == "&#10005") {
							document.getElementById("submit").disabled=true;
						} else{
							document.getElementById("submit").disabled=false;
						} ;
					}
				});
			}
	</script>
	</body>
</html>
<?php
    }
?>

