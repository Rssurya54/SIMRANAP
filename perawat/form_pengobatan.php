<?php 
include "../koneksi.php";
?>
<tbody id="product">
	<tr class="form-group">
		<td><label class="control-label" >Tanggal/jam</label></td>
		<td><input type="datetime-local" class="form-control" name="tgl_pakai" id="tgl_pakai" onchange="cek_waktu();" required></td>
		<!-- <td><input type="text" class="form-control" name="tgl_pakai" id="tgl_pakai" onchange="cek_waktu();" value="<?php date_default_timezone_set("Asia/Jakarta"); echo date("d-m-Y H:i:s "); ?>" readonly></td> -->
		<td><label name ="pesan" id="pesan"></label></td>
	</tr> 
	<tr class="form-group">
		<td class="">&nbsp;</td>
		<td class=""><label class="control-label" >Nama Obat/Bahan</label></td>
		<td class=""><label class="control-label" >Jumlah Pakai</label></td>
	</tr>
	<?php include "form_tambah_pengobatan.php"; ?>
</tbody>
<tr class="form-group">
	<td><input type="button" name="add_item" value="Tambah" onClick="addMore();" class="btn btn-primary "/>
		<input type="button" name="del_item" value="Hapus" onClick="deleteRow();" class="btn btn-danger "/>
		<span class="success"><?php if(isset($message)) { echo $message; }?></span>
	</td>
</tr>
<tr>
	<td>
		<a href="rmp_perawat.php?id=<?php echo $_POST['id']; ?>&rawat=<?php echo $_POST['rawat']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
	</td>
	<td><input type="submit" name="submit" value="Simpan" id="submit" class="btn btn-primary " />
		<input type="reset" value="Hapus"  class="btn btn-danger "/>
	</td>
</tr>