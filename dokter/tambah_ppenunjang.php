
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
					<h1 class="page-header">Form Tambah Pemeriksaan Penunjang</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						
						<form class="form-horizontal" action="proses_tambah_penunjang.php" method="POST">
							<table class="table table-bordered">
								<?php 
								if (isset($_GET['id'])) {
									$id=$_GET['id'];
									$g7=$mysqli->query("SELECT r.no_rawat,r.no_rm, p.nama_pasien FROM rawat r,pasien p WHERE r.no_rm=p.no_rm 
										AND NOT EXISTS(SELECT no_rawat FROM tagihan t WHERE t.no_rawat=r.no_rawat) and r.no_rm=$id ");
									$g8=$g7->fetch_array();
								}else{
									$id=0;
								}?>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $g8["no_rm"]; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. Rawat</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rawat" value="<?php echo $g8["no_rawat"]; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Tanggal/ jam</label></td>
									<td  class="">
										<input  type="text" class="form-control"  name="tgl_lab" value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("d-m-Y H:i:s "); ?>" readonly>
									</td>
								</tr>
								<tr class="form-group">
				                  <td colspan="2" style="text-align:center;"><label class=" control-label" >Laboratorium</label></td>
				                </tr>
								<tr class="form-group">
				                  <td colspan="1"  style="text-align:center;"><label class="control-label" >Darah</label></td>
				                  <td colspan="1" style="text-align:center;"><label class="control-label" >Urine</label></td>
				                </tr>
								<tr class="form-group">
									<td class="">	
										<input  type="checkbox"   name="darah[]"  value="HB"> HB &nbsp;&nbsp;
										<input  type="checkbox"   name="darah[]"  value="A1"> A1 &nbsp;&nbsp;
										<input  type="checkbox"   name="darah[]"  value="KED"> KED &nbsp;					
										<input  type="checkbox"   name="darah[]"  value="Gold"> Gol darah
										<input  type="checkbox"   name="darah[]"  value="Dif"> Dif Tel </br>
										<input  type="checkbox"   name="darah[]"  value="AT"> AT &nbsp;&nbsp;
										<input  type="checkbox"   name="darah[]"  value="AE"> AE &nbsp;&nbsp;
										<input  type="checkbox"   name="darah[]"  value="HMT"> HMT &nbsp;
										<input  type="checkbox"   name="darah[]"  value="Malaria"> Malaria &nbsp;&nbsp;
										<input  type="checkbox"   name="darah[]"  value="Widal"> Widal
										
									</td>
									<td class="">
										<input  type="checkbox"   name="urin[]"  value="Strips Test"> Strips Test &nbsp;&nbsp;
										<input  type="checkbox"   name="urin[]"  value="Sedimen"> Sedimen &nbsp;&nbsp;
										<input  type="checkbox"   name="urin[]"  value="PP Test"> PP Test &nbsp;
									</td>
								</tr>
								<tr class="form-group">
				                  <td colspan="1"  style="text-align:center;"><label class="control-label" >Faeces</label></td>
				                  <td colspan="1" style="text-align:center;"><label class="control-label" >Sputum</label></td>
				                </tr>
								<tr class="form-group">
									<td class="">
										<input  type="checkbox"   name="faeces"  value="Rutin">Rutin &nbsp;&nbsp;
									</td>
									<td class="">
										<input  type="checkbox"   name="sputum"  value="Ziehl Nelson">Ziehl Nelson &nbsp;&nbsp;
									</td>
								</tr>	
								<tr class="form-group">
				                  <td colspan="1"  style="text-align:center;"><label class="control-label" >Secret</label></td>
				                  <td colspan="1" style="text-align:center;"><label class="control-label" >Kimia Darah</label></td>
				                </tr>							
								<tr class="form-group">
									<td class="">
										<input  type="checkbox"   name="secret"  value="Gram">Gram &nbsp;&nbsp;
									</td>
									<td class="">	
										<input  type="checkbox"   name="kd[]"  value="Gula Puasa"> Gula Puasa 
										<input  type="checkbox"   name="kd[]"  value="Gula 2 j PP"> Gula 2 j PP &nbsp;&nbsp; &nbsp;
										<input  type="checkbox"   name="kd[]"  value="Kreatini"> Kreatini &nbsp;					
										<input  type="checkbox"   name="kd[]"  value="Ureum"> Ureum
										<input  type="checkbox"   name="kd[]"  value="HBsAg"> HBsAg </br>
										<input  type="checkbox"   name="kd[]"  value="Asam Urat"> Asam Urat &nbsp;
										<input  type="checkbox"   name="kd[]"  value="Gula Sewaktu"> Gula Sewaktu 
										<input  type="checkbox"   name="kd[]"  value="Kolestrol"> Kolestrol 
										<input  type="checkbox"   name="kd[]"  value="HDL"> HDL &nbsp;&nbsp;
										<input  type="checkbox"   name="kd[]"  value="LDL"> LDL </br>
										<input  type="checkbox"   name="kd[]"  value="Trigliserida"> Trigliserida &nbsp;
										<input  type="checkbox"   name="kd[]"  value="GPT"> GPT &nbsp;&nbsp;
										<input  type="checkbox"   name="kd[]"  value="GGT"> GGT &nbsp;&nbsp;
										<input  type="checkbox"   name="kd[]"  value="ALT"> ALT &nbsp;
										<input  type="checkbox"   name="kd[]"  value="Protein"> Protein </br>
										<input  type="checkbox"   name="kd[]"  value="Bilirubin"> Bilirubin
										
									</td>
								</tr>
								
								<tr class="form-group">
				                  <td colspan="2" style="text-align:center;"><label class=" control-label" >Rontgen</label></td>
				                </tr>
								<tr class="form-group">
									<td colspan="2">
										<input  type="checkbox"   name="rontgen[]"  value="Rontgen Thorax Anak"> Rontgen Thorax Anak  </br>
										<input  type="checkbox"   name="rontgen[]"  value="Rontgen Thorax Dewasa"> Rontgen Thorax Dewasa  </br>
										<input  type="checkbox"   name="rontgen[]"  value="Rontgen Tulang"> Rontgen Tulang  </br>
										<input  type="checkbox"   name="rontgen[]"  value="Rontgen Dental"> Rontgen Dental </br>
									</td>
								</tr>
								<tr class="form-group">
				                  <td colspan="2" style="text-align:center;"><label class=" control-label" >USG</label></td>
				                </tr>
								<tr class="form-group">
									<td colspan="2">
										<input  type="checkbox"   name="usg"  value="USG">USG 
									</td>
								</tr>
								<tr class="form-group">
	                                <td>
										<a href="rmp_dokter.php?id=<?php echo $_GET['id']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
									</td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Simpan" class="btn btn-primary dropdown-toggle" />
	                                    <input type="reset" value="Hapus"  class="btn btn-danger dropdown-toggle"/>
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

