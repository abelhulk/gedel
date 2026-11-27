<?php 
	$active="createSchool";
	include("haut_event.php");
	include("upLoadAvatar.php");
?>
	<script src="bootstrap/js/jquery.js"></script>
	<script>
			function timer(n) {
				$(".progress-bar").css("width", n + "%");
				if(n < 33.2) {
					setTimeout(function() {
					timer(n + 3.33);
					}, 200);
				}else{
					location = "confid.php";
				}
			}
			$(function (){
				$("#animer").click(function() {
				timer(0);
				});
			});
		</script>
 <link href="css/dataTables.bootstrap.css" rel="stylesheet">
   <!-- /.navbar-static-side -->
</nav>
        <div class="container" >
                <div class="row">
                    <div class="col-lg-12" style="top:30px;">
                        <div>
                            <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                        <h4 class="modal-title" id="myModalLabel">Formulaire d'inscription des écoles </h4>
                                  </div>
                                  <div class="modal-body">
                <section>
                          <div class="tab-content">
                                <div class="tab-pane active fade in" id="particulier">

                                    <form action="setEcole.php" method="POST" name="inscription" class="well" enctype="multipart/form-data" >
                                        <div class="control-group form-group">
											<div class="controls">
												Convention :
													<select class="form-control" name="coffesionReligieuse" id="conv">
													  <option>Nature... </option>
													  <option value="catholique">Catholique</option>
													  <option value="protestante">Protestante</option>
													  <option value="kimbaguiste">Kimbaguiste</option>
													  <option value="anglicane">Anglicane</option>
													  <option value="adventiste">Adventiste</option>
													  <option value="privee">Privée</option>
													  <option value="privee agree">Privée agrée</option>
													  <option value="officielle">Officielle</option>
													  <option value="autres">Autres !</option>
												  </select>
											</div>
                                        </div>
                                        <div class="control-group form-group">
											<div class="controls">
												<input id="inputName" type="text" name="designationEcole" placeholder="Nom de l'école (*)" class="form-control" required data-validation-required-message="Vous devez entrer la designation de votre école."/>
											</div>
                                        </div>
                                        <div class="control-group form-group">
											<div class="controls">
												<input id="inputCompany" type="text" title="B.P est exigée" name="boitePostale" placeholder="Boite postale (*)" class="form-control" />
											</div>
										</div>
                                        <div class="control-group form-group">
											<div class="controls">
												<input id="inputEmail" type="text" name="email" placeholder="E-mail (*)" class="form-control" />
											</div>
										</div>
                                        <div class="control-group form-group">
											<div class="controls">
												<input id="inputPhone" type="text" name="phone" placeholder="Phone" class="form-control" />
											</div>
										</div>
                                        <div class="control-group form-group">
											<div class="controls">
												<input id="inputIncludeFile" type="file" name="imagefile" placeholder="Logo" title="Logo" class="btn btn-primary" accept="images/*" />
											</div>
										</div>
                                        <div class="control-group form-group mbn">
											<div class="controls">
												<textarea rows="3" name="slogan" placeholder="Votre slogan ou votre devise" style="resize:none" class="form-control" ></textarea>
											</div>
										</div>
									</div>
                                   <div class="modal-footer">
										<button type=submit id="save" name="saveEcole" value="Enregistrer" class="btn btn-success" >
										<i class="fa fa-save"></i> Enregistrer</button> &nbsp;&nbsp;
                                        <button type=reset id="cancel" name="cancel" value="Annuler" class="btn btn-danger" style="float: right;">
										<i class="fa fa-times-circle"></i> Annuler</button>
									</div>
                                  </form>
                                </div>
                            </div>
                        </section>																		
                           </div>
                          </div>
                        </div>	
                     </div>
                </div>
                </div>
    <h1>Important !</h1>
    <div id="content" class="row">
        <center><h1>Vous n'accédez à un espace de délibération qu'après votre inscription</h1></center>
    </div>
<hr>				
</div>
</div>
<script language="javascript">
            function autre(){
                    if( document.getElementById('conv').value =="autres" ){
						document.getElementById('conv').type="hidden" ;
						document.getElementById('autre').type="hidden" ;					
                    }else{
						document.getElementById('user').type="text" ;
						document.getElementById('pwd').type="password" ;
						document.getElementById('matr').type="hidden" ;	
						document.getElementById('txt_psw').style="display: true" ;
						document.getElementById('formulaire').action="traitement.php" ;
					}
            }
    </script>
<?php
include("bas_admin.php");
?>
