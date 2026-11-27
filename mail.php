<?php
require_once __DIR__ . '/mysql_compat.php';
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
                return 'Aujourd\'hui a '.date('H\hi', $date);
        }
        
        else if($diff < 48*3600 && $diffDay == 1)
        {
                return 'Hier a '.date('H\hi', $date);
        }
		else if($diff < 72*3600 && $diffDay == 2)
        {
                return 'il y a 2jrs a '.date('H\hi', $date);
        }
		else if($diff < 96*3600 && $diffDay == 3)
        {
                return 'il y a 3jrs a '.date('H\hi', $date);
        }
		
        else
        {
                return 'Le '.date('d-m-Y', $date).' a '.date('h\hi', $date).'.';
        }
}



function sqlquery($requete, $number)
{
	$query = mysql_query($requete) or exit('Erreur SQL : '.mysql_error().' Ligne : '. __LINE__ .'.'); //requ&ecirc;te
	queries();
	
	/*
	Deux cas possibles ici :
	Soit on sait qu'on a qu'une seule entr&eacute;e qui sera
	retourn&eacute;e par SQL, donc on met $number à 1
	Soit on ne sait pas combien seront retourn&eacute;es,
	on met alors $number à 2.
	*/
	
	if($number == 1)
	{
		$query1 = mysql_fetch_assoc($query);
		mysql_free_result($query);
		/*mysql_free_result($query) lib&egrave;re le contenu de $query, je
		le fais par principe, mais c'est pas indispensable.*/
		return $query1;
	}
	
	else if($number == 2)
	{
		while($query1 = mysql_fetch_assoc($query))
		{
			$query2[] = $query1;
			/*On met $query1 qui est un array dans $query2 qui
			est un array. Ca fait un array d'arrays :o*/
		}
		mysql_free_result($query);
		return $query2;
	}
	
	else //Erreur
	{
		exit('Argument de sqlquery non renseigné ou incorrect.');
	}
}
?>
 
<?php
function queries($num = 1)
{
	global $queries;
	$queries = $queries + intval($num);
}

function connexionbdd()
{
	//D&eacute;finition des variables de connexion à la base de donn&eacute;es
	$bd_nom_serveur='localhost';
	$bd_login='russell';
	$bd_mot_de_passe='therock';
	$bd_nom_bd='ansel';

	//Connexion à la base de donn&eacute;es
	mysql_connect($bd_nom_serveur, $bd_login, $bd_mot_de_passe) or die("problème de connexion au serveur");
	mysql_select_db($bd_nom_bd) or die("problème de connexion à la base de données");
	mysql_query("set names 'utf8'") or die("problème de changement de codage");
	
// mysql_query ('SET NAMES \'UTF8\'');
}
?>

<?php
function getIpe()
{
        if(isset($_SERVER['HTTP_X_FORWARDED_FOR'])) return $_SERVER['HTTP_X_FORWARDED_FOR'];
        else return $_SERVER['REMOTE_ADDR'];
}


