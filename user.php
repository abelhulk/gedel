<?php 
$active="profil";
$titre = "Profil";
include("haut_event.php");
if(isset($_GET['id'])){
$id = $_GET['id'];
}else{
	$id=0;
	if(isset($_SESSION['id'])){
		$id = $_SESSION['id'];
	}
}

include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");

$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();

$sql="SELECT inscrir.matrEleve, inscrir.idEleve, inscrir.idClasse, inscrir.anneeScolaire, inscrir.idEcole, eleves.idEleve, eleves.nomEleve, eleves.postnomEleve, eleves.prenomEleve, eleves.sexeEleve, eleves.lieuNaissEleve, eleves.dateNaissEleve, eleves.urlAvatarEleve, eleves.adresse 
							FROM inscrir INNER JOIN(eleves) ON (eleves.idEleve = inscrir.idEleve) 
							WHERE inscrir.idEleve='".$id."'";
$rep = $cnx->query($sql);
$cv = $rep->fetch();
$nbr=$rep->rowCount();

?>  
<?php
include("col_gauche.php");
?>

	<!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
					<br>
                    <h2 class="page-header"><i class="fa fa-user fa-fw"></i>CV DE <?php echo $cv['nomEleve']." " .$cv['postnomEleve'];?> 
					</h2>
                </div>
                <!-- /.col-lg-12 -->
            </div>
  
            <div class="row">
                <div class="col-lg-8">
				<div class="panel panel-success">
                        <div class="panel-body">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" style="margin-bottom:5px;">
                                <li class="active"><a href="#cv" data-toggle="tab">CV AGENTS</a>
                                </li>
                                <li><a href="#profil" data-toggle="tab">Résulats</a>
                                </li>
                            </ul>

                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane fade in active" id="cv">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <i class="fa fa-user fa-fw"></i> Données personnelles 
						</div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
							 <div class="col-lg-5"><img src="<?php echo $cv['urlAvatarEleve'];?>"></div>
							 <div class="col-lg-7">
							
								<table style="height:200px;">
								<tr>
									<th>Nom </th><td> : <?php echo $cv['nomEleve'];?></td>
								</tr>
								<tr>
									<th>Postnom </th><td> : <?php echo $cv['postnomEleve'];?></td>
								</tr>
								<tr>
									<th>Sexe </th><td> : <?php echo $cv['sexeEleve'];?></td>
								</tr>
								<tr>
									<th>Service </th><td> : <?php echo $cv['adresse']; ?></td>
								</tr>
								<tr>
									<th>Grade </th><td> : <?php ?></td>
								</tr>
								</table>
								<?php
								if(isset($_SESSION['id']) && $_SESSION['id']==$id){
								?>
								<a href="settings.php?set=perso" class="btn btn-outline btn-success">Modifier </a>
								<?php
								}
								?>
								</div>
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
					
					
								
					<div class="tab-pane fade" id="profil">
						<div class="panel panel-success">
                        <div class="panel-heading">
                            <i class="fa fa-user fa-fw"></i> Résulats
						</div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
								<table class="table col-lg-12">
											<h4 style="text-align:center;">Résulats</h4>
											<thead>
												<tr>
													<th>N° </th><th>Date</th><th>Heure d'arrivée </th><th>Heure de départ</th><th>Observation</th>
												</tr>
											</thead>
											<tbody>
												
											</tbody>	
										</table>
                        </div>
                        <!-- /.panel-body -->
                    </div>
					</div>
				</div>
			</div>
		<!-- /.panel-body -->
		</div>
                    <!-- /.panel -->
	</div>

<?php
include("bas_admin.php");
?>
