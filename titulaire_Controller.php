<?php
	class Titulaires{
		//Variables de la classe
		private $cnx;
		/*le constructeur de la classe*/ 
		public function __construct() {
			
			function getTitulares(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * FROM titulaires");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function getTitulairesByIdEcole($id){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * FROM titulaires WHERE idEcole='".$id."'");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}			
			function getTitulaireByEcoleByClasse($idEcole, $idClasse, $anneeScolaire){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT titulaires.idClasse, titulaires.idTitulaire, titulaires.matrEnseignant, titulaires.anneeScolaire, enseignants.nomEnseignant, enseignants.postnomEnseignant, enseignants.gradeEnseignant, enseignants.prenomEnseignant, enseignants.urlAvatarEnse 
												FROM titulaires INNER JOIN(enseignants) 
												ON (enseignants.matrEnseignant=titulaires.matrEnseignant) 
												WHERE titulaires.idClasse='".$idClasse."'  and titulaires.idEcole='".$idEcole."' and titulaires.anneeScolaire='".$anneeScolaire."' LIMIT 1");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function countTitulaires($id){
				$titulaire = getTitulairesByIdEcole($id);
				$nbr = $titulaire->rowCount();
				return $nbr;
			}
			/*la récupération d'un élève selon son identifiant'*/
			function getTitulaireById($id){
				$cnx=connex();
				try{
					$sql="SELECT * FROM titulaires WHERE matriculTitulaire=".$id;
					$rqt = $cnx->query($sql);
					$tit = $rqt->fetch();
					$nom = $tit['nomTit'];
					$pnom = $tit['postnomTit'];
					$nomComplet=$nom." ".$pnom;
					return $nomComplet;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function setTitulaire($matrEnseignant, $idClasse, $idEcole, $anneeScolaire){
				$cnx=connex();
				$rep="ok";
				try{
					
					// il est déjà titulaire
					$sql= "SELECT * FROM titulaires WHERE matrEnseignant = '".$matrEnseignant."' AND idEcole='".$idEcole."' AND anneeScolaire='".$anneeScolaire."'";
					$rqt=$cnx->query($sql);
					$cl = $rqt->fetch();
					$idClasseDeja = $cl['idClasse'];
					$deja=$rqt->rowCount();
					
					// elle a déjà un titulaire
					$sql1= "SELECT * FROM titulaires WHERE idClasse = '".$idClasse."' AND idEcole='".$idEcole."' AND anneeScolaire='".$anneeScolaire."'";
					$rqt1=$cnx->query($sql1);
					$tit = $rqt1->fetch();
					$matrTitDeja = $tit['matrEnseignant'];
					$deja1=$rqt1->rowCount();
					
					if ($deja!= 0){
							$rep = "Ce titulaire : <b>".getEnseignantByMatr($matrTitDeja).", </b> est déjà titulaire de la classe : <b>". getClasseById($idClasseDeja) ."</b> . Essayez un autre svp ... ! ";
							return $rep;
					}else if ($deja1!= 0){
							$rep = "Cette classe : <b>". getClasseById($idClasse) .", </b> a déjà un titulaire : <b>".getEnseignantByMatr($matrTitDeja)."</b> . Essayez un autre svp ... ! ";
							return $rep;
					}else{
						$rqt=$cnx->exec('insert into gdel.titulaires values(NULL,"'.$matrEnseignant.'","'.$idClasse.'","'.$idEcole.'","'.$anneeScolaire.'")');
						return $rep;
					}
					
					/*$deja=$cnx->query("SELECT * FROM titulaires WHERE titulaires.idClasse='".$idClasse."' OR titulaires.matrEnseignant='".$matrEnseignant."'  AND titulaires.idEcole='".$idEcole."' and titulaires.anneeScolaire='".$anneeScolaire."'");
					$nbr=$deja->rowCount();
					if($nbr > 0){
						$rep="Impossible d'affecter ce titulaire dans cette classe";
						return $rep;
					}else{
						$rqt=$cnx->exec('insert into gdel.titulaires values(NULL,"'.$matrEnseignant.'","'.$idClasse.'","'.$idEcole.'","'.$anneeScolaire.'")');
						return $rep;
					}*/
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function updateTitualire($matrEnseignant, $idEcole, $anneeScolaire, $id){
				$cnx=connex();
				$rep="ok";
				try{
					$rqt = $cnx->prepare('UPDATE gdel.titulaires 
														SET matrEnseignant = :matrEnseignant, 
														idEcole = :idEcole, 
														anneeScolaire = :anneeScolaire  
														WHERE idTitulaire = :id');
					$rqt->execute(array(
					':id'   => $id,
					':matrEnseignant' => $matrEnseignant,
					':idEcole' => $idEcole,
					':anneeScolaire' => $anneeScolaire					
					));
					return $rep;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
	}
}
?>
