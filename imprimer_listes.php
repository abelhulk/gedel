<?php require_once __DIR__ . '/garde_session.php'; ?><?php
require_once __DIR__ . '/mysql_compat.php';
require('palmares/fpdf/fpdf.php');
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
			
	$cnx=connex();

class PDF extends FPDF
{
//Tableau coloré
function ExportTableau($header,$data)
{
    //Couleurs, épaisseur du trait et police grasse
    $this->SetFillColor(160,240,180); //fond des entetes de colonnes
    $this->SetTextColor(0); //couleur du texte des entetes des colonnes
    $this->SetDrawColor(94,173,0); // couleur des bordures
    $this->SetLineWidth(.5); //epaisseur des traits
    $this->SetFont('','B');
     
    //En-tête
    $w=array(35,50,35,35,35,35,35);
    for($i=0;$i<count($header);$i++)
        $this->Cell($w[$i],7,$header[$i],1,0,'C',1);
    $this->Ln();
     
    //Restauration des couleurs et de la police
    $this->SetFillColor(25,255,255); //couleur du fond des cases
    $this->SetTextColor(0); //couleur du texte des cases
    $this->SetFont('');
     
    //Données
    $fill=false;
    foreach($data as $row)
    {
        $this->Cell($w[0],6,$row[0],'LR',0,'P',$fill);
        $this->Cell($w[1],6,$row[1],'LR',0,'P',$fill);
		$this->Cell($w[2],6,$row[2],'LR',0,'P',$fill);
        $this->Cell($w[3],6,$row[3],'LR',0,'P',$fill);
		
        $this->Cell($w[4],6,$row[4],'LR',0,'P',$fill);
        $this->Cell($w[5],6,$row[5],'LR',0,'P',$fill);
		 $this->Cell($w[6],6,$row[6],'LR',0,'P',$fill);
       
    $this->Ln();
        $fill=!$fill;
    }
    $this->Cell(array_sum($w),0,'','T');
}
}
 
//$eleves =getElevesByEcoleByIdClasse($_SESSION['ecole'],13);
$eleves =$cnx->query("SELECT inscrir.matrEleve, eleves.nomEleve, inscrir.idEcole, eleves.postnomEleve, eleves.dateNaissEleve, eleves.dateNaissEleve, eleves.adresse
												FROM inscrir INNER JOIN(eleves) 
												ON (eleves.idEleve=inscrir.idEleve) 
												WHERE inscrir.idEcole='27' AND inscrir.idClasse='13' ORDER BY eleves.nomEleve ASC");

$nombre = $eleves->rowCount();
$i=1;


/*  
 while($coli = mysql_fetch_row($result1)) 
{

    $a = $elv[3];
    $b = $elv[6];
	$montant=$montant+$a;
	$fs=$fs+$b;
	
}*/
//Boucle sur les resultats
$data = array();

while($elv = $eleves->fetch()){		
	
    array($elv); 
    $data[] = $elv;
	
}
 
//Creation pdf
$pdf=new PDF('P');
//Titres des colonnes
$header=array('NUMERO','ELEVES','POURCENTAGE','DECISION');
//Tableau
$pdf->SetFont('Arial','',9);
$pdf->SetMargins(20,5);
$pdf->AddPage();
$pdf->Cell(0,5,"REPUBLIQUE DEMOCRATIQUE DU CONGO",0,1);
$pdf->Cell(0,5,"ENSEIGNEMENT PRIMAIRE, SECONDAIRE ET LA NOUVELLE CITOYENNETE ",0,1);
$pdf->Cell(0,5,"SERVICE DU PERSONNEL ",0,1);
$pdf->Cell(0,5," ",0,1);
$pdf->ExportTableau($header,$data);
$pdf->Cell(0,0,"",0,1);
$pdf->Cell(0,20,"Direction",0,1);

$pdf->Cell(0,5,"gdel@2016",0,1);


$pdf->Output();

?>

  