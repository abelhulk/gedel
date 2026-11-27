<?php require_once __DIR__ . '/../../mysql_compat.php'; ?>
			<?php
	$connexion=mysql_connect("localhost","root","");
								mysql_select_db("hpgr");

 			session_start();


require('fpdf.php');
 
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
        $this->Cell($w[0],6,$row[0],'LR',0,'L',$fill);
        $this->Cell($w[1],6,$row[1],'LR',0,'L',$fill);
		$this->Cell($w[2],6,$row[2],'LR',0,'L',$fill);
        $this->Cell($w[3],6,$row[3],'LR',0,'L',$fill);
		
        $this->Cell($w[4],6,$row[4],'LR',0,'L',$fill);
        $this->Cell($w[5],6,$row[5],'LR',0,'L',$fill);
		 $this->Cell($w[6],6,$row[6],'LR',0,'L',$fill);
       
       
        
   
   
      
    $this->Ln();
        $fill=!$fill;
    }
    $this->Cell(array_sum($w),0,'','T');
}
}
 
// On se connecte à la base
mysql_connect("localhost", "root", "");
mysql_select_db("hpgr");
 
// On demande à la base de renvoyer les résultats en utf8
mysql_query("set names utf8");
 
//Requete SQL


$query ="SELECT NumeroDIdentifiantPersonnel,NomPersonnel,PostNomPersonnel,PreNomPersonnel,sexePersonnel,DateNAissancePersonnel,AdressePersonnel,NomDuPerePersonnel ,NomDeLaMerePersonnel from personnel";
$result = mysql_query($query) or die ('Erreur SQL !<br />' . $query . '<br />' . mysql_error());
$query1 ="SELECT NumeroDIdentifiantPersonnel,NomPersonnel,PostNomPersonnel,PreNomPersonnel,sexePersonnel,DateNAissancePersonnel,AdressePersonnel,NomDuPerePersonnel ,NomDeLaMerePersonnel from personnel ";
$result1 = mysql_query($query1) or die ('Erreur SQL !<br />' . $query1 . '<br />' . mysql_error());
  $montant=0;
  $fs=0;
  
 while($coli = mysql_fetch_row($result1)) 
{
	
	
    
    $a = $coli[3];
    $b = $coli[6];
	$montant=$montant+$a;
	$fs=$fs+$b;
	
}
//Boucle sur les resultats
$data = array();
while($col = mysql_fetch_array($result)) 
{
	
	
    array($col); 
    $data[] = $col;
}
 
//Creation pdf
$pdf=new PDF('L');
//Titres des colonnes
$header=array('NUMERO','NOM DU PERSONNEL','POSTNOM','PRENOM','SEXE','DATE DE NAISSANCE','ADRESSE');
//Tableau
$pdf->SetFont('Arial','',8);
$pdf->SetMargins(5,5);
$pdf->AddPage();
$pdf->Cell(0,5,"MINIESTERE DE LA SANTE ET ENVIRONNEMENT",0,1);
$pdf->Cell(0,5,"HOPITAL GENERAL DE REFERENCE DE BUKAVU ",0,1);
$pdf->Cell(0,5,"SERVICE DU PERSONNEL ",0,1);
$pdf->Cell(0,5,"TOUT LE PERSONNEL DE L'HOPITAL",0,1);
$pdf->ExportTableau($header,$data);
$pdf->Cell(0,0,"",0,1);
$pdf->Cell(0,20,"SERVICE DE PERCEPTION  ",0,1);

$pdf->Cell(0,5,"hpgrb@2016",0,1);


$pdf->Output();


		
                  

			
?>

  