<?php 
include "../koneksi.php";
?>
<tbody id="product">
	
	<tr class="form-group">
		<td><label class="control-label" >Tanggal/jam</label></td>
		<td><input type="datetime-local" class="form-control" name="tgl_pakai" id="tgl_pakai" required></td>
		<td class="">&nbsp;</td>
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
		<a href="rmp_bidan.php?id=<?php echo $_POST['id']; ?>" class="btn btn-success " ><i class="glyphicon glyphicon-arrow-left"></i> &nbsp;Kembali</a>
	</td>
	<td><input type="submit" name="submit" value="Simpan"  class="btn btn-primary " />
		<input type="reset" value="Reset"  class="btn btn-danger "/>
	</td>
</tr>