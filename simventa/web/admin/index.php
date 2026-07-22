<?php
  include_once('controles.php');
  
  inicio("index");
  if(isset($_GET["fe"]))
    $fechac= $_GET["fe"];
 else
    $fechac=date('d/m/Y',time());
  
 
  $mat = visitasVentas();
  $smp ="";
  $dat1="";
  $dat2="";
  $dat3="";
  for($x=0;$x<count($mat);$x++){ 
     $smp.="'".substr($mat[$x]["fecha"],8,2)."/".substr($mat[$x]["fecha"],5,2)."',";
     $dat1.= $mat[$x]["sesion"].",";
     $dat2.= $mat[$x]["venta"].",";
     $dat3.= $mat[$x]["persona"].",";
  }
   
   if($smp!="")
     $smp = substr($smp,0,strlen($smp)-1);
     
    if($dat1!="")
     $dat1 = substr($dat1,0,strlen($dat1)-1); 
     
 if($dat2!="")
     $dat2 = substr($dat2,0,strlen($dat2)-1);     
if($dat3!="")
     $dat3 = substr($dat3,0,strlen($dat3)-1);         
    
    
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
   <meta http-equiv="content-type" content="text/html; charset=utf-8" /> 
  <title>Sistemas de ventas de tiquetes</title> 
  <link rel="stylesheet" href="css/general.css" type="text/css" />
  <link rel="stylesheet" href="css/index.css" type="text/css" />
<link href="style.css" rel="stylesheet" type="text/css">  
  		<link type="text/css" href="css/redmond/jquery-ui-1.8.13.custom.css" rel="stylesheet" />
       <script type="text/javascript" src="js/sfunciones.js"></script>
		<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
		<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>  
<script type="text/javascript" src="js/jquery.ui.datepicker-es.js"></script>                
 
  <!--[if lt IE 9]><script type="text/javascript" src="./js/flashcanvas.js"></script><![endif]-->

    <script type="text/javascript" src="./js/canvasXpress.min.js"></script>
 <script type="text/javascript">

   $(document).ready(function() {
              ajusta();
	});

    var showDemo = function () {
        new CanvasXpress("canvas1", {
          "x": {
            "Tissue": [
              "Kidney",
              "Liver",
              "NN"
            ],
            "Donor": [
              "D1",
              "D2",
              "D3"
            ],
            "Time": [
              "1hour",
              "2hour",
              "3hour"
            ]
          },
          "y": {
            "vars": [
              "Personas que compraron",
              "Tiquetes comprados",
              "Visitas a la p&aacute;gina"
            ],
            "smps": [ <?php echo $smp; ?>
            ],
            "desc": [
              "Visitas o Tiquetes comprados"
            ],
            "data": [
              [
                <?php echo $dat3; ?>
              ],
              [
                <?php echo $dat2; ?>
              ],
              [
                <?php echo $dat1; ?>
              ]
            ]
          }
        }, {
          "graphType": "Area",
          "useFlashIE": true,
          "graphOrientation": "vertical",
          "title": "Ventas/Consultas de tiquetes",
          "transparency": 0.6,
          "colorScheme": "basic",
          "maxSmpStringLen": 8,
          "maxVarStringLen": 13,
          "smpTitle": "Tipo",
          "lineType": "spline"
        });
    }

</script> 
</head>
<body onLoad="showDemo();">

<?php
   Encabezado();
   
?>
<div class="wrap">
<?php Menu(); ?>

<div id='cuerpo' class='content'>


<div id='divdock'>
<canvas id="canvas1" width="750" height="500"></canvas>
</div>
</div>
</div>
<?php
  Pie();
?>
</body>
</html>
