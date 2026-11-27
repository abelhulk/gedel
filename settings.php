<?php 
require_once __DIR__ . '/mysql_compat.php';
$active="profil";
$titre = "Profil";
$active="responsable";
include("haut_responsable.php");
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("col_gauche_respo.php");
include("upLoadAvatar.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();
include("formulaires.php");
if(isset($_GET['id'])){
$id = $_GET['id'];
}else{
	$id=0;
	if(isset($_SESSION['idpalmares'])){
		$id = $_SESSION['idpalmares'];
	}
}

$cv = getCV($id);
$ecole= getInfoEcole($_SESSION['ecole']);
$responsable= getResponsableByIdEcole($_SESSION['ecole']);

?>  

            <!-- /.navbar-static-side -->
        </nav>
        <body onload="document.getElementById('editBoxEcole').style.display='none';">

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="page-header"><br><i class="fa fa-user fa-fw"></i>Paramètres
					</h2>
					<?php enregistrer(); ?>
                </div>
                <!-- /.col-lg-12 -->
            </div>
  
            <div class="row">
                <div class="col-lg-12">
					<div class="col-lg-9">
						<div class="panel panel-green" id="dip">
							<div class="panel-heading">
								<i class="fa fa-clock-o fa-graduation-cap"></i> Informations de votre école
							</div>
							<!-- /.panel-heading -->
							<div class="panel-body">
								 <div class="col-lg-12">
									<div>
											<div class="col-lg-5">
												<img width="200" src="<?php echo $ecole['logo'];?>"/>
											<a href="#upload" data-toggle="modal" class="btn btn-outline btn-success">Modifier</a></div>
									<div class="col-lg-7">
								
									<table style="height:200px;">
									<tr>
										<th>Désignation </th><td> : <?php echo $ecole['designationEcole'];?></td>
									</tr>
									<tr>
										<th>B.P</th><td> : <?php echo $ecole['boitePostale'];?></td>
									</tr>
									<tr>
										<th>Téléphone </th><td> : <?php echo $ecole['phone'];?><i class="fa fa-phone-square"></i></td>
									</tr>
									<tr>
										<th>E-mail </th><td> : <?php echo $ecole['email'];?></td>
									</tr>
									<tr>
										<th>Dévise </th><td> : <?php echo stripcslashes($ecole['slogan']);?></td>
									</tr>
									</table>
									<input type="button" onclick="document.getElementById('editBoxEcole').style.display='block';" class="btn btn-outline btn-success" value="Modifier" />
									</div>
									</div>
								 </div>
							</div>
							<!-- /.panel-body -->
							<!-- /.panel -->
						</div>
						<!-- /.panel -->
					</div>
							<!-- Modification de l école -->
								<div id="editBoxEcole" class="editBox" style="top: 70px; left:35%; text-align:left; width:400px; display:none;" >
									<div class="modal-content panel-green"> 
												<div class="panel-heading">
													<form method="POST" action="#" enctype="multipart/form-data">
														<h4 class="modal-title" id="depart">Modification des informations </h4> 
												</div>
												<div class="modal-body">
													<form action="#" method="POST" name="modEcole" class="well" enctype="multipart/form-data" >
												<div class="form-group">
												NATURE DE L'ECOLE :
													<select class="form-control" name="coffesionReligieuse">
						   
													  <option value="<?php echo $ecole['coffesionReligieuse'];?>" selected><?php echo $ecole['coffesionReligieuse'];?></option>
													  <option value="catholique">Catholique</option>
													  <option value="protestante">Protestante</option>
													  <option value="kimbaguiste">Kimbaguiste</option>
													  <option value="anglicane">Anglicane</option>
													  <option value="adventiste">Adventiste</option>
													  <option value="privee">Privée</option>
													  <option value="privee agree">Privée agrée</option>
													  <option value="publique">Publique</option>
													  <option value="autres">Autres !</option>
												  </select>
												</div>
												<div class="form-group">
													<input id="inputName" type="text" value="<?php echo $ecole['designationEcole'];?>" name="designationEcole" placeholder="Nom de l'école (*)" class="form-control" />
												</div>
												<div class="form-group">
													<input id="inputId" type="hidden" value="<?php echo $ecole['codeEcole'];?>" name="idEcole" /></div>
													<input id="inputCompany" type="text" value="<?php echo $ecole['boitePostale'];?>" title="B.P est exigée" name="boitePostale" placeholder="Boite postale (*)" class="form-control" /></div>
												<div class="form-group">
													<input id="inputEmail" type="text" value="<?php echo $ecole['email'];?>" name="email" placeholder="E-mail (*)" class="form-control" /></div>
												<div class="form-group">
													<input id="inputPhone" type="text" value="<?php echo $ecole['phone'];?>" name="phone" placeholder="Phone" class="form-control" /></div>
												<div class="form-group">
													<input id="inputIncludeFile" type="file" name="imagefile" placeholder="Inlcude some file" class="btn btn-primary" /></div>
												<div class="form-group">
													<textarea rows="3" name="slogan" placeholder="Votre slogan ou votre devise" class="form-control" ><?php echo $ecole['slogan'];?></textarea></div>
											</div>	
											<div class="modal-footer">
												<div class="form-group">
													<button type=submit id="save" name="editEcole" value="Affecter" class="btn btn-success">
															<i class="fa fa-thumb-tack"></i> Affecter </button>
													<button type="button" class="btn btn-danger" onclick="document.getElementById('editBoxEcole').style.display='none';"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
												</div>
											</div>
										</div>
									</form>
							</div>
				<div class="col-lg-9">
					<div class="panel panel-green" id="dip">
                        <div class="panel-heading">
                            <i class="fa fa-clock-o fa-graduation-cap"></i> Information sur les classes
						</div>
                        <!-- /.panel-heading -->
						<div class="panel-body">
							<div class="panel-group" id="accordion">
							
						<?php
							$classes=getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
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
                                            <?php echo $i; ?>  :  <a style="color: white;" onclick="document.getElementById('editBox<?php echo $i; ?>').style.display='none';" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $i; ?>"><?php echo $cl[1]; ?> :  <?php echo countElevesClasse($_SESSION['ecole'],$cl[0]); ?>  Elèves inscrits dans cette classe <i class="fa fa-chevron-down fa-fw"></i> </a>
                                        </h4>
                                    </div>
                                    <div id="collapse<?php echo $i; ?>" class="panel-collapse collapse" <?php  /* if($i==1){ echo 'class="panel-collapse collapse in"'; }else{  echo 'class="panel-collapse collapse"'; }*/?> >
                                        <div class="panel-body">
												<ul class="nav nav-pills">
													<li class="active"><a href="#titulaire-pills<?php echo $i; ?>" data-toggle="tab">Titulaire </a>
													</li>
													<li class=""><a href="#cours-pills<?php echo $i; ?>" data-toggle="tab">Les cours enseignés </a></li>
												</ul>
												<div class="tab-content">
													<div class="tab-pane fade active in" id="titulaire-pills<?php echo $i; ?>">
														<?php 
															$titulaire= getTitulaireByEcoleByClasse($_SESSION['ecole'], $cl[0],$_SESSION['anneeEncours']);
															while($donnees=$titulaire->fetch(PDO::FETCH_ASSOC)){
																?> 
																	<div class="col-lg-12">
																		<div>
																				<div class="col-lg-5">
																					<img width="200" src="<?php echo $donnees['urlAvatarEnse'];?>"/>
																				</div>
																		<div class="col-lg-7">
																	
																		<table style="height:200px;">
																		<tr>
																			<th>Nom </th><td> : <?php echo $donnees['nomEnseignant'];?></td>
																		</tr>
																		<tr>
																			<th>Postnom </th><td> : <?php echo $donnees['postnomEnseignant'];?></td>
																		</tr>
																		<tr>
																			<th>Prénom </th><td> : <?php echo $donnees['prenomEnseignant'];?></td>
																		</tr>
																		<tr>
																			<th>Grade </th><td> : <?php echo $donnees['gradeEnseignant'];?></td>
																		</tr>
																		</table>
																		<input type="button" onclick="document.getElementById('editBox<?php echo $i; ?>').style.display='block';" class="btn btn-outline btn-success" value="Modifier"/> 
																	</div>
																</div>
															 </div>
																		
																<div id="editBox<?php echo $i; ?>" class="editBox" style="top: 70px; left:35%; text-align:left; width:400px; display='none';" >
																		<div class="modal-content panel-green"> 
																					<div class="panel-heading">
																						<form method="POST" action="#" enctype="multipart/form-data">
																							<h4 class="modal-title" id="depart">Modification du titulaire</h4> 
																					</div>
																					<div class="modal-body">
																						<table class="table table-striped">
																							<input type="hidden" id="idTitulaire" name="idTitulaire" value="<?php echo $donnees['idTitulaire'];?>" />
																							<tr>
																								<td><label for="enseignant" >Enseignant : </label></td>
																								<td>
																								<select name="matrEnseignant" id="enseignant"  class="form-control" required>
																									<option value="" selected>----------------------------------- </option>
																									<?php 
																										$enseignants=getEnseignantsByIdEcole($_SESSION['ecole']);
																										foreach($enseignants as $ens){
																											if($donnees['matrEnseignant']==$ens['matrEnseignant']){
																												?>
																												<option value="<?php echo $ens['matrEnseignant'];?>" selected><?php echo $ens['nomEnseignant']."  ".$ens['postnomEnseignant'] ;?></option>
																											<?php
																											}
																										 ?>
																										<option value="<?php echo $ens['matrEnseignant'];?>"><?php echo $ens['nomEnseignant']."  ".$ens['postnomEnseignant'] ;?></option>
																									<?php }  ?>
																								</select>
																								</td>
																							</tr>
																							</table>
																					</div>	
																					<div class="modal-footer">
																						<div class="form-group">
																							<button type=submit id="save" name="editTitulaire" value="Affecter" class="btn btn-success">
																									<i class="fa fa-thumb-tack"></i> Affecter </button>
																							<button type="button" class="btn btn-danger" onclick="document.getElementById('editBox<?php echo $i; ?>').style.display='none';"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
																						</div>
																					</div>
																				</div>
																			</form>
																</div>
													<?php 
															}
														 ?> 
													</div>
													<div class="tab-pane fade" id="cours-pills<?php echo $i; ?>">
														<div class="col-lg-12">
															<table style="height:200px;" class="table table-striped table-bordered table-hover">
																<tr>
																	<th># </th>
																	<th>Cours</th>
																	<th>Enseignant</th>
																</tr>
																<?php 
																	$cours= getCoursByIdClasseByIdEcole($cl['idClasse'], $_SESSION['ecole']);
																	$j=1;
																	while($donnees=$cours->fetch(PDO::FETCH_ASSOC)){
																		?> 
																				
																				<tr>
																					<th><?php echo $j;?></th>
																					<td><?php echo $donnees['intitule'];?></td>
																					<td><?php echo getEnseignantByMatr($donnees['matrEnseignant']);?></td>
																				</tr>
																				
																		<?php 
																		$j++;
																	}
																 ?>
															</table>
														</div>
													</div>
												</div>
											</div>
									</div>
								</div>
						<?php
							$i++;
							}
						?>	
                            </div>
                        </div>
                        <!-- /.panel-body -->
					<!-- /.panel -->
                    </div>
					<div class="col-lg-12">
						<div class="panel panel-green" id="dip">
							<div class="panel-heading">
								<i class="fa fa-clock-o fa-graduation-cap"></i> Les enseignants
							</div>
							<!-- /.panel-heading -->
							<div class="panel-body">
							<?php
								if(!isset($_GET['edition'])){
									?>
										<div class="table-responsive table-striped table-bordered table-hover">
										<table class="table col-lg-12"  id="myTable">
											<thead>
												<tr>
													<th>Num </th><th>Nom complet</th><th>Sexe</th><th>Grade</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$enseignants = getEnseignantsByIdEcole($_SESSION['ecole']);
												$i=1;
												while($ens =$enseignants->fetch(PDO::FETCH_ASSOC)){
												?>
												
												<tr>
													<td><?php echo $i;?></td><td><a href="user.php?id=<?php echo $ens['matrEnseignant'];?>"><?php echo $ens['nomEnseignant'] . " " . $ens['postnomEnseignant'] . " " . $ens['prenomEnseignant'];?></a></td><td><?php echo $ens['sexeEnseignant'];?></td><td><?php echo $ens['gradeEnseignant'];?></td>
												</tr>
												
												<?php
												$i++;
												}
												?>
											</tbody>
											
										</table>
										</div>
										<hr>
									<?php
									
								}
							?>
							
                        </div>
                        <!-- /.panel-body -->
							<!-- /.panel-body -->
							<!-- /.panel -->
						</div>
						<!-- /.panel -->
					</div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-8 -->
				
				
				
				
	</div>
	<!-- /.row -->
