<?php 
require_once __DIR__ . '/mysql_compat.php';
//include("code.php");
header("Content-Type: text/xml");
echo "<?xml version=\"1.0\" encoding=\"utf-8\"?>";
mysql_connect("localhost", "root", "");
mysql_select_db("gdel");

$elt = (isset($_GET["element"])) ? $_GET["element"] : NULL;
$mots=explode(' ', $elt); 
$nbre_mots = count($mots);
$valeur_requete = '';
for($nombre_mots_boucle = 0; $nombre_mots_boucle < $nbre_mots; $nombre_mots_boucle++)
{
$valeur_requete .= 'OR designationEcole LIKE \'' . $mots[$nombre_mots_boucle] . '%\' ';
$valeur_requete .= 'OR coffesionReligieuse LIKE \'' . $mots[$nombre_mots_boucle] . '%\' ';
$valeur_requete .= 'OR email LIKE \'' . $mots[$nombre_mots_boucle] . '%\' ';
$valeur_requete .= 'OR slogan LIKE \'' . $mots[$nombre_mots_boucle] . '\' ';
$valeur_requete .= 'OR boitePostale LIKE \'' . $mots[$nombre_mots_boucle] . '\' ';
$valeur_requete .= 'OR codeEcole LIKE \'' . $mots[$nombre_mots_boucle] . '\' ';
}
$valeur_requete = ltrim($valeur_requete,'OR');

if ($elt) {
	
	$query = mysql_query("SELECT * FROM ecoles WHERE $valeur_requete order by designationEcole ASC LIMIT 0,10") or die (mysql_error());
	if(!$query)
	{
	echo "pas de resultat";
	}
	else
	{
		echo "<list>";
		while($mbre=mysql_fetch_array($query))
		{
		 // echo "<item id=\"" .$mbre["membre_id"]. "\" name=\"" .$mbre["membre_avatar"]. "\">" . $mbre["membre_pseudo"] . " ( " . $mbre["membre_localisation"] . " )</item>";
		echo "<item urlimg=\"".$mbre["logo"]."\" id=\"" . $mbre["codeEcole"] . "\" designationEcole=\"" . $mbre["designationEcole"] . "\" email=\"" . $mbre["email"]. "\" coffesionReligieuse=\"" . $mbre["coffesionReligieuse"] . "\"/>";
		}
		echo "</list>";
	}
	
}

?>