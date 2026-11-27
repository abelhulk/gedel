
    </div>
	<hr/>
	
    <!-- /#wrapper -->
	  <script src="rechEcole.js"></script>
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
	<script src="bootstrap/js/tooltip.js"></script>

    <!-- Page-Level Demo Scripts - Tables - Use for reference -->

</body>

</html>

<?php 
	if(isset($_GET['action']) && $_GET['action']=="off"){
		session_destroy();
		redirection("index.php");
}
?>