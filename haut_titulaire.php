<?php

include("config.php");
include("code.php");
$active="administration";

exigerConnexion(array('titulaire','enseignant'));
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo TITRESITE; ?></title>
	<link rel="shortcut icon" href="images/LogoGEDEL.Png">
    <link href="russell/css/bootstrap.min.css" rel="stylesheet">
    <link href="russell/css/plugins/metisMenu/metisMenu.min.css" rel="stylesheet">
    <link href="russell/css/plugins/timeline.css" rel="stylesheet">
    <link href="russell/css/sb-admin-2.css" rel="stylesheet">
    <link href="russell/css/plugins/morris.css" rel="stylesheet">
    <link href="russell/font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="css/reponse.css" type="text/css">
	
	<!-- Bootstrap Core CSS -->
    <link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="css/bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="css/bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">

    <!-- DataTables Responsive CSS -->
    <link href="css/bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/dist/css/sb-admin-2.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="css/bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-static-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header" id="haut">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
				<a class="navbar-brand" href="index.php">GEDEL : 
					<img src="images/LogoGEDEL.Png" class="img-responsive" style="margin:auto;height:70px;"> 
					<?php 
					if(isset($_SESSION['id'])){
						//echo getDesignationEcoleById($_SESSION['ecole']);
					}
				?> </a>
	</div>

		<div class="collapse navbar-collapse">
			<ul class="nav navbar-nav">
				<li <?php if($active=="index"){ echo "class=\"active\"";} ?>><a  data-toggle="tooltip" href="index.php#accueil" title="Retour à l'accueil"> <span class="glyphicon glyphicon-home"></span> Accueil</a></li>
				<li <?php if($active=="event"){ echo "class=\"active\"";} ?>><a href="event.php" title="A propos du site"><span class="glyphicon glyphicon-exclamation-sign"></span> A PROPOS</a></li>
				<li <?php if($tashe=="administration"){ echo "class=\"active\"";} ?>><a href="titulaire_View.php" title="Administration !"><span class="glyphicon glyphicon-wrench"></span> Administration </a></li>
				<li  class="dropdown  <?php if($tashe=="deliberation"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Délibérer">
					<span class=" fa fa-gears" ></span> DELIBERATION <b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="deliberation.php"><span class="fa fa-plus-circle "></span> Effectuer </a></li>
						<li><a href="respo_view_eleve.php"><span class="glyphicon glyphicon-list"></span> Afficher </a></li>
					</ul>
				</li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Etats des sorties ">
					<span class="fa fa-file-pdf-o"></span> BULLETIN <b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#bulletin" data-toggle="modal"><span class="fa fa-print "></span> Imprimer (1)</a></li>
						<li><a href="" onclick="window.open('imprimer_bulletins2.php');return false;"><span class="glyphicon glyphicon-print "></span> Imprimer (Tous )</a></li>
						<!-- <li><a href="#config" data-toggle="modal"><span class="fa fa-wrench"></span> Configurer </a></li> -->
					</ul>
				</li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Titulaires">
					<span class=" glyphicon glyphicon-user"></span> VOUS !<b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#titulaire" data-toggle="modal"><span class="fa fa-plus-circle"></span> Informations </a></li>
						<li><a href="#intrant" data-toggle="modal"><span class="glyphicon glyphicon-list"></span> Déconnexion </a></li>
					</ul>
				</li>
				<?php
							if(isset($_SESSION['id'])){					
								?>
								<li><a href="?action=off&id=<?php echo $_SESSION['id'];?>"" title="Fermer la session ?"><span class="glyphicon glyphicon-off"></span> Deconnexion</a></li>
								
								<?php 
									}else{
										if(isset($_SESSION['id'])){
									?>
		<li><a href="?action=off&id=<?php echo $_SESSION['id'];?>"" title="Fermer la session ?"><span class="glyphicon glyphicon-off"></span> Deconnexion</a></li>
									
										<?php
										}else{
										?>
									<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
									<a href="#" data-toggle="dropdown" class="btn btn-default" title="Connexion">
										<span class="glyphicon glyphicon-add"></span> REJOINDRE ? <b class="caret"></b>
									</a>
									<ul class="dropdown-menu">
										<li><a href="#infoA" data-toggle="modal">Se connecter</a></li>
										<li class="divider"></li>
										<li><a href="#contact">Nous contacter </a></li>
										<?php 
											}	
										?>
									</ul>
								</li>
									<?php
									}
								?>
							</ul>
            
            <!-- /.navbar-header -->
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->
		</div>