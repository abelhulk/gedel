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
			if($_GET['fclasse']!=""){
				if($_GET['fclasse']!=""){
					$valeur_requete .= ' idClasse="' . mysql_real_escape_string($_GET['fclasse']) .'" ';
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
									<h4 class="modal-title" id="myModalLabel">LES RESULTATS </h4>
								  </div>
								  <div class="modal-body">
							<section>
							<form action="resultats.php" method="GET" class="well well-sm">
							FILTRER PAR :
							
							  <select name="fclasse">
								<option value="">Classes : tous</option>
								<?php
									$classe = getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
									while($cl = $classe->fetch()){
								?>
								<option value="<?php echo $cl['idClasse'];?>"><?php echo $cl['intitule'];?></option>
								<?php
								}
								?>
							</select>
							<select name="fperiode">
								<option value="">Période</option>
								<option value="p1">Prémière période</option>
								<option value="p2">Deuxième période</option>
								<option value="p3">Troisième période</option>
								<option value="p4">Quatrième période</option>
								<option value="ex1">Examen 1</option>
								<option value="ex2">Examen 2</option>
							</select>
							  <input type="submit" name="filtrer" value="Filtrer" class="btn btn-success">
							  </form>
							  <hr>
							  <div class="tab-content">
								<div class="tab-pane active fade in" id="particulier">
									<!-- /.row -->
												<div class="row">
													<div class="col-lg-12">
														<div class="panel panel-default">
															<div class="panel-heading">
																Les résultats
															</div>
															<!-- /.panel-heading -->
															<div class="panel-body">
																<div class="table-responsive">
																	<table class="table table-striped table-bordered table-hover">
																		<thead>
																			<tr class="success">
																				<th>#</th>
																				<th>Elève</th>
																				<th>Pourcentage</th>
																				<th>Décision</th>
																				<th>Détails</th>
																			</tr>
																		</thead>
																		<tbody>
															<?php
																if(isset($_GET['filtrer'])){
																$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],$_GET['fclasse']);
																$nombre = $eleves->rowCount();
																$i=1;
																
																	while($elv = $eleves->fetch()){	
																?>
																		<tr>
																			<td><?php echo $i; ?></td>
																			<td><?php echo $elv['nomEleve']; ?></td>
																			<td><?php 
																				$tatalCours=getTotauxCours($_GET['fclasse'], $_SESSION['ecole'], $_SESSION['anneeEncours']);
																				$tot=$tatalCours->fetch();
																				$maxP=$tot['maxP'];
																				$maxEx=$tot['maxEx'];
																				$totaux=getTotaux($elv['matrEleve'],  $_SESSION['ecole']);
																				foreach($totaux as $tot){
																					$pourcentage=getPourcentage($elv['matrEleve'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
																					foreach($pourcentage as $pourc){
																						if($_GET['fperiode']=="p1"){
																							echo round($pourc['Pourc1']*100/$maxP,2)."%";
																						}else if($_GET['fperiode']=="p2"){
																							echo round($pourc['Pourc2']*100/$maxP,2)."%";
																						}else if($_GET['fperiode']=="p3"){
																							echo round($pourc['Pourc3']*100/$maxP,2)."%";
																						}else if($_GET['fperiode']=="p4"){
																							echo round($pourc['Pourc4']*100/$maxP,2)."%";
																						}else if($_GET['fperiode']=="ex1"){
																							round($pourc['PourcEX1']*100/$maxEx,2)."%";
																						}else if($_GET['fperiode']=="ex2"){
																							round($pourc['PourcEX2']*100/$maxEx,2)."%";
																						}
																					}
																				}
																			?></td>
																			<td><?php  ?></td>
																			<td ><i class="fa fa-angle-double-right "></i><?php  ?></td>
																		</tr>
																<?php
														$i++;
														}
													}
													?>
													</tbody>
													</table>
												</div>
												<!-- /.table-responsive -->
											</div>
											<!-- /.panel-body -->
										</div>
										<!-- /.panel -->
									</div>
									<div class="modal-footer">						
										
									</div>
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
include("bas_admin.php");
?>
