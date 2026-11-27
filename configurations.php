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
$cnx= connex();
$ecole= getInfoEcole($_SESSION['ecole']);
$responsable= getResponsableByIdEcole($_SESSION['ecole']);

$config=getConfig($_SESSION['ecole']);
?>  

            <!-- /.navbar-static-side -->
        </nav>
        <body onload="document.getElementById('editBoxEcole').style.display='none';">

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="page-header"><br><i class="fa fa-gears  fa-fw"></i>CONFIGURATIONS DE   L'ECOLE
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
								<i class="fa fa-clock-o fa-graduation-cap"></i> Délais d'envoi de cotes
							</div>
							<!-- /.panel-heading -->
							<div class="panel-body">
								 <div class="col-lg-12">
									<div class="col-lg-7">
									<table style="height:200px; width:700px;">
									<tr>
										<th>Prémière période </th>
										<td>   : du<?php echo $config['dateDebutP1'];?></td>
										<td> au : <?php echo $config['dateFinP1'];?></td>
										
									</tr>
									<tr>
										<th>Deuxième période</th><td> : du <?php echo $config['dateDebutP2'];?></td>
												<td>  au : <?php echo $config['dateFinP2'];?></td>
												
									</tr>
									<tr>
										<th>Troisième période</th><td> : du <?php $config['dateDebutP3'];?></td>
											<td>  au : <?php echo $config['dateFinP3'];?></td>
											
									</tr>
									<tr>
										<th>Quatrième période</th><td> : du <?php echo $config['dateDebutP4'];?></td>
											<td>  au : <?php echo $config['dateFinP4'];?></td>
										
									</tr>
									<tr>
										<th>Examen 1 </th><td> : du <?php echo $config['dateDebutEx1'];?></td>
											<td>  au : <?php echo $config['dateFinEx1'];?></td>
											
									</tr>
									<tr>
										<th>Examen 2 </th><td> : du <?php echo $config['dateDebutEx2'];?></td>
											<td>  au : <?php echo $config['dateFinEx2'];?></td>
											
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
							<form action="#" method="POST" name="modEcole" class="well" enctype="multipart/form-data" >
								<div id="editBoxEcole" class="editBox" style="top: 68px; left:35%; text-align:left; width:450px; display:none;" >
									<div class="modal-content panel-green"> 
												<div class="panel-heading">
													<form method="POST" action="#" enctype="multipart/form-data">
														<h4 class="modal-title" id="depart">Modification des informations </h4> 
												</div>
												<div class="modal-body">
													<div class="table-responsive">
														<table class="table table-striped table-bordered table-hover">
															<thead>
																<tr class="success">
																	<th>Période</th>
																	<th>Date début</th>
																	<th>Date fin</th>
																</tr>
															</thead>
															<tbody>
																	<tr>
																		<td>
																			<input id="inputId" type="hidden" value="<?php echo $_SESSION['ecole'];?>" name="idEcole" />
																			Prémière période
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateDebutP1'];?>" title="B.P est exigée" name="dbP1" placeholder="Date P1" class="form-control" />
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateFinP1']?>" title="B.P est exigée" name="dfP1" placeholder="Date P1" class="form-control" />
																		</td>
																	</tr>
																	<tr>
																		<td>
																			Deuxième période
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateDebutP2'];?>" title="B.P est exigée" name="dbP2" placeholder="Date P1" class="form-control" />
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateFinP2']?>" title="B.P est exigée" name="dfP2" placeholder="Date P1" class="form-control" />
																		</td>
																	</tr>	
																	<tr>
																		<td>
																			Troisième période
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateDebutP3'];?>" title="B.P est exigée" name="dbP3" placeholder="Date P1" class="form-control" />
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateFinP3']?>" title="B.P est exigée" name="dfP3" placeholder="Date P1" class="form-control" />
																		</td>
																	</tr>
																	<tr>
																		<td>
																			Quatrème période
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateDebutP4'];?>" title="B.P est exigée" name="dbP4" placeholder="Date P1" class="form-control" />
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateFinP4']?>" title="B.P est exigée" name="dfP4" placeholder="Date P1" class="form-control" />
																		</td>
																	</tr>	
																	<tr>
																		<td>
																			Examen 1
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateDebutEx1'];?>" title="B.P est exigée" name="dbEx1" placeholder="Date P1" class="form-control" />
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateFinP4']?>" title="B.P est exigée" name="dfEx1" placeholder="Date P1" class="form-control" />
																		</td>
																	</tr>
																	<tr>
																		<td>
																			Examen 2
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateDebutEx1'];?>" title="B.P est exigée" name="dbEx2" placeholder="Date Ex2" class="form-control" />
																		</td>
																		<td>
																			<input id="inputCompany" type="text" value="<?php echo $config['dateFinEx1']?>" title="B.P est exigée" name="dfEx2" placeholder="Date Ex2" class="form-control" />
																		</td>
																	</tr>
																	<tr>
																		<td>Période en cours
																		<td>
																			<select name="periodeEncours" id="periodeEncours"  class="form-control" required>
																				<option value="<?php echo $config['periodeEncours']?>" selected> <?php echo $config['periodeEncours']?> </option>
																				<option value="periode1" > periode1 </option>
																				<option value="periode2" > periode2 </option>
																				<option value="periode3" > periode3 </option>
																				<option value="periode4" > periode4 </option>
																				<option value="examen1" > examen1 </option>
																				<option value="examen2" > examen2 </option>
																				
																			</select>
																		</td>
																	</tr>
														</tbody>
													</table>
												</div>
												<!-- /.table-responsive -->
									<div class="modal-footer">
											</div>	
											<div class="modal-footer">
												<div class="form-group">
													<button type=submit id="save" name="editDate" value="Affecter" class="btn btn-success">
															<i class="fa fa-thumb-tack"></i> Modifier </button>
													<button type="button" class="btn btn-danger" onclick="document.getElementById('editBoxEcole').style.display='none';"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
												</div>
											</div>
										</div>
									</div></div></form>
		
					<div class="col-lg-8">
						<div class="panel panel-green" id="dip">
							<div class="panel-heading">
								<i class="fa fa-clock-o fa-graduation-cap"></i> Les configurations du bulletin
							</div>
							<!-- /.panel-heading -->
							<div class="panel-body">
								<div class="table-responsive">
									<table class="table table-striped table-bordered table-hover">
										<thead>
										</thead>
										<tbody>
											<form action="#" method="POST" name="modInfoBulletin" class="well" enctype="multipart/form-data" >
												<tr class="success">
													<td>
														<input id="inputId" type="hidden" value="<?php echo $_SESSION['ecole'];?>" name="idEcole" />
														Style de police
													</td>
													<td>
														<input id="inputCompany" type="text" value="<?php echo $config['stylePolice'];?>" title="B.P est exigée" name="dbP1" placeholder="Date P1" class="form-control" />
													</td>
												</tr>
												<tr class="info">
													<td>
														Orientation
													</td>
													<td>
														<input id="inputCompany" type="text" value="<?php echo $config['formatBulletin'];?>" title="B.P est exigée" name="dbP1" placeholder="Date P1" class="form-control" />
													</td>
												</tr>
												<tr class="warning">
													<td>
														
													</td>
													<td>
														<button type=submit id="save" name="editInfoBulletin" value="Modifier" class="btn btn-success">
														<i class="fa fa-edit"></i> Modifier </button>
													</td>
												</tr>
											</form>
											</tbody>
										</table>
									</div>
									<!-- /.table-responsive -->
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
	
			
			if(isset($_POST['editDate'])){
				$codeerror="ok";
				// récupération des données
				$id=mysql_real_escape_string($_POST['idEcole']);
				$dbP1=mysql_real_escape_string($_POST['dbP1']);
				$dbP2=mysql_real_escape_string($_POST['dbP2']);
				$dbP3=mysql_real_escape_string($_POST['dbP3']);
				$dbP4=mysql_real_escape_string($_POST['dbP4']);
				$dbEx1=mysql_real_escape_string($_POST['dbEx1']);
				$dbEx2=mysql_real_escape_string($_POST['dbEx2']);
				
				$dfP1=mysql_real_escape_string($_POST['dfP1']);
				$dfP2=mysql_real_escape_string($_POST['dfP2']);
				$dfP3=mysql_real_escape_string($_POST['dfP3']);
				$dfP4=mysql_real_escape_string($_POST['dfP4']);
				$dfEx1=mysql_real_escape_string($_POST['dfEx1']);
				$dfEx2=mysql_real_escape_string($_POST['dfEx2']);
				$periodeEncours=mysql_real_escape_string($_POST['periodeEncours']);
				
				// fin récupération
				if(empty($_POST['periodeEncours'])){
					$codeerror = "Veuillez completer tous les champs nécessaires du formulaire ! ";
				}else{
					$rep = updateDate($dbP1, $dbP2, $dbP3, $dbP4, $dbEx1, $dbEx2, $dfP1, $dfP2, $dfP3, $dfP4, $dfEx1, $dfEx2, $periodeEncours,  $id);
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
