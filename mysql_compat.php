<?php
/**
 * Couche de compatibilité : l'extension mysql_* a été supprimée en PHP 7.
 * Ces fonctions reproduisent l'ancienne API au-dessus de mysqli pour que
 * le code existant fonctionne sur PHP 7/8. Pour du nouveau code, utilisez
 * PDO avec des requêtes préparées (voir connex() dans code.php).
 */
require_once __DIR__ . '/db_config.php';

if (!function_exists('mysql_connect')) {

	define('MYSQL_ASSOC', MYSQLI_ASSOC);
	define('MYSQL_NUM', MYSQLI_NUM);
	define('MYSQL_BOTH', MYSQLI_BOTH);

	$GLOBALS['__gedel_mysql_link'] = null;

	function __gedel_mysql_link($link = null)
	{
		if ($link instanceof mysqli) {
			return $link;
		}
		if (!($GLOBALS['__gedel_mysql_link'] instanceof mysqli)) {
			mysql_connect();
		}
		return $GLOBALS['__gedel_mysql_link'];
	}

	function mysql_connect($host = null, $user = null, $pass = null)
	{
		mysqli_report(MYSQLI_REPORT_OFF); // l'ancien code attend false, pas des exceptions
		$link = @mysqli_connect(
			$host ?: GEDEL_DB_HOST,
			$user ?? GEDEL_DB_USER,
			$pass ?? GEDEL_DB_PASS,
			GEDEL_DB_NAME
		);
		if (!$link) {
			return false;
		}
		mysqli_set_charset($link, 'utf8');
		$GLOBALS['__gedel_mysql_link'] = $link;
		return $link;
	}

	function mysql_select_db($db, $link = null)
	{
		return mysqli_select_db(__gedel_mysql_link($link), $db);
	}

	function mysql_query($sql, $link = null)
	{
		return mysqli_query(__gedel_mysql_link($link), $sql);
	}

	function mysql_real_escape_string($str, $link = null)
	{
		return mysqli_real_escape_string(__gedel_mysql_link($link), (string) $str);
	}

	function mysql_error($link = null)
	{
		$l = $link instanceof mysqli ? $link : $GLOBALS['__gedel_mysql_link'];
		return $l instanceof mysqli ? mysqli_error($l) : (string) mysqli_connect_error();
	}

	function mysql_fetch_array($res, $type = MYSQLI_BOTH)
	{
		if (!($res instanceof mysqli_result)) {
			return false;
		}
		return mysqli_fetch_array($res, $type) ?? false;
	}

	function mysql_fetch_assoc($res)
	{
		return $res instanceof mysqli_result ? (mysqli_fetch_assoc($res) ?? false) : false;
	}

	function mysql_fetch_row($res)
	{
		return $res instanceof mysqli_result ? (mysqli_fetch_row($res) ?? false) : false;
	}

	function mysql_num_rows($res)
	{
		return $res instanceof mysqli_result ? mysqli_num_rows($res) : 0;
	}

	function mysql_result($res, $row, $field = 0)
	{
		if (!($res instanceof mysqli_result) || !mysqli_data_seek($res, $row)) {
			return false;
		}
		$data = mysqli_fetch_array($res, MYSQLI_BOTH);
		return $data[$field] ?? false;
	}

	function mysql_free_result($res)
	{
		if ($res instanceof mysqli_result) {
			mysqli_free_result($res);
		}
		return true;
	}

	function mysql_close($link = null)
	{
		$l = $link instanceof mysqli ? $link : $GLOBALS['__gedel_mysql_link'];
		if ($l instanceof mysqli) {
			mysqli_close($l);
		}
		$GLOBALS['__gedel_mysql_link'] = null;
		return true;
	}
}
