<?php
require_once __DIR__ . '/mysql_compat.php';
$active="admin";
include("haut.php");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" media="printer">
	<title><?php echo TITRESITE; ?></title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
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
			if(isset($_SESSION['service'])){
				$service = $_SESSION['service'];	
				}

			if(isset($_POST['valider']) || !isset($_SESSION['service'])){
				if(empty($_POST['service']) || empty($_POST['user']) || !isset($_POST['pass']) || $_POST['pass']===''){
					$codeerror = "Veuillez completer tous les champs de votre formulaire ! ";
				}else{
					$rep = connexion($_POST['user'],$_POST['pass'],$_POST['service']);
					if($rep!="ok"){
						$codeerror = $rep;
					}
					$service = $_POST['service'];
					$_SESSION['service'] = $_POST['service'];
				}
			}else if(!isset($_POST['valider']) && !isset($_SESSION['service'])){
				$codeerror = "Veuillez vous connectez avant d'accéder à cette page ";
			}else{
				$codeerror="ok";
			}

			/*if(isset($_GET['priv'])){
				$_SESSION['service']= $_GET['priv'];
			}*/
			
			if($codeerror=="ok"){ ?>
			
						<div class="jumbotron">
							<h1>Connexion Réussie!</h1>
							<p>
								<?php if($_SESSION['service']!="ecole" && $_SESSION['service']!="admin" ) 
								
								echo "Mr : <b> ".$_SESSION['nom']." ".$_SESSION['postnom']."</b>, Vous venez de vous connecter dans le service de : <b>"; ?>
								
								<?php 
									if($_SESSION['service']!="admin") echo getDesignationEcoleById($_SESSION['ecole']);	
									if($_SESSION['service']=="admin") echo "Bienvenu dans le panneau d'administration";	
								?></b><br>
								<br/>
								<div class="container">
									<div class="progress">
									<div class="progress-bar progress-bar-danger"></div>
									<div class="progress-bar progress-bar-warning"></div>
									<div class="progress-bar progress-bar-success"></div>
									</div>
									<input type="button" class="btn btn-success" id="animer" value="Suivant..." autofocus>
								</div>
						<?php 
							if($_SESSION['service']=="responsable" || $_SESSION['service']=="ecole"){	
						?>
						<script>
							function timer(n) {
								$(".progress-bar").css("width", n + "%");
								if(n < 33.2) {
									setTimeout(function() {
									timer(n + 3.33);
									}, 200);
								}else{
									location = "responsable_View.php";
								}
							}
							$(function (){
								$("#animer").click(function() {
								timer(0);
								});
							});
						</script>
						<?php 
							}else if($_SESSION['service']=="titulaire"){	
						?>
						<script>
							function timer(n) {
								$(".progress-bar").css("width", n + "%");
								if(n < 33.2) {
									setTimeout(function() {
									timer(n + 3.33);
									}, 200);
								}else{
									location = "titulaire_View.php";
								}
							}
							$(function (){
								$("#animer").click(function() {
								timer(0);
								});
							});
						</script>
						<?php 
							}else if($_SESSION['service']=="enseignant"){	
						?>
						<script>
							function timer(n) {
								$(".progress-bar").css("width", n + "%");
								if(n < 33.2) {
									setTimeout(function() {
									timer(n + 3.33);
									}, 200);
								}else{
									location = "enseignant_View.php";
								}
							}
							$(function (){
								$("#animer").click(function() {
								timer(0);
								});
							});
						</script>
						<?php 
							}else if($_SESSION['service']=="admin"){	
						?>
						<script>
							function timer(n) {
								$(".progress-bar").css("width", n + "%");
								if(n < 33.2) {
									setTimeout(function() {
									timer(n + 3.33);
									}, 200);
								}else{
									location = "administration.php";
								}
							}
							$(function (){
								$("#animer").click(function() {
								timer(0);
								});
							});
						</script>
						<?php 
							}else{	
						?>
						
						<script>
							function timer(n) {
								$(".progress-bar").css("width", n + "%");
								if(n < 33.2) {
									setTimeout(function() {
									timer(n + 3.33);
									}, 200);
								}else{
									location = "index.php";
								}
							}
							$(function (){
								$("#animer").click(function() {
								timer(0);
								});
							});
						</script>
						<?php 
							}	
						?>
							</p>
						</div>
					<?php
			}else{
					?>
						<div class="jumbotron">
							<h1>Echec Connexion!</h1>
							<p>
								<?php echo htmlspecialchars($codeerror, ENT_QUOTES, 'UTF-8');?><br>
								<a href="#infoA" data-toggle="modal" class="btn btn-danger">Try again...</a>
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