function actualiser_session()
{
	if(isset($_SESSION['membre_id']) && intval($_SESSION['membre_id']) != 0) //V&eacute;rification id
	{
		//utilisation de la fonction sqlquery, on sait qu'on aura qu'un r&eacute;sultat car l'id d'un membre est unique.
		$retour = sqlquery("SELECT membre_id, membre_pseudo,membre_mail, membre_mdp FROM membres WHERE membre_id = ".intval($_SESSION['membre_id']), 1);
		
		//Si la requ&ecirc;te a un r&eacute;sultat (c'est-à-dire si l'id existe dans la table membres)
		if(isset($retour['membre_mail']) && $retour['membre_mail'] != '')
		{
			if($_SESSION['membre_id'] != $retour['membre_id'])
			{
			
				$informations = Array(/*Mot de passe de session incorrect*/
									true,
									'Session invalide',
									'cette session ne vous appartient pas, vous devez vous reconnecter.',
									'',
									'connexion.php',
									3
									);
				require_once('../information.php');
				vider_cookie();
				session_destroy();
				exit();
			}
			
			else
			{
				//Validation de la session.
					$_SESSION['membre_id'] = $retour['membre_id'];
					$_SESSION['membre_mail'] = $retour['membre_mail'];
					$_SESSION['membre_pseudo'] = $retour['membre_pseudo'];
					$_SESSION['membre_mdp'] = $retour['membre_mdp'];
				//MAJ de la table connectes de connexion si on est deconnecte automatiquement 	
					$ip = getIpe();
					$id = $_SESSION['membre_id'];
        if($id != -1)
        {
                $id = $_SESSION['membre_id'];
                $additionnal = 1; //la variable à mettre dans connectes_membre
        }
        
        else
        {
                $additionnal = $ip;
        }
        
        mysql_query("INSERT INTO connectes VALUES(".$id.", '".$ip."', '".$additionnal."', ".time().")
        ON DUPLICATE KEY UPDATE connectes_actualisation=".time().", connectes_ip='".$ip."'") or exit(mysql_error()); 
		
        queries(2);
					
			//fin MAJ		
			}
		}
	}
	
	else //On v&eacute;rifie les cookies et sinon pas de session
	{
		if(isset($_COOKIE['id']) && isset($_COOKIE['pass'])) //S'il en manque un, pas de session.
		{
			if(intval($_COOKIE['id']) != 0)
			{
				//idem qu'avec les $_SESSION
				$retour = sqlquery("SELECT membre_id, membre_pseudo,membre_mail, membre_mdp FROM membres WHERE membre_id = ".intval($_COOKIE['id']), 1);
				
				if(isset($retour['membre_id']) && $retour['membre_id'] != '')
				{
					if($_COOKIE['pass'] != $retour['membre_mdp'])
					{
						//Dehors vilain tout moche !
						$informations = Array(/*Mot de passe de cookie incorrect*/
											true,
											'Mot de passe cookie erron&eacute;',
											'Le mot de passe conserv&eacute; sur votre cookie est incorrect vous devez vous reconnecter.',
											'',
											'connexion.php',
											3
											);
						require_once('../information.php');
						vider_cookie();
						session_destroy();
						exit();
					}
					
					else
					{
						//Bienvenue :D
						$_SESSION['membre_id'] = $retour['membre_id'];
						$_SESSION['membre_mail'] = $retour['membre_mail'];
						$_SESSION['membre_pseudo'] = $retour['membre_pseudo'];
						$_SESSION['membre_mdp'] = $retour['membre_mdp'];
					}
				}
			}
			
			else //cookie invalide, erreur plus suppression des cookies.
			{
				$informations = Array(/*L'id de cookie est incorrect*/
									true,
									'Cookie invalide',
									'Le cookie conservant votre id est corrompu, il va donc &ecirc;tre d&eacute;truit vous devez vous reconnecter.',
									'',
									'connexion.php',
									3
									);
				require_once('../information.php');
				vider_cookie();
				session_destroy();
				exit();
			}
		}
		
		else
		{
			//Fonction de suppression de toutes les variables de cookie.
			if(isset($_SESSION['membre_id'])) unset($_SESSION['membre_id']);
			vider_cookie();
		}
	}
	
		
	
}

function vider_cookie()
{
	foreach($_COOKIE as $cle => $element)
	{
	if(isset($_SESSION['membre_id'])  && $element!=$_SESSION['lang'] )
		setcookie($cle, '', time()-3600);
	}
}

 // la fonction qui affiche l'activit&eacute; du membre sur le site en &eacute;toile de 1 à 5;
	 
function activite($id)

	{
		$ma_visit=mysql_query("select membre_visite from membres where membre_id='".$id."'");
		
	while($mv=mysql_fetch_array($ma_visit))
{
$ma_visite=$mv['membre_visite'];
}	
		


$grande_visite=mysql_query("select membre_id, membre_visite from membres order by membre_visite desc");
$grande_v=mysql_fetch_array($grande_visite);
 

		$etoile=($ma_visite*5)/$grande_v[1];
		$etoil=floor($etoile);
	
	if($etoil==1)
		{
			return "etoile1.png";
		}
	else if ($etoil==2)
		{
			return "etoile2.png";
		}
    else if ($etoil==3)
		{
			return "etoile3.png";
		}
	else if ($etoil==4)
		{
			return "etoile4.png";
		}
	else if ($etoil==5)
		{
			return "etoile5.png";
		}	
	else
		{
			
			return "etoile1.png";
		}
     }
	 
	function amiscommun($a,$b)
	{
	$c="c";
		$tabamisa[]=0;
		$tabamisb[]=0;
		$amia=mysql_query("select membre_id from ami,membres where mon_statu='".$a."'
							and cible_statu=membre_id and etat='".$c."' 
							or cible_statu='".$a."'
							and mon_statu=membre_id and etat='".$c."'
							order by membre_pseudo ASC");
							$cpta=0;
							$nba=mysql_num_rows($amia);
							while($coa=mysql_fetch_assoc($amia))
								{
								$tabamisa[$cpta]=$coa['membre_id'];
								$cpta++;
								}
								
					 
							
							$amib=mysql_query("select membre_id from ami,membres where mon_statu='".$b."'
							and cible_statu=membre_id and etat='".$c."' 
							or cible_statu='".$b."'
							and mon_statu=membre_id and etat='".$c."'
							order by membre_pseudo ASC");
							$nbb=mysql_num_rows($amib);
							$cptb=0;
							while($cob=mysql_fetch_assoc($amib))
								{
								$tabamisb[$cptb]=$cob['membre_id'];
								$cptb++;
								}
								
							
							
							 
								$j=0;
								
							if(count($tabamisa)>count($tabamisb))
								{
								for($i=0;$i<count($tabamisb);$i++)
									{
									if(in_array($tabamisb[$i],$tabamisa))
										{
										$j++;
										}
									}
									return $j;
								
								}
							else{
								for($i=0;$i<count($tabamisa);$i++)
									{
									if(in_array($tabamisa[$i],$tabamisb))
										{
										$j++;
										}
									}
									return $j;
								
								}
						
	}			
?>
 <?php
function ctu_link($var)
{
  $br=chr(13); 
 $v=preg_replace("#(http://([a-zA-Z0-9_\-\.\/\?=&%\#;!éàçêï]+))#i",'<a href="#" onclick="window.open(\'$0\');return false;">$0</a>',$var);
 $v=preg_replace("#(https://([a-zA-Z0-9_\-\.]+))#i",'<a href="#" onclick="window.open(\'$0\');return false;">$0</a>',$v);
$v=preg_replace("#[^http://|https://](www\.\w+\.[a-z]{2,4})#i",'<a href="#" onclick="window.open(\'http://$1\');return false;">$0</a>',$v);
$v=preg_replace("#^(www\.\w+\.[a-z0-9_\-\.\/\?=&%\#;!éàçêï]{2,})#i",'<a href="#" onclick="window.open(\'http://$1\');return false;">$0</a>',$v);
$v=preg_replace("#\n#i",'<br>',$v);

return $v;

}

function envoie_demande($pseudo_dmd, $idcib)
{
	$env=mysql_query("select membre_mail from membres where membre_id='".$idcib."'");
	$envo=mysql_fetch_array($env);
	$adresse_mail=htmlspecialchars($envo['membre_mail']);
	
	$to = $adresse_mail;
	$subject = $pseudo_dmd . ' souhaite vous ajouter comme ami';

	$message = '<html>
					<head>
						<title>Invitation sur Sconnectu </title>
					</head>
					
					<body>
						<div> <fieldset style="width:600px;height:auto;background:#ffffff;border-radius:10px;box-shadow:0 5px 5px rgba(0,0,0,.5);">
						<div style="background:#000095;border-radius:10px;padding:5px;"><img src="http://www.sconnectu.com/systeme/connectulogo.png" style="width:200px;height:50px"></div>
						<hr> <h1 style="color:gray;font-family:arial;">Invitation sur Sconnectu</h1>
						<div style="border:1px solid #e5e2e2;border-radius:10px;padding:5px;margin:auto;background:#f9f9f9;height:200px;">
						<img src="http://www.sconnectu.com/systeme/membres/" style="float:left;width:200px;height:200px;margin-right:10px;"><b>'.htmlspecialchars($pseudo_dmd, ENT_QUOTES).' </b> souhaite vous ajouter comme ami<br><br>
						<a style="display:inline-block;padding:7px 15px;
											background-color:#d44b38;color:#fff;font-size:16px;font-weight:bold;
											border-radius:2px;border:solid 1px #c43b28;white-space:nowrap;text-decoration:none" href="http://www.sconnectu.com">connectez vous </a></div><br/><br/>
						
						<p>Vous pouvez changer le monde en restant connecté sur Social ConnectU</p>
						<hr>
						<h5 style="color:gray;">Ne pas répondre, ce message est automatique.<br>Merci, L\'équipe  <a href="http://www.sconnectu.com"> '.TITRESITE.' </a></h5></fieldset></div>
					</body>
				</html>';

//headers principaux.
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
$headers .= 'From: "Social ConnectU" <info@sconnectu.com>' . "\r\n";
// $headers .= 'Cc: "Duplicata" <duplicata@supersite.com>' . "\r\n";
// $headers .= 'Reply-To: "Membres" <membres@supersite.com>' . "\r\n";
 
$mail_ami = mail($to, $subject, $message,$headers); 

if($mail_ami) return $message;
return $message;
}
//****************************fonction pour envoi email kifff********************
function envoie_kiff($id_ki, $id_cib)
{
	$ki=mysql_query("select membre_pseudo from membres where membre_id='".$id_ki."'");
	$kif_cib=mysql_query("select membre_mail from membres where membre_id='".$id_cib."'");
	$kif=mysql_fetch_array($ki);
	$pse_kif=htmlspecialchars($kif['membre_pseudo']);
	
	$kifcib=mysql_fetch_array($kif_cib);
	$adresse_mail_kif=htmlspecialchars($kifcib['membre_mail']);
	
	$to = $adresse_mail_kif;
	$subject = $pse_kif . '  aime votre profil ';

	$message_kif = '<html>
					<head>
						<title>une personne vous aime sur Sconnectu </title>
					</head>
					
					<body>
						<div> <fieldset style="width:600px;height:auto;background:#ffffff;border-radius:10px;box-shadow:0 5px 5px rgba(0,0,0,.5);">
						<div style="background:#000095;border-radius:10px;padding:5px;"><img src="http://www.sconnectu.com/systeme/connectulogo.png" style="width:200px;height:50px"></div>
						<hr> <h1 style="color:gray;font-family:arial;">Une personne aime votre profil</h1>
						<div style="border:1px solid #e5e2e2;border-radius:10px;padding:5px;margin:auto;background:#f9f9f9;height:200px;">
						<img src="#" style="float:left;width:200px;height:200px;margin-right:10px;"><b>'.htmlspecialchars($pse_kif, ENT_QUOTES).' </b> aime votre profil<br><br>
						<a style="display:inline-block;padding:7px 15px;
											background-color:#d44b38;color:#fff;font-size:16px;font-weight:bold;
											border-radius:2px;border:solid 1px #c43b28;white-space:nowrap;text-decoration:none" href="http://www.sconnectu.com">connectez vous </a></div><br/><br/>
						
						<p>Vous pouvez changer le monde en restant connecté sur Social ConnectU</p>
						<hr>
						<h5 style="color:gray;">Ne pas répondre, ce message est automatique.<br>Merci, L\'équipe  <a href="http://www.sconnectu.com"> '.TITRESITE.' </a></h5></fieldset></div>
					</body>
				</html>';

//headers principaux.
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
$headers .= 'From: "Social ConnectU" <info@sconnectu.com>' . "\r\n";
// $headers .= 'Cc: "Duplicata" <duplicata@supersite.com>' . "\r\n";
// $headers .= 'Reply-To: "Membres" <membres@supersite.com>' . "\r\n";
 
$mail_kif = mail($to, $subject, $message_kif,$headers); 

if($mail_kif) return true;
return false;
}
//********************fonction pour  email publication*********************
function envoie_publication($id_pub, $idpub_cib, $email_pub)
{
	$pu=mysql_query("select membre_pseudo from membres where membre_id='".$id_pub."'");
	$env_pub=mysql_query("select membre_mail from membres where membre_id='".$idpub_cib."'");
	$puba=mysql_fetch_array($pu);
	$pseudo_pub=htmlspecialchars($puba['membre_pseudo']);
	
	$env_puba=mysql_fetch_array($env_pub);
	$adress_mail_pub=htmlspecialchars($env_puba['membre_mail']);
	
	$to = $adress_mail_pub;
	$subject = $pseudo_pub . '  a publié sur votre papier ';

	$messagepub = '<html>
					<head>
						<title>Message sur Sconnectu </title>
					</head>
					
					<body>
						<div> <fieldset style="width:600px;height:auto;background:#ffffff;border-radius:10px;box-shadow:0 5px 5px rgba(0,0,0,.5);">
						<div style="background:#000095;border-radius:10px;padding:5px;"><img src="http://www.sconnectu.com/systeme/connectulogo.png" style="width:200px;height:50px"></div>
						<hr> <h1 style="color:gray;font-family:arial;">Publication sur votre papier</h1>
						<div style="border:1px solid #e5e2e2;border-radius:10px;padding:5px;margin:auto;background:#f9f9f9;height:200px;">
						<img src="#" style="float:left;width:200px;height:200px;margin-right:10px;"><b>'.htmlspecialchars($pseudo_pub, ENT_QUOTES).' </b> a écrit sur votre papier<br><br>
						<a style="display:inline-block;padding:7px 15px;
											background-color:#d44b38;color:#fff;font-size:16px;font-weight:bold;
											border-radius:2px;border:solid 1px #c43b28;white-space:nowrap;text-decoration:none" href="http://www.sconnectu.com">connectez vous </a></div><br/><br/>
						Son post: <div style="border:1px solid #e5e2e2;border-radius:10px;padding:5px;margin:auto;background:#f9f9f9;height:auto;">
						<b>'.htmlspecialchars($pseudo_pub, ENT_QUOTES).' </b> <br><br>
						</div><br/><br/>
						
						<p>Vous pouvez changer le monde en restant connecté sur Social ConnectU</p>
						<hr>
						<h5 style="color:gray;">Ne pas répondre, ce message est automatique.<br>Merci, L\'équipe  <a href="http://www.sconnectu.com"> '.TITRESITE.' </a></h5></fieldset></div>
					</body>
				</html>';

//headers principaux.
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
$headers .= 'From: "Social ConnectU" <info@sconnectu.com>' . "\r\n";
// $headers .= 'Cc: "Duplicata" <duplicata@supersite.com>' . "\r\n";
// $headers .= 'Reply-To: "Membres" <membres@supersite.com>' . "\r\n";
 
$mail_messagepub = mail($to, $subject, $messagepub,$headers); //marche

if($mail_messagepub) return true;
return false;
}
//*******************fonction pour envoie email message************************

function envoie_message($id_exp, $idcib, $email_msg)
{
	$exp=mysql_query("select membre_pseudo from membres where membre_id='".$id_exp."'");
	$env_mail=mysql_query("select membre_mail from membres where membre_id='".$idcib."'");
	$exped=mysql_fetch_array($exp);
	$pseudo_exp=htmlspecialchars($exped['membre_pseudo']);
	
	$envois=mysql_fetch_array($env_mail);
	$adress_mail=htmlspecialchars($envois['membre_mail']);
	
	$to = $adress_mail;
	$subject = $pseudo_exp . '  vous a envoyé un message ';

	$messagem = '<html>
					<head>
						<title>Message sur Sconnectu </title>
					</head>
					
					<body>
						<div> <fieldset style="width:600px;height:auto;background:#ffffff;border-radius:10px;box-shadow:0 5px 5px rgba(0,0,0,.5);">
						<div style="background:#000095;border-radius:10px;padding:5px;"><img src="systeme/connectulogo.png" style="width:200px;height:50px"></div>
						<hr> <h1 style="color:gray;font-family:arial;">Nouveau Message</h1>
						<div style="border:1px solid #e5e2e2;border-radius:10px;padding:5px;margin:auto;background:#f9f9f9;height:200px;">
						<img src="systeme/connectu/membre.png" style="float:left;width:200px;height:200px;margin-right:10px;"><b>'.htmlspecialchars($pseudo_exp, ENT_QUOTES).' </b> vous a envoyé un message<br><br>
						<a style="display:inline-block;padding:7px 15px;
											background-color:#d44b38;color:#fff;font-size:16px;font-weight:bold;
											border-radius:2px;border:solid 1px #c43b28;white-space:nowrap;text-decoration:none" href="http://www.sconnectu.com">connectez vous </a></div><br/><br/>
						Son message: <div style="border:1px solid #e5e2e2;border-radius:10px;padding:5px;margin:auto;background:#f9f9f9;height:auto;">
						<b>'.$email_msg.' </b> <br><br>
						</div><br/><br/>
						
						<p>Vous pouvez changer le monde en restant connecté sur Social ConnectU</p>
						<hr>
						<h5 style="color:gray;">Ne pas répondre, ce message est automatique.<br>Merci, L\'équipe  <a href="http://www.sconnectu.com"> '.TITRESITE.' </a></h5></fieldset></div>
					</body>
				</html>';

//headers principaux.
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
$headers .= 'From: "Social ConnectU" <info@sconnectu.com>' . "\r\n";
// $headers .= 'Cc: "Duplicata" <duplicata@supersite.com>' . "\r\n";
// $headers .= 'Reply-To: "Membres" <membres@supersite.com>' . "\r\n";
 
$mail_message = mail($to, $subject, $messagem,$headers); 

if($mail_message) return true;
return false;
}
function envoie_invitation($invit, $adres_invit)
{
	
	
	$to = $adress_invit;
	$subject = $invit . '  vous invite sur SconnectU ';

	$messagein = '<html>
					<head>
						<title>Invitation sur Sconnectu </title>
					</head>
					
					<body>
						<div> <fieldset style=width:600px;height:600px;background:#e5e2e2> 
						<img src="http://www.sconnectu.com/systeme/connect u2.jpg" style="width:250px; height:40px;margin-left:0px">
						<hr>
						Bonjour! <br>
						<b>'.htmlspecialchars($pseudo_exp, ENT_QUOTES).' </b> vous invite à le rejoindre sur Social connectU <br>
						en vous inscrivant et en l\'ajoutant comme votre amis ou bien le suivant pour connaitre l\'actualité de<br>
						son milieu.
						<br>
						En vous inscrivant vous avez la possibilité de publier à votre tour des informations, télécharger des images et envoyer 
						des mails à d\'autres membres même s\'ils ne sont pas vos amis. <br>
						<ul><li>Vous disposez d\'une page appelée papier pour rédiger vos publications,</li><br>
						<li>le grand journal pour afficher vos publications qui seront vues et commentées par tout le monde</li><br>
						<li>Le petit journal pour voir l\'actualité des vos amis et </li><br>
						<li>la page verte pour voir les publications de ceux que vous suivez sur le site.</li></ul>
						
						Soyez le bienvenu!
						
						<br>
						<p>connectez vous pour voir les autres messages <a href="http://www.sconnectu.com/systeme/membres/inscription.php"> www.sconnectu.com</a></p>
				<br><hr><p>ConnectU reste le meilleur moyen d\'informer  non seulement vos amis mais aussi  tout le monde au même moment.</p>
					<center>Social connectU team &copy 2011</center>
					
					</fieldset></div>
					</body>
				</html>';

//headers principaux.
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
$headers .= 'From: "Social ConnectU" <info@sconnectu.com>' . "\r\n";
// $headers .= 'Cc: "Duplicata" <duplicata@supersite.com>' . "\r\n";
// $headers .= 'Reply-To: "Membres" <membres@supersite.com>' . "\r\n";
 
$mail_message_inv = mail($to, $subject, $messagein,$headers); 

if($mail_message_inv) return true;
return false;
}
?>

