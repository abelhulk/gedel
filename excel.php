<?php
require_once __DIR__ . '/mysql_compat.php';
include("config.php");
include("code.php");

error_reporting(E_ALL);
set_time_limit(0);

date_default_timezone_set('Europe/London');

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

<title>Palmarès</title>

</head>
<body>

<h1>Palmarès de l'ISP Bukavu (Excel 97-2003)</h1>
<h2>Fichier pour remplir une base de données à partir des données provenat d'un fichier excel</h2>
<?php

/**  Set Include path to point at the PHPExcel Classes folder  **/
 set_include_path(get_include_path() . PATH_SEPARATOR . './Classes/');
/**  Include PHPExcel_IOFactory  **/
include 'PHPExcel/IOFactory.php';


$inputFileType = 'Excel5';
//	$inputFileType = 'Excel2007';
//	$inputFileType = 'Excel2003XML';
//	$inputFileType = 'OOCalc';
//	$inputFileType = 'Gnumeric';
$inputFileName = './excel/palmares.xls';


/**  Define a Read Filter class implementing PHPExcel_Reader_IReadFilter  */
class chunkReadFilter implements PHPExcel_Reader_IReadFilter
{
	private $_startRow = 0;

	private $_endRow = 0;

	/**  Set the list of rows that we want to read  */
	public function setRows($startRow, $chunkSize) {
		$this->_startRow	= $startRow;
		$this->_endRow		= $startRow + $chunkSize;
	}

	public function readCell($column, $row, $worksheetName = '') {
		//  Only read the heading row, and the rows that are configured in $this->_startRow and $this->_endRow
		if (($row == 1) || ($row >= $this->_startRow && $row < $this->_endRow)) {
			return true;
		}
		return false;
	}
}


echo 'Fichier à charger : ',pathinfo($inputFileName,PATHINFO_BASENAME),' Format:  ',$inputFileType,'<br />';
/**  Create a new Reader of the type defined in $inputFileType  **/
$objReader = PHPExcel_IOFactory::createReader($inputFileType);


echo '<hr />';


/**  Define how many rows we want to read for each "chunk"  **/
$chunkSize = 1000000;
/**  Create a new Instance of our Read Filter  **/
$chunkFilter = new chunkReadFilter();

/**  Tell the Reader that we want to use the Read Filter that we've Instantiated  **/
$objReader->setReadFilter($chunkFilter);

/**  Loop to read our worksheet in "chunk size" blocks  **/
for ($startRow = 2; $startRow <= 1000000; $startRow += $chunkSize) {

	/**  Tell the Read Filter, the limits on which rows we want to read this iteration  **/
	$chunkFilter->setRows($startRow,$chunkSize);
	/**  Load only the rows that match our filter from $inputFileName to a PHPExcel Object  **/
	$objPHPExcel = $objReader->load($inputFileName);

	//	Do some processing here

	$sheetData = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
	echo count($sheetData);
	$failure=0;
	$success=0;
	foreach($sheetData as $cle => $valeur ){
		if($cle != 1){
			$tab[6]="";
			$i=0;
			foreach($valeur as $k){
				// echo $k . " ";
				$tab[$i] = $k;
				$i++;
			}
			var_dump($tab);
			if(mysql_query("INSERT IGNORE INTO palmares values ('','".$tab[0]."','".$tab[1]."','".$tab[2]."','".$tab[3]."','".$tab[4]."','".$tab[5]."','".$tab[6]."') ")){
				$success++;
			}else{
				$failure++;
			}
			echo "<br>";
		}
		//echo var_dump($valeur);
	}
	echo $success . '/' . intval($success + $failure) . ' téléchargements reussis .<br /><br />';
}
?>
<body>
</html>