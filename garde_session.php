<?php
/**
 * Garde d'accès pour les pages sans en-tête (PDF, exports, actions).
 * Usage, tout en haut du fichier :
 *   $rolesAutorises = array('responsable', 'titulaire'); // optionnel
 *   require_once __DIR__ . '/garde_session.php';
 * Sans $rolesAutorises : tout utilisateur connecté est accepté.
 */
if (session_status() === PHP_SESSION_NONE) {
	session_set_cookie_params(array('httponly' => true, 'samesite' => 'Lax'));
	session_start();
}
$gardeService = isset($_SESSION['service']) ? $_SESSION['service'] : null;
if (empty($_SESSION['id'])
	|| (isset($rolesAutorises) && !in_array($gardeService, $rolesAutorises, true))) {
	http_response_code(403);
	header('Content-Type: text/html; charset=UTF-8');
	echo "<h2>Accès refusé</h2><p>Veuillez vous connecter pour accéder à cette page.</p>";
	exit;
}
