<?php
$rolesAutorises = array('responsable', 'ecole');
require_once __DIR__ . '/garde_session.php';
include("code.php");

$idEleve = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$idEcole = $_SESSION['ecole'];
$cnx = connex();

try {
	$cnx->beginTransaction();

	// Inscriptions de l'élève dans l'école du responsable uniquement
	$rqt = $cnx->prepare("SELECT matrEleve FROM inscrir WHERE idEleve = :id AND idEcole = :ecole");
	$rqt->execute(array(':id' => $idEleve, ':ecole' => $idEcole));
	$matricules = $rqt->fetchAll(PDO::FETCH_COLUMN);

	if ($matricules) {
		$delCotes = $cnx->prepare("DELETE FROM cotes WHERE matrEleve = :matr AND idEcole = :ecole");
		foreach ($matricules as $matr) {
			$delCotes->execute(array(':matr' => $matr, ':ecole' => $idEcole));
		}
		$cnx->prepare("DELETE FROM inscrir WHERE idEleve = :id AND idEcole = :ecole")
			->execute(array(':id' => $idEleve, ':ecole' => $idEcole));

		// La fiche élève n'est supprimée que s'il n'est inscrit dans aucune autre école
		$reste = $cnx->prepare("SELECT COUNT(*) FROM inscrir WHERE idEleve = :id");
		$reste->execute(array(':id' => $idEleve));
		if ((int)$reste->fetchColumn() === 0) {
			$cnx->prepare("DELETE FROM eleves WHERE idEleve = :id")->execute(array(':id' => $idEleve));
		}
	}
	$cnx->commit();
} catch (PDOException $except) {
	$cnx->rollBack();
	error_log('GEDEL - delete_eleve : ' . $except->getMessage());
}

header("Location: respo_view_eleve.php");
exit;
