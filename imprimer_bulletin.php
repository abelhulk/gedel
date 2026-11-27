<?php require_once __DIR__ . '/garde_session.php'; ?><?php
// (c) Hulk Nexus : ABELI KIMBILINGA Hulk
// Création des bulletins des élèves
$idEleve = $_POST['eleve'] ?? ($_GET['matrEleve'] ?? '');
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

$cnx=  connex();
$ecole=getDesignationEcoleById($_SESSION['ecole']);
$classe= getClasseById($_SESSION['classe']);
$date=date('Y');
$anneeScolaire = !empty($_SESSION['anneeEncours']) ? $_SESSION['anneeEncours'] : ($date-1 ."-" .$date);

$pdf = new PDF_bulletin( 'P', 'mm', 'A4' );
		
		$eleves=getElevesByEcoleByIdClasseByMatrEleve($_SESSION['ecole'],$_SESSION['classe'],$idEleve);
		$nombre = $eleves->rowCount();
		$j=1;
		if($nombre==0){
			$pdf->AddPage();
			$pdf->setFont("Arial","B",12);
			$pdf->Cell(0,10,"Désolé !!! Aucun élève dans cette classe {$idEleve} ",0,0,'C');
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
				$totaux=getTotaux($e['matrEleve'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
				foreach($totaux as $tot){
					$pourcentage=getPourcentage($e['matrEleve'],  $_SESSION['ecole'], $_SESSION['anneeEncours']);
					foreach($pourcentage as $pourc){
						// Totaux : semestre = 2 périodes + examen ; maxima tirés des cours de la classe
						$s1 = ($tot['P1'] === null && $tot['P2'] === null && $tot['EX1'] === null) ? null : $tot['P1'] + $tot['P2'] + $tot['EX1'];
						$s2 = ($tot['P3'] === null && $tot['P4'] === null && $tot['EX2'] === null) ? null : $tot['P3'] + $tot['P4'] + $tot['EX2'];
						$tg = ($s1 === null && $s2 === null) ? null : $s1 + $s2;
						$maxS = 2 * $maxP + $maxEx;
						$pct = function($v, $max){ return ($v === null || !$max) ? '' : round($v * 100 / $max, 2); };
						$pdf->addLigneTot($pdf->getY()+5, "TOTAUX", $tot['P1'], $tot['P2'], $tot['P3'], $tot['P4'], $tot['EX1'], $tot['EX2'], $s1, $s2, $tg, "");
						$pdf->addLigneTot($pdf->getY()+9, "POURCENTAGE (%)", $pct($tot['P1'], $maxP), $pct($tot['P2'], $maxP), $pct($tot['P3'], $maxP), $pct($tot['P4'], $maxP), $pct($tot['EX1'], $maxEx), $pct($tot['EX2'], $maxEx), $pct($s1, $maxS), $pct($s2, $maxS), $pct($tg, 2 * $maxS), "");
					}
				}
			
			$pdf->bas_desicion();
			$pdf->bas_Signature();
			
		$j++;
		}

$pdf->Output();
?>
