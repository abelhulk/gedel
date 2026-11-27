<?php require_once __DIR__ . '/garde_session.php'; ?><?php header("Content-type: text/html; charset=utf-8"); ?>
<?php
// (c) Hulk Nexus : ABELI KIMBILINGA Hulk
// Création des bulletins des élèves

require('bulletin/bulletin.php');
include("config.php");
require('code.php');
include("responsable_Controller.php");
include("eleve_Controller.php");
include("classe_Controller.php");
include("enseignant_Controller.php");
include("titulaire_Controller.php");
include("cours_Controller.php");
include("cotes_Controller.php");
$Responsables = new Responsables();
$Enseignants = new Enseignants();
$Classes = new Classes();
$Eleves = new Eleves();
$Titulaires = new Titulaires();
$Cours = new Cours();
$Cotes = new Cotes();

$cnx=  connex();
$cnx -> exec("set names utf8");
$ecole=getDesignationEcoleById($_SESSION['ecole']);
$classe= getClasseById($_SESSION['classe']);
$date=date('Y');
$anneeScolaire=$date-1 ."-" .$date;

$pdf = new PDF_bulletin( 'P', 'mm', 'A4' );
		
		$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],$_SESSION['classe']);
		$nombre = $eleves->rowCount();
		$j=1;
		if($nombre==0){
			$pdf->AddPage();
			$pdf->setFont("Arial","B",12);
			$pdf->Cell(0,10,"Désolé !!! Aucun élève dans cette classe",0,0,'C');
		}
		foreach($eleves as $e){

			$pdf->AddPage();
			$pdf->setFont("Arial","B",12);
			$pdf->Cell(0,10,"REPUBLIQUE DEMOCRATIQUE DU CONGO",0,0,'C');
			$pdf->Cell(-190,20,"ENSEIGNEMENT PRIMAIRE, SECONDAIRE ET LA NOUVELLE CITOYENNETE",0,50,'C');
			$pdf->Image('images/drc_flag.jpg',2,0,25);
			$pdf->Line(10, 28, 200, 28);
			$pdf->Line(10, 60, 200, 60);
			$pdf->Line(100, 60, 100, 28);
			$pdf->addEcole( "ECOLE : {$ecole}",
                  "COMMUNE :\n" .
                  "PROVINCE : SUD-KIVU\n".
                  "MATRICULE /B.P : ");
			$pdf->temporaire( "Bulletin scolaire" );
			if(is_file('images/user.png')) $pdf->Image('images/user.png',185,0,20);
			$dateNaiss=afficheDate($e['dateNaissEleve']);
			$pdf->addInfoEleve("ELEVE :{$e['nomEleve']} {$e['postnomEleve']}
											NE(E) A :{$e['lieuNaissEleve']} ,{$dateNaiss} 
											CLASSE :{$classe}
											MATRICULE : {$e['matrEleve']} ");
			$pdf->addClasse("BULLETIN DE LA {$classe}");
			//$pdf->addAnneeScolaire("{$anneeScolaire}");
			$pdf->addInfo("{$anneeScolaire}");
			$cols=array( "BRANCHE" => 42,
             "M1"  => 10,
             "P1"  => 10,
             "M2"  => 10,
             "P2"  => 10,
             "EX1"  => 12,
             "TOT1" => 12,
             "M3"   => 10,
             "P3"   => 10,
             "M4" => 10,
             "P4" => 10,
             "EX2" => 12,
             "TOT2" => 12,
             "TOT_GENE" => 20 );
			$pdf->addCols( $cols);
			$cols=array( "BRANCHE" => "L",
             "M1"  => "C",
             "P1"  => "C",
             "M2"  => "C",
             "P2"  => "C",
             "EX1"  => "C",
             "TOT1" => "C",
             "M3"   => "C",
             "P3"    => "C",
             "M4" => "C",
             "P4" => "C",
             "EX2" => "C",
             "TOT2" => "C",
             "TOT_GENE"  => "C" );
			$pdf->addLineFormat( $cols);
			$pdf->addLineFormat($cols);
			
			// récupération des cotes ,
			$cotes=getCotesByIdEleveByByIdEcole($e['matrEleve'],  $_SESSION['ecole']);
			$nbr=$cotes->rowCount();
			$i=1;
			foreach($cotes as $vctCotes){
				$y = 90+($i*4);
				$cours=utf8_decode(getCoursById($vctCotes['idCours']));
				
			   $line = array( "BRANCHE"    => "{$cours}\n",
							"M1"  => "{$vctCotes['PointPeriode1']}\n",
							"P1"  => "{$vctCotes['PointPeriode1']}",
							"M2"  => "{$vctCotes['PointPeriode1']}\n",
							"P2"  => "{$vctCotes['PointPeriode2']}",
							"EX1"  => "{$vctCotes['PointExamen1']}",
							"TOT1" => "-",
							"M3"   => "{$vctCotes['PointPeriode3']}\n",
							"P3"   => "{$vctCotes['PointPeriode3']}",
							"M4" => "{$vctCotes['PointPeriode4']}\n",
							"P4" => "{$vctCotes['PointPeriode4']}",
							"EX2" => "{$vctCotes['PointExamen2']}",
							"TOT2" => "-",
							"TOT_GENE"  => "-" );
							
				$size = $pdf->addLine( $y, $line );
				$l=85+($i*4);
				//$pdf->Line(10, $l, 200, $l);
				$y   += $size + 2;
				$i++;
			}
			$pdf->addLigneTot("TOTAUX");
		$j++;
		}
$pdf->Output();
?>
