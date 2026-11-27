  <style type="text/css">
	#moteur{
		position:absolute;
		margin-bottom:
		15px;z-index:5;background-color:#f9f9f9;top:60px;display:none;
	}
	#moteur div{
		padding:3px;float:left;border-bottom:1px solid #e5e2e2;
	}
	
  </style>
  
  <div class="navbar-default sidebar" role="navigation">
		<div id="moteur">	
		
		</div>
	<div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form">
                                <input type="text" id="search" class="form-control" placeholder="Trouver un élève ?" onkeyup="request(reponse);" onkeydown="cache(this);">
                                <span class="input-group-btn">
                                <button class="btn btn-default" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
						</div>
				<?php
					if(isset($_SESSION['service']) && $_SESSION['service']=="responsable"){
					?>
					
					<div class="sidebar-nav navbar-collapse">
						<ul class="nav" id="side-menu">
							<li class="moteur-toggle">
								<a class="active" href="responsable_View.php"><i class="fa fa-dashboard fa-fw"></i> Administrer : </a>
							</li>
								<li class="moteur-toggle">
									<a href="settings.php"><i class="fa fa-wrench fa-fw"></i> Paramètres : </a>
								</li>
								<li class="moteur-toggle">
									<a href="configurations.php"><i class="fa fa-gears  fa-fw"></i> Configurations : </a>
								</li>
								<li class="moteur-toggle">
									<a href="resultats.php"><i class="fa fa-file  fa-fw"></i> Résultats : </a>
								</li>			
								 <li>
									<a href="#"><i class="fa fa-sitemap fa-fw"></i> Palmares <span class="fa arrow"></span></a>
									<ul class="nav nav-second-level">
										<?php
															$query=$cnx->query("SELECT * FROM cotes WHERE idEcole='".$_SESSION['ecole']."' GROUP BY cotes.anneeScolaire ORDER BY cotes.anneeScolaire ASC");
															$nbr=$query->rowCount();
															while($ligne=$query->fetch(PDO::FETCH_ASSOC)){
																?>
																	<li>
																		<a href="" onclick="window.open('essai_palm.php?annee=<?php echo $ligne['anneeScolaire'];?>&ecole=<?php echo $ligne['idEcole'];?>&classe=<?php echo $ligne['idClasse'];?>');return false;"> <?php echo $ligne['anneeScolaire']; ?> </a>
																	</li>
																<?php
															}
														?>		
									</ul>
								<!-- /.nav-second-level -->
							</li>				
							
						</ul>
					</div>
					
					<!-- /.sidebar-collapse -->
				<?php
					}
				?>
</div>