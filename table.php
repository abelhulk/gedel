<?php 
require_once __DIR__ . '/mysql_compat.php';
$active="admin";
include("haut_admin.php");
?>  
<?php
include("col_gauche.php");
	if(isset($_GET['filtrer'])){

			$valeur_requete = '';
			if($_GET['fdepart']!="" || $_GET['falphab']!="" || $_GET['fsexe']!="" || $_GET['edition'] ){
				if($_GET['fdepart']!=""){
					$valeur_requete .= 'AND depart="' . mysql_real_escape_string($_GET['fdepart']) .'" ';
				}
				if($_GET['falphab']!=""){
					$valeur_requete .= 'AND  nom LIKE \'' . mysql_real_escape_string($_GET['falphab']) . '%\' ';
				}
				if($_GET['fsexe']!=""){
					$valeur_requete .= 'AND sexe="' . mysql_real_escape_string($_GET['fsexe']) .'" ';
				}
				if($_GET['edition']!=""){
					$valeur_requete .= 'AND edition="' . mysql_real_escape_string($_GET['edition']) .'" ';
				}
				$valeur_requete = ltrim($valeur_requete,'AND');
				$anciens = mysql_query("select * from palmares where $valeur_requete order by nom") or die (mysql_error());
			}else{
				$anciens = getAnnuaire($_GET['edition']);
			}

	}else{
		if(isset($_GET['edition'])){
		$anciens = getAnnuaire($_GET['edition']);
		}
	}
?>
<script type="text/javascript">
	function edition(p){
	var sem=p.options[p.selectedIndex].value;
	p.options[p.selectedIndex].selected="selected";
	window.location='annuaire.php?edition=' + sem;
	}
	
</script>
 <link href="css/dataTables.bootstrap.css" rel="stylesheet">
            <!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header"><i class="fa fa-calendar fa-fw"></i>RECHERCHE 
						<select onchange="edition(this)">
							<option value="2014">année académique ici...</option>
							<?php
								$annee = getAnnees();
								$edition = (isset($_GET['edition'])) ? $_GET['edition'] : 0;
								while($a = mysql_fetch_array($annee)){
									if($edition == $a['edition']){
							?>
								<option selected="selected" value="<?php echo $a['edition'];?>"><?php echo getAnneeDesi($a['edition']);?></option>
							<?php
								}else{
								?>
									<option value="<?php echo $a['edition'];?>"><?php echo getAnneeDesi($a['edition']);?></option>
								<?php
									}
								}
							?>
						</select>
					</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
  
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <i class="fa fa-clock-o fa-fw"></i> Palmarès <span style="float:right;">
							<?php
							if(isset($_GET['edition'])){
								$edition = 2013;
							?>
											
							<?php
							if(isset($_GET['edition'])){
							?>
							<form action="annuaire.php?edition=<?php echo $_GET['edition'];?>">
							<?php
								$edition = $_GET['edition'];
							}
							?>
							<label for="alphabet">Filtrer par : </label>
							
							<select id="alphabet" name="falphab">
								<option value="">Alphabet</option>
								<?php
									$lettres = range('a','z');
									for($i=0;$i<count($lettres);$i++){
										if(isset($_GET['falphab']) && $_GET['falphab']==$lettres[$i]){
								?>
								<option selected=selected value="<?php echo $lettres[$i];?>"><?php echo strtoupper($lettres[$i]);?></option>
								<?php
									}else{
									?>
								<option value="<?php echo $lettres[$i];?>"><?php echo strtoupper($lettres[$i]);?></option>
								<?php
									}
									}
								?>
							</select>
							<input type="hidden" value="<?php echo $edition;?>" name="edition">
							
							<?php
							$dp = getDepart();
							?>
							  <select name="fdepart">
								<option value=""> Département</option>
								<?php
								while($d = mysql_fetch_array($dp)){
									if(isset($_GET['fdepart']) && $_GET['fdepart']==$d['Sigle']){
								?>
								<option value="<?php echo $d['Sigle'];?>" selected="selected"><?php echo $d['Sigle'];?></option>
								<?php
									}else{
									?>
								<option value="<?php echo $d['Sigle'];?>"><?php echo $d['Sigle'];?></option>
								<?php
									}
								}
								?>
							  </select>
							  <select  name="fsexe">
								<option value="">SEXE</option>
								<option <?php if(isset($_GET['fsexe']) && $_GET['fsexe']=="M"){ echo "selected=selected";}?> value="M">Masculin</option>
								<option <?php if(isset($_GET['fsexe']) && $_GET['fsexe']=="F"){ echo "selected=selected";}?> value="F">Féminin</option>
							  </select>
							  <input type="submit" name="filtrer" value="GO" class="btn btn-success">
							  </form>
							  <?php
							  } // fin si isset(edition)
							  ?>
							</span>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
							<?php
								if(!isset($_GET['edition'])){
									?>
										<div class="table-responsive table-striped table-bordered table-hover">
										<table class="table col-lg-12"  id="myTable">
											<thead>
												<tr>
													<th>Num </th><th>Nom complet</th><th>Sexe</th><th>Departement</th><th>Matricule</th><th>Edition</th><th>Nationalité</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$anciens = getPalmares();
												$i=1;
												while($a = mysql_fetch_array($anciens)){
												?>
												
												<tr>
													<td><?php echo $i;?></td><td><a href="user.php?id=<?php echo $a['idpalmares'];?>"><?php echo $a['nom'] . " " . $a['postnom'] . " " . $a['prenom'];?></a></td><td><?php echo $a['sexe'];?></td><td><?php echo $a['depart'];?></td><td><?php echo $a['matricule'];?></td><td><?php echo $a['edition'];?></td><td><?php echo $a['nationalite'];?></td>
												</tr>
												
												<?php
												$i++;
												}
												?>
											</tbody>
											
										</table>
										</div>
										<hr>
									<?php
									
								}
							?>
							
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-8 -->
               
            </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
	<script type="text/javascript" src="js/dataTables/jquery.js"></script>
		<script type="text/javascript">
		var oTable;
		$(document).ready(function() {
		oTable = $('#myTable').dataTable({
		"bJQueryUI": true,
		"sPaginationType": "full_numbers",
		"oLanguage": { "sUrl": "js/fr_FR.txt" },
		});
		});
	</script>
	
<?php
include("bas_admin.php");
?>
