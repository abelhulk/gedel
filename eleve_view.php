<?php
$active="eleve";
$matricule=$_POST['matricule'];
include("haut.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("cours_Controller.php");
include("cotes_Controller.php");
include("upLoadAvatar.php");

$Classes = new Classes();
$Eleves = new Eleves();
$Cours = new Cours();
$Cotes = new Cotes();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8" media="printer">
	<title><?php echo TITRESITE; ?></title>
	<link rel="stylesheet" href="css/style.css" type="text/css">
	<link rel="stylesheet" href="css/reponse.css" type="text/css">
	<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
		<script src="bootstrap/js/bootstrap.min.js"></script>
		<script src="bootstrap/js/jquery.js"></script>
		<script src="bootstrap/js/modal.js"></script>
</head>
<body>

	<div class="row">
		<div class="col-lg-2" style="top:120px;">
			<input type="button" class="btn btn-success" value="Identité" onclick="document.getElementById('truereponse').style.display='block';" style="float:right;">
		</div>
		<div class="col-lg-10" style="text-align:center;">
	<?php
		$codeerror="ok";
		$cnx=connex();
		
			$service = "0";
			if(isset($_SESSION['service'])){
				$service = $_SESSION['service'];	
			}

			if(isset($_POST['valider']) || !isset($_SESSION['service'])){
				if(empty($_POST['service']) || empty($_POST['matricule'])){
					$codeerror = "Veuillez completer tous les champs de votre formulaire ! ";
				}else{
					$sql="SELECT inscrir.matrEleve, inscrir.idEleve, inscrir.idClasse, inscrir.anneeScolaire, inscrir.idEcole, eleves.idEleve, eleves.nomEleve, eleves.postnomEleve, eleves.prenomEleve, eleves.sexeEleve, eleves.lieuNaissEleve, eleves.dateNaissEleve, eleves.urlAvatarEleve, eleves.adresse 
							FROM inscrir INNER JOIN(eleves) ON (eleves.idEleve = inscrir.idEleve) 
							WHERE inscrir.matrEleve='".$matricule."'";
					$rep = $cnx->query($sql);
					$nbr=$rep->rowCount();
						while($ss=$rep->fetch(PDO::FETCH_ASSOC)){
							
							$_SESSION['id']=$ss['matrEleve'];
							$_SESSION['nom']=$ss['nomEleve'];
							$_SESSION['postnom']=$ss['postnomEleve'];
							$_SESSION['prenom']=$ss['prenomEleve'];
							$_SESSION['sexe']=$ss['sexeEleve'];
							$_SESSION['photo']=$ss['urlAvatarEleve'];
							$_SESSION['adresse']=$ss['adresse'];
							$_SESSION['dateNaiss']=$ss['dateNaissEleve'];
							$_SESSION['lieuNaiss']=$ss['lieuNaissEleve'];
							$_SESSION['ecole']=$ss['idEcole'];
							$_SESSION['classe']=$ss['idClasse'];
							$_SESSION['service']=$service;
							
							// Informations de l'école
							$parametre=$cnx->query("SELECT * FROM config WHERE idEcole='".$ss['idEcole']."' ");
							$config=$parametre->fetch();
							$_SESSION['anneeEncours']=$config['anneeEncours'];
						}
					$service = $_POST['service'];
					$_SESSION['service'] = $_POST['service'];
				}
			}
			if($nbr > 0){ ?>
						<div class="jumbotron">
							<p> 
								<?php if($_SESSION['sexe']=="M") { echo "Mr"; }else{ echo "Mlle";} ?> : <b>
								<?php echo $_SESSION['nom']." ".$_SESSION['postnom']; ?>
								</b>, Vous venez de vous connecter comme élève de la <br>
								<?php echo getClasseById($_SESSION['classe'])." , au cours de l'année ".$_SESSION['anneeEncours']; ?>
							</p>
								<div id="truereponse" style="top:130px; left:0%; text-align:left; width:290px;">
									<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
									<img src="<?php echo $_SESSION['photo'];?>" style="float:left; width:70px;" />
									Nom : <?php echo $_SESSION['nom']. " " . $_SESSION['postnom'].'<br>';?>
									Prénom: <?php echo $_SESSION['prenom'].'<br>';?>
									Classe : <?php echo getClasseById($_SESSION['classe']).'<br>';?>
									Adresse: <?php echo $_SESSION['adresse'].'<br>';?>
									Lieu de naissance: <?php echo $_SESSION['lieuNaiss'].'<br>';?>
									Date de naissance: <?php echo afficheDate($_SESSION['dateNaiss']).'<br>';?>
								</div>
								<div id=cotanctBox style="top:300px; left:0%; text-align:left; width:290px;">
									<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('cotanctBox').style.display='none';" style="float:right;">
									Cotactez-nous !
										</br>
										<input type="text" placeholder="Objet" name="objet" class="form-control"/>
										</br>
										<textarea name="corps" class="form-control"></textarea>
										</br>
										<input type="submit" name="objet" class="btn btn-success"/>
								</div>
								<input type="button" class="btn btn-success"  value="Contact" onclick="document.getElementById('cotanctBox').style.display='block';" style="float:right; top: 350px">
								<div class="col-lg-12">
									<div class="table-responsive table table-striped table-bordered table-hover"  id="dataTables-example">
										<table class="table col-lg-12">
											<thead>
												<tr class="success">
													<th style="text-align:center;">N° </th>
													<th style="text-align:center;">Cours</th>
													<th style="text-align:center;">P1</th>
													<th style="text-align:center;">P2</th>
													<th style="text-align:center;">EX1</th>
													<th style="text-align:center;">P3</th>
													<th style="text-align:center;">P4</th>
													<th style="text-align:center;">EX2</th>
												</tr>
											</thead>
											<tbody>
											<?php
												
													$vctCotes=getCotesByIdEleveByByIdEcole($_SESSION['id'],  $_SESSION['ecole']);
													$nombre = $vctCotes->rowCount();
														if($nombre==0) echo"<div class=\"alert alert-danger  alert-dismissable\">
																		<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
																		 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
																		 <i class=\"fa fa-times-circle\"></i><strong>Important : </strong><i>Aucune cote disponible !</i></h4>
																		<a href=\"#eleve\" data-toggle=\"modal\" class=\"alert-link\">Signaler le dirigéant ?</a> .
																		 </div>";
													 $j=1;
													foreach($vctCotes as $cotes){
														
													?>
														<tr>
															<td><b><?php echo $j;?></td>
															<td><b><?php echo getCoursById($cotes['idCours']); ?> </td>
															<td>
																 <div class="form-group input-group <?php if($cotes['PointPeriode1'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p1<?php echo $j;?>" value="<?php echo $cotes['PointPeriode1'];?>" readonly class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointPeriode2'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p2<?php echo $j;?>" value="<?php echo $cotes['PointPeriode2'];?>" readonly class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group has-success <?php if($cotes['PointExamen1'] < ($cotes['maxExamen']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																		<input type="number" id="champ<?php echo $j;?>" name="ex1<?php echo $j;?>" value="<?php echo $cotes['PointExamen1'];?>" readonly class="form-control" />
																		<span class="input-group-addon"> /<?php echo $cotes['maxExamen']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointPeriode3'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p3<?php echo $j;?>" value="<?php echo $cotes['PointPeriode3'];?>" readonly class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointPeriode4'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p4<?php echo $j;?>" value="<?php echo $cotes['PointPeriode4'];?>" readonly class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointExamen2'] < ($cotes['maxExamen']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="ex2<?php echo $j;?>" value="<?php echo $cotes['PointExamen2'];?>" readonly class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxExamen']; ?></span>
																</div>
																<input type="hidden" id="champ<?php echo $j;?>" name="eleve<?php echo $j;?>" value="<?php echo $cotes['matrEleve'];?>" readonly class="form-control" readonly/>
																<input type="hidden" id="champ<?php echo $j;?>" name="cours<?php echo $j;?>" value="<?php echo $cotes['idCours'];?>" readonly class="form-control" readonly/>
																<input type="hidden" id="champ<?php echo $j;?>" name="ecole<?php echo $j;?>" value="<?php echo $_SESSION['ecole'];?>" readonly class="form-control" readonly/></td>
															
														</tr>
															
													<?php
													$j++;
													}
														$tatalCours=getTotauxCours($_SESSION['classe'], $_SESSION['ecole'], $_SESSION['anneeEncours']);
														$tot=$tatalCours->fetch();
														$maxP=$tot['maxP'];
														$maxEx=$tot['maxEx'];
													$totaux=getTotaux($_SESSION['id'],  $_SESSION['ecole']);
													foreach($totaux as $tot){
													?>
													<tr class="info">
														<td style="text-align:right;" colspan="2"><b>Totaux :</b></td>
														<td style="text-align:center;"><b><?php echo $tot['P1'];?> /<?php  echo $maxP;?></b></td>
														<td style="text-align:center;"><b><?php echo $tot['P2'];?> /<?php  echo $maxP;?></b></td>
														<td style="text-align:center;"><b><?php echo $tot['EX1'];?> /<?php  echo $maxEx;?></b></td>
														<td style="text-align:center;"><b><?php echo $tot['P3'];?> /<?php  echo $maxP;?></b></td>
														<td style="text-align:center;"><b><?php echo $tot['P4'];?> /<?php  echo $maxP;?></b></td>
														<td style="text-align:center;"><b><?php echo $tot['EX2'];?>  /<?php  echo $maxEx;?></b></td>
													</tr>	
													<?php
													}
													$pourcentage=getPourcentage($_SESSION['id'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
													foreach($pourcentage as $pourc){
													?>
													<tr class="info">
														<td style="text-align:right;" colspan="2"><b>Pourcentage :</b></td>
														<td style="text-align:center;"><b><?php  echo round($pourc['Pourc1']*100/$maxP,2);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo round($pourc['Pourc2']*100/$maxP,2);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo round($pourc['PourcEX1']*100/$maxP,2);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo round($pourc['Pourc3']*100/$maxP,2);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo round($pourc['Pourc4']*100/$maxP,2);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo round($pourc['PourcEX2']*100/$maxP,2);?> %</b></td>
													</tr>
													<?php
													}
													?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
					<?php
			}else{
					?>
						<div class="jumbotron">
							<h1>Echec Connexion!</h1>
							<p>
								<?php echo "Vérifier votre matricule";?><br>
								<a href="#infoA" data-toggle="modal" class="btn btn-danger">Try again...</a>
							</p>
						</div>
					<?php
			}
	?>
	</div>
	<div class="col-lg-2"></div>
	</div>
<?php
include("bas.php");
?>