</div>
<!-- /#page-wrapper -->

			<div id="divRespo" class="editBox" style="top:100px; right:0%; text-align:left; width:290px;">
									<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('divRespo').style.display='none';" style="float:right; font-size: 11px; border-radius: 20px;">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="fa fa-bell fa-fw"></i> GESTION DE L'ECOLE  en <?php echo $_SESSION['anneeEncours'];?>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
							<?php 
							
								while($donnees=$responsable->fetch(PDO::FETCH_ASSOC)){ ?>
									<div class="col-lg-12 col-md-12">
									<div class="panel panel-green">
										<div class="panel-heading">
											<div class="row">
												<div class="col-xs-4">
													<i class="fa fa-user fa-5x"></i>
												</div>
												<div class="col-xs-8 text-right">
													<div class="huge"></div>
													<div>Dirigeants!</div>
												</div>
											</div>
										</div>
										
										<div class="panel-body">
											Nom : <?php echo $donnees['nomResponsable']." ".$donnees['postnomResponsable'];?><br>
											Fonction : <?php echo $donnees['fonction'];?><br>
											Service : <?php echo $donnees['service'];?><br>
											Grade : <?php echo $donnees['grade'];?><br>
											Date début : <?php echo afficheDate($donnees['dateDebutFonction']);?><br>
											Date fin : <?php echo afficheDate($donnees['dateFinFonction']);?><br>
										</div>
										
										<a href="">
											<div class="panel-footer">
												<span class="pull-left">Voir Détails</span>
												<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
												<div class="clearfix"></div>
											</div>
										</a>
									</div>
								</div>
							<?php
							}
						?>
						</div>
				<!-- /.panel-body -->
			</div>
   
		</div>
		<!-- /.col-lg-4 -->
							</div>

