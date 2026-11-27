<?php require_once __DIR__ . '/../garde_session.php'; ?><?php
// including the config file
include('../code.php');
include("../responsable_Controller.php");
include("../eleve_Controller.php");
include("../classe_Controller.php");
include("../enseignant_Controller.php");
include("../titulaire_Controller.php");
include("../cours_Controller.php");
include("../cotes_Controller.php");

$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();
$Cotes = new Cotes();
$pdo = connex();

// set headers to force download on csv format
header('Content-Type: text/csv; charset=utf-8');

//$var=$_GET['idClasse'];
$var=1;
$head='Content-Disposition: attachment; filename=cotes'.$var.'.csv';
header($head);

$output = "\n\tLes cotes des élèves\n\n";
// we initialize the output with the headers
$output .= "idCotation,Elève,Enseignant,Classe,Cours,PointPeriode1,PointPeriode2,PointPeriode3,PointPeriode4,PointExamen1,PointExamen2,anneeScolaire\n";
// select all members
$sql = 'SELECT * FROM cotes ORDER BY matrEleve ASC';
$query = $pdo->prepare($sql);
$query->execute();
$list = $query->fetchAll();
foreach ($list as $rs) {
	// add new row
    $output .= $rs['idCotation'].",".$rs['matrEleve'].",".$rs['matrEnseignant'].",".getClasseById($rs['idClasse']).",".getCoursById($rs['idCours']).",".$rs['PointPeriode1'].",".$rs['PointPeriode2'].",".$rs['PointPeriode3'].",".$rs['PointPeriode4'].",".$rs['PointExamen1'].",".$rs['PointExamen2'].",".$rs['anneeScolaire']."\n";
}
// export the output
echo $output;
exit;
?>


