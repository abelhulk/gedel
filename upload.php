<?php require_once __DIR__ . '/garde_session.php'; ?><?php 
require_once __DIR__ . '/mysql_compat.php';
mysql_connect("localhost", "root", "");
mysql_select_db("gdel");

        $error = NULL;
        $filename = NULL;
		
		$taille_maxi=2048000;
        if(isset($_FILES['uploadFile']) && $_FILES['uploadFile']['error'] == 0) {
					
		$extensions = array( 'jpg' , 'jpeg' , 'gif' , 'png' );
		
		$extension = strtolower(  substr(  strrchr($_FILES['uploadFile']['name'], '.')  ,1)  );
		
		$tailleReel = filesize($_FILES['uploadFile']['tmp_name']);
		
	
	
							if($tailleReel<$taille_maxi)
							{
								if(in_array($extension,$extensions))
									{
											
											$time=time() . '.' . $extension;
											$targetpath = getcwd().'/images/upload/'. $time;
											//$targetpath ='images/upload/'. $time;
											$filename   = 'images/upload/'.$time;
											$name = $_FILES['uploadFile']['name'];
											if(@move_uploaded_file($_FILES['uploadFile']['tmp_name'], $targetpath)) {
											// $pp="pp";
											// mysql_query("INSERT into avatar VALUES('','".$time."','".$_SESSION['membre_id']."')");
											// mysql_query("UPDATE membres set membre_avatar ='".$time."' WHERE membre_id= '".$_SESSION['membre_id']."'");
											// mysql_query("INSERT into pjournal VALUES('','".$_SESSION['membre_id']."','".$_SESSION['membre_id']."','".$pp."',1,'".$time."')");
											$error = 'Téléchargement reussi avec succès ... '; 
											} else {
												$error = 'Upload failed !';
												}
									}
							}else{
								$error = 'Votre image a une taille giganteste... !';
							}
		}else{
			$error = "Une erreur s'est produite ... ";
		}
		echo $error;
?> 
