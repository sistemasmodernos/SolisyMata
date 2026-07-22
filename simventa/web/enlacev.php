<html>
<body>
<?php
include_once("lib/puerta1.php");
include_once('lib/mysql.php');
include_once('lib/cliente.php');
include_once('lib/utiles.php');
$cli = new Cliente();
$cli->idCliente=1;
$cli->Cargar();
$nompuerta = $cli->puerta;
$puer=new $nompuerta();

switch ($_GET["op"])
{
///**********************************************
case "hora": 
      $res=$puer->Viajes($_GET["ruta"],$_GET["fecha"],$_GET["fecha"]);
       if(count($res)==0)
       echo "<option value='NO'>No hay m&aacute;s viajes disponibles para el ".$_GET["fecha"]. "</option> ";
       else
       {
           
      for($x=0;$x<count($res);$x++)
      {
          $no=false;
          if((Date("H")>="19") &&  ( Date("Y-m-d",mktime(0, 0, 0, date("m")  , date("d")+1, date("Y")))==substr($res[$x]["fecha"],0,10)  && ($res[$x]["hora"]<"08")  ) )
            $no=true;
              
          
          echo "<option value='".$res[$x]["idviaje"]."'";
          if($res[$x]["disponible"]<1 || $no )
            echo " disabled ";
          echo ">".hora12($res[$x]["hora"]) ;
          if($res[$x]["extra"]=="1")
           echo " EXTRA ";    

          if($res[$x]["disponible"]<1)
            echo " Bus lleno  ";

          echo "</option>";
        }
    } 
    break;
///**********************************************    
   case "libre": 
      $res=$puer->AsientosDisponibles($_GET["viaje"]);
      if($res>$cli->vermenos)
       $ldis="m&aacute;s de ".$cli->vermenos;
      else
        $ldis=$res;
      echo "<div><div id='divdisponible'>". $ldis ." </div></div> ";
    break;    
///**********************************************    
   case "libreDP": 
      $res=$puer->AsientosDisponiblesDP($_GET["viaje"]);
      if($res>$cli->vermenos)
       $ldis="m&aacute;s de ".$cli->vermenos;
      else
        $ldis=$res;
      echo "<div><div id='divdisponibleDP'>". $ldis ." </div></div> ";
    break;    
 ///**********************************************
    case "precio":
    $res = $puer->Precios($_GET["viaje"],$_GET["cantidad"],$_GET["parada"],$_GET["parada"]);
    $comi=$_GET["cantidad"]*$cli->comision;
     echo "<div><div id='tablaprecios'><table class='tablapre' border='1px;'>
  <tr>
    <th> Cantidad de tiquetes</th>
    <td>".$_GET["cantidad"]."</td>
   </tr>
   <tr>
    <th>Monto total tiquetes</th>
    <td>". number_format($res,2) ."</td>
  </tr>
  <tr> 
    <th>Comisi&oacute;n </th>
    <td>". number_format($comi,2) ."</td>
  </tr>
  <tr>
    <th>Total a cancelar</th>
    <td>". number_format($res+$comi,2) ."</td>
  </tr>
</table></div></div>"; 

    break;
    ///**************************************************
    case "guardadat":
         session_start();
       $pnombre = SqlClearText($_POST["txtnombre"]);
       $pcorreo = SqlClearText($_POST["txtcorreo"]);
       $pcorreo2 = SqlClearText($_POST["txtcorreo2"]);
       $_SESSION["nombre"]=$pnombre;
       $_SESSION["correo"]=$pcorreo;
       $_SESSION["correo2"]=$pcorreo2;
       echo " Guardo datos" ;
    break;
    
    case "renuevasesion":
         session_start();
         $_SESSION["tiempo"] = time();
         echo "<div><div id='divtiempo'>";
         echo date('M j Y H:i:s', time() + 900);
         echo "</div></div>";
    break;
    case "terminasesion":
      session_start();
      session_destroy();
    break;
    
 }
?>
</body>
</html>
