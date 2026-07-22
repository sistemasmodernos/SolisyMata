<?php
    ini_set("session.cookie_lifetime",900);
    ini_set("session.gc_maxlifetime", 900);
     session_start();
     if(!isset($_SESSION["tiempo"]))
       $_SESSION["tiempo"] = time();
    
    $vida=time()-$_SESSION["tiempo"];

    if($vida>900)
    {
        $_SESSION["tiempo"] = time();
        $carrito = array();
        $_SESSION["carrito"]=$carrito;
   }

    $_SESSION["tiempo"] = time();
     include_once('lib/puerta1.php');
     include_once('lib/utiles.php');
     include_once('lib/cliente.php');     
     $clie = new Cliente();
     $clie->idCliente=1;
     $puer = new Puerta1();
    $rutas=$puer->Rutas(); 
    $productos = $puer->Productos();
    $carrito=array();
    if(!isset($_SESSION["carrito"])){
      $_SESSION["carrito"]=$carrito;
       $clie->registrasesion();
      }
    else{
      $carrito = $_SESSION["carrito"] ;
      } 
     if(isset($_SESSION["nombre"]))
        $lnombre=$_SESSION["nombre"];
     else
        $lnombre="";
     if(isset($_SESSION["correo"]))
       $lcorreo=$_SESSION["correo"];
    else
       $lcorreo="";
       
     if(isset($_SESSION["correo2"]))
       $lcorreo2=$_SESSION["correo2"];
    else
       $lcorreo2="";      
     //en viene este parámetro es porque se va a agregar una línea al carrito 
    if(isset($_POST["txtaccion"]) && ($_POST["txtaccion"]=="A")){
       $idproducto=$_POST["cbproducto"];
       $nomproducto= $_POST["txtnomproducto"] ;
       $idruta = $_POST["cbruta"];
       $nomruta= $_POST["txtnomruta"] ;
       $idviaje = $_POST["cbhora"];
       $fecha = $_POST["txtfecha"];
       $hora = $_POST["txthora"] ;
       $cantidad = $_POST["txtcantidad"];
       $depie = $_POST["txtdepie"];
       $idparada = $_POST["cbparada"];
       $nomparada= $_POST["txtnomparada"] ;
       $idlincompra  = count($carrito)+1;
       $lram = $_POST["txtram"];
      
       $comi = $clie->comision($idproducto); 
       $nuevo=array(
           "idproducto"=>$idproducto
          ,"nomproducto"=>$nomproducto
          ,"idruta"=>$idruta
          ,"nomruta"=>$nomruta
          ,"idviaje"=>$idviaje
          ,"fecha"=>$fecha
          ,"hora"=>$hora
          ,"cantidad"=>$cantidad
          ,"depie"=>$depie
          ,"idparada"=>$idparada
          ,"nomparada"=> $nomparada
          ,"precio"=>0
          ,"comision"=> $comi
          ,"idlincompra"=>$idlincompra
          ,"ram"=>$lram
        ) ;
       //revisa que no sea que esta refrescando
       $encontro=0;
       for($xv=0;$xv<count($carrito);$xv++)
         if($carrito[$xv]["ram"]==$nuevo["ram"])
           $encontro=1;
      if(!$encontro)
        array_push($carrito,$nuevo);
       
}

if(isset($_POST["txtaccion"]) && (substr($_POST["txtaccion"],0,1)=="R"))
{
  
    $linea=substr($_POST["txtaccion"],1,2)+0;
   unset($carrito[$linea]);
   $carrito = array_values($carrito); 
   for($x=0;$x<count($carrito);$x++)
     $carrito[$x]["idlincompra"]=$x+1;
}

$precios=$puer->Precios($carrito);

//aqui pone los precios a la matriz de tiquetes
for($x=0;$x<count($precios);$x++)
  for($y=0;$y<count($carrito);$y++)
    if($precios[$x]["idlincompra"] == $carrito[$y]["idlincompra"] )
       $carrito[$y]["precio"]= $precios[$x]["precio"];

 $_SESSION["carrito"]=$carrito;
 
?> 
    <html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
