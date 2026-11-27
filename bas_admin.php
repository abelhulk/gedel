
    </div>
	<hr/>
	
    <!-- /#wrapper -->
	  <script src="rech.js"></script>
    <!-- jQuery -->
    <script src="russell/js/jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="russell/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="russell/js/plugins/metisMenu/metisMenu.min.js"></script>

    <!-- Morris Charts JavaScript -->
    <script src="russell/js/plugins/morris/raphael.min.js"></script>
    <script src="russell/js/plugins/morris/morris.min.js"></script>
    <script src="russell/js/plugins/morris/morris-data.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="russell/js/sb-admin-2.js"></script>
	    <!-- DataTables JavaScript -->
    <script src="russell/js/plugins/dataTables/jquery.dataTables.js"></script>
    <script src="russell/js/plugins/dataTables/dataTables.bootstrap.js"></script>

    <!-- Page-Level Demo Scripts - Tables - Use for reference -->
	
	<script src="../bower_components/jquery/dist/jquery.min.js"></script>
	<script src="js/jqBootstrapValidation.js"></script>
	<script src="bootstrap/js/bootstrap-datepicker.js"></script>
	<script>
		$(document).ready(function(){
			$('#dateNaissEleve').datepicker({
				format: "dd/mm/yyyy"
			});
		});
	</script>
</body>

</html>

<?php 
	if(isset($_GET['action']) && $_GET['action']=="off"){
		session_destroy();
		redirection("index.php");
}
?>