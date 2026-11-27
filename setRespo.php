<?php
require_once __DIR__ . '/mysql_compat.php';
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("code.php");
include("upLoadAvatar.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();

if(isset($_POST['saveRespo'])){
	
			$nom = mysql_real_escape_string($_POST['nomResponsable']);
			$postnom = mysql_real_escape_string($_POST['postnomResponsable']);
			$prenom = mysql_real_escape_string($_POST['prenomResponsable']);
			$sexe= mysql_real_escape_string($_POST['sexe']);
			$fonction = mysql_real_escape_string($_POST['fonction']);
			$service= mysql_real_escape_string($_POST['service']);
			$grade= mysql_real_escape_string($_POST['grade']);
			$dateD = mysql_real_escape_string($_POST['dateDebutFonction']);
			$dateF = "0000/00/00";
			$login = mysql_real_escape_string($_POST['login']);
			$passe = mysql_real_escape_string($_POST['passe']);
			$cpasse = mysql_real_escape_string($_POST['cpasse']);
			$avatar = uploadAvatar($_FILES['avatar']);
			
			// gestion date
			$d=explode("/",$dateD);
			$date=$d[2]."/".$d[1]."/".$d[0];
			$dateD=$date;
			// end gestion date

					if($_POST['passe'] == $_POST['cpasse']){
						
						
						$qry=$cnx->query("SELECT * FROM ecoles ORDER BY ecoles.codeEcole DESC LIMIT 1");
						$ecole=$qry->fetch(PDO::FETCH_ASSOC);
						$idEcole=$ecole['codeEcole'];
						
						$rep = setResponsable($nom, $postnom, $prenom, $sexe, $fonction, $service, $grade, $dateD, $dateF, $login, $passe, $idEcole,$avatar);

						$rep="ok";
					}else{
						$rep = "Les deux mot de passes doivent être conformes";
					}

			if($rep =="ok"){
					$rep = $cnx->query("SELECT * FROM responsables WHERE login = '".$login."' and passe= '".$passe."'");
					while($ss= $rep->fetch()){
						session_start();
						$_SESSION['id']=$ss['idResponsable'];
						$_SESSION['login']=$ss['login'];
						$_SESSION['password']=$ss['passe'];
						$_SESSION['nom']=$ss['nomResponsable'];
						$_SESSION['postnom']=$ss['postnomResponsable'];
						$_SESSION['ecole']=$ss['idEcole'];
						$_SESSION['grade']=$ss['grade'];
						$_SESSION['service']="responsable";
						
						$parametre=$cnx->query("SELECT * FROM config WHERE idEcole='".$ss['idEcole']."' ");
						$config=$parametre->fetch();
						$_SESSION['anneeEncours']=$config['anneeEncours'];
						
						header('location:responsable_View.php');
					}
			}else{ ?>
				<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
					<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
					<i class="fa fa-times-circle"></i><?php echo $rep;?>
				</div>
			<?php
	}
}
?>