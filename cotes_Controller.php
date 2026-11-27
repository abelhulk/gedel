<?php
	class Cotes{
		//Variables de la classe
		private $cnx;
		/*le constructeur de la classe*/ 
		public function __construct() {
			
			function getCotes(){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * FROM cotes");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function getCotesByIdEcole($id){
				$cnx=connex();
				try{
					$rqt=$cnx->query("SELECT * FROM cotes WHERE idEcole='".$id."' ORDER BY intitule ASC");
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function countCotes($id){
				$cotes = getCotesByIdEcole($id);
				$nbr = $cotes->rowCount();
				return $nbr;
			}
			/*la récupération des cotes selon son identifiant'*/
			function getCoteByIdClasseByIdEcole($idClasse, $idEcole){
				$cnx=connex();
				try{
					$sql="SELECT * FROM cotes WHERE idClasse='".$idClasse."' AND idEcole='".$idEcole."'";
					$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}

			function getCoteByIdCoursByIdClasseByIdEcole($idCours,  $idEcole){
				$cnx=connex();
				try{
					$sql="SELECT * FROM cotes WHERE idCours='".$idCours."' AND idEcole='".$idEcole."'";
					$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			function getCotesByIdEleveByByIdEcole($matrEleve,  $idEcole){
				$cnx=connex();
				try{
					$sql="SELECT cotes.idCotation, cotes.matrEleve, cotes.matrEnseignant, cotes.idCours, enseigner.idCours, cours.idCours, cotes.idEcole, cotes.PointPeriode1, cotes.PointPeriode2, cotes.PointPeriode3, cotes.PointPeriode4, cotes.PointExamen1, cotes.PointExamen2, cotes.PointSemestre1, cotes.PointSemestre2, cotes.etat, enseigner.maxPeriode, enseigner.maxExamen, cours.intitule 
							FROM cotes INNER JOIN(enseigner INNER JOIN(cours)) 
							ON (enseigner.idCours=cotes.idCours AND enseigner.idCours = cours.idCours AND enseigner.idEcole = cotes.idEcole AND enseigner.idClasse = cotes.idClasse AND enseigner.anneeScolaire = cotes.anneeScolaire) 
							WHERE cotes.matrEleve='".$matrEleve."' AND cotes.idEcole='".$idEcole."' GROUP BY cotes.idCours ORDER BY cours.intitule ASC ";
					$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			// Récupération  des cotes avec jointure et le maximum des cours
			
			function getCotesCoursMaxByIdEleveByByIdEcole($matrEleve,  $idEcole, $maxPCours){
				$cnx=connex();
				try{
					$sql="SELECT cotes.matrEleve, cotes.matrEnseignant, cotes.idCours, cotes.idEcole,
										cotes.PointPeriode1, cotes.PointPeriode2, cotes.PointPeriode3, cotes.PointPeriode4,
										cotes.PointExamen1, cotes.PointExamen2, cotes.PointSemestre1, cotes.PointSemestre2,  
										enseigner.maxPeriode, enseigner.maxExamen
							FROM cotes INNER JOIN(enseigner) 
							ON (enseigner.idCours = cotes.idCours AND enseigner.idEcole = cotes.idEcole AND enseigner.idClasse = cotes.idClasse AND enseigner.anneeScolaire = cotes.anneeScolaire) 
							WHERE cotes.matrEleve='".$matrEleve."' AND cotes.idEcole='".$idEcole."' AND enseigner.maxPeriode='".$maxPCours."' GROUP BY cotes.idCours";
					$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			// Récupération des totaux cotes élève
			function getTotaux($matrEleve,  $idEcole, $anneeScolaire = null){
				$cnx=connex();
				try{
					$sql="SELECT SUM(cotes.PointPeriode1) AS P1, SUM(cotes.PointPeriode2) AS P2, SUM(cotes.PointPeriode3) AS P3, SUM(cotes.PointPeriode4) AS P4, SUM(cotes.PointExamen1) AS EX1, SUM(cotes.PointExamen2) AS EX2 
								FROM cotes 
								WHERE cotes.matrEleve = :matr AND cotes.idEcole = :ecole"
								.($anneeScolaire !== null ? " AND cotes.anneeScolaire = :annee" : "");
					$rqt = $cnx->prepare($sql);
					$params = array(':matr' => $matrEleve, ':ecole' => $idEcole);
					if($anneeScolaire !== null) $params[':annee'] = $anneeScolaire;
					$rqt->execute($params);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			// Récupération des totaux des cours
			function getTotauxCours($idClasse,  $idEcole, $anneeScolaire){
				$cnx=connex();
				try{
					$sql="SELECT SUM(enseigner.maxPeriode) AS maxP, SUM(enseigner.maxExamen) AS maxEx, enseigner.idClasse
								FROM enseigner
								WHERE enseigner.idClasse='".$idClasse."' AND enseigner.idEcole='".$idEcole."' AND enseigner.anneeScolaire='".$anneeScolaire."'";
								$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			// Récupération des %
			function getPourcentage($matrEleve,  $idEcole, $anneeScolaire){
				$cnx=connex();
				try{
					$sql="SELECT SUM(cotes.PointPeriode1) AS Pourc1, SUM(cotes.PointPeriode2) AS Pourc2, SUM(cotes.PointPeriode3) AS Pourc3, SUM(cotes.PointPeriode4) AS Pourc4, SUM(cotes.PointExamen1) AS PourcEX1, SUM(cotes.PointExamen2) AS PourcEX2 
								FROM cotes 
								WHERE cotes.matrEleve='".$matrEleve."' AND cotes.idEcole='".$idEcole."' AND cotes.anneeScolaire='".$anneeScolaire."'";
					$rqt = $cnx->query($sql);
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
			
			// Encodage 
			function encoder(){
				if(isset($_POST['encoder'])){
					if(isset($_POST['periode']) && $_POST['periode']!=""){
					$cnx=connex();
					$periode=$_POST['periode'];
					try{			
							// Envoi période 1
							if($periode=="p1"){
									$stmt = $cnx->prepare("INSERT INTO gdel.cotes (idCours, matrEleve, matrEnseignant, idClasse, PointPeriode1, idEcole, anneeScolaire) 
																									VALUES (:idCours, :matrEleve, :matrEnseignant, :idClasse, :Point, :idEcole, :anneeScolaire)");
									
							}else if($periode=="p2"){
									$stmt = $cnx->prepare('UPDATE gdel.cotes SET PointPeriode2 = :Point WHERE 
																			matrEleve = :matrEleve AND 
																			idEcole = :idEcole AND 
																			anneeScolaire = :anneeScolaire AND 
																			idCours = :idCours');	
							}else if($periode=="p3"){
									$stmt = $cnx->prepare('UPDATE gdel.cotes SET PointPeriode3 = :Point WHERE 
																			matrEleve = :matrEleve AND 
																			idEcole = :idEcole AND 
																			anneeScolaire = :anneeScolaire AND 
																			idCours = :idCours');	
							}else if($periode=="p4"){
									$stmt = $cnx->prepare('UPDATE gdel.cotes SET PointPeriode4 = :Point WHERE 
																			matrEleve = :matrEleve AND 
																			idEcole = :idEcole AND 
																			anneeScolaire = :anneeScolaire AND 
																			idCours = :idCours');
							}else if($periode=="ex1"){
									$stmt = $cnx->prepare('UPDATE gdel.cotes SET PointExamen1 = :Point, PointSemestre1=(PointPeriode1+PointPeriode2+PointExamen1) WHERE 
																			matrEleve = :matrEleve AND 
																			idEcole = :idEcole AND 
																			anneeScolaire = :anneeScolaire AND 
																			idCours = :idCours');	
							}else if($periode=="ex2"){
									$stmt = $cnx->prepare('UPDATE gdel.cotes SET PointExamen2 = :Point, PointSemestre2=(PointPeriode3+PointPeriode4+PointExamen2) WHERE 
																			matrEleve = :matrEleve AND 
																			idEcole = :idEcole AND 
																			anneeScolaire = :anneeScolaire AND 
																			idCours = :idCours');	
							}
							
							$stmt->bindParam(':idCours', $idCours);
							$stmt->bindParam(':idClasse', $idClasse);
							$stmt->bindParam(':matrEleve', $matrEleve);
							$stmt->bindParam(':matrEnseignant', $matrEnseignant);
							$stmt->bindParam(':Point', $Point);
							$stmt->bindParam(':idEcole', $idEcole);
							$stmt->bindParam(':anneeScolaire', $anneeScolaire);
						
							// insertion d'une ligne
							$crs=getCoursByMatrEnseignantByIdEcoleByIdCours($_SESSION['id'], $_SESSION['ecole'], $_GET['cours'], $_GET['classe']);
							$nbr = $crs->rowCount();
							$i=1;
							foreach($crs as $c){	
								$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],$c['idClasse']);
								$nombre = $eleves->rowCount();
								$j=1;
								foreach($eleves as $e){
									$idCours=$_GET['cours'];
									$idClasse=$c['idClasse'];
									$matrEleve=$e['matrEleve'];
									$matrEnseignant=$_SESSION['id'];
									$Point=$_POST[$j];
									$idEcole=$_SESSION['ecole'];
									$anneeScolaire=$_SESSION['anneeEncours'];
										if($periode=="p1"){
													$reqCote="SELECT * FROM cotes WHERE 
													cotes.matrEnseignant='".$_SESSION['id']."' AND 
													cotes.matrEleve='".$e['matrEleve']."'  AND 
													cotes.idCours='".$_GET['cours']."'  AND 
													cotes.idEcole='".$_SESSION['ecole']."'  AND 
													cotes.idClasse='".$c['idClasse']."'  AND 
													cotes.anneeScolaire='".$_SESSION['anneeEncours']."'";
													
													$rqt = $cnx->query($reqCote);
													$resultat = $rqt->fetch();
													$nbr = $rqt->rowCount();
													$p1=$resultat['PointPeriode1'];
													$p2=$resultat['PointPeriode2'];
													$p3=$resultat['PointPeriode3'];
													$p4=$resultat['PointPeriode4'];
													if($nbr > 0){
																?>
																	<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
																		<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
																		<h3 style="color:white;"><i class="fa fa-times-circle"></i> Vous avez déjà effectuer une cotation pour cette classe</h3>
																	</div>
																<?php
															}else{
																$stmt->execute();	
																?>
																	<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
																		<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
																		<h3><i class="fa fa-check-circle"></i>Enregistrement avec succes</h3>
																	</div>
																<?php
															}
											
										}else {

											$stmt->execute(array(
												':matrEleve'   => $matrEleve,
												':idEcole'   => $idEcole,
												':idCours'   => $idCours,
												':Point' => $Point,
												':anneeScolaire' => $anneeScolaire
											  ));
												if($stmt){
													?>
														<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
																<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
																<h3><i class="fa fa-check-circle"></i>Enregistrement avec succes </h3>
															</div>
													<?php

												}else{
													?>
													<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
														<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
														<h3><i class="fa fa-times-circle"></i><?php echo $rep;?></h3>
													</div>
												<?php
												}	
										}
									$j++;
								}
							}
							
							if($stmt){
								
							}else{
								?>
								<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
									<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
									<i class="fa fa-times-circle"></i>1 <?php echo $rep;?>
								</div>
							<?php
							}	
					}catch(PDOException $except){
						echo"Erreur :".$except->getMessage();
					}	
				}
		}
	}
			// Délibérer les élèves : la modification des cotes
			function deliberer(){
				if(isset($_POST['deliberer'])){
					$cnx=connex();
					//$periode=$_POST['periode'];
					try{	
							// Envoi période 1
							$stmt = $cnx->prepare('UPDATE cotes SET 
																	PointPeriode1 = :PointP1,
																	PointPeriode2 = :PointP2,
																	PointPeriode3 = :PointP3,
																	PointPeriode4 = :PointP4,
																	PointExamen1 = :PointEx1,
																	PointExamen2 = :PointEx2,
																	PointSemestre1=(PointPeriode1+PointPeriode2+PointExamen1),
																	PointSemestre2=(PointPeriode3+PointPeriode4+PointExamen2),
																	obs= :obs,
																	anneeScolaire= :anneeScolaire
																	WHERE 
																	matrEleve = :matrEleve AND 
																	idEcole = :idEcole AND 
																	idCotation = :idCotation AND 
																	anneeScolaire = :anneeScolaire AND 
																	idCours = :idCours');	

							$stmt->bindParam(':idCours', $idCours);
							$stmt->bindParam(':matrEleve', $matrEleve);
							$stmt->bindParam(':PointP1', $PointP1);
							$stmt->bindParam(':PointP2', $PointP2);
							$stmt->bindParam(':PointP3', $PointP3);
							$stmt->bindParam(':PointP4', $PointP4);
							$stmt->bindParam(':PointEx1', $PointEx1);
							$stmt->bindParam(':PointPEex2', $PointEx2);
							$stmt->bindParam(':idEcole', $idEcole);
							$stmt->bindParam(':obs', $obs);
							$stmt->bindParam(':anneeScolaire', $anneeScolaire);
							$stmt->bindParam(':idCotation', $idCotation);
						
							// Modification des lignes
								$vctCotes=getCotesByIdEleveByByIdEcole($_GET['eleves'],  $_SESSION['ecole']);
								$nombre = $vctCotes->rowCount();
								$j=1;
								foreach($vctCotes as $cote){
									$idCours=$_POST['cours'.$j];
									$matrEleve=$_GET['eleves'];
									$PointP1=$_POST['p1'.$j];
									$PointP2=$_POST['p2'.$j];
									$PointP3=$_POST['p3'.$j];
									$PointP4=$_POST['p4'.$j];
									$PointEx1=$_POST['ex1'.$j];
									$PointEx2=$_POST['ex2'.$j];
									$obs=$_POST['obs'.$j];
									$anneeScolaire=$_SESSION['anneeEncours'];
									$idCotation=$_POST['idCotation'.$j];
									$idEcole=$_SESSION['ecole'];
											$stmt->execute(array(
												':matrEleve'   => $matrEleve,
												':idEcole'   => $idEcole,
												':idCours'   => $idCours,
												':PointP1' => $PointP1,
												':PointP2' => $PointP2,
												':PointP3' => $PointP3,
												':PointP4' => $PointP4,
												':PointEx1' => $PointEx1,
												':PointEx2' => $PointEx2,
												':obs' => $obs,
												':anneeScolaire' => $anneeScolaire,
												':idCotation' => $idCotation
											  ));
									$j++;
								}
							if($stmt){
								?>
									<div id="truereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
										<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
										<i class="fa fa-check-circle"></i>Enregistrement avec succes
									</div>
								<?php
							}else{
								?>
								<div id="falsereponse" style="top: 70px; left:25%; text-align:left; width:600px;" >
									<input type="button" class="btn btn-danger"  value="X" onclick="document.getElementById('falsereponse').style.display='none';" style="float:right;">
									<i class="fa fa-times-circle"></i>Echec
								</div>
								<?php
							}	
					}catch(PDOException $except){
						echo"Erreur :".$except->getMessage();
					}
				}
			}
		}
	}
?>
