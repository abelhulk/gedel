<?php 
include("haut_event.php");
$cnx=connex();
?>
<?php
include("col_gauche_index.php");
?>
            <!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper" >
            <div class="row">
                <div class="col-lg-12" style="top:30px;">
                    <h1 class="page-header"><i class="fa fa-calendar fa-fw"></i>OUTIL D'AIDE A LA DELIBERATION</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <div class="row">
                <div class="col-lg-8">
                    <!-- /.panel -->
					
                    <div class="panel panel-default">
	<div class="carousel-inner">
	    <div class="item active">
			<a href="#" data-toggle="modal"><img src="images/LogoGEDEL.jpg" class="img-responsive" style="margin:auto;width:350px;"></a>
		<div class="container">
			<div class="carousel-caption">
			  <h1>I<sup>er</sup> DANS CE DOMAINE</h1>
			  <p><h1 >Rendez facile votre tâche !!!</h1></p>
					  
					</div>
				</div>
	</div>
</div>

</div>
	<div class="panel panel-success">
                        <div class="panel-heading">
                            <i class="fa fa-clock-o fa-fw"></i> INFORMATIONS GENERALES
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <ul class="timeline">
                                <li>
                                    <div class="timeline-badge"><i class="fa fa-check"></i>
                                    </div>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title">A propos de l'application</h4>
                                            <p><small class="text-muted"><i class="fa fa-clock-o"></i> 11 hours ago via Twitter</small>
                                            </p>
                                        </div>
                                        <div class="timeline-body">
                                            <p>Cette application a été réalisée par ABELI KIMBILINGA Hulk</p>
                                            <p>Sous la direction du prof SINDANO W. E.</p>
                                            <p>Sous la Co-direction du C.T TASHO K. I.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="timeline-inverted">
                                    <div class="timeline-badge warning"><i class="fa fa-credit-card"></i>
                                    </div>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title">Encodage de côtes !</h4>
                                        </div>
                                        <div class="timeline-body">
                                            <img src="images/calc.jpg" class="img-responsive" style="margin:auto;width:250px;">
											
											cette application intègre une calculatrice des côtes en temps réel !
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="timeline-badge danger"><i class="fa fa-bomb"></i>
                                    </div>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title">DOCUMENTS DE SORTIE  !</h4>
                                        </div>
                                        <div class="timeline-body">
                                            <img src="images/bulletin.png" class="img-responsive" style="margin:auto;width:250px;">
											Cette application offre la possibilité d'imprimer rapidement un billetin mais aussi de télécharger 
											au format .pdf
                                        </div>
                                    </div>
                                </li>
                                <li class="timeline-inverted">
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title">PALMARES</h4>
                                        </div>
                                        <div class="timeline-body">
                                            <img src="images/palm.png" class="img-responsive" style="margin:auto;width:250px;">
											Désormais les palmares de votre école seront générés automatiquement
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="timeline-badge info"><i class="fa fa-save"></i>
                                    </div>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title">SITUATION GEOGRAPHIQUE </h4>
                                        </div>
                                        <div class="timeline-body">
                                            <img src="images/pic7.jpg" class="img-responsive" style="margin:auto;width:250px;">
                                            <hr>
											Nous oevrons à l'Est de la RDC dans la province du Sud-kivu précisement à Bukavu 
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
                                                    <i class="fa fa-gear"></i> Les écoles qui nous ont suivis  <span class="caret"></span>
                                                </button>
                                                <ul class="dropdown-menu" role="menu">
													<?php
														$query=$cnx->query("SELECT * FROM ecoles ORDER BY designationEcole ASC");
														$nbr=$query->rowCount();
														while($ligne=$query->fetch(PDO::FETCH_ASSOC)){
															?>
															<li><a href="#"><?php echo $ligne['designationEcole'];?></a></li>
															<li class="divider"></li>
															<?php
															
														}
													?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title"> </h4>
                                        </div>
                                        <div class="timeline-body">
                                            L'inscription est gratuite, l'accès gratuit, les services fournis sont les plus surs.
											Pour tout contact appeler le 00243 847124620 <i class="fa fa-phone"></i> 
											ou sur l'adresse <a href="mailto:abeli.kimbilingahulk@gmail.com">abeli.kimbilingahulk@gmail.com </a>
                                        </div>
                                    </div>
                                </li>
                                <li class="timeline-inverted">
                                    <div class="timeline-badge success"><i class="fa fa-graduation-cap"></i>
                                    </div>
                                    <div class="timeline-panel">
                                        <div class="timeline-heading">
                                            <h4 class="timeline-title">Education</h4>
                                        </div>
                                        <div class="timeline-body">
                                            <img src="images/ecole.jpg" class="img-responsive" style="margin:auto;width:250px;">
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-8 -->
                <div class="col-lg-4">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="fa fa-bell fa-fw"></i> LES ECOLES QUI L'UTILISE
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
					<div class="col-lg-12 col-md-12">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-4">
                                    <i class="fa fa-user fa-5x"></i>
                                </div>
                                <div class="col-xs-8 text-right">
                                    <div class="huge">
										<?php
											$query=$cnx->query("SELECT * FROM ecoles ORDER BY designationEcole ASC");
											echo $query->rowCount();
										?>
									</div>
                                    <div>Ecoles !</div>
                                </div>
                            </div>
                        </div>
                        <a href="#" onclick="document.getElementById('truereponse').style.display='block';">
                            <div class="panel-footer">
                                <span class="pull-left">Connexion admin</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
            <!-- /.row -->
        </div>
        <!-- /#page-wrapper -->
		<div id="truereponse" style="top:350px; right:2%; text-align:left; width:300px; display: none;">
			<input type="button" value="X" class="btn btn-danger" onclick="document.getElementById('truereponse').style.display='none';" style="float:right;">
				<form action="traitement.php" method="POST">
					<input type="hidden"  name="service" value="admin"/>
					<input type="text" placeholder="Entrez votre login" data-toggle="tooltip" title="Entrez votre login" name="user" class="form-control"/><br>
					<input type="password" placeholder="Entrez votre mot de passe" data-toggle="tooltip" name="pass" title="Entrez votre mot de passe" class="form-control"/><br>
					<input type="submit"  name="connect" class="btn btn-success"/>
				</form>
		</div>
<?php
include("bas_event.php");
?>
