<html>
<head>
<meta name='viewport' content='width=device-width, initial-scale=1'/> <!--320-->
<meta http-equiv='content-type' content='text/html; charset=utf-8'/>
<link type='text/css' href='css/transf.css' rel='stylesheet' />
<title>Guardando datos de Rialze</title>
</head>
<body>
<?php
    include_once('lib/mysql.php');
    include_once('lib/transferencia.php');   
	$txttransf = "";
	$txttransfSim = "";
	$txttransfTom = "";
	$txttransfGio = "";
	if(isset($_POST["txttransf"])){ $txttransf = $_POST["txttransf"]; } else { $txttransf = ""; }
	if(isset($_POST["txttransfSim"])){ $txttransfSim = $_POST["txttransfSim"]; } else { $txttransfSim = ""; }
	if(isset($_POST["txttransfTom"])){ $txttransfTom = $_POST["txttransfTom"]; } else { $txttransfTom = ""; }
	if(isset($_POST["txttransfGio"])){ $txttransfGio = $_POST["txttransfGio"]; } else { $txttransfGio = ""; }
	$transf = new Transferencia();
    echo $transf->guardaRialze($txttransf,$txttransfSim,$txttransfTom,$txttransfGio);
?>
</body>
</html>


