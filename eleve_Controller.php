<?php
	class Eleves{
		/*le constructeur de la classe*/ 
		public function __construct() {
			
			function getEleves(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * from eleves ORDER BY nomEleve ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
			function getElevesInscrits($codeEcole){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT inscrir.matrEleve, inscrir.idEcole, inscrir.idClasse, inscrir.anneeScolaire, eleves.idEleve, eleves.nomEleve, eleves.postnomEleve, eleves.prenomEleve, eleves.urlAvatarEleve, eleves.adresse
												FROM inscrir INNER JOIN(eleves) 
												ON (eleves.idEleve=inscrir.idEleve) 
												WHERE inscrir.idEcole='".$codeEcole."'");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}

			function getElevesByEcoleByIdClasse($codeEcole,$IdClasse){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT inscrir.matrEleve, inscrir.idEcole, inscrir.idClasse, inscrir.anneeScolaire, eleves.idEleve, eleves.nomEleve, eleves.postnomEleve, eleves.dateNaissEleve, eleves.lieuNaissEleve, eleves.prenomEleve, eleves.urlAvatarEleve, eleves.adresse
												FROM inscrir INNER JOIN(eleves) 
												ON (eleves.idEleve=inscrir.idEleve) 
												WHERE inscrir.idEcole='".$codeEcole."' AND inscrir.idClasse='".$IdClasse."' ORDER BY eleves.nomEleve ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function getEleveByMatr($idEleve){
				$cnx=connex();
				try{
					$sql="SELECT inscrir.idEleve, inscrir.matrEleve, eleves.nomEleve, eleves.postnomEleve, eleves.prenomEleve, eleves.urlAvatarEleve 
										FROM inscrir 
										INNER JOIN(eleves) 
										ON (eleves.idEleve=inscrir.idEleve) 
										WHERE inscrir.matrEleve='".$idEleve."'";
					$rqt = $cnx->query($sql);
					$eleve = $rqt->fetch();
					$nom = $eleve['nomEleve'];
					$pnom = $eleve['postnomEleve'];
					$prnom = $eleve['prenomEleve'];
					$nomComplet=$nom." ".$pnom." ".$prnom;
					return $nomComplet;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
			function countEleves(){
				$eleves = getEleves();
				$nbr = $eleves->rowCount();
				return $nbr;
			}
			function countElevesClasse($codeEcole,$IdClasse){
				$eleves = getElevesByEcoleByIdClasse($codeEcole,$IdClasse);
				$nbr = $eleves->rowCount();
				return $nbr;
			}
			function countElevesOfEcole($codeEcole){
				$eleves = getElevesInscrits($codeEcole);
				$nbr = $eleves->rowCount();
				return $nbr;
			}
			function deja($matrEleve, $idEcole){
				$cnx=connex();
					$sql= "SELECT * FROM eleves WHERE idEleve = '".$matrEleve."' AND idEcole='".$idEcole."'";
					$rqt=$cnx->query($sql);
					$deja=$rqt->rowCount();
				return $deja;
			}
			/*la récupération d'un élève selon son identifiant'*/
			function getEleveById($id){
				$cnx=connexion();
				try{
					$sql="SELECT * from eleves where idEleve='".$id."'";
					$rqt=$cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			function getElevesByEcoleByIdClasseByMatrEleve($codeEcole,$IdClasse,$matrEleve){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT inscrir.matrEleve, inscrir.idEcole, inscrir.idClasse, inscrir.anneeScolaire, eleves.idEleve, eleves.nomEleve, eleves.postnomEleve, eleves.dateNaissEleve, eleves.lieuNaissEleve, eleves.prenomEleve, eleves.urlAvatarEleve, eleves.adresse
												FROM inscrir INNER JOIN(eleves) 
												ON (eleves.idEleve=inscrir.idEleve) 
												WHERE 
													inscrir.idEcole='".$codeEcole."' AND 
													inscrir.matrEleve='".$matrEleve."' AND 
													inscrir.idClasse='".$IdClasse."' ORDER BY eleves.nomEleve ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
		
			function setEleve($nomEleve, $postnomEleve, $prenomEleve, $sexeEleve, $lieuNaissEleve, $dateNaissEleve, $avatar, $adresse, $matrEleve, $idClasse){
				$cnx=connex();
				try{
					$reponse="ok";
						$sql_exec='INSERT INTO gdel.eleves VALUES(NULL,"'.$nomEleve.'","'.$postnomEleve.'","'
												.$prenomEleve.'","'.$sexeEleve.'","'.$lieuNaissEleve.'","'.$dateNaissEleve.'","'.$avatar.'","'.$adresse.'")';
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
			function inscrirEleve($matrEleve, $idEleve, $idClasse, $idEcole, $anneeScolaire){
				$cnx=connex();
				try{
					$reponse="ok";
					$sql= "SELECT * FROM inscrir WHERE inscrir.matrEleve = '".$matrEleve."' AND inscrir.anneeScolaire = '".$anneeScolaire."' AND inscrir.idEcole='".$idEcole."'";
					$rqt=$cnx->query($sql);
					$deja=$rqt->rowCount();
					if ($deja!= 0){
							$reponse = "Le matricule : <b>".$matrEleve. ", </b> est déjà pris par un autre l'élève. Essayez un autre svp ... ! ";
							return $reponse;
					}else{
						$sql_exec='INSERT INTO gdel.inscrir VALUES(NULL,"'.$idEleve.'","'.$matrEleve.'","'.$idEcole.'","'.$idClasse.'","'.date('Y/m/d').'","'
												.$anneeScolaire.'")';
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
			function updateEleve($nom, $postnom, $prenom, $sexe, $fonction, $grade, $dateD, $dateF, $login, $passe, $idEcole, $id){
				$cnx=connex();
				try{
					$rqt = $cnx->prepare('UPDATE gdel.eleves SET nom = :nom, postnom = :postnom, prenom = :prenom, classe = :classe, adresse = :adresse  WHERE idResponsable = :id');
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
