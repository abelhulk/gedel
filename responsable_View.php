<?php 
require_once __DIR__ . '/mysql_compat.php';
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
include("formulaires.php");
//include("respo_view_enseignant.php");
?>
            <!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper" >
            <div class="row">
                <div class="col-lg-12" style="top: 30px;">
                    <h1 class="page-header">ADMINISTRATION DE : <a href="detail_ecole.php?idEcole=<?php echo md5($_SESSION['ecole']); ?>">
					<?php echo getDesignationEcoleById($_SESSION['ecole']); ?></a>
					<?php enregistrer(); ?></h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-group fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php  echo countElevesOfEcole($_SESSION['ecole']); ?></div>
                                    <div><b>Eleves !</b></div>
                                </div>
                            </div>
                        </div>
                        <a href="respo_view_eleve.php">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Détails</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-tasks fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo countClasses($_SESSION['ecole'], $_SESSION['anneeEncours']); ?></div>
                                    <div><b>Classes !</b></div>
                                </div>
                            </div>
                        </div>
                        <a href="classes_view.php">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-user fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php  echo countEnseignants($_SESSION['ecole']); ?></div>
                                    <div><b>Enseignants !</b></div>
                                </div>
                            </div>
                        </div>
                        <a href="#view_enseignant" data-toggle="modal">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-red">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-envelope-square fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">13</div>
                                    <div><b>Suggestions !</b></div>
                                </div>
                            </div>
                        </div>
                        <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
                    <!-- /. ROW  -->					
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
											</div>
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
										<th>Dévise </th><td> : <?php echo $ecole['slogan'];?></td>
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
   
		
<div class="modal fade " id="eleve" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#eleve" aria-hidden="false">  
	<div class="modal-dialog ">  
		<div class="modal-content panel-primary"> 
			<div class="panel-heading">
				<form method="POST" action="#" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart">Nouveau élève 
					<button type=submit id="save" name="saveEleve" value="Enregistrer" class="btn btn-success" style="float: right;">
							<i class="fa fa-save"></i> Enregistrer</button>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
					</h4> 
			</div>
			<div class="modal-body">
				<table class="table table-striped">
					<tr>
						<td><label for="matr" >Matricule : </label></td>
						<td><input type=text id="matr" name="matrEleve" placeholder="Entrez le N° matricule"  class="form-control" title="Entrez le  N° matricule" data-toggle="tooltip" /></td>
					</tr>
					<tr>
						<td><label for="nom" >Nom : </label></td>
						<td><input type=text id="nom" name="nomEleve" placeholder="Entrez le nom"  class="form-control" title="Entrez le nom" data-toggle="tooltip" /></td>
					</tr>
					<tr>
						<td><label for="pnom" >Post-nom : </label></td>
						<td><input type=text id="pnom" name="postnomEleve" placeholder="Entrez le postnom"  class="form-control" title="Entrez le postnom" data-toggle="tooltip"/></td>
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
						<td><input type="text" id="dateNaiss" name="dateNaissEleve" placeholder="Entrez la date de naissance"  class="form-control"/></td>
					</tr>
					<tr>
						<td><label for="idClasse" >Classe : </label></td>
						<td><select name="idClasse" cols="8" class="form-control">
							<option value="1">---------------------- </option>
							<?php 
								$classes=getClasses($_SESSION['ecole']);
								foreach($classes as $cl)
								{ ?>
								<option value="<?php echo $cl[0];?>"><?php echo $cl[1];?></option>
							<?php }  ?>
						</select>
						</td>
					</tr>
					<tr>
						<td><label for="adr" >Adresse :</label></td>
						<td><textarea  id="adr" name="adresse" class="form-control"> adresse</textarea></td>
					</tr>
					<tr>
						<td><label for="avatar" >Image : </label></td>
						<td><input type="file" id="avatar" name="avatar" class="btn btn-primary" /></td>
					</tr>
					</table>
			</div>	
		</div>
	</div></form>
</div>

<!-- Modification de l école -->
<div id="editBoxEcole" class="editBox" style="top: 70px; left:35%; text-align:left; width:400px; display: none;" >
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
					<button type=submit id="save" name="editEcole" value="Modifier" class="btn btn-success">
							<i class="fa fa-thumb-tack"></i> Modifier </button>
					<button type="button" class="btn btn-danger" onclick="document.getElementById('editBoxEcole').style.display='none';"><span class="glyphicon glyphicon-remove-sign"></span>   Annuler</button>
				</div>
			</div>
		</div>
	</form>
</div>
<?php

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
