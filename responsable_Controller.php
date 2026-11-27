<?php
	class Responsables{
		//Variables de la classe
		private $cnx;
		/*le constructeur de la classe*/ 
		public function __construct() {
			function getResposables(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * from responsables");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			/*la récupération d'un responsable selon son identifiant'*/
			function getResponsableById($id){
				$cnx=connex();
				try{
					$sql="SELECT * from responsables where idResponsable=".$id;
					$rqt=$cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}			
			function getResponsableByIdEcole($id){
				$cnx=connex();
				try{
					$sql='SELECT * from responsables where idEcole="'.$id.'"';
					$query=$cnx->query($sql);
					return $query;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function setResponsable($nom, $postnom, $prenom, $sexe, $fonction, $service, $grade, $dateD, $dateF, $login, $passe, $idEcole,$avatar){
				$cnx=connex();
				try{
					$rqt=$cnx->exec('insert into gdel.responsables values(NULL,"'.$nom.'","'.$postnom.'","'
								.$prenom.'","'.$sexe.'","'.$fonction.'","'.$service.'","'.$grade.'","'.$dateD.'","'.$dateF.'","'.$login.'","'.$passe.'","'.$avatar.'","'.$idEcole.'")');
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function updateResponsable($nom, $postnom, $prenom, $sexe, $fonction, $grade, $dateD, $dateF, $login, $passe, $idEcole, $id){
				$cnx=connex();
				try{
					$rqt = $cnx->prepare('UPDATE gdel.responsables SET nom = :nom, postnom = :postnom, prenom = :prenom, classe = :classe, adresse = :adresse  WHERE idResponsable = :id');
					$rqt->execute(array(
					':id'   => $id,
					':nom' => $nom,
					':postnom' => $postnom,
					':prenom' => $prenom,
					':classe' => $classe,
					':adresse' => $adresse
					));
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
	}
}
?>
