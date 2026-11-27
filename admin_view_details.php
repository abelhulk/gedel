<?php 
require_once __DIR__ . '/mysql_compat.php';
$active="admin";
include("haut_admin.php");
include("col_gauche.php");
?>
<script language="javascript">
            function confirme( identifiant ){
                    var confirmation = confirm( "Voulez vous vraiment supprimer cet enregistrement ?" ) ;
                    if( confirmation ){
                            document.location.href = "delete_agent.php?id="+identifiant ;
                    }
            }
    </script>
	
 <link href="css/dataTables.bootstrap.css" rel="stylesheet">
   <!-- /.navbar-static-side -->
</nav>

<div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-calendar fa-fw"></i>Service : <?php echo getDesignationServiceById($_SESSION['service']);?> 
						
					</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
			<div class="row">
				<div class="col-lg-12">
					<div class="panel panel-green" id="detailAgent">
					<div class="panel-heading">
						<i class="fa fa-clock-o fa-fw"></i> Agents<span style="float:right;">
							</div>
									<!-- /.panel-heading -->
							<div class="panel-body">
						<div class="table-responsive table-striped table-bordered table-hover">
							<table class="table col-lg-12"  id="myTable">
								<thead>
									<tr>
										<th>N° </th><th>Nom complet</th><th>Sexe</th><th>Service</th><th>Site</th><th>Options</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$agents = getAgents();
									$i=1;
									while($a = mysql_fetch_array($agents)){
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><a href="user.php?id=<?php echo $a['0'];?>"><?php echo $a['1']." ".$a['2'];?></a></td>
										<td><?php echo $a['sexe'];?></td>
										<td><?php echo getDesignationServiceById($a['service']);?></td><td><?php echo getDesignationSiteById($a['site']);?></td>
										<td>
											<div class="btn-group">
											<button class="btn btn-primary">Quoi faire ?</button>
											<button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
											<ul class="dropdown-menu">
												<li><a  href="mod_agent.php?id=<?php echo $a['0'];?>" ><button class="btn btn-success"><i class='fa fa-edit'></i> Modifier</button> </a></li>
												<li class="divider"></li>
												<li><a href="#" onClick="confirme(<?php echo $a['0'];?>)"><button class="btn btn-danger"><i class='fa fa-pencil'></i> Supprimer</button></a></li>
												
											</ul>
										</div>
										</td>
									</tr>
									
									<?php
									$i++;
									}
									?>
								</tbody>	
								</table>
							</div>
							<hr>
										
							</div>
							<!-- /.panel-body -->
						</div>
					<!-- /.panel -->
				</div>
			<!-- /.col-lg-8 -->
			
		<div class="row">
				<div class="col-lg-6">
					<div class="panel panel-green" id="detailService">
					<div class="panel-heading">
						<i class="fa fa-clock-o fa-fw"></i> Services disponibles<span style="float:right;">
							</div>
									<!-- /.panel-heading -->
							<div class="panel-body">
						<div class="table-responsive table-striped table-bordered table-hover">
							<table class="table col-lg-6"  id="myTableService">
								<thead>
									<tr>
										<th>N° </th><th>Designation</th><th>Options</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$service= getService();
									$i=1;
									while($ser = mysql_fetch_array($service)){
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><a href="user.php"><?php echo $ser['1'];?></a></td>
										<td>
											<div class="btn-group">
											<button class="btn btn-primary">Quoi faire ?</button>
											<button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
											<ul class="dropdown-menu">
												<li><a  href="mod_service.php?id=<?php echo $a['0'];?>" Modifier </a>Modifier</li>
												<li class="divider"></li>
												<li><a href="#">Supprimer</a></li>
											</ul>
										</div>
										</td>
									</tr>
									
									<?php
									$i++;
									}
									?>
								</tbody>	
								</table>
							</div>
							<hr>
										
							</div>
							<!-- /.panel-body -->
						</div>
					<!-- /.panel -->
				</div>
			<!-- /.col-lg-8 -->
		<div class="row">
				<div class="col-lg-6">
					<div class="panel panel-green" id="detailIntran">
					<div class="panel-heading">
						<i class="fa fa-clock-o fa-fw"></i> Services disponibles<span style="float:right;">
							</div>
									<!-- /.panel-heading -->
							<div class="panel-body">
						<div class="table-responsive table-striped table-bordered table-hover">
							<table class="table col-lg-6"  id="myTableIntran">
								<thead>
									<tr>
										<th>N° </th><th>Designation</th><th>Options</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$intran= getIntrans();
									$i=1;
									while($intr = mysql_fetch_array($intran)){
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><a href="user.php"><?php echo $intr['1'];?></a></td>
										<td>
											<div class="btn-group">
											<button class="btn btn-primary">Quoi faire ?</button>
											<button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
											<ul class="dropdown-menu">
												<li><a  href="mod_intran.php?id=<?php echo $intr['0'];?>" Modifier </a>Modifier</li>
												<li class="divider"></li>
												<li><a href="#">Supprimer</a></li>
											</ul>
										</div>
										</td>
									</tr>
									
									<?php
									$i++;
									}
									?>
								</tbody>	
								</table>
							</div>
							<hr>
										
							</div>
							<!-- /.panel-body -->
						</div>
					<!-- /.panel -->
				</div>
			<!-- /.col-lg-8 -->


	<script type="text/javascript" src="js/dataTables/jquery.js"></script>
	<script type="text/javascript">
		var oTable;
		$(document).ready(function() {
		oTable = $('#myTable').dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"oLanguage": { "sUrl": "js/fr_FR.txt" },
		});
		});
	</script>
	<script type="text/javascript">
		var oTable;
		$(document).ready(function() {
		oTable = $('#myTableService').dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"oLanguage": { "sUrl": "js/fr_FR.txt" },
		});
		});
	</script>
	<script type="text/javascript">
		var oTable;
		$(document).ready(function() {
		oTable = $('#myTableIntran').dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"oLanguage": { "sUrl": "js/fr_FR.txt" },
		});
		});
	</script>
<?php 

include("bas_service.php");
?>