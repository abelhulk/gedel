<?php
	class Cours{
		//Variables de la classe
		private $cnx;
		/*le constructeur de la classe*/ 
		public function __construct() {
			
			function getCours(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * FROM cours");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function getCoursByIdEcole($id){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * from cours WHERE idEcole='".$id."' ORDER BY intitule ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function getCoursByMatrEnseignantByIdEcole($matrEnseignant, $id){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT enseigner.idClasse, enseigner.anneeScolaire, enseigner.matrEnseignant, enseigner.idCours, enseigner.idEcole, enseigner.id, enseigner.maxPeriode, enseigner.maxExamen, cours.idCours as cours, cours.intitule 
													FROM enseigner INNER JOIN (cours) 
													ON (enseigner.idCours=cours.idCours) 
													WHERE enseigner.idEcole='".$id."' AND enseigner.matrEnseignant='".$matrEnseignant."' ORDER BY intitule ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function getCoursByIdClasseByIdEcole($idClasse, $idEcole){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT cours.idCours, cours.intitule, enseigner.idCours, enseigner.matrEnseignant, enseigner.idClasse, enseigner.maxPeriode, enseigner.maxExamen 
													FROM cours INNER JOIN(enseigner) 
													ON ( cours.idCours=enseigner.idCours ) 
													WHERE enseigner.idEcole='".$idEcole."' AND enseigner.idClasse='".$idClasse."' ORDER BY intitule ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function get1CoursByIdClasseByIdEcole($idClasse, $idEcole){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * FROM cours WHERE idEcole='".$idEcole."' AND idClasse='".$idClasse."' ORDER BY intitule ASC");
					$cours = $rqt->fetch();
					$intitule=$cours['intitule'];
					return $intitule;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
			function getCoursByMatrEnseignantByIdEcoleByIdCours($matrEnseignant, $id, $idCours, $idClasse){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT enseigner.idClasse,enseigner.matrEnseignant, enseigner.idCours, enseigner.idEcole, enseigner.maxPeriode, enseigner.maxExamen, cours.idCours, cours.intitule 
													FROM enseigner INNER JOIN (cours) 
													ON (enseigner.idCours=cours.idCours) 
													WHERE enseigner.idEcole='".$id."' AND 
													enseigner.matrEnseignant='".$matrEnseignant."' AND 
													enseigner.idClasse='".$idClasse."' AND 
													enseigner.idCours='".$idCours."' GROUP BY enseigner.idCours ORDER BY intitule ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function countCours($id){
				$classe = getCoursByIdEcole($id);
				$nbr = $classe->rowCount();
				return $nbr;
			}
			/*la récupération des cours selon  identifiant de l'école*/
			function getCoursById($id){
				$cnx=connex();
				try{
					$sql="SELECT * from cours where idCours=".$id;
					$rqt = $cnx->query($sql);
					$cl = $rqt->fetch();
					$intitule = $cl['intitule'];
					return $intitule;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function getCoursByMax($idEcole, $idClasse){
				$cnx=connex();
				try{
					$sql="SELECT cours.idCours, enseigner.maxPeriode, enseigner.maxExamen, enseigner.idClasse 
								FROM cours INNER JOIN(enseigner) ON (enseigner.idCours=cours.idCours) 
								WHERE enseigner.idEcole='".$idEcole."' AND enseigner.idClasse='".$idClasse."' 
								GROUP BY enseigner.maxPeriode ORDER BY enseigner.maxPeriode ASC";
					$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
			function setCours($intitule){
				$cnx=connex();
				try{
					$reponse="ok";
					$rqt=$cnx->exec('insert into gdel.cours values(NULL,"'.$intitule.'")');
					if($rqt){
							return $reponse;
						}else{
							$reponse = "Erreur : Contacter le concepteur : <br>";
							return $reponse;
						}	
					return "Erreur d' Enregistrement";
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
		function affecterCours($idCours, $maxPeriode, $maxExamen, $matrEnseignant, $idClasse, $idEcole, $anneescolaire){
				$cnx=connex();
				try{
					$reponse="ok";
						$sql_exec='INSERT INTO gdel.enseigner VALUES(NULL,"'.$idEcole.'","'.$idClasse.'","'.$matrEnseignant.'","'.$idCours.'","'.$maxPeriode.'","'.$maxExamen.'","'.$anneescolaire.'")';
						$rqt_exec= $cnx->exec($sql_exec);

						if($rqt_exec){
							return $reponse;
						}else{
							$reponse = "Erreur : Contacter le concepteur : <br>";
							return $reponse;
						}	
					return "Erreur d' Enregistrement";
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
		}
		
			function updateCours($intitule, $effectif, $idEcole, $id){
				$cnx=connex();
				try{
					$rqt = $cnx->prepare('UPDATE gdel.classes SET intutile = :intitule, effectif = :effectif, idEcole = :idEcole  WHERE idEcole = :id');
					$rqt->execute(array(
					':id'   => $id,
					':effectif' => $effectif,
					':idEcole' => $idEcole,
					':intitule' => $intitule					
					));
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		}
}
?>
