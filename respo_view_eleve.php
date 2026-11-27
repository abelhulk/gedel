<?php 
$active="responsable";
$tashe="titulaire";


// Page aussi liée depuis les menus titulaire et enseignant
$rolesAutorises = array("responsable", "ecole", "titulaire", "enseignant");
include("haut_responsable.php");
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("cours_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("col_gauche_respo.php");
include("upLoadAvatar.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Cours = new Cours();
$Eleves = new Eleves();
$Titulaires = new Titulaires();

include("formulaires.php");
?>

	<script language="javascript">
            function confirme( identifiant ){
                    var confirmation = confirm( "Voulez vous vraiment supprimer cet élève ?") ;
                    if( confirmation ){
                            document.location.href = "delete_eleve.php?id="+identifiant ;
                    }
            }
    </script>
 <link href="css/dataTables.bootstrap.css" rel="stylesheet">
   <!-- /.navbar-static-side -->
</nav>
 
<div id="page-wrapper">
			<br>
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-mortar-board fa-fw"></i>
					LISTE DES ELEVES DE  : 
						<a href="detail_ecole.php?idEcole=<?php echo md5($_SESSION['ecole']); ?>">
					<?php echo getDesignationEcoleById($_SESSION['ecole']); ?></a>
					</h1> 
                </div>
                <!-- /.col-lg-12 -->
            </div>

<div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                             <i class="fa fa-user fa-fw"></i> Eleves <span style="float:right;">
                        </div>
                        <!-- .panel-heading -->
                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
							
						<?php
							$classes=getClassesByIdEcole($_SESSION['ecole'],$_SESSION['anneeEncours']);
							$nbr = $classes->rowCount();
							if($nbr==0) echo"<div class=\"alert alert-danger  alert-dismissable\">
														 <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
														 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
														 <i class=\"fa fa-times-circle\"></i><strong>Important : </strong><i>Aucune classe trouvée, il est donc impossible de trouver un élève inscrit !</i></h4>
														 <a href=\"#classe\" data-toggle=\"modal\" class=\"alert-link\">Ajouter une classe ?</a><br>
														<a href=\"#eleve\" data-toggle=\"modal\" class=\"alert-link\">Ajouter un élève ?</a> .
														 </div>";
							$i=1;
							foreach($classes as $cl){
						?>
                                <div class="panel panel-success">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a style="color: white;" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $i; ?>"><?php echo $cl[1]; ?> :  <?php echo countElevesClasse($_SESSION['ecole'],$cl[0]); ?>  Elèves inscrits dans cette classe <i class="fa fa-chevron-down fa-fw"></i> </a>
                                        </h4>
                                    </div>
                                    <div id="collapse<?php echo $i; ?>" class="panel-collapse collapse" <?php  /* if($i==1){ echo 'class="panel-collapse collapse in"'; }else{  echo 'class="panel-collapse collapse"'; }*/?> >
                                        <div class="panel-body">
												<table class="table table-striped table-bordered table-hover"  id="myTable<?php echo $i; ?>">
													<thead>
														<tr>
															<th>N° </th><th>Nom</th><th>Classe</th><th>Adresse<th>Options</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],$cl[0]);
														$j=1;
														foreach($eleves as $e){
														?>
														<tr>
															<td><?php echo $j;?></td>
															<td><a href="eleve_detail.php?idEleve=<?php echo $e['matrEleve'];?>"><?php echo $e['nomEleve']." ".$e['postnomEleve']." ".$e['prenomEleve'];?></a></td>
															<td><?php echo getClasseById($e['idClasse']);?></td><td><?php echo $e['adresse'];?></td>
															
															<td>
																	<div class="btn-group">
																	<button class="btn btn-primary">Quoi faire ?</button>
																	<button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
																	<ul class="dropdown-menu">
																		<li><a  href="mod_agent.php?id=<?php echo $e['idEleve'];?>" ><button class="btn btn-success"><i class='fa fa-edit'></i> Modifier</button> </a></li>
																		<li class="divider"></li>
																		<li><a href="#" onClick="confirme( <?php echo $e['idEleve'];?> )"><button class="btn btn-danger"><i class='fa fa-trash-o'></i> Supprimer</button></a></li>
																</ul>
															</div>
															</td>
														</tr>
														
														<?php
														$j++;
														}
														?>
													</tbody>	
												</table>
                                        </div>
                                    </div>
                                </div>
						<?php
							$i++;
							}
						?>	
                            </div>
                        </div>
                        <!-- .panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
	<script type="text/javascript" src="js/dataTables/jquery.js"></script>
	<script>
		// tooltip demo
		$('.tooltip-demo').tooltip({
			selector: "[data-toggle=tooltip]",
			container: "body"
		})

		// popover demo
		$("[data-toggle=popover]")
			.popover()
    </script>

	<?php
		$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
		$i=1;
		foreach($classes as $cl){
	?>
			<script type="text/javascript">
				var oTable;
				$(document).ready(function() {
				oTable = $('#myTable<?php echo $i; ?>').dataTable({
				"bJQueryUI": true,
				"sPaginationType": "full_numbers",
				"oLanguage": { "sUrl": "js/fr_FR.txt" },
				});
				});
			</script>
	<?php
		$i++;
	}
	?>	
<?php
include("bas_admin.php");
?>
