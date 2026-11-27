<?php
include("config.php");
include("code.php");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" media="screen" lang="fr">
	<meta name="description" content="Gestion des écoles délibération cotes élèves titulaires">
    <meta name="author" content="Abeli Kimbilinga Hulk">
	<title><?php echo TITRESITE;?></title>
	<link rel="shortcut icon" href="images/LogoGEDEL.Png">

	<link href="russell/css/bootstrap.min.css" rel="stylesheet">
    <link href="russell/css/plugins/metisMenu/metisMenu.min.css" rel="stylesheet">
    <link href="russell/css/plugins/timeline.css" rel="stylesheet">
    <link href="russell/css/sb-admin-2.css" rel="stylesheet">
    <link href="russell/css/plugins/morris.css" rel="stylesheet">
    <link href="russell/font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="css/reponse.css" type="text/css">
	
</head>

<body>
	<div class="row">
		<div class="col-lg-12" style="text-align:center;">
			<div class="jumbotron">
			<nav class="navbar navbar-inverse navbar-fixed-top">
				<div class="navbar-header">
					<button type="button" data-target=".navbar-collapse" data-toggle="collapse" class="navbar-toggle">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
				<a href="#" class="navbar-brand">GEDEL : 
                        <img src="images/LogoGEDEL.Png" class="img-responsive" style="margin:auto;height:70px;"> 
				<?php 
					if(isset($_SESSION['id']) && isset($_SESSION['ecole'])){
						echo getDesignationEcoleById($_SESSION['ecole']);
					}
				?></a>
				</div>
			<div class="collapse navbar-collapse">
				<ul class="nav navbar-nav">
				<li <?php if($active=="index"){ echo "class=\"active\"";} ?>><a  data-toggle="tooltip" href="index.php#accueil" title="Retour à l'accueil"> <span class="glyphicon glyphicon-home"></span> Accueil </a></li>
			<li <?php if($active=="event"){ echo "class=\"active\"";} ?>><a href="event.php" title="A propos du site"><span class="glyphicon glyphicon-exclamation-sign"></span> A PROPOS</a></li>
		
		<?php 
	if(isset($_SESSION['id'])){
		?>
		<?php
		$serv=$_SESSION['service'];
		if(isset($_SESSION['service']) && $serv=="responsable" || $serv=="ecole" ){
		?>
		<li <?php if($active=="administration"){ echo "class=\"active\"";} ?>><a href="responsable_View.php" title="Administration !"><span class="glyphicon glyphicon-wrench"></span> Administration</a></li>
		<?php
		}		
		if(isset($_SESSION['service']) && $serv=="admin" || $serv=="admin" ){
		?>
		<li <?php if($active=="administration"){ echo "class=\"active\"";} ?>><a href="administration.php" title="Administration !"><span class="glyphicon glyphicon-wrench"></span> Administration</a></li>
		<?php
		}
		?>
		<li><a href="?action=off" title="Fermer la session ?"><span class="glyphicon glyphicon-off"></span> Deconnexion</a></li>
		<?php 
			}else{
			?>
			
			<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
			<a href="#" data-toggle="dropdown" class="btn btn-default" title="Connexion">
				<span class="glyphicon glyphicon-add"></span> REJOINDRE ? <b class="caret"></b>
			</a>
			<ul class="dropdown-menu">
				<li><a href="#infoA" data-toggle="modal"><i class="fa fa-key"></i>Se connecter !</a></li>
				<li class="divider"></li>
				<li><a href="registerEcole.php" ><i class="fa fa-edit"></i>S'inscrire !</a></li>
				<li class="divider"></li>
				<li><a href="#contact"><i class="fa fa-phone-square"></i>Nous contacter </a></li>
				<?php 
				if(isset($_SESSION['id'])){
					?>
				<li><a href="index.php">Se déconnecter</a></li>
				<?php 
					}
							
				?>
			</ul>
		</li>
			<?php
			}
		?>
	</ul>
	
</div>
</nav>
	<?php 
		include("modal_register.php");	
	?>

