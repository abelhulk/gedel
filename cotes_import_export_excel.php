<?php 
$active="enseignant";

include("haut_enseignant.php");
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("cotes_Controller.php");
include("col_gauche_enseignant.php");
include("upLoadAvatar.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();
$Cotes = new Cotes();
?>  

	<!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Importation et Exportation des données </h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="fa fa-clock-o fa-fw"></i> Ajouter aux cotes
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                           
							<fieldset class="jumbotron">
								<h2>Nouvelle cotation </h2>
								<form action="excel/import.php" method="post" enctype="multipart/form-data">
									 <table>
										<tr>
											<td>
												<input type="file" name="csv_file" id="csv_file" class="btn btn-primary">
											</td>	
											<td> &nbsp;	</td>	
											<td>
												<input type="submit" value="Upload file" class="btn btn-warning" >
											</td>
										</tr>
									</table>
								</form>
							</fieldset>
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-8 -->
                <div class="col-lg-4">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="fa fa-bell fa-fw"></i> Cotes déjà envoyées	
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="list-group" >
							<?php
								$crs=getCoursByMatrEnseignantByIdEcole($_SESSION['id'], $_SESSION['ecole']);
								$nbr = $crs->rowCount();
								$cours = (isset($_GET['cours'])) ? $_GET['cours'] : 0;
								
								if($nbr==0) echo'<option value=" "> Pas de cours pour vous !!!</option>';
								
								foreach($crs as $c){
								?>
									<a href="excel/export.php?idCours=<?php echo $c['idCours'];?>?idClasse=<?php echo $c['idClasse'];?>" class="list-group-item">
										<i class="fa fa-tasks  fa-fw"></i> <?php echo $c['intitule']." (".getClasseById($c['idClasse']).")";?>
										<span class="pull-right text-muted small"><em>il ya 4 min</em>
										</span>
									</a>
								<?php 
								}
							?>
                            </div>
                            <!-- /.list-group -->
                            <a href="#" class="btn btn-default btn-block">Toutes les cotes</a>
                        </div>
                        <!-- /.panel-body -->
                    </div>
           
                </div>
                <!-- /.col-lg-4 -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
		
<?php
include("bas_admin.php");
?>
