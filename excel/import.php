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
//if(!empty())
$csv_file =  $_FILES['csv_file']['tmp_name'];
if (is_file($csv_file)) {
	$input = fopen($csv_file, 'a+');
	// if the csv file contain the table header leave this line
	$row = fgetcsv($input, 1024, ','); // here you got the header
	while ($row = fgetcsv($input, 1024, ',')) {
		// insert into the database
		$sql = 'INSERT INTO cotes(matrEleve, idCours, idClasse, Pointperiode1) VALUES(:matrEleve, :idCours, :idClasse, :Pointperiode1)';
		$query = $pdo->prepare($sql);
		$query->bindParam(':matrEleve', $row[1], PDO::PARAM_STR);
		$query->bindParam(':idCours', $row[2], PDO::PARAM_STR);
		$query->bindParam(':idClasse', $row[3], PDO::PARAM_STR);
		$query->bindParam(':Pointperiode1', $row[4], PDO::PARAM_INT);
		$query->execute();
	}
}

// redirect to the index page
header('location: ../enseignant_View.php');
?>


