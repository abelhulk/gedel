<?php 
$active="responsable";
include("haut_enseignant.php");
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("cotes_Controller.php");
include("col_gauche_enseignant.php");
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
		function cours(c){
			var cours=c.options[c.selectedIndex].value;
			var classe=c.options[c.selectedIndex].id;
			c.options[c.selectedIndex].selected="selected";
			window.location='enseignant_View.php?cours=' + cours +'&classe=' + classe;
		}
	</script>
            <!-- /.navbar-static-side -->
        </nav>

       <div id="page-wrapper">
	
			<!-- début rech -->
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-database fa-fw"></i>ENCODAGE DES COTES 
						<select onchange="cours(this)">
							<?php
								$crs=getCoursByMatrEnseignantByIdEcole($_SESSION['id'], $_SESSION['ecole']);
								$nbr = $crs->rowCount();
								$cours = (isset($_GET['cours'])) ? $_GET['cours'] : 0;
								
								if($nbr==0) echo'<option value=" "> Pas de cours pour vous !!!</option>';
								else echo'<option value=" "> Cours et Classe ...</option>';
								
								foreach($crs as $c){
								?>
									<option id="<?php echo $c['idClasse'];?>" value="<?php echo $c['idCours'];?>" ><?php echo $c['intitule']." (".getClasseById($c['idClasse']).")";?> </option>
								<?php 
								}
							?>
						</select>
					</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
		<?php encoder(); ?>
		<!-- Fin rech -->
		<!-- Début affich -->
			<div class="row">
                <div class="col-lg-8">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <i class="fa fa-database"></i> Entrez les cotes <span style="float:right;">
									<form method="POST" action="#" enctype="multipart/form-data">
										<div class="form-group">
											<label>Période :</label>
											<label class="radio-inline">
												<input type="radio" name="periode" id="optionsP1" value="p1" <?php if($_SESSION['periodeEncours']=="periode1"){ echo "checked"; }  ?>>1
											</label>
											<label class="radio-inline">
												<input  type="radio" name="periode" id="optionsP2" value="p2" <?php if($_SESSION['periodeEncours']=="periode2"){ echo  "checked"; } ?>>2
											</label>																	
											<label class="radio-inline">
												<input type="radio" name="periode" id="optionsEx1" value="ex1" <?php if($_SESSION['periodeEncours']=="examen1"){ echo "checked"; }  ?>>Examen 1
											</label>
											<label class="radio-inline">
												<input type="radio" name="periode" id="optionsP3" value="p3" <?php if($_SESSION['periodeEncours']=="periode3"){ echo "checked"; }  ?>>3
											</label>
											<label class="radio-inline">
												<input type="radio" name="periode" id="optionsP4" value="p4" <?php if($_SESSION['periodeEncours']=="periode4"){ echo "checked"; }  ?>>4
											</label>
											<label class="radio-inline">
												<input type="radio" name="periode" id="optionsEx2" value="ex2" <?php if($_SESSION['periodeEncours']=="examen2"){ echo " checked"; } ?>>Examen 2
											</label>
										</div>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
							<?php
								if(isset($_GET['cours'])){
									$cours=getCoursByMatrEnseignantByIdEcoleByIdCours($_SESSION['id'], $_SESSION['ecole'], $_GET['cours'], $_GET['classe']);
									$nombre = $cours->rowCount();
									if($nombre==0) echo"<div class=\"alert alert-danger  alert-dismissable\">
														<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
														 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
														 <i class=\"fa fa-times-circle\"></i><strong>Important : </strong><i>Aucune donnée!</i></h4>
														<a href=\"#eleve\" data-toggle=\"modal\" class=\"alert-link\">Signaler le dirigéant ?</a> .
														 </div>";
									
									foreach($cours as $c){
										
									?>
									
										<div class="table-responsive table-striped table-bordered table-hover"  id="dataTables-example">
										<table class="table col-lg-12">
											<h4 style="text-align:center;">Cours :<b> <?php echo $c['intitule']." </b> Classe : <b>". getClasseById($c['idClasse'])."</b>"; ?></h4>
											<thead>
												<tr class="info">
													<th>N° </th><th colspan="3">Nom complet</th><th></th><th></th><th>Cote</th><th>Max.</th><th>Observation</th>
												</tr>
											</thead>
											<tbody>
											<?php
												$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'], $_GET['classe']);
												$nombre = $eleves->rowCount();
												$j=1;
												if($nombre==0) echo"<div class=\"alert alert-danger  alert-dismissable\">
														<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
														 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
														 <i class=\"fa fa-times-circle\"></i><strong>Important : </strong><i>Aucun élève trouvé dans cette classe !</i></h4>
														<a href=\"#eleve\" data-toggle=\"modal\" class=\"alert-link\">Signaler le dirigéant ?</a> .
														 </div>";
												foreach($eleves as $e){
												?>
												<tr>
													<td><?php echo $j;?></td><td colspan="5"><a href="#eleve<?php echo $j;?>" data-toggle="modal" ><?php echo $e['nomEleve'] . " " . $e['postnomEleve'] . " " . $e['prenomEleve'];?></a></td>
													<td><input type="number" id="champ<?php echo $j;?>" name="<?php echo $j;?>" value="" onkeyup="aff()" class="form-control" placeholder="Entrez la note obtenue" /></td>
													<td>/<?php echo  $c['maxPeriode']; ?></td><td colspan="5"><input name="obs" class="form-control"/></td>
												</tr>
													
												<?php
												$j++;
												}
												?>
											</tbody>
											
										</table>
										</div>
										<hr>
									<?php
									}							
									?>
									</tbody>									
								</table>
								<button type="reset" class="btn btn-danger" ><i class="fa fa-times-circle"></i>Annuler</button>
								<button type=submit id="save" name="encoder" value="Encoder" class="btn btn-success">
								<i class="fa fa-save"></i> Valider </button>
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

		<!-- Fin affich -->
		<!-- Début affich cotes envoyées -->				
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
include("bas_admin.php");
?>
