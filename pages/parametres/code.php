<?php
require_once __DIR__ . '/../../mysql_compat.php';
	function connex(){
		try{
			$cnx = new PDO('mysql:host=localhost;dbname=gdel','root','');
			$cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			if(!$cnx){
				echo "<h2><i>Erreur : Impossible d'ouvrir la base de données ou le serveur de l'application  !</i></h2>";
			}
		}catch(PDOException $except){
			echo"Erreur suivante :".$except->getMessage();
			die();
		}
		return $cnx;
	}
	connex();
	function afficheDate($date){
	$partie_date=explode("-",$date);
	return "Le ".$partie_date[2] . "/" . $partie_date[1] . "/" . $partie_date[0];
	}
	
	function afficheDate2($date){
	$partie_date=explode("-",$date);
	return "Le ".$partie_date[2] . "-" . $partie_date[1] . "-" . $partie_date[0];
	}
	
	function mepd($date)
{
        if(intval($date) == 0) return $date;
        
        $tampon = time();
        $diff = $tampon - $date;
        
        $dateDay = date('d', $date);
        $tamponDay = date('d', $tampon);
        $diffDay = $tamponDay - $dateDay;
        
        if($diff < 60 && $diffDay == "°")
        {
                return 'Il y a '.$diff.'s';
        }
        
        else if($diff < 600 && $diffDay == 0)
        {
                return 'Il y a '.floor($diff/60).'m et '.floor($diff%60).'s';
        }
        
        else if($diff < 3600 && $diffDay == 0)
        {
                return 'Il y a '.floor($diff/60).'m';
        }
        
        else if($diff < 7200 && $diffDay == 0)
        {
                return 'Il y a '.floor($diff/3600).'h et '.floor(($diff%3600)/60).'m';
        }
        
        else if($diff < 24*3600 && $diffDay == 0)
        {
                return 'Aujourd\'hui à '.date('H\hi', $date);
        }
        
        else if($diff < 48*3600 && $diffDay == 1)
        {
                return 'Hier à '.date('H\hi', $date);
        }
		else if($diff < 72*3600 && $diffDay == 2)
        {
                return 'il y a 2jrs à '.date('H\hi', $date);
        }
		else if($diff < 96*3600 && $diffDay == 3)
        {
                return 'il y a 3jrs à '.date('H\hi', $date);
        }
		
        else
        {
                return 'Le '.date('d-m-Y', $date).' à '.date('h\hi', $date).'.';
        }
}
	
	function connexion($login,$pass,$service){
			$cnx=connex();
			$_SESSION['service']=$service;
			try{
				$error="";
				$nombreProfs="";
				if($service=="admin"){
					$nombreProfs = $cnx->query("SELECT * FROM administrateur WHERE login = '".$login."' and passe= '".$pass."'");
				}else if($service=="titulaire"){
					$nombreProfs = $cnx->query("SELECT * FROM titulaires WHERE login = '".$login."' and passe= '".$pass."'");
				}else if($service=="enseignant"){
					$nombreProfs = $cnx->query("SELECT * FROM enseignants WHERE login = '".$login."' and passe= '".$pass."'");
				}else if($service=="eleve"){
					$nombreProfs = $cnx->query("SELECT * FROM eleves WHERE login = '".$login."' and passe= '".$pass."'");
				}else if($service=="responsable"){
					$nombreProfs = $cnx->query("SELECT * FROM responsables WHERE login = '".$login."' and passe= '".$pass."'");
				}	
				if ($nombreProfs->fetchColumn())
				{
					$open=ouvrir_session($login,$pass,$service);	
					return $open;
				}
				else
				{						
					$error .= "Le login et/ou le mot de passe incorrect  ";
					return $error;
				}
			}catch(PDOException $except){
				echo"Erreur suivante :".$except->getMessage();
				die();
			}
	}

	function ouvrir_session($login,$pass,$service){
		$cnx=connex();
		try{
				if($service=="admin"){
					$rep = $cnx->query("SELECT * FROM administrateur WHERE login = '".$login."' and passe= '".$pass."'");
				}else if($service=="titulaire"){
					$rep = $cnx->query("SELECT * FROM titulaires WHERE login = '".$login."' and passe= '".$pass."'");
				}else if($service=="enseignant"){
					$rep = $cnx->query("SELECT * FROM enseignants WHERE login = '".$login."' and passe= '".$pass."'");
					while($ss=$rep->fetch(PDO::FETCH_ASSOC)){
						$_SESSION['id']=$ss['matrEnseignant'];
						$_SESSION['login']=$ss['login'];
						$_SESSION['password']=$ss['passe'];
						$_SESSION['nom']=$ss['nomEnseignant'];
						$_SESSION['postnom']=$ss['postnomEnseignant'];
						$_SESSION['prenom']=$ss['prenomEnseignant'];
						$_SESSION['service']=$service;
						$_SESSION['grade']=$ss['gradeEnseignant'];
						$_SESSION['ecole']=$ss['idEcole'];
					}
				}else if($service=="eleve"){
					$rep = $cnx->query("SELECT * FROM eleves WHERE login = '".$login."' and passe= '".$pass."'");
					while($ss=$rep->fetch(PDO::FETCH_ASSOC)){
						$_SESSION['id']=$ss['matrEnseignant'];
						$_SESSION['login']=$ss['login'];
						$_SESSION['password']=$ss['passe'];
						$_SESSION['nom']=$ss['nomEnseignant'];
						$_SESSION['postnom']=$ss['postnomEnseignant'];
						$_SESSION['prenom']=$ss['prenomEnseignant'];
						$_SESSION['service']=$service;
						$_SESSION['grade']=$ss['gradeEnseignant'];
						$_SESSION['ecole']=$ss['idEcole'];
					}
				}else if($service=="responsable"){
					$rep = $cnx->query("SELECT * FROM responsables WHERE login = '".$login."' and passe= '".$pass."'");
					while($ss= $rep->fetch()){
						$_SESSION['id']=$ss['idResponsable'];
						$_SESSION['login']=$ss['login'];
						$_SESSION['password']=$ss['passe'];
						$_SESSION['nom']=$ss['nomResponsable'];
						$_SESSION['postnom']=$ss['postnomResponsable'];
						$_SESSION['ecole']=$ss['idEcole'];
						$_SESSION['grade']=$ss['grade'];
						$_SESSION['service']=$service;
					} 
				}
			return "ok";
		}catch(PDOException $except){
				echo"Erreur suivante :".$except->getMessage();
				die();
			}
	}
	
	function redirection($url){
	    echo "<script type=\"text/javascript\">\n"
	    . "<!--\n"
	    . "\n"
	    . "function redirect() {\n"
	    . "window.location='" . html_entity_decode($url) . "'\n"
	    . "}\n"
	    . "setTimeout('redirect()','100');\n"
	    . "\n"
	    . "// -->\n"
	    . "</script>\n";
	}
	 
	function setAgent($nom,$postnom,$sexe, $service, $grade, $numCompte, $site,$login,$passe){
			$reponse="ok";
			$deja = mysql_result(mysql_query("SELECT COUNT(*) FROM Agents WHERE login = '".$login."'"), 0);
		 
			if ($deja!= 0){
					$reponse = "Le login suivant : ". $login. ", est déjà pris dans le système. Essayez un autre svp ... ! ";
					return $reponse;
			}else{
				if(mysql_query("insert into Agents values ('','".$nom."','".$postnom."','".$sexe."','".$service."','".$grade."','".$numCompte."','".$site."','".$login."','".$passe."') ")) 
					return $reponse;
				else{
					$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
					return $reponse;
				}	
			}
			return "Erreur d' Enregistrement";
	}
	function setMateriel($designation,$coutUnit,$dure){
		$reponse="ok";
		if(mysql_query("insert into Materiel values ('','".$designation."','".$coutUnit."','".$dure."') ")) 
				return $reponse;
		else{
				$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
				return $reponse;
		}
		return "Erreur d' Enregistrement";
	}
	function setEnfant($nom,$postnom,$sexe,$dateN,$agent){
		$reponse="ok";
		if(mysql_query("insert into Enfants values ('','".$nom."','".$postnom."','".$sexe."','".$dateN."','".$agent."') ")) 
				return $reponse;
		else{
				$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
				return $reponse;
		}
		return "Erreur d' Enregistrement";
	}
	function setIntran($designation,$coutUnit,$fraisTransport){
		$reponse="ok";
		if(mysql_query("insert into Intran values ('','".$designation."','".$coutUnit."','".$fraisTransport."') ")) 
				return $reponse;
		else{
				$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
				return $reponse;
		}
		return "Erreur d' Enregistrement";
	}
	function setService($designationServ){
		$reponse="ok";
		if(mysql_query("insert into service values ('','".$designationServ."') ")) 
				return $reponse;
		else{
				$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
				return $reponse;
		}
		return "Erreur d' Enregistrement";
	}
	
	function setSite($designationSite,$provinceSite){
		$reponse="ok";
		if(mysql_query("insert into site values ('','".$designationSite."','".$provinceSite."') ")) 
				return $reponse;
		else{
				$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
				return $reponse;
		}
		return "Erreur d' Enregistrement";
	}

	function setPresence($agent,$ha,$hd,$dateJ,$obs){
		$reponse="ok";
		if(mysql_query("insert into Presence values ('','".$agent."','".$ha."','".$hd."','".$dateJ."','".$obs."') ")) 
				return $reponse;
		else{
				$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
				return $reponse;
		}
		return "Erreur d' Enregistrement";
}

	function setProduit($designation,$Qte,$ha, $dateReception, $axe, $fraisTransport, $idsite,$pu,$observation,$idProduit){
				$reponse="ok";
				$deja = mysql_result(mysql_query("SELECT COUNT(*) FROM StockProduit WHERE idProduit = '".$idProduit."'"), 0);
			 
				if ($deja!= 0){
						$insertPro="insert into Produit values ('','".$designation."','".$Qte."','".$ha."','".$dateReception."','".$axe."','".$fraisTransport."','".$idsite."','".$pu."','".$observation."') ";
						$updateStockPro=
						
						$som=$fixe2+$don['QteEntree'];
						mysql_query("UPDATE StockProduit SET QteEntree='".$som."',QteSortie=0, QteRestante='".$som."' WHERE IdProduit=".$fixe0);
						
						$reponse = "Le login suivant : ". $login. ", est déjà pris dans le système. Essayez un autre svp ... ! ";
						return $reponse;
				}else{
					if(mysql_query("insert into Agents values ('','".$nom."','".$postnom."','".$sexe."','".$service."','".$grade."','".$numCompte."','".$site."','".$login."','".$passe."') ")) 
						return $reponse;
					else{
						$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
						return $reponse;
					}	
				}
				return "Erreur d' Enregistrement";
		}
	function getMatricule($idpalm){
		$n = mysql_fetch_array(mysql_query("SELECT matricule FROM palmares,anciens WHERE idpalm = '".$idpalm."' and idpalmares=idpalm "));
		return $n['matricule'];
	}
	function getNom($idpalm){
		$n = mysql_fetch_array(mysql_query("SELECT nom FROM palmares,anciens WHERE idpalm = '".$idpalm."' and idpalmares=idpalm "));
		return $n['nom'];
	}
	function getPrenom($idpalm){
		$n = mysql_fetch_array(mysql_query("SELECT prenom FROM palmares,anciens WHERE idpalm = '".$idpalm."' and idpalmares=idpalm "));
		return $n['prenom'];
	}
	function getPostnom($idpalm){
		$n = mysql_fetch_array(mysql_query("SELECT postnom FROM palmares,anciens WHERE idpalm = '".$idpalm."' and idpalmares=idpalm "));
		return $n['postnom'];
	}
	function getIdancien($idpalm){
		$rep = mysql_fetch_array(mysql_query("SELECT * FROM anciens WHERE idpalm = '".$idpalm."'"));
		return $rep['idanciens']; 
	}
	
	function getQuestions(){
		$rep = mysql_query("SELECT * FROM question_secrete order by libelle asc ");
		return $rep; 
	}
	
	function setConfid($question,$reponses,$profil,$photo,$date,$link,$ancien){
		
		if(mysql_query("UPDATE compte set Qsecrete='".$question."',Rsecrete='".$reponses."',confid_photo='".$photo."',confid_dateN='".$date."',confid_profil='".$profil."',liens='".$link."' WHERE idancien='".$ancien."' ")){
			$reponse = "<br><h2>Inscription terminée !</h2>";
			$reponse .= "<p>Merci d'avoir rejoind le site Isparque. vos identifiants de connexion vous ont été envoyées dans votre adresse email !</p>";
					
					$rep = '<div class="alert alert-success alert-dismissable col-lg-4">';
					$rep .= '<button type="button" class="close" datadismiss="alert">&times;</button>';
					$rep .= '<strong>Réponse : </strong>'. $reponse . '<br/>';
					$rep .= '<div class="container">';
									$rep .= '<div class="progress">';
									$rep .= '<div class="progress-bar progress-bar-success"></div>';
									$rep .= '<div class="progress-bar progress-bar-warning"></div>';
									$rep .= '<div class="progress-bar progress-bar-danger"></div>';
									$rep .= '</div>';
									$rep .= '<input type="button" class="btn btn-success" id="animer" value="Terminer...">';
								$rep .= '</div>';
					$rep .= '</div>';
					if(isset($_SESSION['registering'])){ // mettre fin a l'iscription en cours...
						unset($_SESSION['registering']);
					}
					return $rep;
		}else{
			$reponse = "Erreur 5 : Erreur Contacter le concepteur : <br>" .  mysql_error();
					$rep = '<div class="alert alert-danger alert-dismissable col-lg-4">';
					$rep .= '<button type="button" class="close" datadismiss="alert">&times;</button>';
					$rep .= '<strong>Réponse : </strong>'. $reponse . '</div>';
					return $rep;
		}
	}
	function getAgents(){
		$rep = mysql_query("SELECT * FROM Agents order by nom asc") or die(mysql_error());
		return $rep;
	}
	
	function getSite(){
		$rep="";
		$rep = mysql_query("SELECT * from site order by designation asc");
		return $rep;
	}

	function getProdStocPro(){
		$rep="";
		$rep = mysql_query("SELECT * FROM StockProduit");
		return $rep;
	}
	function getService(){
		$rep="";
		$rep = mysql_query("SELECT * from service order by designation asc");
		return $rep;
	}

	function getDesignationEcoleById($id){
		$cnx=connex();
		$rep="";
		$rep = $cnx->query("SELECT designationEcole from ecoles WHERE codeEcole='".$id."' ");
		$des = $rep->fetch();
		return $des['designationEcole'];
		
	} 
	function getDesignationSiteById($id){
		$rep="";
		$rep = mysql_query("SELECT designation from site WHERE idsite='".$id."' ");
		$serv = mysql_fetch_array($rep);
		return $serv['designation'];
}
	function getDesignationProduitById($id){
		$rep="";
		$rep = mysql_query("SELECT designation from Produit WHERE idProduit='".$id."' ");
		$serv = mysql_fetch_array($rep);
		return $serv['designation'];
}

	function getDesignationMaterielById($id){
		$rep="";
		$rep = mysql_query("SELECT designation from Materiel WHERE idMateriel='".$id."' ");
		$serv = mysql_fetch_array($rep);
		return $serv['designation'];
	}

	function getProduit(){
			$rep="";
			$rep = mysql_query("SELECT * from Produit order by designation desc");
			return $rep;
	}
	function getPresence(){
			$rep="";
			$rep = mysql_query("SELECT * from Presence order by idPresence desc");
			return $rep;
	}
	function getPresenceByIdAgent($id){
		$rep="";
		$rep = mysql_query("SELECT * from Presence WHERE idAgent='".$id."' ");
		return $rep;
	}

	function getProduitStock(){
			$rep="";
			$rep = mysql_query("SELECT * from StockProduit order by idStockProduit desc");
			return $rep;
	}
	
	function getMateriels(){
		$rep="";
		$rep = mysql_query("SELECT * from Materiel order by designation desc");
		return $rep;
	}
	
	function getMatAByService($id){
		$rep="";
		$rep = mysql_query("SELECT * from MaterielAchet WHERE idservice='".$id."' ");
		return $rep;
	}

	function getIntrans(){
		$rep="";
		$rep = mysql_query("SELECT * from Intran order by designation desc");
		return $rep;
	}
	
	function getAnneeDesi($sigleAnnee){
		$rep="";
		$rep = mysql_query("SELECT desiAAcad from anneeacad WHERE sigleAAcad='".$sigleAnnee."' ");
		$a = mysql_fetch_array($rep);
		return $a['desiAAcad'];
	}
	
	function getDepartByAncien($idpalm){
		$rep="";
		$reponse = mysql_query("SELECT depart from palmares where idpalmares='".$idpalm."' ");
		$rep = mysql_fetch_array($reponse);
		return $rep['depart'];
	}
	function getMaterielById($id){
		$rep="";
		$rep = mysql_query("SELECT * from materiels WHERE idMateriel='".$id."' ");
		$mat = mysql_fetch_array($rep);
		return $mat['desiAAcad'];
	}
	
	function getDesignationAvantById($id){
		$rep="";
		$rep = mysql_query("SELECT designation from avantage WHERE idavantage='".$id."' ");
		$d= mysql_fetch_array($rep);
		return $d['designation'];
	}

	function getEnfantByIdParent($id){
		$rep="";
		$rep = mysql_query("SELECT * FROM `Enfants` WHERE idParents='".$id."' ");
		return $rep; 
	}
	
	function getCV($id){
		$rep="";
		$rep = mysql_query("SELECT * from Agents WHERE idAgents='".$id."' ");
		$r = mysql_fetch_array($rep);
		return $r;
	}
	
	function getAgentById($id){
		$rep="";
		$rep = mysql_query("SELECT * from Agents where idAgents='".$id."' order by nom desc");
		return $rep;
	}
	
	function getSituationPaie($id){
		$rep="";
		$rep = mysql_query("SELECT * from Paie where idAgent='".$id."' order by codePaie desc");
		return $rep;
	}
	
	function setDip($matricule,$dip,$annee,$point,$domaine,$ets,$profil,$verif){
		$reponse="ok";
		$zero = 0;
			$deja = mysql_result(mysql_query("SELECT COUNT(*) FROM diplome_valide WHERE mbreDip = '".$matricule."' and intituleDip='".$dip."'  and discipline='".$domaine."'  or  mbreDip = '".$matricule."' and intituleDip='".$dip."' and anneeOpt='".$annee."' "), 0);
		 
			if ($deja!= 0){
					$reponse = "Vous avez déjà enregistré un diplôme de : ". $dip. "  Avec ces caractéristiques, Réessayez autrement... ! ";
					return $reponse;
			}else{
				if($profil=="1"){
					mysql_query("UPDATE diplome_valide set dipProfil='".$zero."' where mbreDip='".$matricule."' ");
				}
					if(mysql_query("insert into diplome_valide values ('','".$dip."','".$point."','".$annee."','".$domaine."','".$ets."','".$profil."','".$matricule."','".$verif."') ")){
						return $reponse;
					}else{
						$reponse = "Erreur 6 : Contacter le concepteur : <br>" .  mysql_error();
						return $reponse;
					}
			}
			return "Erreur d' Enregistrement";
	}
	
	function setExperience($user,$annee,$ese,$post,$grade,$profil){
		$reponse="ok";
		$zero = 0;
			$deja = mysql_result(mysql_query("SELECT COUNT(*) FROM experience WHERE mbreExp = '".$user."' and anneeDebutExp='".$annee."' "), 0);
		 
			if ($deja!= 0){
					$reponse = "Vous avez déjà enregistré une expérience professionnelle en cette date du ".$annee.", Réessayez autrement... ! ";
					return $reponse;
			}else{
				if($profil=="1"){
					mysql_query("UPDATE experience set jobactuel='".$zero."' where mbreExp='".$user."' ");
				}
					if(mysql_query("insert into experience values ('','".$annee."','".$ese."','".$post."','".$grade."','".$profil."','".$user."') ")){
						return $reponse;
					}else{
						$reponse = "Erreur 7 : Contacter le concepteur : <br>" .  mysql_error();
						return $reponse;
					}
			}
			return "Erreur d' Enregistrement";
	}

	function setReleve($matricule,$ets,$promotion,$depart,$point,$session,$annee,$verif){
		$reponse="ok";
		$zero = 0;
			$deja = mysql_result(mysql_query("SELECT COUNT(*) FROM etudesPostSecond WHERE matrEP = '".$matricule."' and annAcadEp='".$annee."' "), 0);
		 
			if ($deja!= 0){
					$reponse = "Vous avez déjà enregistré un relevé pour cette année académique (".$annee.") en " .$promotion . " " . $depart . "<br> Réessayez autrement... ! ";
					return $reponse;
			}else{
					if(mysql_query("insert into etudespostsecond values ('','".$ets."','".$promotion."','".$depart."','".$point."','".$session."','".$annee."','".$matricule."','".$verif."') ")){
						return $reponse;
					}else{
						$reponse = "Erreur 9 : Contacter le concepteur : <br>" .  mysql_error();
						return $reponse;
					}
			}
			return "Erreur d' Enregistrement";
	}
	function add2palmares($nom,$postnom,$prenom,$sexe,$nationalite,$edition,$datenaisse,$depart,$matricule,$mail,$phone){
		$reponse="ok";
		$zero = 0;
			$deja = mysql_result(mysql_query("SELECT COUNT(*) FROM tampon WHERE matriculet = '".$matricule."' or mailt='".$mail."' or phonet='".$phone."' "), 0);
		 
			if ($deja!= 0){
					$reponse = "Une personne avec cette adresse mail ou ce numéro matricule ou ce numéro de téléphone est déjà enregistrée... ! ";
					return $reponse;
			}else{
			
				$dejap = mysql_result(mysql_query("SELECT COUNT(*) FROM palmares WHERE nom = '".$nom."' and postnom='".$postnom."' and prenom='".$prenom."' and dateNaisse='".$datenaisse."' "), 0);
				if($dejap!=0){
					$reponse = "Le nom $nom $postnom $prenom figure déjà au palmarès, veuillez-vous faire une inscription normale <a href=\"register.php\"> ici </a>... ! ";
					return $reponse;
				}
				if(mysql_query("insert into tampon values ('','".$nom."','".$postnom."','".$prenom."','".$sexe."','".$nationalite."','".$edition."','".$datenaisse."','".$depart."','".$matricule."','".$mail."','".$phone."','".time()."') ")){
					return $reponse;
				}else{
					$reponse = "Erreur 8 : Contacter le concepteur : <br>" .  mysql_error();
					return $reponse;
				}
			}
			return "Erreur d' Enregistrement";
	}
	
	function newComers(){
		$reponse = mysql_query("Select * from tampon order by datet desc");
		return $reponse;
	}
	
	function countNewComers(){
		$reponse = mysql_query("Select count(*) as nb from tampon");
		$data = mysql_fetch_array($reponse);
		return $data['nb'];
	}
	function countServices(){
		return mysql_num_rows(getService());
	}
	function countMateriels(){
		return mysql_num_rows(getMateriels());
	}

	function countIntrans(){
		return mysql_num_rows(getIntrans());
	}
	function countAgents(){
		return mysql_num_rows(getAgents());
	}
	function countEnfant($id){
		return mysql_num_rows(getEnfantByIdParent($id));
	}

	// Modification des données
	function editAgent($nom,$postnom,$sexe, $service, $grade, $numCompte, $site,$login,$passe,$id){
			$reponse="ok";
				$query=mysql_query("update Agents set nom='".$nom."', postnom='".$postnom."', sexe='".$sexe."', service='".$service."', grade='".$grade."', numCompte='".$numCompte."', site='".$site."', login='".$login."', passe='".$passe."' WHERE idAgents='".$id."' ");
				if($query) 
					return $reponse;
				else{
					$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
					return $reponse;
				}	
			return "Erreur d' Enregistrement";
}
// suppression des données
	function deleteAgent($id){
			$reponse="ok";
				$query=mysql_query("delete  * from Agents WHERE idAgents='".$id."' ");
				if($query) 
					return $reponse;
				else{
					$reponse = "Erreur : Contacter le concepteur : <br>" .  mysql_error();
					return $reponse;
				}	
			return "Erreur d' Enregistrement";
}

?>
