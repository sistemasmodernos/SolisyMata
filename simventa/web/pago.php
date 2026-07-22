<?php
session_start();
include_once("lib/puerta1.php");
include_once('lib/mysql.php');
include_once('lib/cliente.php');
include_once('lib/utiles.php');
include("vpos_plugin.php");

$pnombre            = substr(SqlClearText($_POST["txtnombre"]),0,30);
$pcorreo            = substr(SqlClearText($_POST["txtcorreo"]),0,50);
$_SESSION["nombre"] = substr($pnombre,0,30);
$_SESSION["correo"] = substr($pcorreo,0,50);
$carrito            = $_SESSION["carrito"];
if((strlen(trim($pnombre))==0) || (strlen(trim($pcorreo))==0))
  $carrito=0;
if (count($carrito) > 0) {
    $puer = new Puerta1();
    
    $lostique                   = $puer->Apartar($carrito, $pnombre, $pcorreo);
    $_SESSION['numeroTiquetes'] = $lostique;
    if (substr($lostique, 0, 5) == "ERROR") {
        $lerror     = substr($lostique, 6, strlen($lostique) - 5);
        $arrayerror = explode(";", $lerror);
    } else
    //vuelve a calcular el monto a pagar
        $totalventa = 0;
    $totalcomi     = 0;
    $totalcantidad = 0;
    for ($x = 0; $x < count($carrito); $x++) {
        $total = $carrito[$x]["cantidad"] * $carrito[$x]["precio"];
        $total += $carrito[$x]["depie"] * $carrito[$x]["precio"];
        $comi = ($carrito[$x]["cantidad"] * $carrito[$x]["comision"]);
        $comi += ($carrito[$x]["depie"] * $carrito[$x]["comision"]);
        $totalf = $total + $comi;
        $totalcantidad += $carrito[$x]["depie"] + $carrito[$x]["cantidad"];
        $totalventa = $totalventa + $total;
        $totalcomi  = $totalcomi + $comi;
    }
    
    $totalgeneral = $totalcomi + $totalventa;
    
    
    $lerror           = "";
    $CodigoAdquirente = "12";
    $CodigoComercio   = "5274";
    //  $Monto=str_replace(str_replace(number_format($totalgeneral),".",""),",","");
    $Monto            = $totalgeneral * 100;
    echo $Monto;
    //   $Monto='05';
    $CodigoMoneda                          = "188";
    $CodigoOperacion                       = $puer->idventa;
    $direccionCobranza                     = "SAN JOSE";
    $ciudadCobranza                        = "SAN JOSE";
    $estadoCobranza                        = "SAN JOSE";
    $paisCobranza                          = "CR";
    $codigoPostalCobranza                  = "CR-SJ";
    $telefonoCobranza                      = "";
    $correoElectronicoCobranza             = $pcorreo;
    $primerNombreTarjetaH                  = $pnombre;
    $segundoNombreTarjetaH                 = "";
    $ipcomprador                           = $_SERVER['REMOTE_ADDR'];
    $array_send['acquirerId']              = $CodigoAdquirente;
    $array_send['commerceId']              = $CodigoComercio;
    $array_send['purchaseAmount']          = (int) $Monto;
    $array_send['purchaseCurrencyCode']    = $CodigoMoneda;
    $array_send['purchaseOperationNumber'] = $CodigoOperacion;
    //$array_send['purchaseIPAddress']=$ipcomprador;
    $array_send['billingAddress']          = $direccionCobranza;
    $array_send['billingCity']             = $ciudadCobranza;
    $array_send['billingState']            = $estadoCobranza;
    $array_send['billingCountry']          = $paisCobranza;
    $array_send['billingZIP']              = $codigoPostalCobranza;
    $array_send['billingPhone']            = $telefonoCobranza;
    $array_send['billingEMail']            = $correoElectronicoCobranza;
    $array_send['billingFirstName']        = $primerNombreTarjetaH;
    $array_send['billingLastName']         = $segundoNombreTarjetaH;
    $array_send['language']                = 'SP'; //En español
    //Setear un arreglo de cadenas con los parámetro
    $array_get['XMLREQ']                   = "";
    $array_get['DIGITALSIGN']              = "";
    $array_get['SESSIONKEY']               = "";

 /*  TEST
//Vector de inicialización
    $VI                                    = "6e756e694c2f3057";
    //Ejemplo de una llave leida de un archivo de texto plano
    $llaveComercioFirmaPriv                = "file:///home/transportesjacoruta655/BUSESJACO.FIRMA.PRIVADA.pem";
    $llaveVPOSCryptoPub                    = "file:///home/transportesjacoruta655/ALIGNET.TESTING.PHP.CRYPTO.PUBLIC.txt";
 */   
     $VI                                    = "2600d03a28a6a05e";
    //Ejemplo de una llave leida de un archivo de texto plano
    $llaveComercioFirmaPriv                = "file:///home/transportesjacoruta655/TRANSJACO.PROD.FIRMA.PRIVADA.pem";
    $llaveVPOSCryptoPub                    = "file:///home/transportesjacoruta655/ALIGNET.PRODUCCION.PHP.CRYPTO.PUBLIC.txt";
 
    VPOSSend($array_send, $array_get, $llaveVPOSCryptoPub, $llaveComercioFirmaPriv, $VI);
    
}

