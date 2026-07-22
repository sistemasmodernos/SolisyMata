<?php
  include_once('controles.php');
  inicio("cierrevta");
  include_once('lib/nucleo.php');
  include_once('lib/utiles.php');
/*
if(isset($_POST["txtfechai" ]))
    $lfechai=$_POST["txtfechai" ];
 else
    $lfechai=date("d/m/Y",time());
    
if(isset($_POST["txthorai"]))
    $lhorai=$_POST["txthorai"];
else
   $lhorai='00:00';
*/
if(isset($_POST["txthoraf"]))
    $lhoraf=$_POST["txthoraf"];
else
   $lhoraf='23:59';


if(isset($_POST["txtfechaf" ]))
    $lfechaf=$_POST["txtfechaf" ];
 else
    $lfechaf=date("d/m/Y",time());
 if(isset($_POST["txtcierre"]))
   $idcierre=$_POST["txtcierre"];
else
   $idcierre=0; 
   
if(isset($_GET["do"])){
  if($_GET["do"]=="cerrar")
  {
        $idcierre = cerrar(fechatoUTC($lfechaf)." ".$lhoraf);
      }
}
?>
<html>
<head>
   <meta http-equiv="content-type" content="text/html; charset=utf-8" /> 
  <title>Sistemas de ventas de tiquetes</title> 
  <link rel="stylesheet" href="css/general.css" type="text/css" />
  <link rel="stylesheet" href="style.css" type="text/css" />
  <link rel="stylesheet" href="css/cierrevta.css" type="text/css" />
    		<link type="text/css" href="css/redmond/jquery-ui-1.8.13.custom.css" rel="stylesheet" />
        <link type="text/css" href="css/jquery-ui-numeric.css" rel="stylesheet" />
        <script type="text/javascript" src="js/sfunciones.js"></script>
        <script type="text/javascript" src="js/cierrevta.js"></script>
  		<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
		<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>
        <script type="text/javascript" src="js/jquery-ui-numeric.js"></script>
        <script type="text/javascript" src="js/jquery-ui-numeric-min.js"></script>
        <script type="text/javascript" src="js/jquery.ui.datepicker-es.js"></script>  
        <script type="text/javascript" src="js/jquery.timeentry-es.js"></script>
        <script type="text/javascript" src="js/jquery.timeentry.min.js"></script>
        <script type="text/javascript" src="js/jquery.timeentry.js"></script>        
 		<script type="text/javascript">
//Inicia todos los objetos de la p'agina
        	$(document).ready(function() {
        $("#txthorai").timeEntry({show24Hours: true});
        $("#txthoraf").timeEntry({show24Hours: true});        
		$('#txtfechai').datepicker({
					inline: true
				});
        $("#txtfechai").datepicker($.datepicker.regional['es']);

        $('#txtfechaf').datepicker({
					inline: true
				});
        $("#txtfechaf").datepicker($.datepicker.regional['es']);
        ajusta();
	});
            
		</script>
</head>
<body onLoad="MM_preloadImages('images/salir_2.jpg')">

<?php
   Encabezado();
   
?>
<div class="wrap">
<?php Menu(); ?>

<div id='cuerpo' class='content'>

<form name='formcierre' method='post' action='cierrevta.php' id ='formcierre'>
<div id='controles'>
  N&uacute;mero de cierre <input type='text' 
        name='txtcierre' id='#txtcierre'  style='width:50px;'
        value=' <?php echo $idcierre; ?> '> <br/>    
       <input type='text' name='txtfechaf' id='txtfechaf' value='<?php echo $lfechaf; ?>'>
       <input type='text' name='txthoraf' id='txthoraf' value='<?php echo $lhoraf; ?>' style='width:50px;'>
   
         <br/><input type='submit' value='Volver a cargar los datos' >
         <br/> <input type='button' value='imprimir' onclick='window.print();'>
         <br/> <input type='button' value='Crear cierre con estas facturas' onclick='cerrarjs();'>
</div>
<div id='divdatos'>
<div id='divtitulo'>

      <p> Cierre de ventas <br/> 
       <?php 
          if ( $idcierre==0) 
            echo "Preliminar" ;
          else
            echo "Cierre # ".$idcierre;
        ?> </p>
<div id='divcuadro'>
    <?php
       $dat=  ventascierre(fechatoUTC($lfechaf).' '.$lhoraf,$idcierre);
        $dat = ordenaMatriz($dat,"factura");
        $maxpag=42; //cantidad de líneas que caben en una página
        $veces=1;
       $cont=1;
       echo "<div class='divpag'><table class='tabasientos'>".
       "<thead>
            <tr>
               <th>Factura</th>            
               <th>Fecha</th> 
               <th>Nombre</th> 
               <th>Correo</th> 
               <th>Tiquete</th>
               <th>F.viaje</th>
               <th>Hora</th>
               <th>Asiento</th>
               <th>Cargo</th>
               <th>Tarjeta</th> 
               <th>IP</th> 
              </tr>
        </thead>";
       $par ='xxxx';
       $total=0;
       for($x=0;$x<count($dat);$x++){
           if($cont>=$maxpag)
           {
               $cont=1;
               if($veces>1)
                  $maxpag=50; //cantidad de líneas que caben en una página
               $veces++;
       echo "</table></div><div class='divpag'><table class='tabasientos'>".
       "<thead>
            <tr>
               <th>Factura</th>            
               <th>Fecha</th> 
               <th>Nombre</th> 
               <th>Correo</th> 
               <th>Tiquete</th>
               <th>F.viaje</th>
               <th>Hora</th>
               <th>Asiento</th>
               <th>Cargo</th>
               <th>Tarjeta</th> 
               <th>IP</th> 
              </tr>
        </thead>";


            }
            if($dat[$x]["asiento"]>0)
             $as=$dat[$x]["asiento"];
            else
              $as="De pi&eacute;";
              
            echo "<tr><td>".$dat[$x]["factura"].
            "</td><td>".fechatoNatural(substr($dat[$x]["fecha"],0,10)).
            "</td><td>".$dat[$x]["nombre"].
            "</td><td>".$dat[$x]["correo"].
            "</td><td>".$dat[$x]["tiquete"].
            "</td><td>".fechatoNatural(substr($dat[$x]["fechaviaje"],0,10)).
            "</td><td>".$dat[$x]["hora"].
           "</td><td>".$as;
              echo "</td><td class='cmonto'>".number_format($dat[$x]["comision"],2);
              $total+=$dat[$x]["comision"];
            echo "</td><td>***".$dat[$x]["ultimosdig"];
            echo "</td><td>".$dat[$x]["ip"];
           echo "</td></tr>";
          
           $cont++;
       }
       echo "<tfoot><tr><th colspan='6'>Total</th><th>".number_format($total,2)."</th></tr></tfoot>";
       echo "</table></div>";
    ?>
</div>
</div>
</div>
</form>
</div>
<?php
  Pie();
   
?>


</body>
</html>

