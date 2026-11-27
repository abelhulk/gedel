  <style type="text/css">
	#moteur{
		position:absolute;
		margin-bottom:
		15px;z-index:5;background-color:#f9f9f9;top:80px;display:none;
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
                                <input type="text" id="search" class="form-control" placeholder="Chercher une école ?" onkeyup="request(reponse);" onkeydown="cache(this);">
                                <span class="input-group-btn">
                                <button class="btn btn-default" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                            </div>
						
                            <!-- /input-group -->
                        </li>
						<?php
						if(isset($_SESSION['privilege']) && $_SESSION['privilege']=="1"){
						?>
                        <li class="moteur-toggle">
                            <a class="active" href="administration.php"><i class="fa fa-dashboard fa-fw"></i> Administrer : </a>
                        </li>
						   <li>
                            <a href="#"><i class="fa fa-sitemap fa-fw"></i> Validation <span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="validePalm.php">Demande d'Ajout au Palmarès</a>
                                </li>
                                <li>
                                    <a href="#">Diplôme</a>
                                </li>
								<li>
                                    <a href="#">Relevé</a>
                                </li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
						<?php
						}
						?>
						<?php
						if(isset($_SESSION['privilege']) && $_SESSION['privilege']=="3"){
							if(isset($_SESSION['idpalmares'])){
							?>
							<li class="moteur-toggle">
								<a href="settings.php"><i class="fa fa-wrench fa-fw"></i> paramètres : </a>
							</li>						
							<?php
							}else{
							
							}
						}
						?>
                        
                    </ul>
					<?php
					//print_r($_SESSION);
					?>
                </div>
				
                <!-- /.sidebar-collapse -->
    </div>