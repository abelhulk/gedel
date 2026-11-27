<?php require_once __DIR__ . '/mysql_compat.php'; ?><style>
#ProRouge
{
	color:green;
}
#msgRecu
{
	float:right;
	width:350px;
	border: 1px solid black;
	margin:70px;
	padding:10px;
	background-color:rgb(232,232,232);
}
</style>
<?php 
//include('date.php');
include('haut_service.php');
$con=mysql_connect("localhost","root",""); 
$bdd=mysql_select_db("bdd_fp");
// Check connection 
?>

<link href="css/dataTables.bootstrap.css" rel="stylesheet">
   
   <!-- /.navbar-static-side -->
</nav>

<div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                </div>
                <!-- /.col-lg-12 -->
            </div>

<div class="row">
	<form action="#" method="post" enctype="multipart/form-data">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                    <div class="chat-panel panel panel-default chat-boder chat-panel-head" >
                        <div class="panel-heading">
                            <i class="fa fa-comments fa-fw"></i>
                            Chat Box
                            <div class="btn-group pull-right">
                                <button type="button" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-chevron-down"></i>
                                </button>
                                <ul class="dropdown-menu slidedown">
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-refresh fa-fw"></i>Actualiser
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-check-circle fa-fw"></i>Available
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-times fa-fw"></i>Busy
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-clock-o fa-fw"></i>Away
                                        </a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                        <a href="#">
                                            <i class="fa fa-sign-out fa-fw"></i>Sign Out
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="panel-body">
									
									<table align=center border=0 cellspacing=5>
											<tr>
												<td><input type="radio" name="tout" value="individuel"> privé
												<select name="choisir" cols="8"> Choisir la personne
												 <?php
														$sql="SELECT * FROM Agents";
														$result = mysql_query($sql,$con);
														while($row = mysql_fetch_array($result)) 
														{ 
														?>	
														<option value= "<?php echo $row['idAgents'];?>" > <?php echo $row['nom']."  ".$row['postnom'];?> </option>
														<?php
														}
														?>
												</select>
												</td>
											</tr>
											<tr>
												<td><input type="radio" name="tout" value="public">Envoyer à Tous</td>
											</tr>
									</table>
									<hr>
									<div class="input-group">
										<textarea name="msg" class="form-control input-sm" placeholder="Tapez le message à envoyer..."></textarea>
											<span class="input-group-btn">
												<input title="Envoyer le message" type=submit class="btn btn-warning btn-sm" name="ajouter" value="Envoyer"/>
											</span>
										</div>
										<hr>
										<div id="msgRecu">
											<strong>MESSAGE RECU</strong>
											<table>
											<?php
													$sql="SELECT * from Agents INNER JOIN message ON (Agents.idAgents=message.idreceiver)
															WHERE (message.idreceiver=".$_SESSION['id'].")
															ORDER BY message.idmessage DESC ";
													$result = mysql_query($sql,$con);
													while($row = mysql_fetch_array($result)) 
													{ 
												?>
												<tr>
													<td><label id="ProRouge"><?php echo $row["nom"]." ".$row["postnom"]." : ";?></label></td>
													<td><label><?php echo $row["message"]?></label></td>
													<td><label><?php echo mepd($row["date"])?></label></td>
												</tr>
												<?php
													}
											?>
											</table>
										</div>
										<hr>
						</div>
					</li>
				</ul>
			</div>

			<div class="panel-footer">
				<div class="input-group">
					<?php
						if(isset($_POST['ajouter']) and isset($_POST['tout']))
						{
							$receiver = array(); 
							$nom = array(); 
							$post_nom = array(); 
							$i = 0;
							$etatmsg=$_POST['tout'];
							$id=$_POST['choisir'];
							$msg=$_POST['msg'];
							$date=time();
							if($etatmsg=="individuel")
							{
								echo "MESSAGERIE INDIVIDUEL </br>";
								$sql="SELECT * from Agents WHERE (idAgents=".$id.") ";
								$result = mysql_query($sql,$con);
								while($row = mysql_fetch_array($result)) 
								{ 
									$receiver[$i]= $row["idAgents"];
									$nom[$i]= $row["nom"];
									$post_nom[$i]= $row["postnom"];
									$i++;
								}
								for($j=0;$j<$i;$j++)
								{
									mysql_query("INSERT INTO message (message,idreceiver,idsender,date) VALUES ('".$msg."',".$receiver[$j].",1,'".$date."')",$con);
								}
								mysql_close($con);
								?>
								<fieldset><legend>Message recus par :</legend>
								<div>
								<div class="form-group">
										<select multiple class="form-control">>
											<?php 		
												for($j=0;$j<$i;$j++)
											{
											   echo "<option>".($j+1).")".$nom[$j]." ".$post_nom[$j]."</option>";
											}
											?>
									</select>
									</div>
								</div>
								</fieldset>
								<?php
							}
							if($etatmsg=="public")
							{
								$sql="SELECT * from Agents";
								$result = mysql_query($sql,$con);
								while($row = mysql_fetch_array($result)) 
								{ 
									$receiver[$i]= $row["idAgents"];
									$nom[$i]= $row["nom"];
									$post_nom[$i]= $row["postnom"];
									$i++;
								}
								for($j=0;$j<$i;$j++)
								{
									mysql_query("INSERT INTO message (message,idreceiver,idsender, date) VALUES ('".$msg."',".$receiver[$j].",1,'".$date."')",$con);
								}
								mysql_close($con);
								?>
								<fieldset><legend>Message recus par :</legend>
								<div>
								<div class="form-group">
										<select multiple class="form-control">
											<?php 		
												for($j=0;$j<$i;$j++)
											{
											   echo "<option>".($j+1).")".$nom[$j]." ".$post_nom[$j]."</option>";
											}
											?>
										</select>
									</div>
								</div>
								</fieldset>
								<?php
							}
						}	
						?>
				</div>
			</div>

		</div>
		
	</div>
</form>
<?php
include("Etat_besoin.php");
include("bas_service.php");
?>