<?php
include "../koneksi.php";
$ruangan=$_GET['ruangan_id'];
$data=$mysqli->query("SELECT  * FROM  ruangan WHERE ruangan_id=$ruangan ");
while ($rm=$data->fetch_array()) { ?>	
<option>-- Nama Ruangan --</option>
<option value="<?php echo $rm['ruangan_id']; ?>"><?php echo $rm['ruangan_nama']; ?></option>
<?php } ?>