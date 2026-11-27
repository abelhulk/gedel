<?php
/**
 * Paramètres de connexion à la base de données (un seul endroit à modifier).
 * Les variables d'environnement GEDEL_DB_* ont priorité si elles sont définies.
 */
if (!defined('GEDEL_DB_HOST')) {
	define('GEDEL_DB_HOST', getenv('GEDEL_DB_HOST') ?: 'localhost');
	define('GEDEL_DB_USER', getenv('GEDEL_DB_USER') ?: 'root');
	define('GEDEL_DB_PASS', getenv('GEDEL_DB_PASS') !== false ? getenv('GEDEL_DB_PASS') : '');
	define('GEDEL_DB_NAME', getenv('GEDEL_DB_NAME') ?: 'gdel');
}
