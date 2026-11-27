<?php
$active = "service";
include("config.php");
include("code.php");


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

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-static-top" role="navigation" style="margin-bottom: 0">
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
						echo getDesignationServiceById($_SESSION['service']);
					}
				?>
				</a>
	</div>

		<div class="collapse navbar-collapse">
			<ul class="nav navbar-nav">
				<li <?php if($active=="index"){ echo "class=\"active\"";} ?>><a  data-toggle="tooltip" href="index.php#accueil" title="Retour à l'accueil"> <span class="glyphicon glyphicon-home"></span> Accueil</a></li>
				<li  class="dropdown  <?php if($active=="register"){ echo "active";} ?>">
					<a href="#" data-toggle="dropdown" title="Etat de besoins">
					<span class="glyphicon glyphicon-list"></span> ETAT DES BESOINS <b class="caret"></b>
					</a>
					<ul class="dropdown-menu">
						<li><a href="#materiel" data-toggle="modal"><span class="fa fa-gear"></span> Matériels</a></li>
						<li><a href="#intrant" data-toggle="modal"><span class="glyphicon glyphicon-calendar"></span> Intrants</a></li>
					</ul>
				</li>
								<li <?php if($active=="event"){ echo "class=\"active\"";} ?>><a href="event.php" title="A propos du site"><span class="glyphicon glyphicon-calendar"></span> A PROPOS</a></li>
								<li <?php if($active=="presence"){ echo "class=\"active\"";} ?>><a href="presence.php" title="Présence"><span class="glyphicon glyphicon-calendar"></span> PRESENCES</a></li>
								<li <?php if($active=="produit"){ echo "class=\"active\"";} ?>><a href="produit.php" title="Gestion des produits"><span class="glyphicon glyphicon-calendar"></span> PRODUITS</a></li>
								<li <?php if($active=="msg"){ echo "class=\"active\"";} ?>><a href="minichat.php" title="Contact"><span class="glyphicon glyphicon-calendar"></span> Message </a></li>
								<?php
								if(isset($_SESSION['privilege']) && $_SESSION['privilege']=="1"){
								?>
								<li <?php if($active=="admin"){ echo "class=\"active\"";} ?>><a href="administration.php" title="Completez vos données !"><span class="glyphicon glyphicon-wrench"></span> Administration</a></li>
								<?php
								}
							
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
			
            <ul class="nav navbar-top-links navbar-right">
				<?php
			if(false){
			?>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-envelope fa-fw"></i>  <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-messages">
                        <li>
                            <a href="#">
                                <div>
                                    <strong>John Smith</strong>
                                    <span class="pull-right text-muted">
                                        <em>Yesterday</em>
                                    </span>
                                </div>
                                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eleifend...</div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <strong>John Smith</strong>
                                    <span class="pull-right text-muted">
                                        <em>Yesterday</em>
                                    </span>
                                </div>
                                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eleifend...</div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <strong>John Smith</strong>
                                    <span class="pull-right text-muted">
                                        <em>Yesterday</em>
                                    </span>
                                </div>
                                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eleifend...</div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a class="text-center" href="#">
                                <strong>Read All Messages</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- /.dropdown-messages -->
                </li>
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-tasks fa-fw"></i>  <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-tasks">
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Tache 1</strong>
                                        <span class="pull-right text-muted">40% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
                                            <span class="sr-only">40% Complete (Correct)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Tache 2</strong>
                                        <span class="pull-right text-muted">20% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                                            <span class="sr-only">20% Complete</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Tache 3</strong>
                                        <span class="pull-right text-muted">60% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%">
                                            <span class="sr-only">60% Complete (attention)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Tache 4</strong>
                                        <span class="pull-right text-muted">80% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%">
                                            <span class="sr-only">80% Complete (danger)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a class="text-center" href="#">
                                <strong>Toutes les taches !</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- /.dropdown-tasks -->
                </li>
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-bell fa-fw"></i>  <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-alerts">
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-comment fa-fw"></i> Commentaires
                                    <span class="pull-right text-muted small">4 minutes</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-twitter fa-fw"></i> 3 Followers
                                    <span class="pull-right text-muted small">12 minutes</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-envelope fa-fw"></i> Messages envoyés
                                    <span class="pull-right text-muted small">4 minutes</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-tasks fa-fw"></i> Tâches
                                    <span class="pull-right text-muted small">4 minutes</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-upload fa-fw"></i> Serveur remarrage
                                    <span class="pull-right text-muted small">4 minutes</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a class="text-center" href="#">
                                <strong>Tous les Alertes</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- /.dropdown-alerts -->
                </li>
                <?php
				}
				if(isset($_SESSION['idpalmares']) && $_SESSION['privilege']=="3"){
				?>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="user.php?id=<?php echo $_SESSION['idpalmares'];?>">
                        <img src="images/avatar.jpg" style="margin:0px;margin-right:5px;width:20px;"><?php echo $_SESSION['pseudo'];?> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
						<li><a href="user.php?id=<?php echo $_SESSION['idpalmares'];?>"><i class="fa fa-user fa-fw"></i> Profil</a>
                        </li>
                        <li><a href="user.php?id=<?php echo $_SESSION['idpalmares'];?>"><i class="fa fa-envelope fa-fw"></i> Messages</a>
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
                        <li><a href="?action=off&id=<?php echo $_SESSION['idpalmares'];?>"><i class="fa fa-sign-out fa-fw"></i>déconnexion</a>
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
