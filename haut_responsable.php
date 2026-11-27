<?php

include("config.php");
include("code.php");
$active="administration";

exigerConnexion(isset($rolesAutorises) ? $rolesAutorises : array('responsable','ecole'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo TITRESITE;?>: <?php echo getDesignationEcoleById($_SESSION['ecole']); ?></title>
	<link rel="shortcut icon" href="images/LogoGEDEL.Png">
    <link href="russell/css/bootstrap.min.css" rel="stylesheet">
    <link href="russell/css/plugins/metisMenu/metisMenu.min.css" rel="stylesheet">
    <link href="russell/css/plugins/timeline.css" rel="stylesheet">
    <link href="russell/css/sb-admin-2.css" rel="stylesheet">
    <link href="russell/css/plugins/morris.css" rel="stylesheet">
    <link href="russell/font-awesome-4.1.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
	<link href="bootstrap/css/datepicker.css" rel="stylesheet" />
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
	
	<SCRIPT type="text/javascript" src="dhtmlgoodies_calendar/dhtmlgoodies_calendar/dhtmlgoodies_calendar.js?random=20060118"></script>

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div id="wrapper">
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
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
				<li <?php if($active=="administration"){ echo "class=\"active\"";} ?>><a href="responsable_View.php" title="Administration !"><span class="glyphicon glyphicon-wrench"></span> Administration </a></li>
				
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Classes">
					<span class="glyphicon glyphicon-list"></span> CLASSES <b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#classe" data-toggle="modal"><span class="fa fa-plus-circle"></span> Ajouter </a></li>
						<li><a href="#classeExistante" data-toggle="modal"><span class="fa fa-plus-circle"></span> Ajouter existante</a></li>
						<li><a href="classes_view.php" ><span class="glyphicon glyphicon-list"></span> Afficher </a></li>
					</ul>
				</li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Cours">
					<span class="fa fa-file"></span> COURS<b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#cours" data-toggle="modal"><span class="fa fa-plus-circle"></span> Nouveau cours </a></li>
						<li><a href="#affectercours" data-toggle="modal"><span class="fa fa-thumb-tack"></span> Affecter </a></li>
						<li><a href="#intrant" data-toggle="modal"><span class="glyphicon glyphicon-list"></span> Afficher </a></li>
					</ul>
				</li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Elèves">
					<span class=" fa fa-mortar-board"></span> ELEVES <b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#eleve" data-toggle="modal"><span class="fa fa-plus-circle "></span> Nouvel élève </a></li>
						<li><a href="#InscrirEleve" data-toggle="modal"><span class="fa fa-thumb-tack"></span> Inscrir un élève</a></li>
						<li><a href="respo_view_eleve.php"><span class="glyphicon glyphicon-list"></span> Afficher </a></li>
					</ul>
				</li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Enseignants">
					<span class="fa fa-user"></span> ENSEIGNANTS <b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#enseignant" data-toggle="modal"><span class="fa fa-plus-circle"></span> Ajouter </a></li>
						<li><a href="#view_enseignant" data-toggle="modal"><span class="glyphicon glyphicon-list"></span> Afficher </a></li>
					</ul>
				</li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Titulaires">
					<span class=" glyphicon glyphicon-user"></span> TITULAIRES<b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#titulaire" data-toggle="modal"><span class="fa fa-plus-circle"></span> Affecter </a></li>
						<li><a href="#intrant" data-toggle="modal"><span class="glyphicon glyphicon-list"></span> Afficher </a></li>
					</ul>
				</li>
				<li <?php if($active=="event"){ echo "class=\"active\"";} ?>><a href="event.php" title="A propos du site"><span class="glyphicon glyphicon-exclamation-sign"></span> A PROPOS</a></li>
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
                <?php
				if(isset($_SESSION['id']) && $_SESSION['service']=="3"){
				?>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="user.php?id=<?php echo $_SESSION['id'];?>">
                        <img src="images/avatar.jpg" style="margin:0px;margin-right:5px;width:20px;"><?php echo $_SESSION['pseudo'];?> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
						<li><a href="user.php?id=<?php echo $_SESSION['id'];?>"><i class="fa fa-user fa-fw"></i> Profil</a>
                        </li>
                        <li><a href="user.php?id=<?php echo $_SESSION['id'];?>"><i class="fa fa-envelope fa-fw"></i> Messages</a>
                        </li>
                        <li><a href="#"><i class="fa fa-send fa-fw"></i> Amis</a>
                        </li>
                        <li class="divider"></li>
                        <li><a href="#"><i class="fa fa-sign-out fa-fw"></i>Nouveaux amis ?</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
				<li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-gear fa-fw"></i>  <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="#"><i class="fa fa-gear fa-fw"></i> Parametres</a>
                        </li>
                        <li class="divider"></li>
                        <li><a href="?action=off&id=<?php echo $_SESSION['id'];?>"><i class="fa fa-sign-out fa-fw"></i>déconnexion</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
				<?php
				}
				?>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->
		</div>