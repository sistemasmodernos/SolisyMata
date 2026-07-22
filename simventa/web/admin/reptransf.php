<?php
  include_once('controles.php');
  inicio("reptransf");
  include_once('lib/nucleo.php');
  include_once('lib/utiles.php');
  if(isset($_POST["pasa"])){ $pasa = "1"; } else { $pasa = "0"; }
?>
<html>
<head>
   <meta http-equiv="content-type" content="text/html; charset=utf-8" /> 
	<title>Sistemas de ventas de tiquetes</title> 
	<link rel="stylesheet" href="css/general.css" type="text/css" />
	<link rel="stylesheet" href="style.css" type="text/css" />
	<link rel="stylesheet" href="css/cierrevta.css" type="text/css" />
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
    <script type="text/javascript" src="js/reptransf.js"></script>        
</head>
<body onLoad="MM_preloadImages('images/salir_2.jpg')">

<?php
   Encabezado();
?>
<div class="wrap">
<?php Menu(); ?>

<div id='cuerpo' class='content'>
<form name='formconsulta' method='post' action='reptransfm.php' id ='formconsulta' target='_blank' onsubmit="return validacion()" >
	<span class="txtform">Seleccione el tipo de reporte que desea: </span>
	<select id="tiporepo" name="tiporepo">
		<option value="1" selected>Nueva Transferencia</option>
		<option value="2">Transferencia Cerrada</option>
		<option value="3">Por Fechas</option>
		<!-- <option value="4">Ruta</option> -->
		<option value="5">N&uacute;mero de Boleto</option>
		<?php
			if ($pasa=='1'){
				echo '<option value="6">Digitar Transferencia Rialze</option>';
		}
		?>
	</select>

    <div id="divTrasnf">
	    <span class="txtform">Número de Transferencia: </span>
        <input type='text' name='txttransf' id='txttransf' value=''  class="NumTrans" placeholder="Transferencia">
		<div id="resultado" class="resultado" ></div>
	</div>
	<div id="divFechai">
	    <span class="txtform">Fecha Inicial: </span>
        <input type='text' name='txtfecha' id='txtfecha' class='fecha' value=''>
	</div>
	<div id="divFechaf">
	    <span class="txtform">Fecha Final: </span>
        <input type='text' name='txtfecha2' id='txtfecha2' class='fecha' value=''>
    </div>
    <div id="divNueva">
	    <span class="txtform">Liquidaci&oacute;n: </span>
        <input type='text' name='txtliquida' id='txtliquida' value=''  placeholder="Liquidación">
		<br/>
	    <span class="txtform">Monto</span>
        <input type='text' name='txtmonto' id='txtmonto' value=''  placeholder="Monto" onkeyup="formatoNumero(this)" onchange="formatoNumero(this)">
		<br/>
		<span class="txtform">Deseo guardar esta transferencia como definitiva: </span>
		<input type="checkbox" name="guardar" id="guardar" value="1"  />
    </div>
	<div id="divResu">
		<span class="txtform">Reporte Resumido por D&iacute;as: </span>
		<input type="checkbox" name="resu" id="resu" value="1"  />
    </div>
	<div id="divRuta">
	    <span class="txtform">Ruta: </span>
        <input type='text' name='ruta' id='ruta' value=''>
    </div>
	<div id="divRialze">
	    <span class="txtform">Transferencia Simosa: </span>
        <input type='text' name='txttransfSim' id='txttransfSim' class="NumTrans" value=''  placeholder="Simosa">
		<div id="resSimosa" class="resultado" ></div>
		<br/>
	    <span class="txtform">Transferencia Tommy: </span>
        <input type='text' name='txttransfTom' id='txttransfTom' class="NumTrans" value=''  placeholder="Tommy">
		<div id="resTommy" class="resultado" ></div>
		<br/>
	    <span class="txtform">Transferencia Giovanni: </span>
        <input type='text' name='txttransfGio' id='txttransfGio' class="NumTrans" value=''  placeholder="Giovanni">
		<div id="resGio" class="resultado" ></div>
		<br/>
    </div>
	<div id="divBoleto">
	    <span class="txtform">Boleto: </span>
        <input type='text' name='boleto' id='boleto' value='' placeholder="Boleto">
    </div>
	<div id="divExcel">
		<span class="txtform">Enviar el reporte a Excel: </span>
		<input type="checkbox" name="excel" id="excel" value="1"  />
		<br />
		<span class="txtform">Mi Excel usa: </span>
		<input type="radio" name="punto" value="," checked >Coma&nbsp;
		<input type="radio" name="punto" value=".">Punto
		<br>
	</div>
	<div id="divFormato">
		<span class="txtform">Formato del reporte: </span>
		<input type="radio" name="formato" value="1" checked >Banco
		<input type="radio" name="formato" value="2">Por Tiquete
		<br>
	</div>
	<?php
	    if ($pasa=='1'){
			echo '<span class="txtform">Tirar reporte con datos de Rialze: </span>';
			echo '<input type="checkbox" name="rialze" id="rialze" value="1"  />';
			echo '<br />';
		}
	?>
	<input type="submit" name="Enviar" id="Enviar" value="Ver Reporte" />
	</div>
</form>
</div>
<?php
  Pie();
   
?>


</body>
</html>

