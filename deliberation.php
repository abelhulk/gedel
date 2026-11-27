<?php 
$active="titulaire";
$tashe="deliberation";
include("haut_titulaire.php");
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("cotes_Controller.php");
include("col_gauche_respo.php");
include("upLoadAvatar.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();
$Cotes = new Cotes();

//$nombre = 0;
include("formulaires.php");

	/*	if(isset($_GET['cours'])){
			$anciens = getAnnuaire($_GET['edition']);
		}
	*/
?>

	<script type="text/javascript">
		function eleves(c){
			var sem=c.options[c.selectedIndex].value;
			c.options[c.selectedIndex].selected="selected";
			window.location='deliberation.php?eleves=' + sem;
		}
	</script>
            <!-- /.navbar-static-side -->
        </nav>

       <div id="page-wrapper">
	
			<!-- début rech -->
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-graduation-cap  fa-fw"></i>ELEVES  :
						<select onchange="eleves(this)">
							<option value=" "> Elèves ... </option>
							<?php
								$elv=getElevesByEcoleByIdClasse($_SESSION['ecole'], $_SESSION['classe']);
								
								$nbr = $elv->rowCount();
								if($nbr==0) echo '<option value=" "> Aucun élève dans cette classe !</option>';
								$eleves = (isset($_GET['eleves'])) ? $_GET['eleves'] : 0;
								
								foreach($elv as $e){
								?>
									<option value="<?php echo $e['matrEleve'];?>"><?php echo $e['nomEleve']." ".$e['postnomEleve']." ".$e['prenomEleve'];?></option>
								<?php
								}
							?>
						</select>
					</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
		<?php deliberer(); ?>
		<!-- Fin rech -->
		<!-- Début affich -->
			<div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="glyphicon glyphicon-move"></i> Délibération  <span style="float:right;">
									<form method="POST" action="#" enctype="multipart/form-data">
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
						<?php
							if(isset($_GET['eleves'])){
						?>
								<div class="table-responsive table table-striped table-bordered table-hover"  id="dataTables-example">
										<table class="table col-lg-12">
											<h4 style="text-align:center;">Elève :<b> <?php echo getEleveByMatr($_GET['eleves'])." </b> , Classe : <b>". getClasseById($_SESSION['classe'])."</b>"; ?></h4>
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
													<th style="text-align:center;">OBS.</th>
												</tr>
											</thead>
											<tbody>
											<?php
												
													$vctCotes=getCotesByIdEleveByByIdEcole($_GET['eleves'],  $_SESSION['ecole']);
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
																	<input type="number" id="champ<?php echo $j;?>" name="p1<?php echo $j;?>" value="<?php echo $cotes['PointPeriode1'];?>" onkeyup="aff()" class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointPeriode2'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p2<?php echo $j;?>" value="<?php echo $cotes['PointPeriode2'];?>" onkeyup="aff()" class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group has-success <?php if($cotes['PointExamen1'] < ($cotes['maxExamen']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																		<input type="number" id="champ<?php echo $j;?>" name="ex1<?php echo $j;?>" value="<?php echo $cotes['PointExamen1'];?>" onkeyup="aff()" class="form-control" />
																		<span class="input-group-addon"> /<?php echo $cotes['maxExamen']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointPeriode3'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p3<?php echo $j;?>" value="<?php echo $cotes['PointPeriode3'];?>" onkeyup="aff()" class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointPeriode4'] < ($cotes['maxPeriode']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="p4<?php echo $j;?>" value="<?php echo $cotes['PointPeriode4'];?>" onkeyup="aff()" class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxPeriode']; ?></span>
																</div>
															</td>
															<td>
																<div class="form-group input-group <?php if($cotes['PointExamen2'] < ($cotes['maxExamen']/2)){ echo 'has-error'; }else{echo 'has-success'; }?>">
																	<input type="number" id="champ<?php echo $j;?>" name="ex2<?php echo $j;?>" value="<?php echo $cotes['PointExamen2'];?>" onkeyup="aff()" class="form-control" />
																	<span class="input-group-addon"> /<?php echo $cotes['maxExamen']; ?></span>
																</div>
																<input type="hidden" id="champ<?php echo $j;?>" name="eleve<?php echo $j;?>" value="<?php echo $cotes['matrEleve'];?>" onkeyup="aff()" class="form-control" readonly/>
																<input type="hidden" id="champ<?php echo $j;?>" name="cours<?php echo $j;?>" value="<?php echo $cotes['idCours'];?>" onkeyup="aff()" class="form-control" readonly/>
																<input type="hidden" id="champ<?php echo $j;?>" name="ecole<?php echo $j;?>" value="<?php echo $_SESSION['ecole'];?>" onkeyup="aff()" class="form-control" readonly/></td>
																<input type="hidden" id="champ<?php echo $j;?>" name="idCotation<?php echo $j;?>" value="<?php echo $cotes['idCotation'];?>" onkeyup="aff()" class="form-control" readonly/></td>
															<td  colspan="2"><input name="obs<?php echo $j;?>" class="form-control"/></td>
														</tr>
															
													<?php
													$j++;
													}
														$tatalCours=getTotauxCours($_SESSION['classe'], $_SESSION['ecole'], $_SESSION['anneeEncours']);
														$tot=$tatalCours->fetch();
														$maxP=$tot['maxP'];
														$maxEx=$tot['maxEx'];
													$totaux=getTotaux($_GET['eleves'],  $_SESSION['ecole']);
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
													if(!function_exists('gedelPct')){ function gedelPct($v, $max){ return ($v === null || empty($max)) ? '-' : round($v * 100 / $max, 2); } }
													$pourcentage=getPourcentage($_GET['eleves'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
													foreach($pourcentage as $pourc){
													?>
													<tr class="info">
														<td style="text-align:right;" colspan="2"><b>Pourcentage :</b></td>
														<td style="text-align:center;"><b><?php  echo gedelPct($pourc['Pourc1'], $maxP);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo gedelPct($pourc['Pourc2'], $maxP);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo gedelPct($pourc['PourcEX1'], $maxEx);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo gedelPct($pourc['Pourc3'], $maxP);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo gedelPct($pourc['Pourc4'], $maxP);?> %</b></td>
														<td style="text-align:center;"><b><?php  echo gedelPct($pourc['PourcEX2'], $maxEx);?> %</b></td>
													</tr>
													<?php
													}
													?>
											</tbody>
										</table>
										</div>
										<hr>
								<button type="reset" class="btn btn-danger" ><i class="fa fa-times-circle"></i>Annuler</button>
								<button type=submit id="save" name="deliberer" value="Délibérer" class="btn btn-success">
								<i class="fa fa-save"></i> Délibérer </button>
								</div>
								<hr>
							</form>
							<?php									
								}
							?>
							
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-8 -->
		<!-- Fin affich -->
            </div>
            <!-- /.row -->
</div>
<script>
	function verification(){ 
		var total=0; 
		var i=1;
		var nbr= <?php  echo $nombre; ?>;
		for (i=1;i<nbr;i++){
			if (isNaN(document.getElementById('champ'+i).value) == true){
				alert('Merci de saisir un nombre. calcul Impossible.');
				document.getElementById('champ'+i).value=0;
			}else{
						if (document.getElementById('champ'+i).value!=null){
								//total=total+parseInt(document.getElementById('champ'+i).value); 
						}
			} 	
		}
		/*document.getElementById('total').value=total; 
		var maxp=document.getElementById('maxP').value;
		document.getElementById('pourc').value=Math.round(((total * 100 ) / maxp)* 100) / 100;
		document.getElementById('pourc').value = (total * 100) / maxp; */
	}

	function aff2(){ 
		var i=<?php  echo $nombre; ?>;
		alert(i);
	}
</script>
<?php
include("formulaires_titulaire.php");
include("bas_admin.php");
?>
