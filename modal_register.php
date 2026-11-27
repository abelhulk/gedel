<div class="modal fade " id="infoA" style="top:50px;" tabindex="-1" role="dialog" aria-labelledby="#depart" aria-hidden="false">  
<div class="modal-dialog " style="width: 400px; height: 250px;">  
<div class="modal-content panel-green .col-xs-12 .col-sm-6 .col-md-8"> 
<div class="panel-heading">
		<button href="#" class="close" data-dismiss="modal"><span class="btn btn-danger">Fermer</span></button> 
		<h4 class="modal-title" id="depart"><i class="fa fa-key"></i> &nbsp; Connectez vous : </h4> 
	</div>
	<div class="modal-body" style="width: 400px; overflow-y: auto;">
	    <div class="jumbotron">
			<form method="POST" id="formulaire" action="traitement.php" >
				<fieldset style="margin:auto;margin-left:5%;color:black;">
					<legend align="left"><h2>Connectez-vous...! :</h2></legend>
					<table style="color:black;">
						<tr>
							<th> Qui êtes-vous ? </th>
							<td>
								<select name="service"  onChange="logEleve()" class="form-control" id="service">
									<option value="ecole">Choix dans la liste </option>
									<option value="responsable">Responsable </option>
									<option value="titulaire">Titulaire </option>
									<option value="enseignant">Enseignant </option>
									<option value="eleve">Elève </option>
							</select><br>
						</tr>
						<tr>
							<th><span id="txt_login">Identifiant : </span></th>
							<input style="color:black;" type="hidden" name="matricule" class="form-control" placeholder="Entrez votre numéro matricule" title="Entrez le matricule" data-toggle="tooltip" id="matr" />
							<td><input style="color:black;" type="text" name="user" class="form-control" placeholder="Entrez votre login" title="Entrez l'Identifiant" data-toggle="tooltip" id="user"/><br></td>
						</tr>
						<tr>
							<th> <span id="txt_psw">Mot de passe : </span></th><td><input style="color:black;" type="password" name="pass"  class="form-control" placeholder="Entrez votre mot de passe" title="Entrez le mot de passe" data-toggle="tooltip" id="pwd"/> <br></td>
						</tr>
						<td><br></td>
						<tr>
							<td><img src="images/connexion.png" class="img-responsive" style="margin:auto; height:30px;"> </td>
							<td><button class="btn btn-primary" type="submit" name="valider" value="Connecter"><i class="fa fa-unlock"></i> &nbsp; &nbsp; Connecter</button></td>
						</tr>
					</table>
				</fieldset>
			</form>
		</div>	
	</div>	
</div>
</div>
</div>
<script language="javascript">
            function logEleve(){
                    if( document.getElementById('service').value =="eleve" ){
						document.getElementById('user').type="hidden" ;
						document.getElementById('pwd').type="hidden" ;
						document.getElementById('matr').type="text" ;
						document.getElementById('txt_login').value="display: none" ;
						document.getElementById('txt_psw').style="display: none" ;
						document.getElementById('formulaire').action="eleve_view.php" ;
						
                    }else{
						document.getElementById('user').type="text" ;
						document.getElementById('pwd').type="password" ;
						document.getElementById('matr').type="hidden" ;	
						document.getElementById('txt_psw').style="display: true" ;
						document.getElementById('formulaire').action="traitement.php" ;
					}
            }
    </script>