<?php require_once __DIR__ . '/garde_session.php'; ?><?php header("Content-type: text/html; charset=utf-8"); ?>
<?php
// (c) Hulk Nexus : ABELI KIMBILINGA Hulk
// Création des bulletins des élèves

require('bulletin/bulletin2.php');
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

if(!$_SESSION['classe']){
	header("Location: index.php");}

$cnx=  connex();
$cnx -> exec("set names utf8");
$ecole=getDesignationEcoleById($_SESSION['ecole']);
$classe= getClasseById($_SESSION['classe']);
$date=date('Y');
$anneeScolaire=$date-1 ."-" .$date;

$pdf = new PDF_bulletin( 'P', 'mm', 'A4' );
/*
	$pdf->SetFillColor(255,0,0);
	$pdf->SetTextColor(255);
	$pdf->SetDrawColor(128,0,0);
	$pdf->SetLineWidth(.3); 
*/
		$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],$_SESSION['classe']);
		$nombre = $eleves->rowCount();
		$j=1;
		if($nombre==0){
			$pdf->AddPage();
			$pdf->noOne("Pas d'enregistrement");		
		}
		foreach($eleves as $e){

			$pdf->AddPage();
			
			$pdf->setFont("Times","BI",12);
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
			
			$url=$e['urlAvatarEleve'];
				//$url=$e['images/drc_flag.jpg'];

			if(is_file($url)) $pdf->Image($url,185,0,20);
			$dateNaiss=afficheDate($e['dateNaissEleve']);
			$nom= strtoupper($e['nomEleve']);
			$pnom= strtoupper($e['postnomEleve']);
			
			$pdf->addInfoEleve("ELEVE \t \t \t \t \t \t \t \t :{$nom} {$pnom}
											NE(E) A	 \t \t \t \t:{$e['lieuNaissEleve']} ,{$dateNaiss} 
											CLASSE \t \t \t \t \t \t \t \t:{$classe}
											MATRICULE  : {$e['matrEleve']} ");
			$pdf->addClasse("BULLETIN DE LA {$classe}");
			$pdf->addAnneeScolaire("{$anneeScolaire}");
			//$pdf->addInfo("{$anneeScolaire}");
			$colsTrimestre=array( " " => 42,
             "PREMIER TRIMESTRE"  => 48,
             "SECOND TRIMESTRE" => 48 );
			$pdf->addColsTrimestre($colsTrimestre);			
			
			$cols=array( "BRANCHE" => 42,
             "1eP"  => 12,
             "2eP"  => 12,
             "EX1"  => 12,
             "TOT1" => 12,
             "3eP"   => 12,
             "4eP" => 12,
             "EX2" => 12,
             "TOT2" => 12,
             "TOT_GENE" => 28 );
			$pdf->addColsPeriodes( $cols);
			$cols=array( "BRANCHE" => "L",
             "1eP"  => "C",
             "2eP"  => "C",
             "EX1"  => "C",
             "TOT1" => "C",
             "3eP"    => "C",
             "4eP" => "C",
             "EX2" => "C",
             "TOT2" => "C",
             "TOT_GENE"  => "C" );
			$pdf->addLineFormat( $cols);		
			// récupération des cotes ,
			$cours=getCoursByMax($_SESSION['ecole'], $_SESSION['classe']);
			$nbr=$cours->rowCount();
			$n=1;
			$pos = 99;
			foreach($cours as $vctCours){
				// Ajout ligne maximum
				$maxTot=(($vctCours['maxPeriode']*2)+$vctCours['maxExamen']);
				$maxTotGen=($maxTot*2);
				$y0=$pdf->getY();
				$pdf->addLigneMax($pdf->getY()+7, "MAXIMA", $vctCours['maxPeriode'], $vctCours['maxExamen'], $maxTot, $maxTotGen, "");
				
				
					// Ajout ligne des cotes
					$cotes=getCotesCoursMaxByIdEleveByByIdEcole($e['matrEleve'],  $_SESSION['ecole'], $vctCours['maxPeriode']);
					$nbrCotes=$cotes->rowCount();
					$i=1;
					$y0=$pdf->getY();
					$pos = $y0+(4);
					
					foreach($cotes as $vctCotes){
						
						$branche=utf8_decode(getCoursById($vctCotes['idCours']));
						$y = $pos+($i*5);
						// valeur des cotes
									$P1  =$vctCotes['PointPeriode1'];
									$P2  =$vctCotes['PointPeriode2'];
									$PEx1   =$vctCotes['PointExamen1'];
									$PS1= $P1+$P2+$PEx1;
									$P3 =$vctCotes['PointPeriode3'];
									$P4 = $vctCotes['PointPeriode4'];
									$PEx2 = $vctCotes['PointExamen2'];
									$PS2 = $P3+$P4+$PEx2;
						
						// fin valeur
						
					    $line = array( "BRANCHE"    => "{$branche}\n",
									"1eP"  => "$P1 ",
									"2eP"  => "$P2 ",
									"EX1"  => "$PEx1 ",
									"TOT1" => "$PS1 ",
									"3eP"   => "$P3 ",
									"4eP" => "$P4 ",
									"EX2" => "$PEx2 ",
									"TOT2" => "$PS2 ",
									"TOT_GENE"  => " " );
						$size = $pdf->addLine( $y, $line );
						$y += $size + 5;
						
						$i++;
					}
				$n++;
			}
					$tatalCours=getTotauxCours($_SESSION['classe'], $_SESSION['ecole'], $_SESSION['anneeEncours']);
					$tot=$tatalCours->fetch();
					$maxP=$tot['maxP'];
					$maxEx=$tot['maxEx'];
				$totaux=getTotaux($e['matrEleve'],  $_SESSION['ecole']);
				foreach($totaux as $tot){
					$pourcentage=getPourcentage($e['matrEleve'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
					foreach($pourcentage as $pourc){
						$pdf->addLigneTot($pdf->getY()+5, "TOTAUX",$tot['P1'], $tot['P2'], $tot['EX1'], $tot['EX1'], $tot['P3'], $tot['P4'], $tot['EX2'], $tot['EX2'], $tot['EX2'],"");
						$pdf->addLigneTot($pdf->getY()+9, "POURCENTAGE (%)",round($pourc['Pourc1']*100/$maxP,2), round($pourc['Pourc2']*100/$maxP,2), " ", round($pourc['PourcEX1']*100/$maxP,2), round($pourc['Pourc3']*100/$maxP,2), round($pourc['Pourc4']*100/$maxP,2), round($pourc['PourcEX1']*100/$maxP,2), " ", " ","");
					}
				}
			
			$pdf->bas_desicion();
			$pdf->bas_Signature();
			
		$j++;
		
		// Positionnement à 1,5 cm du bas
		$pdf->SetY(-35);
		// Police Arial italique 8
		$pdf->SetFont('Arial','I',8);
		// Numéro de page centré
		$pdf->Cell(0,10,'Page '.$pdf->PageNo(),0,0,'C');
		
		}
$pdf->Output();
?>
