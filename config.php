<?php
	if(!defined('GEDEL_OB')){
		define('GEDEL_OB', true);
		ob_start(); // permet header()/session après un début d'affichage
	}
	if(session_status() === PHP_SESSION_NONE){
		session_set_cookie_params(array('httponly' => true, 'samesite' => 'Lax'));
		session_start();
	}
	// Dossier de l'application dans l'URL (ex. /GEDEL), détecté automatiquement
	$gedelBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
	$gedelHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
	if(!defined('ROOTPATH')){
		define('ROOTPATH', 'http://'.$gedelHost.$gedelBase);
		define('ROOTPATHUP', ROOTPATH.'/pages/haut/');
		define('ROOTPATHDOWN', ROOTPATH.'/pages/bas/');
		define('TITRESITE', 'GEDEL');
	}
	$queries = 0;
?>
