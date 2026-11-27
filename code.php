<?php
require_once __DIR__ . '/mysql_compat.php';
	require_once __DIR__ . '/db_config.php';

	/**
	 * Connexion PDO unique, réutilisée par tout le script.
	 */
	function connex(){
		static $cnx = null;
		if($cnx !== null){
			return $cnx;
		}
		try{
			$cnx = new PDO(
				'mysql:host='.GEDEL_DB_HOST.';dbname='.GEDEL_DB_NAME.';charset=utf8',
				GEDEL_DB_USER,
				GEDEL_DB_PASS,
				array(
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
				)
			);
		}catch(PDOException $except){
			error_log('GEDEL - connexion BD : '.$except->getMessage());
			echo "<h2><i>Erreur : Impossible d'ouvrir la base de données ou le serveur de l'application  !</i></h2>";
			die();
		}
		return $cnx;
	}
	$cnx=connex();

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
	
	/**
	 * Requêtes d'authentification par type de compte.
	 * Paramètres liés (:login, :pass) : plus d'injection SQL possible.
	 */
	function requeteConnexion($service){
		$requetes = array(
			'admin' => "SELECT * FROM administrateur WHERE login = :login AND pass = :pass",
			'titulaire' => "SELECT enseignants.matrEnseignant, enseignants.nomEnseignant, enseignants.postnomEnseignant, enseignants.prenomEnseignant, enseignants.gradeEnseignant, enseignants.login, enseignants.passe, enseignants.urlAvatarEnse, titulaires.idEcole, titulaires.idClasse, enseigner.anneeScolaire
							FROM titulaires
							INNER JOIN enseigner ON (enseigner.matrEnseignant = titulaires.matrEnseignant AND enseigner.idEcole = titulaires.idEcole)
							INNER JOIN enseignants ON (enseignants.matrEnseignant = enseigner.matrEnseignant)
							WHERE enseignants.login = :login AND enseignants.passe = :pass",
			'enseignant' => "SELECT enseigner.matrEnseignant, enseigner.idEcole, enseignants.nomEnseignant, enseignants.postnomEnseignant, enseignants.prenomEnseignant, enseignants.gradeEnseignant, enseignants.login, enseignants.passe, enseignants.urlAvatarEnse
							FROM enseigner
							INNER JOIN enseignants ON (enseignants.matrEnseignant = enseigner.matrEnseignant)
							WHERE enseignants.login = :login AND enseignants.passe = :pass",
			'responsable' => "SELECT * FROM responsables WHERE login = :login AND passe = :pass",
			'ecole' => "SELECT * FROM ecoles WHERE loginAdmin = :login AND passAdmin = :pass",
		);
		return isset($requetes[$service]) ? $requetes[$service] : null;
	}

	function chargerConfigEcole($idEcole){
		$config = getConfig($idEcole);
		$champs = array('anneeEncours','periodeEncours',
			'dateDebutP1','dateFinP1','dateDebutP2','dateFinP2',
			'dateDebutP3','dateFinP3','dateDebutP4','dateFinP4',
			'dateDebutEx1','dateFinEx1','dateDebutEx2','dateFinEx2');
		foreach($champs as $champ){
			$_SESSION[$champ] = ($config && isset($config[$champ])) ? $config[$champ] : null;
		}
	}

	function connexion($login,$pass,$service){
		$sql = requeteConnexion($service);
		if($sql === null){
			return "Type de compte inconnu";
		}
		try{
			$rqt = connex()->prepare($sql." LIMIT 1");
			$rqt->execute(array(':login' => (string)$login, ':pass' => (string)$pass));
			$ss = $rqt->fetch(PDO::FETCH_ASSOC);
		}catch(PDOException $except){
			error_log('GEDEL - connexion('.$service.') : '.$except->getMessage());
			return "Ce type de compte n'est pas disponible pour le moment";
		}
		if(!$ss){
			return "Le login et/ou le mot de passe incorrect  ";
		}
		ouvrir_session($ss,$service);
		return "ok";
	}

	/**
	 * Remplit la session à partir de la ligne trouvée par connexion().
	 */
	function ouvrir_session($ss,$service){
		session_regenerate_id(true); // empêche la fixation de session
		$_SESSION['service']=$service;
		if($service=="admin"){
			$_SESSION['id']=$ss['idAdmin'];
			$_SESSION['login']=$ss['login'];
			$_SESSION['nom']=$ss['nomAdmin'];
			$_SESSION['postnom']=$ss['postnomAdmin'];
			$_SESSION['email']=$ss['email'];
			$_SESSION['image']=$ss['urlAvatarAdmin'];
		}else if($service=="titulaire" || $service=="enseignant"){
			$_SESSION['id']=$ss['matrEnseignant'];
			$_SESSION['login']=$ss['login'];
			$_SESSION['nom']=$ss['nomEnseignant'];
			$_SESSION['postnom']=$ss['postnomEnseignant'];
			$_SESSION['prenom']=$ss['prenomEnseignant'];
			$_SESSION['grade']=$ss['gradeEnseignant'];
			$_SESSION['ecole']=$ss['idEcole'];
			$_SESSION['image']=$ss['urlAvatarEnse'];
			if($service=="titulaire"){
				$_SESSION['classe']=$ss['idClasse'];
			}
			chargerConfigEcole($ss['idEcole']);
		}else if($service=="responsable"){
			$_SESSION['id']=$ss['idResponsable'];
			$_SESSION['login']=$ss['login'];
			$_SESSION['nom']=$ss['nomResponsable'];
			$_SESSION['postnom']=$ss['postnomResponsable'];
			$_SESSION['ecole']=$ss['idEcole'];
			$_SESSION['grade']=$ss['grade'];
			chargerConfigEcole($ss['idEcole']);
		}else if($service=="ecole"){
			$_SESSION['id']=$ss['codeEcole'];
			$_SESSION['login']=$ss['loginAdmin'];
			$_SESSION['designationEcole']=$ss['designationEcole'];
			$_SESSION['nom']=$ss['designationEcole'];
			$_SESSION['slogan']=$ss['slogan'];
			$_SESSION['coffesionReligieuse']=$ss['coffesionReligieuse'];
			$_SESSION['email']=$ss['email'];
			$_SESSION['phone']=$ss['phone'];
			$_SESSION['ecole']=$ss['codeEcole'];
		}
		return "ok";
	}
	
	/**
	 * Bloque l'accès à une page si l'utilisateur n'est pas connecté
	 * avec l'un des types de compte autorisés.
	 */
	function exigerConnexion($servicesAutorises){
		$service = isset($_SESSION['service']) ? $_SESSION['service'] : null;
		if(empty($_SESSION['id']) || !in_array($service, $servicesAutorises, true)){
			header("Location: index.php");
			exit;
		}
	}

	function redirection($url){
	    echo "<script type=\"text/javascript\">\n"
	    . "<!--\n"
	    . "\n"
	    . "function redirect() {\n"
	    . "window.location='" . html_entity_decode($url) . "'\n"
	    . "}\n"
	    . "setTimeout('redirect()','50');\n"
	    . "\n"
	    . "// -->\n"
	    . "</script>\n";
	}
	
	function setEcole($designationEcole, $boitePostale, $slogan, $coffesionReligieuse, $email, $phone, $avatar){
				$cnx=connex();
				try{
					$reponse="ok";
					$sql= "SELECT * FROM ecoles WHERE designationEcole = '".$designationEcole."' AND boitePostale= '".$boitePostale."' ";
					$rqt=$cnx->query($sql);
					$deja=$rqt->rowCount();
					if ($deja!= 0){
							$reponse = "Cette école existe déjà : <b>". $designationEcole. ", </b> est déjà dans le système. Essayez un autre svp ... ! ";
							return $reponse;
					}else{
						$sql_exec='INSERT INTO gdel.ecoles VALUES(NULL,"'.$designationEcole.'","'.$boitePostale.'","'
												.$slogan.'","'.$coffesionReligieuse.'","'.$email.'","'.$phone.'","'.$avatar.'")';
						$rqt_exec= $cnx->exec($sql_exec);

						if($rqt_exec){
							return $reponse;
						}else{
							$reponse = "Erreur : Contacter le concepteur : <br>";
							return $reponse;
						}	
					}
					return "Erreur d' Enregistrement";
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
			}
	}
	
	function updateEcole($designationEcole, $boitePostale, $slogan, $coffesionReligieuse, $email, $phone, $avatar, $id){
				$cnx=connex();
				$rep="ok";
				try{
					$rqt = $cnx->prepare('UPDATE gdel.ecoles 
											SET designationEcole = :designationEcole, 
											boitePostale = :boitePostale, 
											slogan = :slogan, 
											coffesionReligieuse = :coffesionReligieuse, 
											email = :email, 
											phone = :phone,
											logo = :avatar
											WHERE codeEcole = :id');
					$rqt->execute(array(
					':id'   => $id,
					':designationEcole' => $designationEcole,
					':boitePostale' => $boitePostale,
					':slogan' => $slogan,
					':coffesionReligieuse' => $coffesionReligieuse,
					':email' => $email,
					':phone' => $phone,
					':avatar' => $avatar				
					));
					return $rqt;
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
				}
			}
function updateDate($dbP1, $dbP2, $dbP3, $dbP4, $dbEx1, $dbEx2, $dfP1, $dfP2, $dfP3, $dfP4, $dfEx1, $dfEx2, $periodeEncours,  $id){

		$cnx=connex();
		$rep="ok";
		try{   	
			$rqt = $cnx->prepare('UPDATE gdel.config 
												SET dateDebutP1 = :dbP1, 
												dateFinP1 = :dfP1, 
												dateDebutP2 = :dbP2, 
												dateFinP2 = :dfP2, 
												dateDebutP3 = :dbP3, 
												dateFinP3 = :dfP3, 
												dateDebutP4 = :dbP4, 
												dateFinP4 = :dfP4, 
												dateDebutEx1 = :dbEx1, 
												dateFinEx1 = :dfEx1, 
												dateDebutEx2 = :dbEx2, 
												dateFinEx2 = :dfEx2,
												periodeEncours = :periodeEncours
												
												WHERE idEcole = :id');
			$rqt->execute(array(
			':id'   => $id,
			':dbP1' => $dbP1,
			':dbP2' => $dbP2,
			':dbP3' => $dbP3,
			':dbP4' => $dbP4,
			':dbEx1' => $dbEx1,
			':dbEx2' => $dbEx2,	
			
			':dfP1' => $dfP1,
			':dfP2' => $dfP2,
			':dfP3' => $dfP3,
			':dfP4' => $dfP4,
			':dfEx1' => $dfEx1,
			':dfEx2' => $dfEx2,
			':periodeEncours' => $periodeEncours
			
			));
				
			return $rqt;
		}catch(PDOException $except){
			echo"Erreur :".$except->getMessage();
		}
	}



	function affecterTitulaires($matrEnseignant, $adresseTit, $email,$idClasse, $idEcole){
				$cnx=connex();
				try{
					$reponse="ok";
					// récupération de l'enseignant
					$sqlEnseignant= "SELECT * FROM enseignants WHERE matrEnseignant = '".$matrEnseignant."' AND idEcole='".$idEcole."'";			 
					$rep = $cnx->query($sqlEnseignant);
					$enseignant = $rep->fetch();
					
					$matriculTitulaire=$enseignant['matrEnseignant']; 
					$nomTit=$enseignant['nomEnseignant']; 
					$postnomTit=$enseignant['postnomEnseignant']; 
					$avatar=$enseignant['urlAvatarEnse']; 
					$login=$enseignant['login']; 
					$passe=$enseignant['passe']; 
					// il est déjà titulaire
					$sql= "SELECT * FROM titulaires WHERE matriculTitulaire = '".$matrEnseignant."' AND idEcole='".$idEcole."'";
					$rqt=$cnx->query($sql);
					$cl = $rqt->fetch();
					$idClasseDeja = $cl['idClasse'];
					$deja=$rqt->rowCount();
					
					// elle a déjà un titulaire
					$sql1= "SELECT * FROM titulaires WHERE idClasse = '".$idClasse."' AND idEcole='".$idEcole."'";
					$rqt1=$cnx->query($sql1);
					$tit = $rqt1->fetch();
					$matrTitDeja = $tit['matriculTitulaire'];
					$deja1=$rqt1->rowCount();
					
					if ($deja!= 0){
							$reponse = "Ce titulaire : <b>". $nomTit."  ".$postnomTit.", </b> est déjà titulaire de la classe : <b>". getClasseById($idClasseDeja) ."</b> . Essayez un autre svp ... ! ";
							return $reponse;
					}if ($deja1!= 0){
							$reponse = "Cette classe : <b>". getClasseById($idClasse) .", </b> a déjà un titulaire : <b>".getTitulaireById($matrTitDeja)."</b> . Essayez un autre svp ... ! ";
							return $reponse;
					}else{
						$sql_exec='INSERT INTO gdel.titulaires VALUES("'.$matriculTitulaire.'","'.$nomTit.'","'.$postnomTit.'","'
												.$adresseTit.'","'.$email.'","'.$login.'","'.$passe.'","'.$avatar.'","'.$matriculTitulaire.'","'.$idClasse.'","'.$idEcole.'")';
						$rqt_exec= $cnx->exec($sql_exec);
						if($rqt_exec){
							return $reponse;
						}else{
							$reponse = "Erreur : Contacter le concepteur : <br>";
							return $reponse;
						}	
					}
					return "Erreur d' Enregistrement";
				}catch(PDOException $except){
					echo"Erreur :".$except->getMessage();
			}
	}
	 
	function setConfig($idEcole,$anneeEncours,$stylePolice,$formatBulletin){
		try{
			// Les dates de périodes restent à définir dans « Configurations ».
			$rqt = connex()->prepare("INSERT INTO gdel.config (idEcole, anneeEncours, stylePolice, formatBulletin, periodeEncours,
				dateDebutP1, dateFinP1, dateDebutP2, dateFinP2, dateDebutP3, dateFinP3, dateDebutP4, dateFinP4,
				dateDebutEx1, dateFinEx1, dateDebutEx2, dateFinEx2)
				VALUES (:idEcole, :annee, :police, :format, 'periode1',
				'0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00',
				'0000-00-00', '0000-00-00', '0000-00-00', '0000-00-00')");
			$rqt->execute(array(':idEcole' => $idEcole, ':annee' => $anneeEncours, ':police' => $stylePolice, ':format' => $formatBulletin));
			return "ok";
		}catch(PDOException $except){
			error_log('GEDEL - setConfig : '.$except->getMessage());
			return "Erreur : la configuration de l'école n'a pas pu être enregistrée";
		}
	}

	function getConfig($id){
		$cnx=connex();
		try{
			$rqt=$cnx->query("SELECT * from config WHERE idEcole='".$id."' LIMIT 1");
			$config= $rqt->fetch();
			return $config;
		}catch(PDOException $except){
			echo"Erreur :".$except->getMessage();
		}
	}	
	function getCV($id){
		$cnx=connex();
		try{
			$rqt=$cnx->query("SELECT * from responsables WHERE idResponsable='".$id."' ");
			$cv = $rqt->fetch();
			return $cv;
		}catch(PDOException $except){
			echo"Erreur :".$except->getMessage();
		}
	}
	
	function getInfoEcole($id){
		$cnx=connex();
		try{
			$rqt=$cnx->query("SELECT * from ecoles WHERE codeEcole='".$id."' ");
			$ecole = $rqt->fetch();
			return $ecole;
		}catch(PDOException $except){
			echo"Erreur :".$except->getMessage();
		}
	}
	
	function getDesignationEcoleById($id){
		$cnx=connex();
		$rep = $cnx->prepare("SELECT designationEcole FROM ecoles WHERE codeEcole = :id");
		$rep->execute(array(':id' => $id));
		$des = $rep->fetch();
		return $des ? $des['designationEcole'] : '';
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