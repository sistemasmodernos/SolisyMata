<?php
session_start();
include_once("lib/puerta1.php");
include_once('lib/mysql.php');
include_once('lib/cliente.php');
include_once('lib/utiles.php');
include("vpos_plugin.php");
 
       
$carrito = $_SESSION["carrito"];
$tcarro  = count($carrito);
if (isset($_POST['IDACQUIRER'])) {
    if($tcarro==0) //si por alguna razón el carro viene vacío pero si viene la matriz del banco le pongo 1 para que no haga el redirect mas adelante
      $tcarro=1;
      
    $arrayIn['IDACQUIRER']           = $_POST['IDACQUIRER'];
    $arrayIn['IDCOMMERCE']           = $_POST['IDCOMMERCE'];
    $arrayIn['XMLRES']               = $_POST['XMLRES'];
    $arrayIn['DIGITALSIGN']          = $_POST['DIGITALSIGN'];
    $arrayIn['SESSIONKEY']           = $_POST['SESSIONKEY'];
    $arrayOut                        = '';
    $arrayOut['authorizationResult'] = "";
    $arrayOut['authorizationCode']   = "";
    /* TEST
    $VI                              = "6e756e694c2f3057";
    $llavePublicaFirma               = "file:///home/transportesjacoruta655/ALIGNET.TESTING.PHP.SIGNATURE.PUBLIC.txt";
    $llavePrivadaCifrado             = "file:///home/transportesjacoruta655/BUSESJACO.CIFRADO.PRIVADA.pem";
    */
      $VI                              = "2600d03a28a6a05e";
    $llavePublicaFirma               = "file:///home/transportesjacoruta655/ALIGNET.PRODUCCION.PHP.SIGNATURE.PUBLIC.txt";
    $llavePrivadaCifrado             = "file:///home/transportesjacoruta655/TRANSJACO.PROD.CIFRADO.PRIVADA.pem"; 
    
    //echo var_dump($arrayIn)
  //esto es solo para pruebas   
  /*     $arrayOut = $_SESSION["arrayresu"];

         $resultadoAutorizacion = '00';
        $codigoAutorizacion    = '1234';

*/
  if (VPOSResponse($arrayIn, $arrayOut, $llavePublicaFirma, $llavePrivadaCifrado, $VI)) {
        //La salida esta en decifrados devueltos por $arrayOut con todos los parámetros el VPOS
        //echo var_dump($arrayOut);
      
       $resultadoAutorizacion = $arrayOut['authorizationResult'];
        $codigoAutorizacion    = $arrayOut['authorizationCode'];
    } else {
        //Puede haber un problema de mala configuración de las llaves,vector de
        //inicializacion o el VPOS no ha enviado valores correcto
   }
   
$puer                = new Puerta1();
$puer->idventa       = $arrayOut['purchaseOperationNumber'];
$zrazon=$arrayOut["errorMessage"];
$puer->GuardaRespuesta($arrayOut,$zrazon);
   $menresultado = "Su compra ha sido exitosa, muchas gracias, le deseamos un buen viaje";
   $zrazon='';
    switch ($resultadoAutorizacion) {
        case '00':
            $ptiquetes           = $_SESSION["numeroTiquetes"];
            $puer->tarjeta = $arrayOut['cardNumber'];
            $puer->aprobacion = $codigoAutorizacion;
            $lostique            = $puer->Vender($ptiquetes);
            $carrito             = array(); //limpia el carrito
            $_SESSION["carrito"] = $carrito;
            $pcorreo             = SqlClearText($arrayOut["billingEMail"]);
            $pnombre             = SqlClearText($arrayOut["billingFirstName"]);
            break;
        case '01':
            $menresultado = "Operaci&oacute;n Denegada -->".$arrayOut["errorMessage"];
            break;
        case '05':
            $menresultado = "Operaci&oacute;n Rechazada-->".$arrayOut["errorMessage"];
           
            break;
}
 
}
else{
  $tcarro=0;  //sino viene la matriz del banco entonces que haga el redirect
  }
?> 
    
 <html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
<title>Sistemas de ventas de tiquetes</title>
<link type="text/css" href="css/redmond/jquery-ui-1.8.13.custom.css" rel="stylesheet"/>
<link type="text/css" href="css/venta.css" rel="stylesheet"/>
<link type="text/css" href="css/general.css" rel="stylesheet"/>
<link type="text/css" href="css/vendido.css" rel="stylesheet"/>
<script type="text/javascript" src="js/sfunciones.js"></script>
<script type="text/javascript" src="js/venta.js"></script>
<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>
<script type="text/javascript">
  <?php
