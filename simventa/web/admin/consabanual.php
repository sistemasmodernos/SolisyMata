<?php
  include_once('controles.php');
  inicio("consabanual");
  include_once('lib/nucleo.php');
  include_once('lib/utiles.php');
  include_once('lib/mysql.php');
  include_once('lib/tablabanual.php');   
?>

		<?php
			$elAnno = date ("Y");
			if(isset($_POST["xanno"])){ $elAnno = $_POST["xanno"]; } else { $elAnno = date ("Y"); }
			$laTabla = new TablAbanual();
			$elRepo = 1;
			if(isset($_POST["xrepo"])){ $elRepo = $_POST["xrepo"]; } else { $elRepo = 1; }
			switch ($elRepo) {
			case 1:
			    $arreglo = $laTabla->PorcentajeVenta($elAnno);
				break;
			case 2:
				$arreglo = $laTabla->Ocupacion($elAnno);
				break;
			case 3:
				$arreglo = $laTabla->PorEstacion($elAnno);
				break;
			case 4:
				$arreglo = $laTabla->PorRuta($elAnno);
				break;
			case 5:
				$arreglo = $laTabla->PorProducto($elAnno);
				break;
			case 6:
				$arreglo = $laTabla->Encomiendas($elAnno);
				break;
			}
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
	<script type="text/javascript" src="./js/canvasXpress.min.js"></script>
    <script id='demoScript'>
      var showDemo = function () {
         var cx1 = new CanvasXpress('canvas1',
          {
            'y' : {
              'vars' : <?php echo $arreglo['vari']; ?>,
              'smps' : <?php echo $arreglo['smps']; ?>,
              'data' : <?php echo $arreglo['dato']; ?>,
              'desc' : ['<?php echo $arreglo['descri']; ?>']
            }
          },
          {'axisTickFontStyle': 'bold',
          'axisTickScaleFontFactor': 1.5,
          'axisTitleFontStyle': 'italic',
          'axisTitleScaleFontFactor': 1.5,
          'fontStyle': 'italic',
          'graphOrientation': 'vertical',
          'graphType': 'Bar',
          'legendBox': false,
          'legendScaleFontFactor': 1.2,
          'marginBottom': 30,
          'showShadow': true,
          'smpLabelFontStyle': 'italic',
          'smpLabelRotate': 90,
          'smpLabelScaleFontFactor': 1.5,
          'smpTitle': '<?php echo $elAnno; ?>',
          'smpTitleScaleFontFactor': 1.5,
          'title': '<?php echo $arreglo['titu']; ?>',
          'titleHeight': 60,
          'xAxis2Show': false,
		   'lineType': 'spline'
		  }
        );
		}

      var showCode = function (e, id) {
        var cx = CanvasXpress.getObject(id)
        cx.stopEvent(e);
        cx.cancelEvent(e);
        cx.updateCodeDiv(10000);
        return false;
      }
    </script>
<style>
.centrado
{
	padding: 0;
	margin: 0 auto;
	border: 0;
}
.alineado
{
	text-align: center;
}
.dere
{
	text-align: right;
}

th
{
	background: #CCC;
}
</style>
</head>
<body onLoad="showDemo();">

<?php
   Encabezado();
   
?>
<div class="wrap">
<?php Menu(); ?>

<div id='cuerpo' class='content'>
    <h1 class='alineado'>Estad&iacute;sticas Anuales</h1>
	<div>
	<form name='formconsulta' method='post' action='consabanual.php' id ='formconsulta'>
	<div>
	<span class="txtform">Seleccione el reporte: </span>
	<select id="xrepo" name="xrepo">
		<option value='1' <?php if ($elRepo == 1) echo "selected"; ?> >Compra Total</option>
		<option value='2' <?php if ($elRepo == 2) echo "selected"; ?> >Ocupaci&oacute;n Promedio</option>
		<option value='3' <?php if ($elRepo == 3) echo "selected"; ?> >Por Estaci&oacute;n</option>
		<option value='4' <?php if ($elRepo == 4) echo "selected"; ?> >Por Ruta</option>
		<option value='5' <?php if ($elRepo == 5) echo "selected"; ?> >Por Producto</option>
		<option value='6' <?php if ($elRepo == 6) echo "selected"; ?> >Encomiendas</option>
	</select>
	</div>
	<div>
	<span class="txtform">Seleccione el a&ntilde;o: </span>
	<select id="xanno" name="xanno">
	<?php
		$elAnno = date ("Y");
		if(isset($_POST["xanno"])){ $elAnno = $_POST["xanno"]; } else { $elAnno = date ("Y"); }
		for ($i = date ("Y"); $i >= 2012; $i--) {
			echo "<option value='" . $i ."'";
			if ($i == $elAnno)
			{
				echo " selected";
			}
			echo ">" . $i . "</option>";
		}
	?>
	</select>
	</div>
	<input type="submit" name="Enviar" id="Enviar" value="Ver Reporte" />
	</form>
	</div>
	<div id='itsthetable'>
	<?php
			echo $arreglo["tabla"];
			switch ($elRepo) {
			case 1:
	    		echo "<canvas id='canvas1' width='780' height='540'></canvas>";
				break;
			case 2:
				break;
			case 3:
				break;
			case 4:
				break;
			case 5:
				break;
			case 6:
				break;
			}
	?>
	</div>
</div>
<?php
  Pie();
?>


</body>
</html>

