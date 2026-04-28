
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
					<h1 class="page-header">Detail Pemeriksaan Penunjang</h1>
				</div>
			</div>
			<div class="row">
				<div class="col-xs-12">
					<div class="panel">
						<a  href="cetak_penunjang.php?id=<?php echo $_GET['idpasien'] ?>&rawat=<?php echo $_GET['rawat']; ?>"><button type="submit" class="btn btn-primary"><i class='glyphicon glyphicon-print'></i> Cetak Data</button></a>
						<br>
						<br>
						<form class="form-horizontal" action="" method="POST">
							<table class="table table-bordered">
							<?php 
								$pp_id = $_GET['ppid'];
								$idpasien=$_GET['idpasien'];
								$g8 = $mysqli->query("SELECT dl.*,lp.*, r.no_rm FROM lab_pasien lp, dtl_lab dl, rawat r WHERE lp.no_rawat=r.no_rawat AND lp.lab_id=dl.lab_id AND  dl.dtllab_id = $pp_id");
								$data = $g8->fetch_array();
								$Darah=explode(",",$data["darah"]);
								$Urin=explode(",",$data["urine"]);
								$Kd=explode(",",$data["kd"]);
								$Rontgen=explode(",",$data["rontgen"]);
								$tgl_lab = $data['tgl_lab'];
							?>	
								<tr class="form-group">
									<input type="hidden" name="dtllab_id" value="<?php echo $data['dtllab_id']; ?>" />
									<input name="idpasien" value="<?php echo $idpasien; ?>" type="hidden">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rm" value="<?php echo $data["no_rm"]; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input type="number" class="form-control" name="no_rawat" value="<?php echo $data["no_rawat"]; ?>"readonly>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label" >Tanggal/ Jam</label></td>
									<td  class="">
										<input  type="datetime" class="form-control"  name="tgl_lab"  value="<?php echo date('d-m-Y / H:i:s', strtotime($tgl_lab)); ?>"disabled>
									</td>
								</tr>
								<tr class="form-group">
				                  <td colspan="2" style="text-align:center;"><label class="control-label" >Laboratorium</label></td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="1"  style="text-align:center;"><label class="control-label" >Darah</label></td>
				                  <td colspan="1" style="text-align:center;"><label class="control-label" >Urine</label></td>
				                </tr>
				                <tr class="form-group">
				                  <td class=""> 
				                    <input  type="checkbox"   name="darah[]"  value="HB" <?php if(in_array('HB',$Darah)){echo "checked=checked";}?> disabled> HB &nbsp;&nbsp;
				                    <input  type="checkbox"   name="darah[]"  value="A1" <?php if(in_array('A1',$Darah)){echo "checked=checked";}?>  disabled> A1 &nbsp;&nbsp;
				                    <input  type="checkbox"   name="darah[]"  value="KED" <?php if(in_array('KED',$Darah)){echo "checked=checked";}?> disabled> KED &nbsp;          
				                    <input  type="checkbox"   name="darah[]"  value="Gold" <?php if(in_array('Gold',$Darah)){echo "checked=checked";}?> disabled> Gol darah
				                    <input  type="checkbox"   name="darah[]"  value="Dif" <?php if(in_array('Dif',$Darah)){echo "checked=checked";}?> disabled> Dif Tel </br>
				                    <input  type="checkbox"   name="darah[]"  value="AT" <?php if(in_array('AT',$Darah)){echo "checked=checked";}?> disabled> AT &nbsp;&nbsp;
				                    <input  type="checkbox"   name="darah[]"  value="AE" <?php if(in_array('AE',$Darah)){echo "checked=checked";}?> disabled> AE &nbsp;&nbsp;
				                    <input  type="checkbox"   name="darah[]"  value="HMT" <?php if(in_array('HMT',$Darah)){echo "checked=checked";}?> disabled> HMT &nbsp;
				                    <input  type="checkbox"   name="darah[]"  value="Malaria" <?php if(in_array('Malaria',$Darah)){echo "checked=checked";}?> disabled> Malaria &nbsp;&nbsp;
				                    <input  type="checkbox"   name="darah[]"  value="Widal" <?php if(in_array('Widal',$Darah)){echo "checked=checked";}?> disabled> Widal
				                  </td>
				                  <td class="">
				                    <input  type="checkbox"   name="urine[]"  value="Strips Test" <?php if(in_array('Test',$Urin)){echo "checked=checked";}?> disabled> Strips Test &nbsp;&nbsp;
				                    <input  type="checkbox"   name="urine[]"  value="Sedimen" <?php if(in_array('Sedimen',$Urin)){echo "checked=checked";}?> disabled> Sedimen &nbsp;&nbsp;
				                    <input  type="checkbox"   name="urine[]"  value="PP Test" <?php if(in_array('PP Test',$Urin)){echo "checked=checked";}?> disabled> PP Test &nbsp;
				                  </td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="1"  style="text-align:center;"><label class="control-label" >Faeces</label></td>
				                  <td colspan="1" style="text-align:center;"><label class="control-label" >Sputum</label></td>
				                </tr>
				                <tr class="form-group">
				                  <td class="">
				                    <input  type="checkbox"   name="faeces"  value="Rutin" <?=$data['faeces'] == 'Rutin' ? ' checked="checked"' : '';?> disabled>Rutin &nbsp;&nbsp;
				                  </td>
				                  <td class="">
				                    <input  type="checkbox"   name="sputum"  value="Ziehl Nelson" <?=$data['sputum'] == 'Ziehl Nelson' ? ' checked="checked"' : '';?> disabled>Ziehl Nelson &nbsp;&nbsp;
				                  </td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="1"  style="text-align:center;"><label class="control-label" >Secret</label></td>
				                  <td colspan="1" style="text-align:center;"><label class="control-label" >Kimia Darah</label></td>
				                </tr>
				                <tr class="form-group">
				                  <td class="">
				                    <input  type="checkbox"   name="secret"  value="Gram" <?=$data['secret'] == 'Gram' ? ' checked="checked"' : '';?>disabled>Gram &nbsp;&nbsp;
				                  </td>
				                  <td class=""> 
				                    <input  type="checkbox"   name="kd[]"  value="Gula Puasa" <?php if(in_array('Gula Puasa',$Kd)){echo "checked=checked";}?> disabled> Gula Puasa 
				                    <input  type="checkbox"   name="kd[]"  value="Gula 2 j PP" <?php if(in_array('Gula 2 j PP',$Kd)){echo "checked=checked";}?> disabled> Gula 2 j PP &nbsp;&nbsp; &nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="Kreatini" <?php if(in_array('Kreatini',$Kd)){echo "checked=checked";}?> disabled> Kreatini &nbsp;         
				                    <input  type="checkbox"   name="kd[]"  value="Ureum" <?php if(in_array('Ureum',$Kd)){echo "checked=checked";}?> disabled> Ureum
				                    <input  type="checkbox"   name="kd[]"  value="HBsAg" <?php if(in_array('HBsAg',$Kd)){echo "checked=checked";}?> disabled> HBsAg </br>
				                    <input  type="checkbox"   name="kd[]"  value="Asam Urat" <?php if(in_array('Asam Urat',$Kd)){echo "checked=checked";}?> disabled> Asam Urat &nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="Gula Sewaktu" <?php if(in_array('Gula Sewaktu',$Kd)){echo "checked=checked";}?> disabled> Gula Sewaktu 
				                    <input  type="checkbox"   name="kd[]"  value="Kolestrol" <?php if(in_array('Kolestrol',$Kd)){echo "checked=checked";}?> disabled> Kolestrol 
				                    <input  type="checkbox"   name="kd[]"  value="HDL" <?php if(in_array('HDL',$Kd)){echo "checked=checked";}?> disabled> HDL &nbsp;&nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="LDL" <?php if(in_array('LDL',$Kd)){echo "checked=checked";}?> disabled> LDL </br>
				                    <input  type="checkbox"   name="kd[]"  value="Trigliserida" <?php if(in_array('Trigliserida',$Kd)){echo "checked=checked";}?> disabled> Trigliserida &nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="GOT" <?php if(in_array('GOT',$Kd)){echo "checked=checked";}?> disabled> GOT &nbsp;&nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="GPT" <?php if(in_array('GPT',$Kd)){echo "checked=checked";}?> disabled> GPT &nbsp;&nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="GGT" <?php if(in_array('GGT',$Kd)){echo "checked=checked";}?> disabled> GGT &nbsp;&nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="ALT" <?php if(in_array('ALT',$Kd)){echo "checked=checked";}?> disabled> ALT &nbsp;
				                    <input  type="checkbox"   name="kd[]"  value="Protein" <?php if(in_array('Protein',$Kd)){echo "checked=checked";}?> disabled> Protein </br>
				                    <input  type="checkbox"   name="kd[]"  value="Bilirubin" <?php if(in_array('Bilirubin',$Kd)){echo "checked=checked";}?> disabled> Bilirubin
				                  </td>
				                </tr>
				                <tr class="form-group">
				                  <td class=""><label class=" control-label" >Lain lain</label></td>
				                  <td></td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="2" style="text-align:center;"><label class=" control-label" >Rontgen</label></td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="2">
				                    <input  type="checkbox"   name="rontgen[]"  value="Rontgen Thorax Anak" <?php if(in_array('Rontgen Thorax Anak',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Thorax Anak  </br>
				                    <input  type="checkbox"   name="rontgen[]"  value="Rontgen Thorax Dewasa" <?php if(in_array('Rontgen Thorax Dewasa',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Thorax Dewasa  </br>
				                    <input  type="checkbox"   name="rontgen[]"  value="Rontgen Tulang" <?php if(in_array('Rontgen Tulang',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Tulang  </br>
				                    <input  type="checkbox"   name="rontgen[]"  value="Rontgen Dental" <?php if(in_array('Rontgen Dental',$Rontgen)){echo "checked=checked";}?> disabled> Rontgen Dental </br>
				                  </td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="2" style="text-align:center;"><label class=" control-label" >USG</label></td>
				                </tr>
				                <tr class="form-group">
				                  <td colspan="2">
				                    <input  type="checkbox"   name="usg"  value="USG" <?=$data['usg'] == 'USG' ? ' checked="checked"' : '';?>disabled>USG 
				                  </td>
				                </tr>		
							</table>
						</form>
						<a href="rmp_dokter.php?id=<?php echo $_GET['idpasien']; ?>&rawat=<?php echo $_GET['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
						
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

