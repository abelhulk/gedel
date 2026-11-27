<?php 
require_once __DIR__ . '/mysql_compat.php';
	$active="register";
	include("haut_responsable.php");
	include("responsable_Controller.php");
	include("eleve_Controller.php");
	include("classe_Controller.php");
	include("enseignant_Controller.php");
	include("titulaire_Controller.php");
	include("cours_Controller.php");
	include("cotes_Controller.php");
	include("col_gauche_respo.php");
	include("upLoadAvatar.php");
	$Responsables = new Responsables();
	$Enseignants = new Enseignants();
	$Classes = new Classes();
	$Eleves = new Eleves();
	$Titulaires = new Titulaires();
	$Cours = new Cours();
	$Cotes = new Cotes();
	
	 $cnx=connex();
	include("formulaires.php"); 
?>

<?php
	if(isset($_GET['filtrer'])){

			$valeur_requete = '';
			if($_GET['fsection']!=""){
				if($_GET['fsection']!=""){
					$valeur_requete .= ' section="' . mysql_real_escape_string($_GET['fsection']) .'" ';
				}
				$valeur_requete = ltrim($valeur_requete,'AND');
				$classe_filter= $cnx->query("select * from classes where $valeur_requete ");
			}else{
				$classe_filter = getClasses();
			}
	}else{
		$classe_filter= getClasses();
	}
?>
	<script src="bootstrap/js/jquery.js"></script>
	<script>
			function timer(n) {
				$(".progress-bar").css("width", n + "%");
				if(n < 33.2) {
					setTimeout(function() {
					timer(n + 3.33);
					}, 200);
				}else{
					location = "confid.php";
				}
			}
			$(function (){
				$("#animer").click(function() {
				timer(0);
				});
			});
		</script>
   <!-- /.navbar-static-side -->
</nav>
<hr  id="accueil">
	
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
						<div>
							  <div class="modal-dialog">
								<div class="modal-content">
								  <div class="modal-header">
									<h4 class="modal-title" id="myModalLabel">Séléctionnez les classes qui concerne votre école </h4>
								  </div>
								  <div class="modal-body">
							<section>
							<form action="classes_view.php" method="GET" class="well well-sm">
							FILTRER PAR :
							
							  <select name="fsection">
								<option value="">Section : tous</option>
								<?php
									$classe = $cnx->query("SELECT * from classes group by section");
									while($section = $classe->fetch()){
								?>
								<option value="<?php echo $section['section'];?>"><?php echo $section['section'];?></option>
								<?php
								}
								?>
							  <input type="submit" name="filtrer" value="GO" class="btn btn-success">
							  </form>
							  <hr>
							  <div class="tab-content">
								<div class="tab-pane active fade in" id="particulier">
								  <form action="#" method="POST" name="classe" class="well">
									<?php
										$i=1;
										while($clas = $classe_filter->fetch()){
									?>
											<div class="checkbox">
                                                <label>
                                                    <input name="<?php echo $i;?>" type="checkbox" value="<?php echo $clas ['idClasse'];?>"><?php echo $clas['intitule']." ".$clas['section'];?>
                                                </label>
                                            </div>
									<?php
										$i++;
										}
									?>
									<div class="modal-footer">						
										<input type="submit" name="valider" value="Confirmer" class="btn btn-success">
									</div>
							    </form>
					  </div> 
				</section>																		
				</div>
			  </div>
			</div>	
				</div>
			</div>
			</div>
	    <h1></h1>
</div>
</div>

<?php
	if(isset($_POST['valider'])){
				$stmt = $cnx->prepare("INSERT INTO gdel.appartenir (idEcole, idClasse, anneeScolaire) 
																	VALUES (:idEcole, :idClasse, :anneeScolaire)");

				$stmt->bindParam(':idClasse', $idClasse);
				$stmt->bindParam(':anneeScolaire', $anneeScolaire);
				$stmt->bindParam(':idEcole', $idEcole);
				
					$i=1;
					while($clas = $classe_filter->fetch()){
						$anneeScolaire=$_SESSION['anneeScolaire'];
						$idClasse=$_POST[$i];
						$idEcole=$_SESSION['ecole'];
								$stmt->execute();	
								
						$exec=affecterClasse($i, $_SESSION['ecole'], $_SESSION['anneeEncours']);
						$i++;
					}
					if($stmt){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes<?php echo $stmt->rowCount(); ?>
						</div>
					<?php
					}else{
						?>
						<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
							<i class="fa fa-times-circle"></i>Echec
						</div>
			<?php
			}	
		}
include("bas.php");
?>
