<?
header('Content-type: application/vnd.ms-excel');
header("Content-Disposition: attachment; filename=transferencia.xls");
header("Pragma: no-cache");
header("Expires: 0");?>

<?
    include_once('lib/mysql.php');
    include_once('lib/transferencia.php');   
	$tiporepo = "0";
	$txttransf = "";
	$txtfecha = "";
	$txtliquida = "";
	$guardar = 0;
	$txtfecha2 = "";
	$ruta = "";
	$txtmonto = 0;
	$boleto = "";
	$punto = ".";
	$resu = "0";
    if(isset($_POST["excel"])){ $excel = $_POST["excel"]; } else { $excel = 0; }
    if(isset($_POST["resu"])){ $resu = $_POST["resu"]; } else { $resu = 0; }
    if(isset($_POST["punto"])){ $punto = $_POST["punto"]; } else { $punto = "."; }
	if(isset($_POST["tiporepo"])){ $tiporepo = $_POST["tiporepo"]; } else { $tiporepo = "0"; }
	if(isset($_POST["txttransf"])){ $txttransf = $_POST["txttransf"]; } else { $txttransf = ""; }
	if(isset($_POST["txtfecha"])){ $txtfecha = $_POST["txtfecha"]; } else { $txtfecha = ""; }
	if(isset($_POST["txtliquida"])){ $txtliquida = $_POST["txtliquida"]; } else { $txtliquida = ""; }
	if(isset($_POST["txtmonto"])){ $txtmonto = $_POST["txtmonto"]; } else { $txtmonto = 0; }
	if(isset($_POST["guardar"])){ $guardar = $_POST["guardar"]; } else { $guardar = 0; }
	if(isset($_POST["txtfecha2"])){ $txtfecha2 = $_POST["txtfecha2"]; } else { $txtfecha2 = ""; }
	if(isset($_POST["ruta"])){ $ruta = $_POST["ruta"]; } else { $ruta = ""; }
	if(isset($_POST["boleto"])){ $boleto = $_POST["boleto"]; } else { $boleto = ""; }
	$transf = new Transferencia();
	if(isset($_POST["rialze"])){ $rialze = "1"; } else { $rialze = "0"; }
    //echo $transf->devuelvetabla("where fecha >= '2014-01-01' and fecha <= '2014-05-01'",0);
    echo $transf->reporte($tiporepo,$txttransf,$txtfecha,$txtliquida,$txtmonto,$guardar,$txtfecha2,$ruta,$boleto,$excel,$resu,$punto,$rialze);
?>