<?php require_once __DIR__ . '/garde_session.php'; ?><?php header("Content-type: text/html; charset=utf-8"); ?>
<?php
// (c) Hulk Nexus : ABELI KIMBILINGA Hulk
// Création des bulletins des élèves

require('palmares/palmares.php');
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

if(!$_SESSION['ecole']){
	header("Location: index.php");}

$cnx=  connex();
$cnx -> exec("set names utf8");
$ecole=getDesignationEcoleById($_SESSION['ecole']);
$ecoles=getInfoEcole($_SESSION['ecole']);

$date=date('Y');
$anneeScolaire=$date-1 ."-" .$date;

$pdf = new PDF_bulletin( 'L', 'mm', 'A4' );
/*
	$pdf->SetFillColor(255,0,0);
	$pdf->SetTextColor(255);
	$pdf->SetDrawColor(128,0,0);
	$pdf->SetLineWidth(.3); 
*/
		$classe =getClassesByIdEcole($_SESSION['ecole'], $_SESSION['anneeEncours']);
		$nombre = $classe->rowCount();
		$j=1;
		if($nombre==0){
			$pdf->AddPage();
			$pdf->noOne("Pas d'enregistrement");		
		}
		$pdf->AddPage();
		$pdf->SetFillColor(160,240,180);
		$pdf->setFont("Times","BI",12);
		$pdf->Cell(0,10,"REPUBLIQUE DEMOCRATIQUE DU CONGO",0,0,'C');
		$pdf->Cell(-190,20,"ENSEIGNEMENT PRIMAIRE, SECONDAIRE ET LA NOUVELLE CITOYENNETE",0,50,'C');	
		$pdf->Image('images/drc_flag.jpg',2,0,25);

		$pdf->addEcole( "ECOLE : {$ecole}");
		$url=$ecoles['logo'];
		if(is_file($url)) $pdf->Image($url,80,60,70);
				
		$pdf->temporaire( "Palmares scolaire : {$ecole}" );
		foreach($classe as $c){
			$pdf->AddPage();
			$y0=$pdf->getY();
			$pdf->addClasse( "Classe : {$c['intitule']}",$y0+5);

			$colsTrimestre=array("NOM " => 42,
				"POSTNOM " => 42,
				 "POURCENTAGE"  => 48,
				 "DECISION" => 48 );
				//$pdf->addColsTrimestre($colsTrimestre, $pdf->getY()+2);			
			
				$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],$c['idClasse']);
				$nombre = $eleves->rowCount();
				$i=1;
				$cols=array( "NOM" => 29,
				"POSTNOM" => 29,
				 "PERIODE_1"  => 30,
				 "PERIODE_2"  => 30,
				 "EXAMEN_1"  => 30,
				 "PERIODE_3"  => 30,
				 "PERIODE_4"  => 30,
				 "EXAMEN_2"  => 30,
				 "DECISION" => 25,
				 "OBS" => 20 );
						$pdf->addColsPeriodes( $cols,$pdf->getY()+5);
							$cols=array("NOM" => "L",
							 "POSTNOM"  => "L",
							 "PERIODE_1"  => "C",
							 "PERIODE_2"  => "C",
							 "EXAMEN_1"  => "C",
							 "PERIODE_3"  => "C",
							 "PERIODE_4"  => "C",
							 "EXAMEN_2"  => "C",
							 "DECISION"  => "L",
							 "OBS"  => "L");
							$pdf->addLineFormat( $cols);	
					while($elv = $eleves->fetch()){	
					$tatalCours=getTotauxCours($c['idClasse'], $_SESSION['ecole'], $_SESSION['anneeEncours']);
					$tot=$tatalCours->fetch();
					$maxP=$tot['maxP'];
					$maxEx=$tot['maxEx'];
					$totaux=getTotaux($elv['matrEleve'],  $_SESSION['ecole']);
					foreach($totaux as $tot){
						$pourcentage=getPourcentage($elv['matrEleve'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
						foreach($pourcentage as $pourc){
					
								/*echo round($pourc['Pourc1']*100/$maxP,2)."%";
							
								echo round($pourc['Pourc2']*100/$maxP,2)."%";
				
								echo round($pourc['Pourc3']*100/$maxP,2)."%";
							
								echo round($pourc['Pourc4']*100/$maxP,2)."%";
							
								round($pourc['PourcEX1']*100/$maxEx,2)."%";
							
								round($pourc['PourcEX2']*100/$maxEx,2)."%";*/
							
						}
					}
			
							$y=$pdf->getY()+5;
							$p1=round($pourc['Pourc1']*100/$maxP,2)."%";
							$p2=round($pourc['Pourc2']*100/$maxP,2)."%";
							$p3=round($pourc['Pourc3']*100/$maxP,2)."%";
							$p4=round($pourc['Pourc4']*100/$maxP,2)."%";
							$line = array("NOM"  => " {$elv['nomEleve']}  ",
											"POSTNOM"  => "{$elv['postnomEleve']} ",
											"PERIODE_1"  => "{$p1} ",
											 "PERIODE_2"  => "{$p2} ",
											 "EXAMEN_1"  => " ",
											 "PERIODE_3"  => "{$p3} ",
											 "PERIODE_4"  => "{$p4} ",
											 "EXAMEN_2"  => " ",
											 "DECISION"  => " ",
											"OBS"  => "  " );
								$size = $pdf->addLine( $y, $line);
								$y += $size + 8;
							
					$i++;
					}
				
				
			//$pdf->addLineFormat( $cols);		
			// récupération des cotes ,
			
		
		// Positionnement à 1,5 cm du bas
		$pdf->SetY(-35);
		// Police Arial italique 8
		$pdf->SetFont('Arial','I',8);
		// Numéro de page centré
		$pdf->Cell(0,10,'Page '.$pdf->PageNo(),0,0,'C');
		
		}
$pdf->Output();
?>
