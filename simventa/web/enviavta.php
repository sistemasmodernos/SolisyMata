<?php
include_once("lib/puerta1.php");
include_once('lib/mysql.php');
include_once('lib/cliente.php');
include_once('lib/utiles.php');

   $viaje = $_POST["viaje"];
   $cantidad = $_POST["cantidad"];
   $parada = $_POST["parada"];
   $nombre = SqlClearText($_POST["nombre"]);
   $clave = $_POST["clave"];
   if($clave="pescao")
     $res=Apartar($pviaje,$pcantidad,$pparada1,$pparada2);
  
?>