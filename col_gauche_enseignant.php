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
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li>
                            <a href="#"><i class="fa fa-sitemap fa-fw"></i>Autres options :<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="#p1">1<sup> ère</sup>  Période</a>
                                </li>                                
								<li>
                                    <a href="#p2">2<sup> e</sup>  Période</a>
                                </li>      
								<li>
                                    <a href="#p3">3<sup> e</sup>  Période</a>
                                </li>
                                <li>
                                    <a href="#p4">4<sup> e</sup>  Période</a>
                                </li>	
								<li>
                                    <a href="#ex1">Examen 1<sup> er</sup>  Tr</a>
                                </li>
                                <li>
                                    <a href="#ex2">Examen 2<sup> e</sup>  Tr</a>
                                </li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>					
						
                    </ul>
                </div>
				
                <!-- /.sidebar-collapse -->
</div>