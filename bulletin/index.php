<?php 
	$active="createSchool";
	include("Pages/haut_de_page_index.php");	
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
<hr  id="accueil">

        <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div>
                            <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                        <h4 class="modal-title" id="myModalLabel">Formulaire d'inscription des écoles </h4>
                                  </div>
                                  <div class="modal-body">
                <section>
                    <form action="register.php" method="GET" class="well well-sm">
                         <!-- Espace reservé message --> 
                         <?php include("classEcole.php") ?>
                    </form>
                          <hr>
                          <div class="tab-content">
                                <div class="tab-pane active fade in" id="particulier">

                                    <form action="registerEcole.php" method="POST" name="inscription" class="well" enctype="multipart/form-data" >
                                        <div class="form-group">
                                        NATURE DE L'ECOLE :
                                            <select class="form-control" name="nature">
                                              <option>Nature...</option>
                                              <option value="catholique">Catholique</option>
                                              <option value="protestante">Protestante</option>
                                              <option value="kimbaguiste">Kimbaguiste</option>
                                              <option value="anglicane">Anglicane</option>
                                              <option value="adventiste">Adventiste</option>
                                              <option value="privee">Privée</option>
                                              <option value="privee agree">Privée agrée</option>
                                              <option value="publique">Publique</option>
                                          </select>
                                        </div>
                                        <div class="form-group">
                                            <input id="inputName" type="text" name="designationEcole" placeholder="Nom de l'école (*)" class="form-control" />
                                        </div>
                                        <div class="form-group">
                                            <input id="inputCompany" type="text" title="B.P est exigée" name="boitePostale" placeholder="Boite postale (*)" class="form-control" /></div>
                                        <div class="form-group">
                                            <input id="inputEmail" type="text" name="email" placeholder="E-mail (*)" class="form-control" /></div>
                                        <div class="form-group">
                                            <input id="inputPhone" type="text" name="phone" placeholder="Phone" class="form-control" /></div>
                                        <div class="form-group">
                                            <input id="inputIncludeFile" type="file" name="imagefile" placeholder="Inlcude some file" class="btn-success" accept="images/*" /></div>
                                        <div class="form-group mbn">
                                            <textarea rows="3" name="slogan" placeholder="Votre slogan ou votre devise" class="form-control"></textarea></div>
                                        <div class="form-group" style=" text-decoration-color: red">  
                                            <img src="cryptimage.php" alt="image de securisation du formulaire indisponible! veuillez actualiser la page !" title="image de securisation du formulaire" />
                                            Copiez le texte de sécurité dans le champs ci-bas!!! &DoubleDownArrow;
                                        </div>
                                        <div class="form-group">
                                           <input id="captcha" type="text" placeholder="texte de sécurité(captcha)" name="captcha" class="form-control" /></div>
                                        </div>
                                   <div class="modal-footer">
                                        <input type="reset" name="annuler" value="REINITIALISER" class="btn btn-warning">
                                        <input type="submit" value="INSCRIRE" name="setEcole" class="btn btn-success">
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

<?php
include("bas_de_page.php");
?>
