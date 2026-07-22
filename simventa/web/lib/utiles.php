<?php
include_once("mysql.php");

function dar_fecha() {
   $today = getdate(); 
   $month = $today['mon']; 
   $mday = $today['mday']; 
   $year = $today['year']; 
   return "$mday/$month/$year";
}
function dia_mayor($mes) {
switch ($mes) {
case 1:return 31 ; break;
case 2:return 28 ; break;
case 3:return 31 ; break;
case 4:return 30 ; break;
case 5:return 31 ; break;
case 6:return 30 ; break;
case 7:return 31 ; break;
case 8:return 31 ; break;
case 9:return 30 ; break;
case 10:return 31 ; break;
case 11:return 30 ; break;
case 12:return 31 ; break;
}
}

function diasemana($parafecha) {
$unavariable = date("w",strtotime($parafecha)) ;
switch ($unavariable) {
case 0:return "Domingo " ; break;
case 1:return "Lunes " ; break;
case 2:return "Martes " ; break;
case 3:return "Miercoles " ; break;
case 4:return "Jueves " ; break;
case 5:return "Viernes " ; break;
case 6:return "Sábado " ; break;
}
}

function letrames($parafecha) {
$unavariable = date("m",strtotime($parafecha)) ;
switch ($unavariable) {
case 1:return "Enero " ; break;
case 2:return "Febrero " ; break;
case 3:return "Marzo " ; break;
case 4:return "Abril " ; break;
case 5:return "Mayo " ; break;
case 6:return "Junio " ; break;
case 7:return "Julio " ; break;
case 8:return "Agosto " ; break;
case 9:return "Setiembre " ; break;
case 10:return "Octubre " ; break;
case 11:return "Noviembre " ; break;
case 12:return "Diciembre " ; break;
}
}

function sqlClearText($sqltext){
 $nopermitidos = array("'",'\\','<','>',"\"",";"); 
 $mensaje = str_replace($nopermitidos, "", $sqltext); 
 return $mensaje; 
 //return addcslashes(mysql_real_escape_string($sqltext),'%_');
}

function fechatoUTC($fecha){
    // pasa de 31/12/2000 a 2000-12-31
    $cad = explode("/",substr($fecha,0,10));
    $res=$cad[2]."-".$cad[1]."-".$cad[0];
    
    return $res;
}
function fechatoNormal($fecha){
    $cad=explode("-",substr($fecha,0,10));
    $res=$cad[2]."/".$cad[1]."/".$cad[0];
    return $res;
}
function limpianum($numero){
     return str_replace(",","",$numero);
}

function ordenaMatriz($dat,$campo){
    if(count($dat)==0)
      return $dat;
     $menor=$dat[0][$campo];
       for($y=0;$y<count($dat);$y++){
        for($x=$y+1;$x<count($dat);$x++){
           if($dat[$x][$campo]<$dat[$y][$campo]){
               $temp=$dat[$y];
               $dat[$y]=$dat[$x];
               $dat[$x]=$temp;
           }
        }
       }
       return $dat;
}

function hora12($lahora){
    $xhor=substr($lahora,0,2);
    $xmin=substr($lahora,3,2);
    if($xhor>12)
      $res=($xhor-12) . ":" . $xmin. " pm";
    else
      if($xhor==12)
        $res=$lahora." pm";
      else
         $res = $lahora." am";
    return $res;
}

function enviarcorreo($ppara,$ptitulo,$pmensaje){
$para      = $ppara;
$titulo = $ptitulo;
$mensaje = $pmensaje;
$cabeceras = 'From: info@transportesjacoruta655.com' . "\r\n" .
    'Reply-To: info@transportesjacoruta655.com' . "\r\n" .
    'X-Mailer: PHP/' . phpversion(). "\r\n";
$cabeceras .= 'MIME-Version: 1.0' . "\r\n";
$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

  mail($para, $titulo, $mensaje, $cabeceras);
}

function bitacorizar2($detalle){
 $link = new mimysql();
}
?>
