<?php
  include_once('controles.php');
  inicio("reptransf");
  include_once('lib/nucleo.php');
  include_once('lib/utiles.php');
  include_once('lib/mysql.php');
  include_once('lib/consulta.php');   
?>
<html>
<head>
   <meta http-equiv="content-type" content="text/html; charset=utf-8" /> 
	<title>Sistemas de ventas de tiquetes</title> 
	<link rel="stylesheet" href="css/general.css" type="text/css" />
	<link rel="stylesheet" href="style.css" type="text/css" />
	<link rel="stylesheet" href="css/cierrevta.css" type="text/css" />
	<link rel="stylesheet" href="css/transf.css" type="text/css" />
    <link type="text/css" href="css/redmond/jquery-ui-1.8.13.custom.css" rel="stylesheet" />
    <script type="text/javascript" src="js/sfunciones.js"></script>
  	<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
	<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>
    <script type="text/javascript" src="js/jquery-ui-numeric.js"></script>
    <script type="text/javascript" src="js/jquery-ui-numeric-min.js"></script>
    <script type="text/javascript" src="js/jquery.ui.datepicker-es.js"></script>  
    <script type="text/javascript" src="js/jquery.timeentry-es.js"></script>
    <script type="text/javascript" src="js/jquery.timeentry.min.js"></script>
    <script type="text/javascript" src="js/jquery.timeentry.js"></script>        
    <script type="text/javascript" src="js/constiquete.js"></script>        
<style>
.centrado
{
	padding: 0;
	margin: 0 auto;
	border: 0;
}
.encabTabla
{
	background: #CCC;
}
</style>
</head>
<body onLoad="MM_preloadImages('images/salir_2.jpg')">

<?php
   Encabezado();
   
?>
<div class="wrap">
<?php Menu(); ?>

<div id='cuerpo' class='content'>

<form name='formconsulta' method='post' action='constiquete.php' id ='formconsulta' onsubmit="return validacion()" >
		<table>
		<tr>
			<td>
				<span class="txtform">Nombre : </span>
			</td>
			<td>
				<input type='text' name='txtnombre' id='txtnombre' value='<?php if(isset($_POST["txtnombre"])){ echo $_POST["txtnombre"]; } else { echo ""; } ?>' placeholder="Nombre de la persona">
			</td>
			 <td rowspan="7" valign="top" scope="col">Puede buscar por cualquiera de los campos o puede combinar varios para hacer la b&uacute;squeda m&aacute;s 
			 selectiva. <br><br>
			 En nombre y en correo puede digitar una parte y el sistema buscar&aacute; esa parte no importa donde est&eacute;, al principio, al final o en medio. 
			 Los otros campos si son espec&iacute;ficos, es decir debe digitar completo el dato.<br><br>
			 La IP de la computadora es un n&uacute;mero dado a cada computadora.<br>Puede pedirle al cliente que entre a 
			 <a href="http://www.cualesmiip.com/" target="_blank">www.cualesmiip.com</a> (Cual Es Mi IP . COM, todo pegado)<br>y ahí saldr&aacute; <b>Tu IP real es XXX.XXX.XXX.XXX</b> 
			 y puede buscar por esa. Este debe ser el &uacute;ltimo recurso si no encuentran el tiquete.
			 </td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">Correo: </span>
			</td>
			<td>
				<input type='text' name='txtcorreo' id='txtcorreo' value='<?php if(isset($_POST["txtcorreo"])){ echo $_POST["txtcorreo"]; } else { echo ""; } ?>' placeholder="Correo con que compró">
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">Fecha de compra: </span>
			</td>
			<td>
				<input type='text' name='txtfecha' id='txtfecha' class='fecha' value='<?php if(isset($_POST["txtfecha"])){ echo $_POST["txtfecha"]; } else { echo ""; } ?>'>
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">&Uacute;ltimos 4 d&iacute;gitos de la tarjeta: </span>
			</td>
			<td>
				<input type='text' name='txttarjeta' id='txttarjeta' value='<?php if(isset($_POST["txttarjeta"])){ echo $_POST["txttarjeta"]; } else { echo ""; } ?>' placeholder="Tarjeta de crédito">
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">N&uacute;mero de autorizaci&oacute;n de la tarjeta: </span>
			</td>
			<td>
				<input type='text' name='txtaproba' id='txtaproba' value='<?php if(isset($_POST["txtaproba"])){ echo $_POST["txtaproba"]; } else { echo ""; } ?>' placeholder="Autorización">
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">Fecha de viaje: </span>
			</td>
			<td>
				<input type='text' name='txtfechaviaje' id='txtfechaviaje' class='fecha' value='<?php if(isset($_POST["txtfechaviaje"])){ echo $_POST["txtfechaviaje"]; } else { echo ""; } ?>'>
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">IP de la computadora: </span>
			</td>
			<td>
				<input type='text' name='txtip' id='txtip' value='<?php if(isset($_POST["txtip"])){ echo $_POST["txtip"]; } else { echo ""; } ?>'>
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">Incluir: </span>
			</td>
			<td colspan="2">
				<input type="radio" name="soloventas" value="1" checked >Solo Ventas
				<input type="radio" name="soloventas" value="2">Intentos Fallidos
				<input type="radio" name="soloventas" value="3">Todos
			</td>
		</tr>
	    <tr>
			<td>
				<span class="txtform">Incluir la matriz del Banco: </span>
			</td>
			<td>
				<input type="checkbox" name="matriz" id="matriz" value="1"  />
			</td>
		</tr>
	    <tr>
			<td>
			</td>
			<td>
				<input type="submit" name="Consulta" id="Consulta" value="Buscar Compras" />
			</td>
		</tr>
		</table>
</form>
<?php
   if(isset($_POST["Consulta"])){ 
		if(isset($_POST["txtnombre"])){ $txtnombre = $_POST["txtnombre"]; } else { $txtnombre = ""; }
		if(isset($_POST["txtcorreo"])){ $txtcorreo = $_POST["txtcorreo"]; } else { $txtcorreo = ""; }
		if(isset($_POST["txtfecha"])){ $txtfecha = $_POST["txtfecha"]; } else { $txtfecha = ""; }
		if(isset($_POST["txttarjeta"])){ $txttarjeta = $_POST["txttarjeta"]; } else { $txttarjeta = ""; }
		if(isset($_POST["txtaproba"])){ $txtaproba = $_POST["txtaproba"]; } else { $txtaproba = ""; }
		if(isset($_POST["txtfechaviaje"])){ $txtfechaviaje = $_POST["txtfechaviaje"]; } else { $txtfechaviaje = ""; }
		if(isset($_POST["txtip"])){ $txtip = $_POST["txtip"]; } else { $txtip = ""; }
		if(isset($_POST["soloventas"])){ $soloventas = $_POST["soloventas"]; } else { $soloventas = "1"; }
		if(isset($_POST["matriz"])){ $matriz = 1; } else { $matriz = 0; }
		$laconsulta = new Consulta();
		echo $laconsulta->reporte($txtnombre,$txtcorreo,$txtfecha,$txttarjeta,$txtaproba,$txtfechaviaje,$txtip,$soloventas,$matriz);
   }
?>
</div>
<?php
  Pie();
?>


</body>
</html>

