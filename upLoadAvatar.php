<?php require_once __DIR__ . '/garde_session.php'; ?><?php 
require_once __DIR__ . '/mysql_compat.php';
    function uploadAvatar($image){
        $error = NULL;
        $filename = NULL;
		$saveUrl="images/upload/user.png";
		$taille_maxi=2048000;
        if(isset($image) && $image['error'] == 0) {
					
		$extensions = array( 'jpg' , 'jpeg' , 'gif' , 'png' );
		$extension = strtolower(  substr(  strrchr($image['name'], '.')  ,1)  );
		$tailleReel = filesize($image['tmp_name']);

							if($tailleReel<$taille_maxi)
							{
								if(in_array($extension,$extensions))
									{
											
											$time=time() . '.' . $extension;
											$targetpath ='images/upload/'. $time;
											$filename   = 'images/upload/'.$time;
											$name = $image['name'];
											if(@move_uploaded_file($image['tmp_name'], $targetpath)) {
											$saveUrl=$targetpath;
											// $pp="pp";
											// mysql_query("INSERT into avatar VALUES('','".$time."','".$_SESSION['membre_id']."')");
											// mysql_query("UPDATE membres set membre_avatar ='".$time."' WHERE membre_id= '".$_SESSION['membre_id']."'");
											// mysql_query("INSERT into pjournal VALUES('','".$_SESSION['membre_id']."','".$_SESSION['membre_id']."','".$pp."',1,'".$time."')");
											$error = "
														 <div class=\"alert alert-success alert-dismissable\">
														 <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
														 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
														 <i class=\"fa fa-check-circle\"></i><strong>Succès : </strong><i>Avatar uploader!</i>
														<button type=\"button\" class=\"btn btn-default\" data-container=\"body\" data-toggle=\"popover\" data-placement=\"top\" data-content=\"IMAGE\">
														Voir détails
														</button></h4>
														 </div>"; 
											} else {
												$error = "<div class=\"alert alert-success alert-dismissable\">
												 <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
												 <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
												 <i class=\"fa fa-times-circle\"></i><strong>Erreur : </strong><i>Une erreur s'est produite ... , Avatar par défaut attribué!</i></h4><a href=\"#\" class=\"alert-link\">Voir détails</a>.
												 </div>";
											}
									}
							}else{
								$error ="	<div class=\"alert alert-danger  alert-dismissable\">
                                             <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
                                             <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
                                             <i class=\"fa fa-times-circle\"></i><strong>Erreur : </strong><i>Votre image a une taille giganteste... !, avatar par défaut attribué</i></h4><a href=\"#\" class=\"alert-link\">Voir détails</a>.
                                             </div>";
							}
		}else{
			$error = "<div class=\"alert alert-success alert-dismissable\">
                             <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">×</button>
                             <h4><span class=\"ui-icon ui-icon-info\" style=\"float: left; margin-right: .3em;\"></span>
                             <i class=\"fa fa-times-circle\"></i><strong>Erreur : </strong><i>Une erreur s'est produite ... , Avatar par défaut attribué!</i></h4><a href=\"#\" class=\"alert-link\">Voir détails</a>.
                             </div>";
		}
		echo $error;
		return $saveUrl;
    }
?> 
