<?php
	class Classes{
		//Variables de la classe
		private $cnx;
		/*le constructeur de la classe*/ 
		public function __construct() {
			
			function getClasses(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * from classes");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function getClassesByIdEcole($id, $anneeScolaire){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT classes.idClasse, classes.intitule, appartenir.anneeScolaire, appartenir.idClasse FROM appartenir INNER JOIN(classes) ON (classes.idClasse=appartenir.idClasse) WHERE appartenir.idEcole='".$id."' AND appartenir.anneeScolaire='".$anneeScolaire."' ORDER BY classes.intitule ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function countClasses($id, $anneeScolaire){
				$classe = getClassesByIdEcole($id, $anneeScolaire);
				$nbr = $classe->rowCount();
				return $nbr;
			}
			/*la récupération d'une classe selon son identifiant'*/
			function getClasseById($id){
				$cnx=connex();
				try{
					$sql="SELECT * from classes where idClasse='".$id."'";
					$rqt = $cnx->query($sql);
					$cl = $rqt->fetch();
					$intitule = $cl['intitule'];
					return $intitule;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function setClasse($intitule, $section){
				$cnx=connex();
				$rep="ok";
				try{
					$rqt=$cnx->exec('insert into gdel.classes values(NULL,"'.$intitule.'","'.$section.'")');
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
	
			function affecterClasse($idClasse, $idEcole, $anneeScolaire){
				$cnx=connex();
				$rep="ok";
				try{
					$rqt=$cnx->query('insert into gdel.appartenir values(NULL,"'.$idEcole.'","'.$idClasse.'","'.$anneeScolaire.'")');
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
			function updateClasse($intitule, $effectif, $idEcole, $id){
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
