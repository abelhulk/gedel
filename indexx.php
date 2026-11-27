<?php
require_once __DIR__ . '/mysql_compat.php';
session_start();
session_destroy();
if(mysql_connect('localhost','root',''))
		if(mysql_select_db('hsdb'))
			mysql_query("set names 'utf8'");
		else
		  die("<h1>Impossible d'ouvrir la base de données de l'application !</h1>");
		else
			die("<h1>Impossible de se connecter au serveur !</h1>");
	include('pages/administration.php');
?>
<!DOCTYPE HTML>
<html>
	<head>
		<title>GEDEL</title>
		<meta http-equiv="content-type" content="text/html; charset=utf-8" />
		<meta name="description" content="" />
		<meta name="keywords" content="" />
		<link href="pages/bootstrap/css/bootstrap.min.css" rel="stylesheet"> 
		<!--[if lte IE 8]><script src="css/ie/html5shiv.js"></script><![endif]-->
		<script src="js/skel.min.js"></script>
		<script src="js/init.js"></script>
		<noscript>
			<link rel="stylesheet" href="css/skel.css" />
			<link rel="stylesheet" href="css/style.css" />
			<link rel="stylesheet" href="css/style-wide.css" />
			<link rel="stylesheet" href="css/style-noscript.css" />
		</noscript>
		<!--[if lte IE 9]><link rel="stylesheet" href="css/ie/v9.css" /><![endif]-->
		<!--[if lte IE 8]><link rel="stylesheet" href="css/ie/v8.css" /><![endif]-->
	</head>
	<body class="loading">
		<div id="wrapper">
			<div id="bg"></div>
			<div id="overlay"></div>
			<div id="main" style="min-width:500px;">

				<!-- Header -->
					<header id="header">
						<h1>Gestion des horaires et <br>Suivi des enseignements</h1>
						<p> &nbsp;&bull;&nbsp;Directeur : Prof. SINDANO WAKITWANGA Expédit <br>  &nbsp;&bull;&nbsp;Codirecteur : C.T. TASHO KASONGO Issa </p>
						<p><h3>Par MAKOMO NGONDA Russell </h3>
						Travail présenté en vue de l'obtention du diplôme de licencié en Pédagogie Appliquée
						<br>Option : Informatique de Gestion
						</p>
						<nav>
							<ul>
								
								
								<li><a  href="#infoA" data-toggle="modal" title="Connexion : Administrateur" class="fa fa-wrench"><span>Admininstrateur</span></a></li>
								<li><a href="#infoSS" data-toggle="modal" title="Connexion : Bureau Section" class="fa fa-dribbble"><span>Section</span></a></li>
								<li><a href="#infoSD" data-toggle="modal" title="Connexion : Bureau Departement" class="fa fa-shopping-cart"><span>Departement</span></a></li>
								<li><a  href="#infoE" data-toggle="modal" title="Connexion : Enseignant" class="fa fa-pencil"><span>Enseignant</span></a></li>
								<li><a  href="#infoCP" data-toggle="modal" title="connexion : Chef de Promotion" class="fa fa-user"><span>Etudiant</span></a></li>
								<li><a href="#infos" data-toggle="modal" title="Consulter Horaire" class="fa fa-calendar"><span>Horaire</span></a></li>
							</ul>
						</nav>
						
						<h1>Bienvenue</h1>
						
					</header>

				<!-- Footer -->
					<footer id="footer">
						<span class="copyright">ISP-Bukavu: 2013-2014</span>
					</footer>
				
			</div>
		</div>
		<div class="modal fade " id="infos" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-primary"> 
						<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Choisissez un Département : </h4> 
						</div>
						<div class="modal-body">
							<form method="POST" action="horaireHC.php">
							<div class="list-group">
								
								<select name="departement" class="form-control">
								
								<?php
									
									$departements = getDepartement();
									while($p=mysql_fetch_array($departements)){
									?>
										<option value="<?php echo $p['codeDep'];?>">
										<?php echo $p['desiDep'];?>
										</option>
									<?php
									}
									
								?>
								</select>
							</div>
							<input type="submit" class="btn btn-primary" value="Choisir">
							</form>
						</div>	
				</div>
			</div>
		</div>
		<div class="modal fade " id="infoA" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-primary"> 
					<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Connectez vous : </h4> 
						</div>
						<div class="modal-body">
						<form method="POST" action="accueil.php">
							<fieldset style="margin:auto;margin-left:20%;color:black;">
								<legend align="left"><h2>Connexion de l'administrateur :</h2></legend>
								<table style="color:black;">	<tr>
											<th>Login (ou matricule): </th><td><input style="color:black;" type="text" name="user"></td>
										</tr>
										<tr>
											<th> Mot de passe : </th><td><input style="color:black;" type="password" name="pass"></td>
										</tr>
										<tr>
											<td> </td><td><input style="color:black;" type="submit" name="valider" value="Valider"></td>
										</tr>
								</table>
							</fieldset>
							<input type="hidden" name="droit" value="1">
						</form>
							
						</div>	
				</div>
			</div>
		</div>
		<div class="modal fade " id="infoSS" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-primary"> 
					<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Connectez vous : </h4> 
						</div>
						<div class="modal-body">
						<form method="POST" action="accueil.php">
							<fieldset style="margin:auto;margin-left:20%;color:black;">
								<legend align="center"><h2>Connexion du Membre de la Section :</h2></legend>
								<table style="color:black;">	<tr>
											<th>Login (ou matricule): </th><td><input style="color:black;" type="text" name="user"></td>
										</tr>
										<tr>
											<th> Mot de passe : </th><td><input style="color:black;" type="password" name="pass"></td>
										</tr>
										<tr>
											<td> </td><td><input style="color:black;" type="submit" name="valider" value="Valider"></td>
										</tr>
								</table>
							</fieldset>
							<input type="hidden" name="droit" value="2">
						</form>
							
						</div>	
				</div>
			</div>
		</div>
		<div class="modal fade " id="infoSD" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-primary"> 
					<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Connectez vous : </h4> 
						</div>
						<div class="modal-body">
						<form method="POST" action="accueil.php">
							<fieldset style="margin:auto;margin-left:20%;color:black;">
								<legend align="center"><h2>Connexion du Membre du Département :</h2></legend>
								<table style="color:black;">	<tr>
											<th>Login (ou matricule): </th><td><input style="color:black;" type="text" name="user"></td>
										</tr>
										<tr>
											<th> Mot de passe : </th><td><input style="color:black;" type="password" name="pass"></td>
										</tr>
										<tr>
											<td> </td><td><input style="color:black;" type="submit" name="valider" value="Valider"></td>
										</tr>
								</table>
							</fieldset>
							<input type="hidden" name="droit" value="3">
						</form>
							
						</div>	
				</div>
			</div>
		</div>
		<div class="modal fade " id="infoE" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-primary"> 
					<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Connectez vous : </h4> 
						</div>
						<div class="modal-body">
						<form method="POST" action="accueil.php">
							<fieldset style="margin:auto;margin-left:20%;color:black;">
								<legend align="left"><h2>Connexion de l'enseignant :</h2></legend>
								<table style="color:black;">	<tr>
											<th>Login (ou matricule): </th><td><input style="color:black;" type="text" name="user"></td>
										</tr>
										<tr>
											<th> Mot de passe : </th><td><input style="color:black;" type="password" name="pass"></td>
										</tr>
										<tr>
											<td> </td><td><input style="color:black;" type="submit" name="valider" value="Valider"></td>
										</tr>
								</table>
							</fieldset>
							<input type="hidden" name="droit" value="4">
						</form>
							
						</div>	
				</div>
			</div>
		</div>
		<div class="modal fade " id="infoCP" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
			<div class="modal-dialog ">  
				<div class="modal-content panel-primary"> 
					<div class="panel-heading">
							<button href="#" class="close" data-dismiss="modal">x</button> 
							<h4 class="modal-title" id="depart">Connectez vous : </h4> 
						</div>
						<div class="modal-body">
						<form method="POST" action="accueil.php">
							<fieldset style="margin:auto;margin-left:20%;color:black;">
								<legend align="center"><h2>Connexion du Chef de Promotion :</h2></legend>
								<table style="color:black;">	<tr>
											<th>Login (ou matricule): </th><td><input style="color:black;" type="text" name="user"></td>
										</tr>
										<tr>
											<th> Mot de passe : </th><td><input style="color:black;" type="password" name="pass"></td>
										</tr>
										<tr>
											<td> </td><td><input style="color:black;" type="submit" name="valider" value="Valider"></td>
										</tr>
								</table>
							</fieldset>
							<input type="hidden" name="droit" value="5">
						</form>
							
						</div>	
				</div>
			</div>
		</div>
	
	<script src="pages/bootstrap/js/jquery.js"></script>
	<script src="pages/bootstrap/js/popover.js"></script>
	<script src="pages/bootstrap/js/tooltip.js"></script>
	<script src="pages/bootstrap/js/tab.js"></script>
	<script src="pages/bootstrap/js/modal.js"></script>
	<script src="pages/bootstrap/js/bootstrap.min.js"></script>
	<!--<script src="//code.jquery.com/jquery.js"></script>-->
	<script>  
	
	$("#pop").popover({placement:'top', trigger:'hover'});
	$("#pop").popover({delay: { show: 800, hide: 300 }});
  $(function (){
    $("#afficher").click(function() {
      $("#afficher").hide();
      $(".alert").show("slow");
    }); 
    $(".close").click(function() {
      $(".alert").hide("slow");
      $("#afficher").show();
    }); 
  }); 
  
  $(function(){
      $('.panel').collapse();
      $('#show, #hide, #toggle').click(function(){
        $('.panel').collapse($(this).attr('id'));
      });
  });
  $(function (){
				$('a').tooltip({ placement:'top' });
				});
	$(function (){
		$('.carousel').carousel({ interval: 2000 });
	});
	$(function () {
$('#first').click(function() { $('.carousel').carousel(0); });
$('#prev').click(function() {$('.carousel').carousel('prev'); });
$('#pause').click(function() { $('.carousel').carousel('pause');});
$('#play').click(function() { $('.carousel').carousel('cycle');});
$('#next').click(function() { $('.carousel').carousel('next');});
$('#last').click(function() { $('.carousel').carousel(2); });});

</script>
	</body>
</html>