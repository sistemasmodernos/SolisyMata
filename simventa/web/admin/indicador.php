<?php 
  include_once('controles.php');
  inicio("indicador");
  $dat = indicador();
  if(!isset($_GET["op"]))
   $op=2;
  else
   $op=$_GET["op"];
?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/> <!--320-->
<link rel="stylesheet" type="text/css"  href="css/indicador.css" />
<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>
<script type="text/javascript" src="js/sfunciones.js"></script>
<script type="text/javascript" src="js/indicador.js"></script>
<script type="text/javascript">

   var op;
   op="2";
    $(document).ready(function() {
       actualice();
       }
     );

</script>
                    
<style>
</style>
</head>
<body>
<div  style='width:340px;'>
<div id='divflecha'>
  <table id='tablaflecha'>
    <tr id='trflecha'>
        <td id='tdizq'> Tiquetes vendidos</td>
        <td id='tdflecha' onclick='cambio();'>&nbsp;</td>
        <td id='tdder'>&nbsp;</td>
    </tr>
  </table>
</div>
<div id='divtodo' >
<div style='float:left;width:131px;'>
<div id='divtotal'>
   Total <br/>
   <span id='sptotal'><?php
    if ($op==2)
		echo number_format($dat[0]["vta_total"], 0, '.', ',');
    else
		echo number_format($dat[0]["sesion_total"], 0, '.', ',');
    ?></span>
</div>
<div id='divmes'>
   Al Mes <br/>
   <span id='spmes'><?php 
     if($op==2)
		echo number_format($dat[0]["vta_mes"], 0, '.', ',');
     else
		echo number_format($dat[0]["sesion_mes"], 0, '.', ',');
     ?></span>
</div>
</div>
<div id='divdia'>Hoy<br/>
   <span id='spdia'><?php 
     if($op==2)
	   echo number_format($dat[0]["vta_dia"], 0, '.', ',');
     else
	   echo number_format($dat[0]["sesion_dia"], 0, '.', ',');
     ?></span>
</div>
</div>
<br>
<a href="index.php">Volver</a>
</div>
</body>
</html>
