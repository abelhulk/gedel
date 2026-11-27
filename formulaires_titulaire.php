<!-- Impression du bulletin -->
<div class="modal fade " id="bulletin" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#bulletin" aria-hidden="false">  
	<div class="modal-dialog ">
		<div class="modal-content panel-primary">
			<div class="panel-heading">
				<form method="POST" action="imprimer_bulletin.php" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart"><i class="fa fa-print"> &nbsp; </i><img src="images/pdf.gif" />  &nbsp; IMPRESSION DU BULLETIN
					</h4> 
			</div>
			<div class="modal-body" style="">
					<table class="table table-striped">
						<tr>
							
							<td colspan="2">
								<h1 class="page-header">Elève: 
									<select name="eleve" id="eleve"  onchange="eleve(this)">
										<option value="">----------------------------------- </option>
										<?php 
											$eleves=getElevesByEcoleByIdClasse($_SESSION['ecole'], $_SESSION['classe']);
											$el = (isset($_GET['eleve'])) ? $_GET['eleve'] : 0;
											$nbr=$eleves->rowCount();
												if($nbr==0) echo '<option value="00" selected>Aucun élève dans la classe !</option>';
											foreach($eleves as $elv)
											{ ?>
											<option value="<?php echo $elv[0];?>"><?php echo $elv['nomEleve']."  ".$elv['postnomEleve'] ;?></option>
										<?php }  ?>
									</select>
								</h1>
							</td>
						</tr>
						
						<tr>
							<td><button type="button" class="btn btn-danger" data-dismiss="modal" >
							<i class="fa fa-times-circle"></i>Annuler</button></td>
							<td><button type=submit id="save" name="imprimer" value="Save" class="btn btn-success" style="float: right;">
								<i class="fa fa-print"></i>Imprimer </button></td>
						</tr>
					</table>
			</div>	
		</div>
	</div></form>
</div>

	<!-- Configuration du bulletin -->
<div class="modal fade " id="config" style="top:25px; overflow: auto;" tabindex="-1" role="dialog" aria-labelledby="#config" aria-hidden="false">  
	<div class="modal-dialog ">
		<div class="modal-content panel-primary">
			<div class="panel-heading">
				<form method="POST" action="imprimer_bulletin.php" enctype="multipart/form-data">
					<button href="#" class="close" data-dismiss="modal">x</button> 
					<h4 class="modal-title" id="depart"><i class="fa fa-gears"> &nbsp; </i>PANNEAU DE CONFIGURATION
					</h4> 
			</div>
			<div class="modal-body">
				
					<table class="table table-striped">
						<tr>
							<td><label for="eleve" >Elève: </label></td>
							<td>
								<select name="eleve" id="eleve"  class="form-control"  onchange="eleve(this)">
									<option value="">----------------------------------- </option>
									<?php 
										$eleves=getElevesByEcoleByIdClasse($_SESSION['ecole'], $_SESSION['classe']);
										$el = (isset($_GET['eleve'])) ? $_GET['eleve'] : 0;
										$nbr=$eleves->rowCount();
											if($nbr==0) echo '<option value="00" selected>Aucun élève dans la classe !</option>';
										foreach($eleves as $elv)
										{ ?>
										<option value="<?php echo $elv[0];?>"><?php echo $elv[1]."  ".$elv[2] ;?></option>
									<?php }  ?>
								</select>
							</td>
						</tr>
						
						<tr>
							<td><button type=submit id="save" name="pardefaut" value="Save" class="btn btn-info" style="float: right;">
								<i class="fa fa-history"></i>Réstaurer par défaut </button></td>
							<td><button type=submit id="save" name="saveClasse" value="Save" class="btn btn-success" style="float: right;">
								<i class="fa  fa-check-circle"></i>Conserver la configuration</button></td>
						</tr>
					</table>
			</div>	
		</div>
	</div></form>
</div>