?> 
    
 <html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
<title>Sistemas de ventas de tiquetes</title>
<link type="text/css" href="css/redmond/jquery-ui-1.8.13.custom.css" rel="stylesheet"/>
<link type="text/css" href="css/venta.css" rel="stylesheet"/>
<link type="text/css" href="css/general.css" rel="stylesheet"/>
<script type="text/javascript" src="js/sfunciones.js"></script>
<script type="text/javascript" src="js/venta.js"></script>
<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>
<script type="text/javascript">

$( document ).ready( function() {
	$("a[rel='pop-up']").click(function () {
      	var caracteristicas = "height=700,width=800,scrollTo,resizable=1,scrollbars=1,location=0";
      	nueva=window.open(this.href, 'Popup', caracteristicas);
      	return false;
 });
});


<?php
if (count($carrito) == 0)
    echo "location.href='venta.php';";


if ($lerror == "")
    echo '
$(document).ready(function(){
    setTimeout(function(){
        document.forms["formpago"].submit();}, 3000);
});
';
else
    echo '
 function borrarlinea(plinea){
    $("#txtaccion").val("R' . $arrayerror[1] . '");
    document.forms["formpago"].action="carrito.php";
    document.forms["formpago"].submit();
}
';
?>

function limpiarcarrito(){
    location.href='cerrar.php';
}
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
    <li><a href="http://www.transportesjacoruta655.com/quienessomos.php" target="_blank" >Nosotros</a></li>
    <li><a href="politica.php" rel='pop-up'>Pol&iacute;ticas</a></li>
    <li><a href="http://www.transportesjacoruta655.com/contactenos.php" target="_blank" >Contacto</a></li>
    <li><a href="ayuda.php" rel='pop-up'>Ayuda</a></li>
</ul>
</div>
</div>

<form id='formpago' action=' https://vpayment.verifika.com/VPOS/MM/transactionStart20.do' method='post'>
<div  class='divdatost'>
<p><h1 class='bienvenida'> Redireccionando al banco</h1></p>
<br/><br/>
<div>
<INPUT TYPE="hidden" NAME="IDACQUIRER" value="<?php
echo $CodigoAdquirente;
?>">
<INPUT TYPE="hidden" NAME="IDCOMMERCE" value="<?php
echo $CodigoComercio;
?>">
<INPUT TYPE="hidden" NAME="XMLREQ" value="<?php
echo $array_get['XMLREQ'];
?>">
<INPUT TYPE="hidden" NAME="DIGITALSIGN" value="<?php
echo $array_get['DIGITALSIGN'];
?>">
<INPUT TYPE="hidden" NAME="SESSIONKEY" value="<?php
echo $array_get['SESSIONKEY'];
?>">

  <?php
if ($lerror == "")
    echo "<img src='img/money.gif' >";
else {
    echo $arrayerror[0] . "<br/>";
    $nulinea = $arrayerror[1] + 1;
    echo "La l&iacute;nea con problemas es la  # " . $nulinea . "<br/>";
    echo $arrayerror[2] . "<br/>";
    echo $arrayerror[3] . "<br/>";
    echo "<p>
      <input type='button' onclick='borrarlinea();' value='Eliminar la línea y volver al carrito'>
      <input type='button' onclick='limpiarcarrito();' value='Volver a iniciar la compra'>
      </p>";
}
?>
</div>
<input type='hidden' name='txtnumtiq' id='txtnumtiq' value ='<?php
echo $lostique;
?>'> 
<input type='hidden' name='txtidventa' id='txtidventa' value ='<?php
echo $puer->idventa;
?>'> 
<input type='hidden' name='txtcorreo' id='txtcorreo' value ='<?php
echo $pcorreo;
?>'>
<input type='hidden' name='txtnombre' id='txtnombre' value ='<?php
echo $pnombre;
?>'>
<input type='hidden' name='txtaccion' id='txtaccion' value =''>
</div>

</form>
<div id='divpie'>
 Hecho por  <a href='http://www.rialze.com'>Rialze.Ltda</a>
</div> 

</div>
</div>
</body>
</html>