<script>
	function getXMLHttpRequest() {
	var connectU = null;
	
	if (window.XMLHttpRequest || window.ActiveXObject) {
		if (window.ActiveXObject) {
			try {
				connectU = new ActiveXObject("Msxml2.XMLHTTP");
			} catch(e) {
				connectU = new ActiveXObject("Microsoft.XMLHTTP");
			}
		} else {
			connectU = new XMLHttpRequest(); 
		}
	} else {
		alert("Votre navigateur ne supporte pas l'objet XMLHTTPRequest...");
		return null;
	}
	
	return connectU;
}

	initSample();
	window.onload= function(){
		function createThumbnail(file) {
			var reader = new FileReader();
			reader.onload = function() {
				var imgElement = document.createElement('img');
				imgElement.style.maxWidth = '150px';
				imgElement.style.maxHeight = '150px';
				imgElement.src = this.result;
				prev.appendChild(imgElement);
			};
			reader.readAsDataURL(file);
		}
		allowedTypes = ['png', 'jpg', 'jpeg', 'gif'],
			fileInput = document.querySelector('#file'),
			progress = document.querySelector('#progress'),
			prev = document.querySelector('#prev');
			
		
		fileInput.onchange = function() {
			var files = this.files, filesLen = files.length, imgType;
			for (var i = 0 ; i < filesLen ; i++) {
				imgType = files[i].name.split('.');
				imgType = imgType[imgType.length - 1];
				if(allowedTypes.indexOf(imgType) != -1) {
					createThumbnail(files[i]);
				}
			}
			
			var xhr = getXMLHttpRequest();
			var cpt = 0;
			envoi(cpt);
			xhr.onreadystatechange = function() {
				if (xhr.readyState == 4 && (xhr.status == 200 || xhr.status == 0)) {
					cpt++;
					envoi(cpt);
					
					if(cpt==filesLen){
						alert("Téléchargement terminé hulk ");
					}
				}
			};
		
		function envoi(cpt){
			xhr.open('POST', 'upload.php');
			
			xhr.upload.onprogress = function(e) {
				 if (e.lengthComputable) {
				  var percentComplete = (e.loaded / e.total) * 100;
				  document.getElementById('pourc').innerText=percentComplete + '% uploaded';
				}
				progress.value = e.loaded;
				progress.max = e.total;
			};
						
			var form = new FormData();
			
			form.append('uploadFile', fileInput.files[cpt]);
			form.append("nom", "Groucho");
			form.append("numero", 123456);
			xhr.send(form);
			
		}	
		};
	};
	