<title>Sistemas de ventas de tiquetes</title>
<link type="text/css" href="css/jquery-ui-numeric.css" rel="stylesheet"/>
<link type="text/css" href="css/venta.css" rel="stylesheet"/>
<link type="text/css" href="css/general.css" rel="stylesheet"/>
<link type="text/css" href="css/jquery-ui-1.11.4.custom/jquery-ui.css" rel="stylesheet"/>
<script type="text/javascript" src="js/sfunciones.js"></script>
<script type="text/javascript" src="js/venta.js"></script>
<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
<script type="text/javascript" src="js/jquery-ui-1.8.13.custom.min.js"></script>
<script type="text/javascript" src="js/jquery.ui.datepicker-es.js"></script>
<script type="text/javascript" src="js/jquery-ui-numeric.js"></script>
<script type="text/javascript" src="js/jquery-ui-numeric-min.js"></script>
<script type="text/javascript" src="js/jquery.timeentry-es.js"></script>
<script type="text/javascript" src="js/jquery.timeentry.min.js"></script>
<script type="text/javascript" src="js/jquery.timeentry.js"></script>
<script type="text/javascript">



$(document).ready(function() {
      $('#txtfecha').datepicker({
                        inline: true
                    });
      $("#txtfecha").datepicker($.datepicker.regional['es']);
      $('#txtcantidad').numeric({minValue:1,increment:1, format:"#,000" ,emptyValue: 0});
      
      $("a[rel='pop-up']").click(function () {
      	var caracteristicas = "height=700,width=800,scrollTo,resizable=1,scrollbars=1,location=0";
      	nueva=window.open(this.href, 'Popup', caracteristicas);
      	return false;
        });             
    }
    
);
        

function revisacheck(elcheck){
 if ($("#ckacepto").attr("checked")==true)
    $("#btpago").attr("disabled",false);
 else
    $("#btpago").attr("disabled",true); 

}

function borralinea(plinea){
    $("#txtaccion").val("R"+plinea);
    document.forms["formventa"].action='carrito.php';
    document.forms["formventa"].submit();
}


$(document).ready(function() {
// Tooltip only Text
$('.masterTooltip').hover(function(){
        // Hover over code
        var title = $(this).attr('title');
        $(this).data('tipText', title).removeAttr('title');
        $('<p class="tooltip"></p>')
        .text(title)
        .appendTo('body')
        .fadeIn('slow');
}, function() {
        // Hover out code
        $(this).attr('title', $(this).data('tipText'));
        $('.tooltip').remove();
}).mousemove(function(e) {
        var mousex = e.pageX + 20; //Get X coordinates
        var mousey = e.pageY + 10; //Get Y coordinates
        $('.tooltip')
        .css({ top: mousey, left: mousex })
});

dialog = $( "#dialog-form" ).dialog({
      autoOpen: false,
      height: "auto",
      width: 300,
      modal: true,
      buttons: {
        "Continuar": submitpago,
        Cancel: function() {
          dialog.dialog( "close" );
        }
      },
      close: function() {
      }
    });



});




function abredialogo(){
 $("#dialog-form").dialog("open");
}
</script>
</head>
<body >




<div style='width:100%;position:absolute;left:0;top:0;'>
<div id='cuerpo'>
<div id='divlogo'>
<div id="div_session_timeout" class="ui-state-highlight" style="float: right; width: 30%;  font-size: .8em; text-align: center;">
<input type="hidden" id="txthoraservidor" value ="<?php echo date('M j Y H:i:s', time() + 900); ?>" ></input>
   <script language="javascript" type="text/javascript">
      /* Visit http://www.yaldex.com/ for full source code and get more free JavaScript, CSS and DHTML scripts! */
      var dateStamp = new Date("<?php echo date('D M j Y H:i:s'); ?>"); // Obtener la fecha y hora actual del servidor en este formato: Sun May 23 2010 20:14:11
      var intStamp = Number(dateStamp); // Convertir a timestamp la fecha y hora actual del servidor
            window.onload=getTime;
   </script>
   <span id="session_timeout"></span>
</div>

<img src='img/logobuses.jpg'>
   <div id='divmensaje'>Ventas en l&iacute;nea</div>
