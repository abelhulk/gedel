<?php require_once __DIR__ . '/mysql_compat.php'; ?><!-- Enregistrement des élèves -->

<div class="modal fade " id="eleve" style="top:25px; overflow: auto; " tabindex="-1" role="dialog" target="#eleve" aria-labelledby="#eleve" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Nouveau élève </h4> 
			</div>
			<div class="modal-body" style="height: 450px; overflow-y: auto;">
				<table class="table table-striped">
					<tr>
						<td><label for="matr" >Matricule : </label></td>
						<td><input type=text id="matr" name="matrEleve" placeholder="Entrez le N° matricule"  class="form-control" title="Entrez le  N° matricule" data-toggle="tooltip" required /></td>
					</tr>
					<tr>
						<td><label for="idClasse" >Classe : </label></td>
						<td><select name="idClasse" cols="8" class="form-control">
							<option value="1">---------------------- </option>
							<?php 
								$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl[0];?>"><?php echo $cl[1];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="nom" >Nom : </label></td>
						<td><input type=text id="nom" name="nomEleve" placeholder="Entrez le nom"  class="form-control" title="Entrez le nom" data-toggle="tooltip" required/></td>
					</tr>
					<tr>
						<td><label for="pnom" >Post-nom : </label></td>
						<td><input type=text id="pnom" name="postnomEleve" placeholder="Entrez le postnom"  class="form-control" title="Entrez le postnom" data-toggle="tooltip" required/></td>
					</tr>
					<tr>
						<td><label for="prnom" >Prénom : </label></td>
						<td><input type=text id="prnom" name="prenomEleve" placeholder="Entrez le prenom"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="sexe" >Sexe : </label></td>
						<td>
						<select name="sexeEleve" id="sexe"  class="form-control">
							<option value="" selected>------------------------- </option>
							<option value="M" selected>Masculin</option>
							<option value="F" selected>Féminin</option>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="lNaiss" >Né à : </label></td>
						<td><input type=text id="lNaiss" name="lieuNaissEleve" placeholder="Entrez le lieu de naissance"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="dateNaiss" >Date </label></td>
						<td><input type="text" id="dateNaiss" name="dateNaissEleve" id="dateNaissEleve" placeholder="Entrez la date de naissance :<?php echo date('d/m/Y');?>"  value="<?php echo date('d/m/Y');?>" class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="adr" >Adresse :</label></td>
						<td><textarea  id="adr" name="adresse" class="form-control"> adresse</textarea></td>
					</tr>
					<tr>
						<td><label for="avatar" >Image : </label></td>
						<td><input type="file" id="avatar" name="avatar" class="btn btn-primary" accept="images/*" /></td>
					</tr>
					</table>
			</div>	
			<div class="modal-footer">
				<div class="form-group">
					<button type="submit" id="btnSave" name="saveEleve" class="btn btn-primary"><span class="fa fa-save" data-dismiss="modal"></span>   Enregistrer</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>

<!-- Inscription des élèves -->