if (!isset($_POST['IDACQUIRER']))
    echo "location.href='venta.php'; ";
?>
$( document ).ready( function() {
	$("a[rel='pop-up']").click(function () {
      	var caracteristicas = "height=700,width=800,scrollTo,resizable=1,scrollbars=1,location=0";
      	nueva=window.open(this.href, 'Popup', caracteristicas);
      	return false;
 });
});

</script>
</head>
<body >
<div style='width:100%;position:absolute;left:0;top:0;'>
<div id='cuerpo'>
<div id='divlogo'>
   <img src='img/logobuses.jpg'>
   <div id='divmensaje'>Ventas en l&iacute;nea</div>
</div>
<div id='divmenu'>
<div id="menu">
<ul>
    <li><a href="venta.php">Inicio</a></li>
    <li><a href="http://www.transportesjacoruta655.com/quienessomos.php" target="_blank">Nosotros</a></li>
    <li><a href="politica.php" rel='pop-up'>Pol&iacute;ticas</a></li>
    <li><a href="http://www.transportesjacoruta655.com/contactenos.php" target="_blank">Contacto</a></li>
    <li><a href="ayuda.php" rel='pop-up'>Ayuda</a></li>
</ul>
</div>
</div>
<form id='formpago' action='vendido.php' method='post'>
<INPUT TYPE="hidden" NAME="IDACQUIRER" >
<INPUT TYPE="hidden" NAME="IDCOMMERCE" >
<INPUT TYPE="hidden" NAME="XMLRES" >
<INPUT TYPE="hidden" NAME="DIGITALSIGN" >
<INPUT TYPE="hidden" NAME="SESSIONKEY" >

<div  class='divdatost'>
<p><h1 class='bienvenida'> <?php
echo $menresultado;
?></h1></p>
<?php
if ($resultadoAutorizacion == '00') {
    echo "<p><h2>A partir del 01 de junio del 2015, NO es obligatorio llevar sus tiquetes impresos para abordar el autobús, puede mostrarlos al chofer en su dispositivo móvil, (sea celular, tableta, portátil, etc. )  </h2></p>";
    echo "<br/><br/> ";
    echo '<p><input type="button" name="imprimir"  id="imptiq" value="Imprimir Tiquetes" onclick="window.print();"></p>';
    echo '<p><a href="venta.php">Seguir comprando</a></p>';
}
?>
<div>
   <?php
if ($resultadoAutorizacion == "00") {
    $limpre = "";
    for ($x = 0; $x < count($lostique); $x++) {
        $limpre .= $lostique[$x]["impresion"];
    }
    $limpre = str_replace("ó", "&oacute;", $limpre);
    $limpre = str_replace("á", "&aacute;", $limpre);
    echo $limpre;
    $limpre = "
<html>
   <head>
  <style type='text/css'>
  .divtiq{
 display:inline-block;
 border-style:solid;
 margin:5px;
 padding:5px;
}
 .saludo{ color:#07400e;}
body{
 background-color:#9c9c9c;
 font-family:Arial;
}
#cuerpo{
     margin-left:10px;
     padding:5px;
     background-color:white;
}
#titulo{
  color:white;
  font-size:250%;
  margin-left:10px;
  padding:5px;
  font-family:tahoma;
}

  </style>
   </head>
   <body>
   <div id='titulo'>
      TRANSPORTES JAC&Oacute; 
   </div>
   <div id='cuerpo'> 
   
   <p class='saludo'>Hola " . $pnombre . ",
   en <span style='font-size:110%;font-weight:bold;'>Transportes Jac&oacute; </span>agradecemos su compra y 
   deseamos que disfrute su viaje, abajo encontrar&aacute; sus comprobantes
   <br/>NO es obligatorio llevar sus tiquetes impresos para abordar el autobús, puede mostrarlos al chofer en su dispositivo móvil, (sea celular, tableta, portátil, etc. )  
   </p>
   
   <hr style='width:100%;'>
   " . $limpre . "</div></body></html>";
    $elmail = $pcorreo;
    enviarcorreo($elmail, "Compra de tiquetes ", $limpre);
} else{
    echo $menerror;
    echo "<h2><a href='carrito.php'>Volver al carrito</a></h2>";
    }
?>
</div>
<input type='hidden' name='txtnumtiq' id='txtnumtiq' value ='<?php
echo $lostique;
?>'> 
</div>


</form>
<div id='divpie'>
 Hecho por  <a href='http://www.rialze.com'>Rialze.Ltda</a>
</div> 

</div>
</div>
</body>
</html>