</div>
<div id='divmenu'>
<div id="menu">
<ul>
    <li><a href="venta.php">Inicio</a></li>
    <li><a href="http://www.transportesjacoruta655.com/quienessomos.php" target="_blank">Nosotros</a></li>
    <li><a href="politica.php"  rel='pop-up' >Pol&iacute;ticas</a></li>
    <li><a href="http://www.transportesjacoruta655.com/contactenos.php" target="_blank">Contacto</a></li>
    <li><a href="ayuda.php" rel='pop-up'>Ayuda</a></li>
</ul>
</div>
</div>
	<form id='formventa' action='pago.php' method='post'>
    <input type='hidden' id='txtaccion' name='txtaccion'>
    
<div>

<div  class='divdatost2'>

<div class='divtarifas'>
<table >
<thead>
<tr><th colspan='2'>Tarifas</th></tr>
</thead>
<tbody>
<?php


for($x=0;$x<count($productos);$x++){
     echo "<tr><td>".$productos[$x]["nombre"]." </td>
	<td> ". number_format($productos[$x]["precio"])." Colones</td></tr>
	 "; } 
?>
</tbody>
</table>
</div>



<p><h1 class='bienvenida'> Bienvenidos a ventanilla en  l&iacute;nea  
para compra de tiquetes  </h1></p>
<br/><br/>
		<div id='divpaso3' >
			<div class='titulo'>
				 Paso 3: Resumen de la compra a realizar
			</div>
			<div class='contenido'>
      <span style='color:red;'>
         En caso de revisi&oacute;n, el nombre ser&aacute; muy importante para aclarar dudas. A ese correo le llegar&aacute;(n) el (los) comprobante(s) para su control y seguridad, as&iacute; como por si necesita reimprimir los tiquetes
       </span> <br>				
                <table>
                 <tr><td>
				
               <span style='color:red;' title='Campo obligatorio' class='masterTooltip'>*</span>Nombre </td>
                  <td><input type='text' id='txtnombre' name='txtnombre' style="width:300px;"  
                  value ='<?php echo $lnombre; ?>'></td>
                  </tr>
                  <tr>
                    <td> <span style='color:red;' title='Campo obligatorio' class='masterTooltip'>*</span>Correo </td>
                    <td><input type='text' id='txtcorreo' name ='txtcorreo' style="width:300px;"
                    value ='<?php echo $lcorreo; ?>'></td>
                  </tr>
                 <tr>
                    <td> <span style='color:red;' title='Campo obligatorio' class='masterTooltip'>*</span>Redigite el Correo </td>
                    <td><input type='text' id='txtcorreo2' name ='txtcorreo2' style="width:300px;"
                    value ='<?php echo $lcorreo2; ?>'></td>
                  </tr>

</table>
                <div style='display:inline-block;'>
                <div id='tablaprecios'>
					<table border='1px;'  class='tablapre' >
                    <thead>
                     <tr>
                     <th>Producto</th>
                     <th>Fecha</th>
                     <th>Hora</th>
                     <th>Sentados</th>
                     <th>De pie</th>
                     <th>Total</th>
                     <th> Cargo <br/>por Serv.</th>
                     <th>Total Final</th>
                     <th></th>
                     </tr>
                    </thead>
                    <tbody>
                      <?php
                        $totalventa=0 ;
                        $totalcomi =0;
                        $totalcantidad=0;
                        for($x=0;$x<count($carrito);$x++){
                            $total  = $carrito[$x]["cantidad"] * $carrito[$x]["precio"];
                            $total += $carrito[$x]["depie"] * $carrito[$x]["precio"];
                            $comi   = ($carrito[$x]["cantidad"]*$carrito[$x]["comision"]);
                            $comi  += ($carrito[$x]["depie"]*$carrito[$x]["comision"]);
                            $totalf = $total+$comi ;
                            $totalcantidad+=$carrito[$x]["depie"]+$carrito[$x]["cantidad"];
                            echo "<tr> ";
                            echo "<td>".$carrito[$x]["nomproducto"]." ".$carrito[$x]["nomruta"]. "</th>"; 
                            echo "<td>".$carrito[$x]["fecha"]."</td>";
                            echo "<td>".$carrito[$x]["hora"]."</td> ";
                            echo "<td>".$carrito[$x]["cantidad"]."</td>";
                            echo "<td>".$carrito[$x]["depie"]."</td>";
                            echo "<td class='monto'>".number_format($total)."</td> ";
                            echo "<td class='monto masterTooltip' 
                            title='".number_format( $carrito[$x]["comision"])." x ".number_format($carrito[$x]["depie"]+$carrito[$x]["cantidad"]) ." tiquetes '
                            >".number_format( ($carrito[$x]["comision"]*($carrito[$x]["depie"]+$carrito[$x]["cantidad"])) )."</td> ";
                            echo "<td class='monto'>".number_format($totalf)."</td>";
                            echo "<td><a href='#' onclick='borralinea(".$x.");' > Eliminar</a></td> "; 
                            $totalventa=$totalventa+$total; 
                            $totalcomi=$totalcomi + $comi;
                        }
                      ?>
                    </tbody>
					</table>
                    
                    <div style='float:right;'>
                    <table  id='tablatotales' >
                       <tr><td> Total tiquetes (<?php echo  $totalcantidad;?>)</td><td class='monto'><?php echo number_format($totalventa); ?> Colones </td> </tr>
                       <tr 
                       title="Se refiere al costo por administrar la Venta en L&iacute;nea y la comisi&oacute;n bancaria, por parte de Rialze Ltda."
                       class="masterTooltip"
                         ><td> Cargo por servicios (<a href='http://www.rialze.com' target='_blank' >Rialze</a>)</td><td class='monto'><?php echo number_format($totalcomi); ?>  Colones</td> </tr>
                       <tr><td> Total a cancelar</td><td class='monto'><?php echo number_format($totalventa+$totalcomi); ?> Colones </td> </tr>
                    </table>
				     </div>
                     </div>
				</div >
			</div>
            <div class='botones'>
                  <h3> Antes de continuar con el pago debe aceptar las 
                    <a href='politica.php' rel='pop-up' >políticas de venta</a> 
                    <input type='checkbox'  id='ckacepto'  onclick='revisacheck(this);'> Acepto</input>
                    </h3>
                   
					<table width="100%">
					<tr>
						<td align='left'>
							<input type='button' 
                            class='masterTooltip'
                            title='Con esta opción podrá devolverse al paso # 1 y agregar más tiquetes al carrito de compras, para otros días, horarios o viajes en una sola transacción';
                            value='Seguir comprando' onClick="seguircomprando();">
						</td>
						<td>
						</td>
						<td align='right'>
							<input type='button' id='btpago' 
                                                        value='Paso 4: Continuar con el pago' disabled onclick='abredialogo();'>
						</td>
					</tr>
					</table>
				</div>
		</div>
    </div>
    </div>
</form>
<div class="logotarjeta">
<table><tr><td><a href="https://usa.visa.com/personal/security/vbv/index.html?it=wb|/|Learn%20More"><img src="img/visa.jpg" alt="Verified by Visa" ></a>
</td>
<td width="20px">
&nbsp;
</td>
<td align="center" valign="center">
<a href="
http://www.mastercard.com/us/merchant/security/what_can_do/SecureCode/index.html
"><img src="img/mastercard.jpg" alt="Master Card Secure Code" >
learn more</a>
</td>
<td width="20px">
&nbsp;
</td>
<td>    
    <span id="siteseal"><script type="text/javascript" src="https://seal.godaddy.com/getSeal?sealID=G0NhU47Y09OVq0JstjoUyujj5ZGP5y3PzxSHAWh7vdCf3JaTXsOHOFUOl"></script></span>
</td></tr></table>
</div>
<div id='divpie'>
 Hecho por  <a href='http://www.rialze.com'>Rialze.Ltda</a>
</div> 

</div>
</div>
<div id="dialog-form" title="Revisi&oacute;n">
Usted est&aacute;  por comprar <span id='spancantidad' style='font-size:120%;'><?php echo  $totalcantidad;?> tiquetes </span> , 
a partir de este punto será redireccionado(a) al banco , una vez estando en la p&aacute;gina del banco 
no cierre su navegador o intente devolverse porque podría dejar su transacción incompleta.
</div>

</body>
</html>
