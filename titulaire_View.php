<?php 
$active="responsable";
$tashe="administration";
include("haut_titulaire.php");
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("cotes_Controller.php");
include("col_gauche_titulaire.php");
include("upLoadAvatar.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();
$Cotes = new Cotes();

include("formulaires.php");
?>

		<script type="text/javascript">
			function eleve(el){
				var sem=el.options[el.selectedIndex].value;
				el.options[el.selectedIndex].selected="selected";
				window.location='imprimer_bulletin.php?matrEleve=' + sem;
			}
		</script>
		<!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="page-header">Vous êtes titulaire de la : <a href="detail_classe.php?idClasse=<?php echo $_SESSION['classe']; ?>">
					<?php echo getClasseById($_SESSION['classe']); ?></a> ,
					Au sein de l''école : <a href="detail_classe.php?idEcole=<?php echo $_SESSION['ecole']; ?>"> <?php echo getDesignationEcoleById($_SESSION['ecole']); ?>
					<?php enregistrer(); ?> </a></h3>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-mortar-board fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo countElevesClasse($_SESSION['ecole'],$_SESSION['classe']); ?></div>
                                    <div><i> éleves !</i></div>
                                </div>
                            </div>
                        </div>
                        <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Détails</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-tasks fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><img src="<?php echo $_SESSION['image']; ?>" alt="Image" title="<?php echo $_SESSION['nom']." ".$_SESSION['postnom']; ?>" class="img-responsive img-circle" WIDTH="70" HEIGHT="70" style="float:right;"></img></div>
                                    <div><b></b></div>
                                </div>
                            </div>
                        </div>
                        <a href="admin_view_details.php#detailService">
                            <div class="panel-footer">
                                <span class="pull-left"><?php echo $_SESSION['nom']." ".$_SESSION['postnom']; ?></span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-yellow">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-user fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php  echo countEnseignants($_SESSION['ecole']); ?></div>
                                    <div><b>Enseignants !</b></div>
                                </div>
                            </div>
                        </div>
                        <a href="validePalm.php">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-red">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-envelope-square fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">13</div>
                                    <div><b>Suggestions !</b></div>
                                </div>
                            </div>
                        </div>
                        <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">Voir Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
				<?php
					for($n=1; $n<7; $n++){
				?>
				<div class="col-lg-8" id="<?php echo $n; ?>">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                             <h4><i class="fa fa-database "></i>
								<?php 
									if($n==1){ 
										echo $n.' <sup> ère </sup> Période ';
									} else{
										if($n==3){
											echo 'Examen '. ($n-2) .' <sup> er </sup>Trimestre';
										}else if($n==6){
											echo 'Examen '. ($n-4) .' <sup> e </sup>Trimestre';
										}else if($n==2){
											echo ($n).'   <sup> ème </sup> Période ';
										}else if($n==4){
											echo ($n-1).'   <sup> ème </sup> Période ';
										}else if($n==5){
											echo ($n-1).'   <sup> ème </sup> Période ';
										}
									} 
								?> 
								<a class="btn btn-outline btn-success" href="#haut" style="float:right; color: white;"><i class="fa fa-arrow-up " >Haut</i></a></h4>
                        </div>
                        <!-- .panel-heading -->
                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
						<?php
							$cours=getCoursByIdClasseByIdEcole($_SESSION['classe'], $_SESSION['ecole']);
							$nbr = $cours->rowCount();
							if($nbr==0) echo"<div class=\"alert alert-danger  alert-dismissable\">
														 <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
														 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
														 <i class=\"fa fa-times-circle\"></i><strong>Important : </strong><i>Aucun cours trouvé, il est donc impossible de trouver les cotes !</i></h4>
														 <a href=\"#classe\" data-toggle=\"modal\" class=\"alert-link\">Signaler ce manque?</a><br>
														 </div>";
							$i=1;
							foreach($cours as $crs){
						?>
                                <div  id="panel<?php echo $i.$n; ?>" class="panel panel-info">
                                    <div class="panel-heading">
                                        <h4 class="panel-title">
                                            <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $i.$n; ?>"><?php echo $crs['intitule']; ?> :  <?php echo $crs['maxPeriode'] ; ?>   <i class="fa fa-chevron-down fa-fw"></i> </a>
                                        </h4>
                                    </div>
                                    <div id="collapse<?php echo $i.$n; ?>" class="panel-collapse collapse" <?php  /* if($i==1){ echo 'class="panel-collapse collapse in"'; }else{  echo 'class="panel-collapse collapse"'; }*/?> >
                                        <div class="panel-body">
												<table class="table table-striped table-bordered table-hover"  id="myTable<?php echo $i.$n; ?>">
													<thead>
														<tr class="warning">
															<th>N° </th><th>Nom</th><th>Cote obtenue</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$cotes=getCoteByIdCoursByIdClasseByIdEcole($crs['idCours'],  $_SESSION['ecole']);
														$j=1;
														$nombre=$cotes->rowCount();
														if($nombre==0){
																?>
																	<script type="text/javascript">
																		document.getElementById('panel<?php echo $i; ?>').class="panel panel-warning";
																	</script>
															<?php
														}
														foreach($cotes as $vctCotes){
																if($n==1){ 
																	?>
																		<tr class="
																			<?php if($vctCotes['PointPeriode1'] < ($crs['maxPeriode']/2)){ echo "danger"; }else{ echo "success";}?>">
																			<td><b><?php echo $j;?></td>
																			<td><?php echo getEleveByMatr($vctCotes['matrEleve'])?></td>
																			<td><?php echo $vctCotes['PointPeriode1'];?>/<?php echo $crs['maxPeriode'] ; ?> </b></td>
																		</tr>
																	<?php 
																} else if($n==2){
																	?>
																		<tr class="
																			<?php if($vctCotes['PointPeriode2'] < ($crs['maxPeriode']/2)){ echo "danger"; }else{ echo "success";}?>">
																			<td><b><?php echo $j;?></td>
																			<td><?php echo getEleveByMatr($vctCotes['matrEleve'])?></td>
																			<td><?php echo $vctCotes['PointPeriode2'];?>/<?php echo $crs['maxPeriode'] ; ?> </b></td>
																		</tr>
																	<?php 
																} else if($n==3){
																	?>
																		<tr class="
																			<?php if($vctCotes['PointExamen1'] < ($crs['maxExamen']/2)){ echo "danger"; }else{ echo "success";}?>">
																			<td><b><?php echo $j;?></td>
																			<td><?php echo getEleveByMatr($vctCotes['matrEleve'])?></td>
																			<td><?php echo $vctCotes['PointExamen1'];?>/<?php echo $crs['maxExamen'] ; ?> </b></td>
																		</tr>
																	<?php 
																} else if($n==4){
																	?>
																		<tr class="
																			<?php if($vctCotes['PointPeriode3'] < ($crs['maxPeriode']/2)){ echo "danger"; }else{ echo "success";}?>">
																			<td><b><?php echo $j;?></td>
																			<td><?php echo getEleveByMatr($vctCotes['matrEleve'])?></td>
																			<td><?php echo $vctCotes['PointPeriode3'];?>/<?php echo $crs['maxPeriode'] ; ?> </b></td>
																		</tr>
																	<?php 
																} else if($n==5){
																	?>
																		<tr class="
																			<?php if($vctCotes['PointPeriode4'] < ($crs['maxPeriode']/2)){ echo "danger"; }else{ echo "success";}?>">
																			<td><b><?php echo $j;?></td>
																			<td><?php echo getEleveByMatr($vctCotes['matrEleve'])?></td>
																			<td><?php echo $vctCotes['PointPeriode4'];?>/<?php echo $crs['maxPeriode'] ; ?> </b></td>
																		</tr>
																	<?php 
																} else if($n==6){
																	?>
																		<tr class="
																			<?php if($vctCotes['PointExamen2'] < ($crs['maxExamen']/2)){ echo "danger"; }else{ echo "success";}?>">
																			<td><b><?php echo $j;?></td>
																			<td><?php echo getEleveByMatr($vctCotes['matrEleve'])?></td>
																			<td><?php echo $vctCotes['PointExamen2'];?>/<?php echo $crs['maxExamen'] ; ?> </b></td>
																		</tr>
																	<?php 
																} 
														$j++;
														}
														?>
													</tbody>	
												</table>
                                        </div>
                                    </div>
                                </div>
						<?php
							$i++;
							}
						?>	
                            </div>
                        </div>
                        <!-- .panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-6 -->
				<?php // Fin boucle périodes
					}
				?>
			</div>
			<!-- /. ROW  -->
        </div>
        <!-- /#page-wrapper -->
		<script type="text/javascript" src="js/dataTables/jquery.js"></script>
	<?php
		for($n=1; $n<7; $n++){
			$cours=getCoursByIdClasseByIdEcole($_SESSION['classe'], $_SESSION['ecole']);
			$i=1;
			foreach($cours as $cl){
	?>
				<script type="text/javascript">
					var oTable;
					$(document).ready(function() {
					oTable = $('#myTable<?php echo $i.$n; ?>').dataTable({
					"bJQueryUI": true,
					"sPaginationType": "full_numbers",
					"oLanguage": { "sUrl": "js/fr_FR.txt" },
					});
					});
				</script>
	<?php
			$i++;
			}
		}
	?>	
<?php
include("formulaires_titulaire.php");
include("bas_admin.php");
?>
