<?php
include("code.php");
$cnx=connex();
$id= $_GET["id"];
$sql="DELETE FROM eleves WHERE matrEleve=".$id;
$rqt=$cnx->query($sql);
redirection("respo_view_eleve.php");
include("bas_admin.php");
?>