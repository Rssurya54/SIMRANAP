	<div class="footer" class="row">
		<tr><td><center>Copyright &copy; SIK | All rights reserved 2016/2017</center></td> </tr>
	</div>
</div>
<script type="text/javascript" language="javascript" src="../media/js/jquery-1.12.4.min.js" ></script>
<script type="text/javascript" language="javascript" src="../media/js/clock.js" ></script>
<script type="text/javascript" language="javascript" src="../media/js/jquery.dataTables.js"></script>
<script type="text/javascript" language="javascript" src="../bootstrap/js/bootstrap.js"></script>
<script type='text/javascript' src="../media/js/jquery-ui/jquery-ui.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
		$('.example') .dataTable({
			"bJQueryUI" : true,
			"sPaginationType" : "full_numbers"
		});
		startclock()
	} );
</script>
<script type="text/javascript">
	function konfirmasi()
	{
		tanya = confirm("Anda Yakin Akan Menghapus Data ?");
		if (tanya == true) return true;
		else return false;
	}
</script>
