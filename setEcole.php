<?php
require_once __DIR__ . '/mysql_compat.php';
$active="ecole";
include("haut.php");
include("upLoadAvatar.php");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" media="printer">
	<title><?php echo TITRESITE; ?></title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="bootstrap/css/datepicker.css" rel="stylesheet" />
		<script src="bootstrap/js/bootstrap.min.js"></script>
		<script src="bootstrap/js/jquery.js"></script>
		<script src="bootstrap/js/modal.js"></script>
		<style type="text/css">
			input[type="button"]{
				padding: 7px 15px;
				background-color: #4497e6;
				color: #fff;
				font-size: 26px;
				font-weight: bold;
				border-radius: 2px;
				border: solid 1px #4497e6;
				white-space: nowrap;
				text-decoration: none;
			}
		</style>
</head>
<body>
	<div class="row">
		<div class="col-lg-2"></div>
		<div class="col-lg-8" style="text-align:center;">
	<?php
		$codeerror="ok";
			$service = "0";	
			$_SESSION['service'] = "ecole";
			if(isset($_POST['saveEcole'])){
				// récupération des données
				$designationEcole=mysql_real_escape_string($_POST['designationEcole']);
				$boitePostale=mysql_real_escape_string($_POST['boitePostale']);
				$slogan=mysql_real_escape_string($_POST['slogan']);
				$coffesionReligieuse=mysql_real_escape_string($_POST['coffesionReligieuse']);
				$email=mysql_real_escape_string($_POST['email']);
				$phone=mysql_real_escape_string($_POST['phone']);
				$avatar=uploadAvatar($_FILES['imagefile']);
				// fin récupération
				if(empty($_POST['designationEcole']) || empty($_POST['boitePostale'])){
					$codeerror = "Veuillez completer tous les champs nécessaires du formulaire ! ";
				}else{
				
						$rep0 = setEcole($designationEcole, $boitePostale, $slogan, $coffesionReligieuse, $email, $phone, $avatar);
						$qry=$cnx->query("SELECT * FROM ecoles ORDER BY ecoles.codeEcole DESC LIMIT 1");
						$ecole=$qry->fetch(PDO::FETCH_ASSOC);
						$idEcole=$ecole['codeEcole'];
						$a=date('Y');
						$anneeEncours=$a-1 ."-" .$a;
						$config=setConfig($idEcole,$anneeEncours,"Times","A4");
				}
			}else{
				$codeerror="ok";
			}

			if($codeerror=="ok"){ ?>
				<body onload="document.getElementById('truereponse').style.display='none';">
					<div class="row" style="width: 1000px; margin-left:3x; float: left;">
						<div class="col-lg-12">
							 <div class="jumbotron">
							
							<p>
								<b> Inscription faite avec succès </b>	
								Vous devez compléter les informations de votre école pour un bon foncgtionnement.
								<div class="modal-content panel-green"> 
									<div class="panel-heading">
										<form method="POST" action="setRespo.php" id="formulaire" enctype="multipart/form-data">
											<h4 class="modal-title" id="depart">LES INFORMATIONS DU RESPONSABLE </h4> 
									</div>
									<div class="modal-body" style="height: 300px; overflow-y: auto;">
										<table class="table table-striped">
											<tr>
												<td><input type=text id="nom" name="nomResponsable" placeholder="Entrez le nom"  class="form-control" title="Entrez le nom" data-toggle="tooltip" required/></td>
												<td><input type=text id="pnom" name="postnomResponsable" placeholder="Entrez le postnom"  class="form-control" title="Entrez le postnom" data-toggle="tooltip" required/></td>
												<td><input type=text id="prnom" name="prenomResponsable" placeholder="Entrez le prenom" title="Entrez le prenom"  class="form-control" data-toggle="tooltip"/></td>
											</tr>
											<tr>
												<td><input type=text id="fonct" name="fonction" placeholder="Entrez la fonction" title="Entrez la fonction"  class="form-control" data-toggle="tooltip"/></td>
												<td><input type="text" id="service" name="service" placeholder="Entrez le service" title="Entrez le service"  class="form-control" data-toggle="tooltip"/></td>
												<td><input type="text" id="grade" name="grade" placeholder="Entrez le grade" title="Entrez le grade"   class="form-control" data-toggle="tooltip"/></td>
											</tr>
											<tr>
												<td><input type="text" id="login" name="login" placeholder="Entrez le login" title="Entrez le login"   class="form-control" data-toggle="tooltip"/></td>
												<td><input type="password" id="passe" name="passe" placeholder="Entrez le Mot de passe "   title="Entrez le Mot de passe "   class="form-control" data-toggle="tooltip"/></td>
												<td><input type="password" id="cpasse" name="cpasse" placeholder="Confirmez le Mot de passe " title="Confirmez le Mot de passe "   class="form-control" data-toggle="tooltip"/></td>
											</tr>
											<tr>
												<td>
													<select name="sexe" id="sexe" title="Choisissez le sexe" class="form-control" data-toggle="tooltip">
														<option value="M" selected>Masculin</option>
														<option value="F" >Féminin</option>
													</select>
												</td>
												<td><input type="date" id="dateDebutFonction" name="dateDebutFonction" placeholder="Entrez la date :<?php echo date('d/m/Y');?>" title="Choisissez la date d'entrer en fonction" data-toggle="tooltip" value="<?php echo date('d/m/Y');?>" class="form-control"/></td>
											<tr>
												<td><label for="avatar" >Image du responsable </label></td>
												<td><input type="file" id="avatar" name="avatar" class="btn btn-primary" accept="images/*" /></td>
												<td>
												<td>
											</tr>
											</table>
									</div>	
									<div class="modal-footer">
										<div class="form-group">
											<div class="container">
											<div class="progress">
												<div class="progress-bar progress-bar-danger"></div>
												<div class="progress-bar progress-bar-warning"></div>
												<div class="progress-bar progress-bar-success"></div>
											</div>
											<input type="button" class="btn btn-warning" id="animer" value="Continuez ...">
											
											
											<div id="truereponse" style="top:130px; left:40%; text-align:left; width:290px; display='none';">
												<h3>Ces informations seront enregistrées et vous allez accéder à l'espace de gestion de votre école</h3>
												
												<br>
												<input type="submit" class="btn btn-success" id="go" name="saveRespo" value="OK">
												<input type="reset" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
											</div>
										</div>
									</div>
								</div>
							</form>
					</div>
				</div>
			</div>
								
						<script>
							function timer(n) {
								$(".progress-bar").css("width", n + "%");
								if(n < 33.2) {
									setTimeout(function() {
									timer(n + 3.33);
									}, 200);
								}else{
									//location = "setRespo.php";
									//document.getElementById('animer').class="btn btn-success";
									//document.getElementById('animer').value="Ouvrir l\'espace ?";
									//document.getElementById('formulaire').submit();
									document.getElementById('truereponse').style.display='block';
								}
							}
							$(function (){
								$("#animer").click(function() {
								timer(0);
								});
							});
						</script>
							</p>
						</div>
					<?php
			}else{
					?>
						<div class="jumbotron">
							<h1>Echec d'inscription !</h1>
							<p>
								<?php echo $codeerror;?><br>
								<a href="registerEcole.php" class="btn btn-danger">retour...</a>
							</p>
						</div>
					<?php
			}
	?>
	</div>
	<div class="col-lg-2"></div>
	</div>

<?php
include("bas.php");
?>