<div class="modal fade " id="InscrirEleve" style="top:25px; overflow: auto; " tabindex="-1" role="dialog" target="#eleve" aria-labelledby="#InscrirEleve" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Inscrire un élève </h4> 
			</div>
			<div class="modal-body" style="overflow-y: auto;">
				<table class="table table-striped">
					<tr>
						<td><label for="dateInscription" >Date Inscription </label></td>
						<td><input type="text" id="dateInscription" name="dateInscription" placeholder="Entrez la date d'inscription :<?php echo date('d/m/Y');?>"  value="<?php echo date('d/m/Y');?>" class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="idEleve" >Elève : </label></td>
						<td><select name="idEleve" cols="8" class="form-control">
							<option value="1"> ---------------------- </option>
							<?php 
								$eleves=getEleves();
								foreach($eleves as $el)
								{ ?>
								<option value="<?php echo $el[0];?>"><?php echo $el['nomEleve'].' '.$el['postnomEleve'];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="matrEleve" >Matricule attribué</label></td>
						<td><input type="text" id="matrEleve" name="matrEleve" placeholder="Entrez le matricule"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="idClasse" >Classe : </label></td>
						<td><select name="idClasse" cols="8" class="form-control">
							<option value="1">---------------------- </option>
							<?php 
								$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl[0];?>"><?php echo $cl[1];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					</table>
			</div>	
			<div class="modal-footer">
				<div class="form-group">
					<button type="submit" id="btnSave" name="inscrirEleve" class="btn btn-primary"><span class="fa fa-save" data-dismiss="modal"></span>   Enregistrer</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>
		<script type="text/javascript">
		/*
			var eleve = document.getElementById('eleve');
			window.onclick = function ( event ){
				if( event.relatedTarget == eleve){
					eleve.style.display ="none";
					alert('One');
				}else{
					//alert('Two');
					alert(event.target+' '+event.relatedTarget+' '+eleve);
					eleve.style.display = "block";
					eleve.style.backdrop = "static";
				}
			}
		*/
		</script>

<!-- Formulaire enseignant -->

<div class="modal fade " id="enseignant" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#enseignant" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Nouveau enseignant </h4> 
			</div>
			<div class="modal-body" style="height: 450px; overflow-y: auto;">
				<table class="table table-striped">
					<tr>
						<td><label for="matr" >Matricule : </label></td>
						<td><input type=text id="matr" name="matrEnseignant" placeholder="Entrez le N° matricule"  class="form-control" title="Entrez le  N° matricule" data-toggle="tooltip" required/></td>
					</tr>
					<tr>
						<td><label for="nom" >Nom : </label></td>
						<td><input type=text id="nom" name="nomEnseignant" placeholder="Entrez le nom"  class="form-control" title="Entrez le nom" data-toggle="tooltip" required /></td>
					</tr>
					<tr>
						<td><label for="pnom" >Post-nom : </label></td>
						<td><input type=text id="pnom" name="postnomEnseignant" placeholder="Entrez le postnom"  class="form-control" title="Entrez le postnom" data-toggle="tooltip" required/></td>
					</tr>
					<tr>
						<td><label for="prnom" >Prénom : </label></td>
						<td><input type=text id="prnom" name="prenomEnseignant" placeholder="Entrez le prenom"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="sexe" >Sexe : </label></td>
						<td>
						<select name="sexeEnseignant" id="sexe"  class="form-control">
							<option value="" selected>------------------------- </option>
							<option value="M" >Masculin</option>
							<option value="F" >Féminin</option>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="lNaiss" >Né à : </label></td>
						<td><input type=text id="lNaiss" name="lieuNaissEnseignant" placeholder="Entrez le lieu de naissance"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="dateNaiss" >Date </label></td>
						<td><input type="text" id="dateNaiss" name="dateNaissEnseignant" placeholder="Entrez la date de naissance"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="gradeEnseignant" >Grade : </label></td>
						<td><select name="gradeEnseignant" cols="8" class="form-control">
							<option value="" selected>------------------------- </option>
							<option value="D6"> Diplômé</option>
							<option value="G3"> Gradué</option>
							<option value="L2"> Licencié</option>
							<option value="Autres"> Autres</option>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="login" >Login :</label></td>
						<td><input type="text" id="login" name="login" placeholder="Entrez le login"  class="form-control" required/></td>
					</tr>					
					<tr>
						<td><label for="passe" >Mot de passe :</label></td>
						<td><input type="text" id="passe" name="passe" placeholder="Entrez le mot de passe"  class="form-control" required/></td>
					</tr>
					<tr>
						<td><label for="avatar" >Image : </label></td>
						<td><input type="file" id="avatar" name="avatar" class="btn btn-primary" accept="images/*" /></td>
					</tr>
					</table>
			</div>	
			<div class="modal-footer">
				<div class="form-group">
					<button type="submit" id="btnSave" name="saveEnseignant" class="btn btn-primary"><span class="fa fa-save" data-dismiss="modal"></span>   Enregistrer</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>

<!-- Formulaire Titulaires -->
<div class="modal fade " id="titulaire" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#titulaire" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Affectation des titulaires</h4> 
			</div>
			<div class="modal-body">
				<table class="table table-striped">
					
					<tr>
						<td><label for="enseignant" >Enseignant : </label></td>
						<td>
						<select name="matrEnseignant" id="enseignant"  class="form-control" required>
							<option value="" selected> Choix de l'enseignant  </option>
							<?php 
								$enseignants=getEnseignantsByIdEcole($_SESSION['ecole']);
								foreach($enseignants as $ens)
								{ ?>
								<option value="<?php echo $ens['matrEnseignant'];?>"><?php echo $ens['nomEnseignant']."  ".$ens['postnomEnseignant'] ;?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="idClasse" >Classe : </label></td>
						<td><select name="idClasse" cols="8" class="form-control" required>
							<option value="1"> Choix de l'école </option>
							<?php 
								$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl[0];?>"><?php echo $cl[1];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					</table>
			</div>	
			<div class="modal-footer">
				<div class="form-group">
					<button type=submit id="save" name="saveTitulaire" value="Affecter" class="btn btn-success">
							<i class="fa fa-thumb-tack"></i> Affecter </button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>

<!-- Formulaire d ajout des cours -->
<div class="modal fade " id="cours" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#courss" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Nouveau cours !</h4> 
			</div>
			<div class="modal-body">
				<table class="table table-striped">
					<tr>
						<td><label for="intitule" >Intitulé : </label></td>
						<td><input type="text" id="intitule" name="intitule" class="form-control" placeholder="Entrez l'intitulé du cours" /></td>
					</tr>
					<tr>
						<td><label for="maxP" >Maximum période : </label></td>
						<td><input type="number" id="maxP" name="maxPeriode" class="form-control" placeholder="Entrez le max de la période" /></td>
					</tr>
					<tr>
						<td><label for="maxE" >Maximum exam : </label></td>
						<td><input type="number" id="maxE" name="maxExamen" class="form-control" placeholder="Entrez le max de l'exam" /></td>
					</tr>
					<tr>
						<td><label for="idClasse" >Classe : </label></td>
						<td><select name="idClasse" cols="8" class="form-control" required>
							<option value="1"> ----------------------------------- </option>
							<?php 
								$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl['idClasse'];?>"><?php echo $cl['intitule'];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="enseignant" >Enseignant : </label></td>
						<td>
						<select name="matrEnseignant" id="enseignant"  class="form-control" required>
							<option value="" selected>----------------------------------- </option>
							<?php 
								$enseignants=getEnseignants();
								foreach($enseignants as $ens)
								{ ?>
								<option value="<?php echo $ens['matrEnseignant'];?>"><?php echo $ens['nomEnseignant']."  ".$ens['postnomEnseignant'] ;?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					</table>
			</div>
			<div class="modal-footer">
				<div class="form-group">
					<button type="submit" id="btnSave" name="saveCours" class="btn btn-primary"><span class="fa fa-save" data-dismiss="modal"></span>   Enregistrer</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>

<!-- Formulaire affectation des cours -->
<div class="modal fade " id="affectercours" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#affectercours" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-green"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Nouveau cours !</h4> 
			</div>
			<div class="modal-body">
				<table class="table table-striped">
					<tr>
						<td><label for="cours" >Cours à enseigner : </label></td>
						<td>
							<select id="cours" name="idCours" cols="8" class="form-control" required>
							<option value="1"> ----------------------------------- </option>
							<?php 
								$cours=getCours();
								foreach($cours as $crs)
								{ ?>
								<option value="<?php echo $crs['idCours'];?>"><?php echo $crs['intitule'];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="maxP" >Maximum période : </label></td>
						<td><input type="number" id="maxP" name="maxPeriode" class="form-control" placeholder="Entrez le max de la période" /></td>
					</tr>
					<tr>
						<td><label for="maxE" >Maximum exam : </label></td>
						<td><input type="number" id="maxE" name="maxExamen" class="form-control" placeholder="Entrez le max de l'exam" /></td>
					</tr>
					<tr>
						<td><label for="idClasse" >Classe : </label></td>
						<td><select name="idClasse" cols="8" class="form-control" required>
							<option value="1"> ----------------------------------- </option>
							<?php 
								$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl['idClasse'];?>"><?php echo $cl['intitule'];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="enseignant" >Enseignant : </label></td>
						<td>
						<select name="matrEnseignant" id="enseignant"  class="form-control" required>
							<option value="" selected>----------------------------------- </option>
							<?php 
								$enseignants=getEnseignants();
								foreach($enseignants as $ens)
								{ ?>
								<option value="<?php echo $ens['matrEnseignant'];?>"><?php echo $ens['nomEnseignant']."  ".$ens['postnomEnseignant'] ;?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					</table>
			</div>
			<div class="modal-footer">
				<div class="form-group">
					<button type="submit" id="btnSave" name="affecterCours" class="btn btn-primary"><span class="fa fa-save" data-dismiss="modal"></span>   Enregistrer</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>


<!-- Formulaire Classes -->
<div class="modal fade " id="classe" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#classe" aria-hidden="false">  
	<div class="modal-dialog ">
		<div class="modal-content panel-green">
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Nouvelle classe !
					</h4> 
			</div>
			<div class="modal-body">
				<table class="table table-striped">
					<tr>
						<td><label for="intitule" >Intitulé : </label></td>
						<td><input type="text" id="intitule" name="intitule" class="form-control" placeholder="Entrez l'intitulé du classe" /></td>
					</tr>
					<tr>
						<td><label for="section" >Section : </label></td>
						<td><input type="text" id="section" name="section" class="form-control" placeholder="Entrez la section Exemple : C.O ou H.P ou BC ou CI" /></td>
					</tr>					
				</table>
			</div>	
			<div class="modal-footer">
				<div class="form-group">
					<button type=submit id="save" name="saveClasse" value="Save" class="btn btn-success">
							<i class="fa fa-save"></i> Enregistrer </button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>
<!-- Formulaire ajout Classes existante -->
<div class="modal fade " id="classeExistante" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#classeExistante" aria-hidden="false">  
	<div class="modal-dialog ">
		<div class="modal-content panel-green">
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Ajouter la classe !
					</h4> 
			</div>
			<div class="modal-body">
				<table class="table table-striped">
					<tr>
						<td><select name="classe" cols="8" class="form-control" required>
							<option value="1"> Choix de la classe </option>
							<?php 
								$classes=getClasses();
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl['idClasse'];?>"><?php echo $cl['intitule'];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
				</table>
			</div>	
			<div class="modal-footer">
				<div class="form-group">
					<button type=submit id="save" name="selectClasse" value="Save" class="btn btn-success">
							<i class="fa fa-save"></i> Ajouter la sélection </button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</div></form>
</div>
<?php
	function enregistrer(){
		if(isset($_POST['saveEleve'])){
			
			$matrEleve = mysql_real_escape_string($_POST['matrEleve']);
			$idClasse = mysql_real_escape_string($_POST['idClasse']);
			$idEcole = $_SESSION['ecole'];
			$anneeScolaire = $_SESSION['anneeEncours'];
			$nomEleve = mysql_real_escape_string($_POST['nomEleve']);
			$postnomEleve = mysql_real_escape_string($_POST['postnomEleve']);
			$prenomEleve = mysql_real_escape_string($_POST['prenomEleve']);
			$sexeEleve = mysql_real_escape_string($_POST['sexeEleve']);
			$lieuNaissEleve = mysql_real_escape_string($_POST['lieuNaissEleve']);
			$dateNaiss = mysql_real_escape_string($_POST['dateNaissEleve']);
			$adresse = mysql_real_escape_string($_POST['adresse']);
			$avatar = uploadAvatar($_FILES['avatar']);
			// gestion date
			$d=explode("/",$dateNaiss);
			$date=$d[2]."/".$d[1]."/".$d[0];
			$dateNaissEleve=$date;
			// end gestion date
				if($_POST['nomEleve']!="" && $_POST['matrEleve']!="" && $_POST['idClasse']!="" && $_POST['postnomEleve']!=""){
					$rep = setEleve($nomEleve, $postnomEleve, $prenomEleve, $sexeEleve, $lieuNaissEleve, $dateNaissEleve, $avatar, $adresse, $matrEleve, $idClasse);
					
					$cnx=connex();
					$eleveInscrit=$cnx->query("SELECT * FROM eleves ORDER BY eleves.idEleve DESC LIMIT 1");
					$eleve=$eleveInscrit->fetch();
					$elv=$eleve['idEleve'];
					
					$rep2=inscrirEleve($matrEleve, $elv, $idClasse, $idEcole, $anneeScolaire);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok" && $rep2 =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?> <br> <?php echo $rep2;?> 
				</div>
			<?php
			}
		}
		// Inscription de l élève
		
		if(isset($_POST['inscrirEleve'])){
			$idEleve = mysql_real_escape_string($_POST['idEleve']);
			$matrEleve = mysql_real_escape_string($_POST['matrEleve']);
			$idClasse = mysql_real_escape_string($_POST['idClasse']);
			$idEcole = $_SESSION['ecole'];
			$anneeScolaire = $_SESSION['anneeEncours'];

				if($_POST['idEleve']!="" && $_POST['matrEleve']!="" && $_POST['idClasse']!=""){
					$rep = inscrirEleve($matrEleve, $idEleve, $idClasse, $idEcole, $anneeScolaire);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
		
		// Fin inscription
	
		if(isset($_POST['saveEnseignant'])){
			$matrEnseignant = mysql_real_escape_string($_POST['matrEnseignant']);
			$nomEnseignant = mysql_real_escape_string($_POST['nomEnseignant']);
			$postnomEnseignant = mysql_real_escape_string($_POST['postnomEnseignant']);
			$prenomEnseignant = mysql_real_escape_string($_POST['prenomEnseignant']);
			$sexeEnseignant = mysql_real_escape_string($_POST['sexeEnseignant']);
			$lieuNaissEnseignant = mysql_real_escape_string($_POST['lieuNaissEnseignant']);
			$dateNaiss = mysql_real_escape_string($_POST['dateNaissEnseignant']);
			
			$gradeEnseignant = mysql_real_escape_string($_POST['gradeEnseignant']);
			$login = mysql_real_escape_string($_POST['login']);
			$passe = mysql_real_escape_string($_POST['passe']);
			$idEcole = $_SESSION['ecole'];
			$avatar = uploadAvatar($_FILES['avatar']);
			// gestion date
			$d=explode("/",$dateNaiss);
			$date=$d[2]."/".$d[1]."/".$d[0];
			$dateNaissEnseignant = $date;
			// end gestion date
				if($_POST['matrEnseignant']!="" && $_POST['nomEnseignant']!="" && $_POST['login']!="" && $_POST['passe']!=""){
					$rep = setEnseignants($matrEnseignant, $nomEnseignant, $postnomEnseignant, $prenomEnseignant, $sexeEnseignant, $lieuNaissEnseignant, $dateNaissEnseignant, $gradeEnseignant, $login, $passe, $avatar, $idEcole);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
		if(isset($_POST['saveTitulaire'])){
			$matrEnseignant = mysql_real_escape_string($_POST['matrEnseignant']);
			$idClasse = mysql_real_escape_string($_POST['idClasse']);
			$idEcole = $_SESSION['ecole'];
			
				if($_POST['matrEnseignant']!="" && $_POST['idClasse']!=""){
					$rep = setTitulaire($matrEnseignant, $idClasse, $_SESSION['ecole'], $_SESSION['anneeEncours']);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
	
	if(isset($_POST['saveClasse'])){
			$intitule = mysql_real_escape_string($_POST['intitule']);
			$section = mysql_real_escape_string($_POST['section']);
			$idEcole = $_SESSION['ecole'];
			
				if($_POST['intitule']!=""){
					$exec = setClasse($intitule, $section);
					
					$cnx=connex();
					$query=$cnx->query("SELECT * FROM classes ORDER BY classes.idClasse DESC LIMIT 1");
					$classe=$query->fetch();
					$cl=$classe['idClasse'];
					
					 $aff=affecterClasse($cl, $_SESSION['ecole'], $_SESSION['anneeEncours']);
					$rep="ok";
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
	if(isset($_POST['selectClasse'])){
			$classe = mysql_real_escape_string($_POST['classe']);			
				if($_POST['classe']!=""){
					 $aff=affecterClasse($classe, $_SESSION['ecole'], $_SESSION['anneeEncours']);
					$rep="ok";
				}else{
					$rep = "Veuillez sélectionner la classe";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
	
	if(isset($_POST['saveCours'])){
			$intitule = mysql_real_escape_string($_POST['intitule']);
			
			$matrEnseignant = mysql_real_escape_string($_POST['matrEnseignant']);
			$idClasse = mysql_real_escape_string($_POST['idClasse']);
			$maxPeriode = mysql_real_escape_string($_POST['maxPeriode']);
			$maxExamen = mysql_real_escape_string($_POST['maxExamen']);
			$anneescolaire= $_SESSION['anneeEncours'];
			$idEcole = $_SESSION['ecole'];
			
				if($_POST['intitule']!="" && $_POST['matrEnseignant']!=""  && $_POST['idClasse']!="" ){
					$rep =  setCours($intitule);
					
					$cnx=connex();
					$query=$cnx->query("SELECT * FROM cours ORDER BY idCours DESC LIMIT 1");
					$cours=$query->fetch();
					$idCours=$cours['idCours'];
					
					$rep2 =  affecterCours($idCours, $maxPeriode, $maxExamen, $matrEnseignant, $idClasse, $idEcole, $anneescolaire);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
		
		if(isset($_POST['affecterCours'])){
			$matrEnseignant = mysql_real_escape_string($_POST['matrEnseignant']);
			$idClasse = mysql_real_escape_string($_POST['idClasse']);
			$idCours= mysql_real_escape_string($_POST['idCours']);
			$maxPeriode = mysql_real_escape_string($_POST['maxPeriode']);
			$maxExamen = mysql_real_escape_string($_POST['maxExamen']);
			$anneescolaire= $_SESSION['anneeEncours'];
			$idEcole = $_SESSION['ecole'];
			
				if($_POST['matrEnseignant']!="" && $_POST['idCours']!="" && $_POST['idClasse']!=""){
					$rep =  affecterCours($idCours, $maxPeriode, $maxExamen, $matrEnseignant, $idClasse, $idEcole, $anneescolaire);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Enregistrement avec succes
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
			}
		}
	}
	?>