</script>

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
<div class="modal fade " id="upload" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#upload" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-success"> 
					<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Modifier votre image </h4> 
						</div>
						<div class="modal-body">
						<form method="POST" action="traitement.php">
							<fieldset style="margin:auto;margin-left:20%;color:black;">
								<legend align="left"><h2>uploader...! :</h2></legend>
								<div id="prev"></div>
								<progress id="progress"></progress><span id="pourc"></span>
								<input type="file" name="une" id="file" multiple>
							</fieldset>
							
						</form>
							
						</div>	
				</div>
			</div>
		</div>

<?php
		if(isset($_POST['editTitulaire'])){
			$id = mysql_real_escape_string($_POST['idTitulaire']);
			$matrEnseignant = mysql_real_escape_string($_POST['matrEnseignant']);
			$idEcole = $_SESSION['ecole'];
			
				if($_POST['matrEnseignant']!=""){
					$rep = updateTitualire($matrEnseignant, $_SESSION['ecole'], $_SESSION['anneeEncours'], $id);
				}else{
					$rep = "Veuillez completer tous les champs nécessaires...";
				}
			if($rep =="ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Modification faite avec succès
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
	
			
			if(isset($_POST['editEcole'])){
				$codeerror="ok";
				// récupération des données
				$id=mysql_real_escape_string($_POST['idEcole']);
				$designationEcole=mysql_real_escape_string($_POST['designationEcole']);
				$boitePostale=mysql_real_escape_string($_POST['boitePostale']);
				$slogan=mysql_real_escape_string($_POST['slogan']);
				$coffesionReligieuse=mysql_real_escape_string($_POST['coffesionReligieuse']);
				$email=mysql_real_escape_string($_POST['email']);
				$phone=mysql_real_escape_string($_POST['phone']);
				
				if(!$_FILES['imagefile']){
					$avatar=$ecole['logo'];
				}else{
					$avatar=uploadAvatar($_FILES['imagefile']);
				}				
				if($avatar=="images/upload/user.png"){
					$avatar=$ecole['logo'];
				}
			
				// fin récupération
				if(empty($_POST['designationEcole']) || empty($_POST['boitePostale'])){
					$codeerror = "Veuillez completer tous les champs nécessaires du formulaire ! ";
				}else{
					$rep = updateEcole($designationEcole, $boitePostale, $slogan, $coffesionReligieuse, $email, $phone, $avatar, $id);
				}
				if($codeerror == "ok"){
					?>
						<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
							<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
							<i class="fa fa-check-circle"></i>Modification faite avec succès
						</div>
					<?php
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $codeerror ;?>
				</div>
			<?php
			}
		}
include("bas_admin.php");
?>
