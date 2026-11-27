<?php
	class Enseignants{
		//Variables de la classe
		private $cnx;
		/*le constructeur de la classe*/ 
		public function __construct() {
			
			function getEnseignants(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * from enseignants");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function getEnseignantsByIdEcole($id){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT enseigner.idEcole, enseigner.idClasse, enseigner.matrEnseignant, enseigner.anneeScolaire, enseigner.maxPeriode, enseigner.maxExamen, enseignants.matrEnseignant, enseignants.nomEnseignant, enseignants.sexeEnseignant, enseignants.postnomEnseignant, enseignants.prenomEnseignant, enseignants.gradeEnseignant, enseignants.login, enseignants.passe, enseignants.urlAvatarEnse 
												FROM enseigner 
												INNER JOIN(enseignants) 
												ON (enseignants.matrEnseignant=enseigner.matrEnseignant) 
												WHERE enseigner.idEcole='".$id."' GROUP BY(enseigner.matrEnseignant)");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function countEnseignants($id){
				$eleves = getEnseignantsByIdEcole($id);
				$nbr = $eleves->rowCount();
				return $nbr;
			}
			/*la récupération d'un enseignant selon son identifiant'*/
			function getEnseignantByMatr($id){
				$cnx=connex();
				try{
					$sql="SELECT * from enseignants where matrEnseignant=".$id;
					$rqt=$cnx->query($sql);
					$tit = $rqt->fetch();
					$enseignant = $tit['nomEnseignant'].' '.$tit['postnomEnseignant'];
					return $enseignant;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}

			function setEnseignants($matrEnseignant, $nomEnseignant, $postnomEnseignant, $prenomEnseignant, $sexeEnseignant, $lieuNaissEnseignant, $dateNaissEnseignant, $gradeEnseignant, $login, $passe, $avatar, $idEcole){
				$cnx=connex();
				try{
					$reponse="ok";
					$sql= "SELECT * FROM enseignants WHERE matrEnseignant = '".$matrEnseignant."' OR login='".$login."'";
					$rqt=$cnx->query($sql);
					$deja=$rqt->rowCount();
					if ($deja!= 0){
							$reponse = "Le matricule et/ou le login suivant(s) : <b>". $matrEnseignant."  ".$login.", </b> est/sont déjà pris par un autre enseignant. Essayez un autre svp ... ! ";
							return $reponse;
					}else{
						$sql_exec='INSERT INTO gdel.enseignants VALUES("'.$matrEnseignant.'","'.$nomEnseignant.'","'.$postnomEnseignant.'","'
												.$prenomEnseignant.'","'.$sexeEnseignant.'","'.$lieuNaissEnseignant.'","'.$dateNaissEnseignant.'","'.$gradeEnseignant.'","'.$login.'","'.$passe.'","'.$avatar.'")';
						$rqt_exec= $cnx->exec($sql_exec);
						if($rqt_exec){
							return $reponse;
						}else{
							$reponse = "Erreur : Contacter le concepteur : <br>";
							return $reponse;
						}	
					}
					return "Erreur d' Enregistrement";
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
		}
		// A corriger
			function updateEnseignant($intitule, $effectif, $idEcole, $id){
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
