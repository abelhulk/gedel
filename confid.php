<?php 
require_once __DIR__ . '/mysql_compat.php';
	$active="register";
	include("haut.php");
	
?>

<?php
	if(isset($_POST['valider'])){
		if($_POST['rep']!="" && $_POST['idq']!=""){
			$reponse = mysql_real_escape_string($_POST['rep']);
			$link = mysql_real_escape_string($_POST['link']);
			$question= mysql_real_escape_string($_POST['idq']);
			$profil = mysql_real_escape_string($_POST['profil']);
			$photo = mysql_real_escape_string($_POST['photo']);
			$date = mysql_real_escape_string($_POST['datenaisse']);
			if(isset($_SESSION['registering'])){
			$r = setConfid($question,$reponse,$profil,$photo,$date,$link,$_SESSION['registering']);
		
			if($r=="ok"){
				echo "ok";
			}else{
				echo $r;
			}
				}
		}else{
			$r = "Veuillez compléter au moins la question secrète et sa réponse ! ";
				$rep = '<div class="alert alert-danger alert-dismissable col-lg-4">';
				$rep .= '<button type="button" class="close" datadismiss="alert">&times;</button>';
				$rep .= '<strong>Réponse : </strong>'. $r . '</div>';
				echo $rep;
		}

	}
	
	
?>
	<script src="bootstrap/js/jquery.js"></script>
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
<hr  id="accueil">
	
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
						<div>
						<?php
							if(isset($_SESSION['registering'])){
						?>
							<div class="modal-dialog">
								<div class="modal-content">
								  <div class="modal-header">
									<h4 class="modal-title" id="myModalLabel"><span class="glyphicon glyphicon-lock"></span> DEFINIR LES PARAMETRES DE CONFIDENTIALITE </h4>
								  </div>
								  <div class="modal-body">
							<section>
							<?php
							if(isset($_SESSION['registering'])){
							?>
							<span class="glyphicon glyphicon-user"></span> <?php echo getPrenom($_SESSION['registering']) . " " . getNom($_SESSION['registering']) . " " . getPostnom($_SESSION['registering']);?>
							  <hr>
							  <?php
							  
							  }?>
							  <div class="tab-content">
								<div class="tab-pane active fade in" id="particulier">
								  <form action="confid.php" method="POST" name="inscription" class="well">
								  <?php
									$questions = getQuestions();
								  ?>
								<div class="form-group">
									<Select id="text" class="form-control" name="idq" required>
										<option value="">Choisissez votre question secrète...</option>
										<?php
										while($a = mysql_fetch_array($questions)){
										?>
										<option value="<?php echo $a['idqst'];?>"><?php echo $a['libelle'];?></option>
										<?php
										}
										?>
									</select>
								</div>
								<div class="form-group">
							   
								<input id="text" placeholder="Réponse à la question secrète ici..." type="text" class="form-control" name="rep" required>
								</div>
								<div class="form-group">
									<Select id="text" class="form-control" name="profil" required>
										<option value="1">Afficher mon profil ?</option>
										<option value="1">Visible à tous le monde</option>
										<option value="0">Seulement dans le palmarès</option>
									</select>
								</div>
								<div class="form-group">
									<Select id="text" class="form-control" name="photo" required>
										<option value="1">Afficher ma photo de profil ?</option>
										<option value="1">Oui - photo profil</option>
										<option value="0">Non - photo profil</option>
									</select>
								</div>
								<div class="form-group">
									<Select id="text" class="form-control" name="datenaisse" required>
										<option value="1">Afficher ma date de naissance ?</option>
										<option value="1">Oui - Date de naissance</option>
										<option value="0">Non - Date de naissance</option>
									</select>
								</div>
								<div class="form-group">
									<input id="text" placeholder="un lien vers votre blog ou votre site externe..." type="text" class="form-control" name="link">
								</div>
								
							  
							   <div class="modal-footer">
			
									<button type="submit" class="btn btn-primary" name="valider" value="valider">valider</button>
								  </form>
								</div>

								  </div>
								 								  
							</section>																	
								</div>
							  </div>
							</div>	
				</div>
				<?php
				}
				?>
			</div>
			</div>
		


				
	    <h1>Anciens de l'ISP-Bukavu</h1>
	   <div id="content" class="row">
        <center><h1>Retrouvez vos anciens camarades de promotion</h1><a href="register.php" class="btn btn-success">Rejoindre?</a></center>
		</div>
 
<hr>
					
</div>
			</div>

<?php
include("bas.php");
?>
