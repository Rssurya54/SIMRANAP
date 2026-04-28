<table class="table table-bordered">
							<form class="form-horizontal" action="proses_tambah_keperawatan.php" method="POST">
								<tr class="form-group">
									<td class=""><label  class="control-label" >No. RM</label></td>
									<td class="">
										<input  type="text" class="form-control"  name="no_rm" value="<?php echo $g9['no_rm']; ?>" >
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class="control-label " >Tanggal</label></td>
									<td  class="">
										<input  type="date" class="form-control"  name="dokper_tgl"  required>
									</td>
								</tr>
								
								<tr class="form-group">
									<td class=""><label class="control-label" >Jam</label></td>
									<td class="">
										<input  type="time" class="form-control"  name="dokper_jam"  required>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Data</label></td>
									<td class="">
										<textarea class="form-control" name="dokper_data" placeholder="Data" required></textarea>
									</td>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Action</label></td>
									<td class="">
										<textarea class="form-control" name="dokper_action" placeholder="Action" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
									<td class=""><label class=" control-label" >Respon</label></td>
									<td class="">
										<textarea class="form-control" name="dokper_respon" placeholder="Respon" required></textarea>
									</td>
								</tr>
								<tr class="form-group">
	                                <td class=""></td>
	                                <td class="" class="btn-group">
	                                    <input type="submit" name="submit" value="Kirim" class="btn btn-primary dropdown-toggle" />
	                                    <input type="reset" value="Reset"  class="btn btn-default dropdown-toggle"/>
	                                 </td>
	                            </tr>
							</form>
						</table>
						<li><a href="beranda.php">Beranda</a></li>
	                    <li><a href="pendaftaran_pasien.php">Pendaftaran Pasien</a></li>
	                    <li><a href="rujukan_pasien.php">Rujukan Pasien</a></li>
	                    <li><a href="pasien_ranap.php">Pasien Rawat inap</a></li>
	                    <li><a href="pembayaran.php">Pembayaran Pasien</a></li>

	                    <tr class="form-group">
							<td><label class="control-label">Nama Ruangan</label></td>
							<td class="col-xs-3">
								<select class="form-control" name="ruangan_nama">
									<?php 
										$data=$mysqli->query("SELECT * FROM  ruangan");
										while ($rm=$data->fetch_array()) { ?>
										 	
										<option value="<?php echo $rm['ruangan_id']; ?>"><?php echo $rm['ruangan_nama']; ?></option>
										
									<?php } ?>
								</select>
							</td>
						</tr>
						<tr class="form-group">
							<td><label class="control-label" >Kode ruangan</label></td>
							<td  class="col-xs-3">
								<select class="form-control" name="ruangan_kode">
									<?php 
										$data=$mysqli->query("SELECT * FROM  ruangan");
										while ($rm=$data->fetch_array()) { ?>
										 	
										<option value="<?php echo $rm['ruangan_id']; ?>"><?php echo $rm['ruangan_kode']; ?></option>
										
									<?php } ?>
								</select>
							</td>
						</tr>
						<tr class="form-group">
							<td><label class="control-label" >Bangsal</label></td>
							<td  class="col-xs-3">
								<select class="form-control" name="ruangan_bangsal">
									<?php 
										$data=$mysqli->query("SELECT * FROM  ruangan");
										while ($rm=$data->fetch_array()) { ?>
										 	
										<option value="<?php echo $rm['ruangan_id']; ?>"><?php echo $rm['ruangan_bangsal']; ?></option>
										
									<?php } ?>
								</select>
							</td>
						</tr>
						<div>		
                		<?php

						$p1 = $mysqli->query("SELECT * FROM pasien");
						if (!isset($_GET['pasienid'])) {

						                while ($data = $p1->fetch_array())
						                {
						                
						                }

						} else {
						$p1 = $mysqli->query("SELECT * FROM pasien WHERE no_rm=$_GET[pasienid]");
						                $data = $p1->fetch_array()?>
						                <legend class=" col-md-5 col-md-offset-3">Biodata Pasien</legend>
						                <table class="col-md-5 col-md-push-3">
						                	<form class="form-horizontal">
						                	<tr class="form-group">
							                	<td class="col-xs-3">NO RM</td>
							                	<td>:</td> 
							                	<td class="col-xs-3"><?php echo $data["no_rm"]; ?></td>
						                	</tr>;
						                	<tr class="form-group">
						                		<td class="col-xs-3">Nama Pasien</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["nama_pasien"]; ?></td>
						                	</tr>
						                	<tr class="form-group">
						                		<td class="col-xs-3">Jenis Kelamin</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["jenis_kelamin"]; ?></td>
						                	</tr>
						                	<tr class="form-group">
						                		<td class="col-xs-3">Tanggal Lahir</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["tgl_lahir"]; ?></td>
						                	</tr>
						                	<tr class="form-group">
						                		<td class="col-xs-3">Pekerjaan</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["pekerjaan"]; ?></td>
						                	</tr>
						                	<tr class="form-group">
						                		<td class="col-xs-3">Agama</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["agama"]; ?></td>
						                	</tr>
						                	<tr class="form-group">
						                		<td class="col-xs-3">Alamat</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["alamat"]; ?></td>
						                	</tr>
						                	<tr class="form-group">
						                		<td class="col-xs-3">KK Pasien</td>
						                		<td>:</td>
						                		<td class="col-xs-3"><?php echo $data["kk_pasien"]; ?></td>
						                	</tr>
						                	</form>
						                </table>
						              
						<?php }
						?>
					
                	</div>
                	<input  type="radio" name="agama"  value="islam" <?=$data['agama'] == 'isalam' ? ' checked="checked"' : '';?> disabled> Islam 
										<input  type="radio" name="agama"  value="kristen" <?=$data['agama'] == 'kristen' ? ' checked="checked"' : '';?> disabled> Kristen
										<input  type="radio" name="agama"  value="protestan" <?=$data['agama'] == 'protestan' ? ' checked="checked"' : '';?> disabled> Protestan 
										<input  type="radio" name="agama"  value="hindu" <?=$data['agama'] == 'hindu' ? ' checked="checked"' : '';?> disabled> Hindu
										<input  type="radio" name="agama"  value="budha" <?=$data['agama'] == 'budha' ? ' checked="checked"' : '';?> disabled> Budha
										<?php 

												$data=$mysqli->query("SELECT * FROM  ruangan WHERE ruangan_id=$ruangan_id");
												while ($rm=$data->fetch_array()) { ?>
												 	
												<option value="<?php echo $rm['ruangan_id']; ?>"><?php echo $rm['ruangan_kode']; ?></option>
												
											<?php } ?>
	$pilihdarah = "";
	foreach ($pp_darah as $darah) 
	{
	  $pilihdarah .= $darah . ", ";
	}
	$pilihdarah = substr($pilihdarah, 0, -2);
	$pilihurin = "";
	foreach ($pp_urin as $urin) 
	{
	  $pilihurin .= $urin . ", ";
	}
	$pilihurin = substr($pilihurin, 0, -2);
	
	$pilihkd = "";
	foreach ($pp_kd as $kd) 
	{
	  $pilihkd .= $kd . ", ";
	}
	$pilihkd = substr($pilihkd, 0, -2);

	$pilihrontgen = "";
	foreach ($pp_rontgen as $rontgen) 
	{
	  $pilihrontgen .= $rontgen . ", ";
	}
	$pilihrontgen = substr($pilihrontgen, 0, -2);