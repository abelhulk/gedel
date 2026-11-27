<?php 
include("code.php");
header("Content-Type: text/xml");
echo "<?xml version=\"1.0\" encoding=\"utf-8\"?>";

$elt = (isset($_GET["element"])) ? $_GET["element"] : NULL;
$mots=explode(' ', $elt); 
$nbre_mots = count($mots);
$valeur_requete = '';

//$valeur_requete .= ' idEcole ='. $_SESSION['ecole'].' ' ;
for($nombre_mots_boucle = 0; $nombre_mots_boucle < $nbre_mots; $nombre_mots_boucle++)
{
$valeur_requete .= 'OR nomEleve LIKE \'' . $mots[$nombre_mots_boucle] . '%\' ';
$valeur_requete .= 'OR postnomEleve LIKE \'' . $mots[$nombre_mots_boucle] . '%\' ';
$valeur_requete .= 'OR sexeEleve LIKE \'' . $mots[$nombre_mots_boucle] . '%\' ';
$valeur_requete .= 'OR prenomEleve LIKE \'' . $mots[$nombre_mots_boucle] . '\' ';
$valeur_requete .= 'OR adresse LIKE \'' . $mots[$nombre_mots_boucle] . '\' ';
$valeur_requete .= 'OR matrEleve LIKE \'' . $mots[$nombre_mots_boucle] . '\' ';
//$valeur_requete .= ' ' ;
}

if ($elt) {
	$cnx=connex();
	$query = $cnx->query("SELECT * FROM eleves WHERE  $valeur_requete  ORDER BY nomEleve ASC LIMIT 0,10");
	if(!$query)
	{
	echo "pas de resultat";
	}
	else
	{
		echo "<list>";
		foreach($query as $mbre){
		 // echo "<item urlimg=\"".$mbre["urlAvatarEleve"]."\" id=\"" .$mbre["membre_id"]. "\" name=\"" .$mbre["membre_avatar"]. "\">" . $mbre["membre_pseudo"] . " ( " . $mbre["membre_localisation"] . " )</item>";
		echo "<item urlimg=\"".$mbre["urlAvatarEleve"]."\" id=\"" . $mbre["matrEleve"] . "\" name=\"" . $mbre["nomEleve"] . " " . $mbre["postnomEleve"] . "\" sexe=\"" . $mbre["sexeEleve"]. "\" adresse=\"" . $mbre["adresse"] . "\"/>";
		}
		echo "</list>";
	}
}

?>