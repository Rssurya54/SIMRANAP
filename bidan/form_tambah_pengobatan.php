<?php
include '../koneksi.php'; ?>
<tr class="product-item">
	<td class=""><input type="checkbox" class="form-control" name="item_index[]" /></td>
	<td class="">
		<select class="form-control" name="dtlobat_id[]" id="dtlobat_id[]" required>
			<option value="">--Pilih Obat/Bahan--</option>
			<?php 
			$data = explode( ',', $_POST['data'] );
			$tgl = $data[0];
			$nip = $data[1];
			$data=$mysqli->query("SELECT op.nip AS nip, dp.obat_id AS obat_id, nama_obat,dp.dtlobat_id, jumlah, SUM(jml_pakai) AS jml_pakai
				FROM obat_pasien op, dtl_obat_pasien dp LEFT JOIN pemakaian_obat po ON dp.`dtlobat_id`=po.`dtlobat_id`, petugas_medis pm, USER u, pasien p, obat o 
				WHERE dp.`obat_id`=o.`obat_id` AND p.no_rm=op.`no_rm` AND op.`obatpasien_id`=dp.`obatpasien_id` AND op.`nip`=u.`nip` AND u.`nip`=pm.nip AND user_level = 'dokter'  
				AND op.no_rm='$_POST[id]' AND tgl_obat='$tgl' 
				GROUP BY op.nip, dp.obat_id 
				HAVING ((jumlah-SUM(jml_pakai)) IS NULL OR (jumlah-SUM(jml_pakai)) <> 0)
				ORDER BY DATE_FORMAT(tgl_obat, '%Y-%m-%d')");
			while ($rm=$data->fetch_array()) { ?>
				<option value="<?php echo $rm['dtlobat_id']; ?>"><?php echo $rm['nama_obat']; ?></option>
				<?php 
			} ?>
		</select>
	</td>
	<td ><input type="number" class="form-control" name="jml_pakai[]" id="jml_pakai[]" onchange="cek_jml();" onkeyup="cek_jml();" placeholder="Jumlah" min="1"required/></td>
	<td><label name="message[]" id="message[]"></label></td>
</tr>