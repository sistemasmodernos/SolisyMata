<?php
 

    ini_set("session.cookie_lifetime",900);
    ini_set("session.gc_maxlifetime", 900);
    session_start();
     include_once('lib/puerta1.php');
     include_once('lib/utiles.php');
     include_once('lib/cliente.php');    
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

     $respa=$puer-> Paradas();

?> 
    <html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1"/> <!--320-->
<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
<title>Sistemas de ventas de tiquetes</title>
<link type="text/css" href="css/redmond/jquery-ui-1.8.13.custom.css" rel="stylesheet"/>
<link type="text/css" href="css/jquery-ui-numeric.css" rel="stylesheet"/>
<link type="text/css" href="css/venta.css" rel="stylesheet"/>
<link type="text/css" href="css/general.css" rel="stylesheet"/>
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
<script type="text/javascript" src="js/jquery.omniwindow.js"></script>
<script type="text/javascript">


$(document).ready(function() {

	$("a[rel='pop-up']").click(function () {
      	var caracteristicas = "height=700,width=800,scrollTo,resizable=1,scrollbars=1,location=0";
      	nueva=window.open(this.href, 'Popup', caracteristicas);
      	return false;
      });

        $('#txtfecha').datepicker({
                        inline: true
                    });
         $("#txtfecha").datepicker($.datepicker.regional['es']);
          $('#txtfechanac').datepicker({
                        inline: true
                    });
            $("#txtfechanac").datepicker($.datepicker.regional['es']);            
       //      $('#txtcantidad').numeric({minValue:0,increment:1, format:"#,000" ,emptyValue: 0});
       //      $('#txtdepie').numeric({minValue:0,increment:1, format:"#,000" ,emptyValue: 0});
       
        });
        
function inicializa(){
        cambiaruta('1');
   //     cambiadia();
}

function cambiaruta(valor){
   /*     switch(valor){
            <?php 
               for($x=0;$x<count($rutas);$x++){        
                 echo " case '".$rutas[$x]["idruta"]. "':
                 $('#cbparada').val(".$rutas[$x]["idparada1"].") 
                    break; \n";
                }
            ?>
       }
     */  
   $("#lbruta").html($('#cbruta:checked').next('label:first').html());
   cambiadia();
}

function habilitaparada(){
    //aqui se crea un array con las paradas que se deben bloquear si es un extra
    var noparada= ['0' <?php

          for($x=0;$x<count($respa);$x++) 
                if($respa[$x]["noextra"]=="1")
                   echo ",'".$respa[$x]["idparada"]."'" ;
    ?>] ;
    
      
    // primero habilito todas 
 $("#cbparada option").each(function(){
               $(this).attr('disabled',false);
               $(this).removeAttr('style');
       });    
    // luego deshabilito las que no   
 var lahora;
 var laruta;
  lahora = $('#cbhora option:selected').text();
  laruta=$('#cbruta:checked').val();
  if(lahora.indexOf('EXTRA')!= -1){    
      $("#cbparada option").each(function(){
            if(noparada.indexOf($(this).attr('value'))!=-1)
               $(this).attr('disabled',true);
        });
}
      $("#cbparada option").each(function(){
            if($(this).attr('data-simidruta')!=laruta){
               $(this).attr('style','display:none');
                 $(this).attr('disabled',true);
            }
       });
if($("#cbruta:checked").val()==1){
    $("#cbparada option[value='2']").attr('disabled',true);
    $("#cbparada option[value='1']").attr("style",'color:blue;font-weight:bold;');
    $("#cbparada option[value='2']").removeAttr("style");
    }
if($("#cbruta:checked").val()==2){
    $("#cbparada option[value='1']").attr('disabled',true);
    $("#cbparada option[value='2']").attr("style",'color:blue;font-weight:bold;');
    $("#cbparada option[value='1']").removeAttr("style");
}
  
  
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
inicializa();
});
</script>

</script>
</head>
<body onload='inicializa();'>
<div class="ow-overlay ow-closed"></div> 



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

   <img src='img/logobuses.jpg' style='width:320;'>
   <div id='divmensaje'>Ventas en l&iacute;nea</div>
</div>
<div id='divmenu'>
<div id="menu">
<ul>
    <li><a href="venta.php" >Inicio</a></li>
    <li><a href="http://www.transportesjacoruta655.com/quienessomos.php" target="_blank">Nosotros</a></li>
    <li><a href="politica.php" rel='pop-up' >Pol&iacute;ticas</a></li>
    <li><a href="http://www.transportesjacoruta655.com/contactenos.php" target="_blank">Contacto</a></li>
    <li><a href="ayuda.php" rel='pop-up' >Ayuda</a></li>
</ul>
</div>
</div>
<form id='formventa' action='carrito.php' method='post'>
    
    
<input type='hidden' id='txtaccion' name='txtaccion'> 
<input type='hidden' id='txtnomruta' name='txtnomruta'>
<input type='hidden' id='txtnomproducto' name='txtnomproducto' >
<input type='hidden' id='txtnomparada' name='txtnomparada'>
<input type='hidden' id='txthora' name='txthora'> 
<input type='hidden' id='txtram' name='txtram'>


<div>


<div  class='divdatost'>

<h1 class='bienvenida'> Bienvenidos a ventanilla en  l&iacute;nea  
para compra de tiquetes  </h1>

<div id='divpaso1'>
			<div class='titulo'>
				 Paso 1: Escoger la Ruta
			</div>
			<div class='contenido'>
				<table>
				<tr>
					<td>
						 Ruta: 
					</td>
					<td style='font-size:130%;font-weight:bold'>
		
							<?php
               for($x=0;$x<count($rutas);$x++){
                   echo "<input  type='radio' name='cbruta' id='cbruta'  onclick='cambiaruta();'  value='".$rutas[$x]["idruta"]."' style='margin:10px;'>";
                   echo "<label for='cbruta'>".$rutas[$x]["nombre"]."</label><br/>";
        
               } ?>
						</select>
					</td>
				</tr>
				</table>
			</div>
			<div class='botones'>
				<table width="100%">
				<tr>
					<td align="right">
						<input type='button' value='Continuar' onclick='pasos(2);'>
					</td>
				</tr>
				</table>
			</div>
		</div>
		<div id='divpaso2' style='display:none;'>
			<div class='titulo'>
				 Paso 2: Datos de la compra
			</div>
			<div class='contenido'>
				<table style='width:100%;'>
                <tr>
                  <td>Ruta</td>
                  <td><span id='lbruta'><?php echo $rutas[0]["nombre"]; ?></span> </td>
                </tr>
				<tr>
					<td>
						 Seleccion el d&iacute;a en que desea viajar
					</td>
					<td>
						<input type='text' name='txtfecha' 
                           class="masterTooltip" title='Click para desplegar calendario' 
                           id='txtfecha'  style="width:100px;" 
                           onchange='cambiadia();' value = '<?php echo date("d/m/Y"); ?>' >
					</td>
				</tr>
				<tr>
					<td>
						 Seleccione la hora de salida del autobus
					</td>
					<td>
						<select name='cbhora' id='cbhora' onchange='cambiahora();'>
						</select>
					</td>
				</tr>
				<tr>
					<td>
						 Cantidad de personas</br> que tomar&aacute;n el autobus sentadas
					</td>
					<td>
						<input type='number' min="0" max="10" name='txtcantidad' id='txtcantidad'  value='1'> (disponibles <div id='divdisponible' class='blink'> 50</div> )
					</td>
				</tr>
				<tr id='trDP' >
					<td>
						 Cantidad de personas</br> que tomar&aacute;n el autobus de pie
					</td>
					<td>
						<input type='number' min="0" max="10" name='txtdepie' id='txtdepie'  value='0'> (disponibles <div id='divdisponibleDP' class='blinkDP'> 10</div> )
					</td>
				</tr>
				<tr>
					<td>
						 Parada donde usted(es) abordar&aacute;(n) el autobus
					</td>
					<td>
						<select id='cbparada' name='cbparada'>
                         <option value='NO'  selected> ..escoja la parada</option>
							<?php
                              $respa=$puer-> Paradas();
                              for($x=0;$x<count($respa);$x++) 
                              {
                                  echo "<option value='".$respa[$x]["idparada"]."'    data-simidruta='".$respa[$x]["idruta"]."'  >".$respa[$x]["nombre"]." </option> ";
                                } ?>
						</select>
					</td>
				</tr>
				<tr>
					<td>
						 Tipo de tiquete que va a utilizar
					</td>
					<td>
						<select id='cbproducto' name='cbproducto' onchange='cambiaproducto();'>
							<?php
                              $res=$puer-> Productos();
                              for($x=0;$x<count($res);$x++) 
                              { 
                                echo "<option value='".$res[$x]["idproducto"]."'  ";
                                if($res[$x]["idproducto"]=="1")
                                  echo "selected "; 
                                echo ">".$res[$x]["nombre"]."</option> ";
                                } ?>
						</select>
					</td>
				</tr>  
                <tr id='trcedula' style='display:none;'>
                   <td>C&eacute;dula del adulto mayor</td>
                   <td> <input type='text' id='txtcedula' name='txtcedula'> </td>
                </tr>
                <tr id='tradulto' style='display:none;'>
                   <td>Nombre del adulto mayor</td>
                   <td> <input type='text' id='txtadulto' name='txtadulto'> </td>
                </tr>
                <tr id='trfecha' style='display:none;'>
                   <td>Fecha de nacimiento del adulto mayor</td>
                   <td> <input type='text' id='txtfechanac' name='txtfechanac'  style="width:100px;" value='<?php echo date("d/m/Y",mktime(0, 0, 0, date("m"),   date("d"),   date("Y")-65)); ?>'> </td>
                </tr>
                
                
				</table>
			</div>
			<div class='botones'>
				<table width="100%">
				<tr>
					<td align='left'>
						<input type='button' value='Anterior' onclick='pasos(1);'>
					</td>
					<td>
					</td>
					<td align='right'>
						<input type='button' value='Agregar a la lista de compra' onclick='pasos(3);'>
					</td>
				</tr>
				</table>
			</div>
		</div>

    </div>
    <div class='divtarifas'>
<table >
<thead>
<tr><th colspan='2'>Tarifas</th></tr>
</thead>
<tbody>
<?php


for($x=0;$x<count($productos);$x++){
     echo "<tr><td style='width:108px;'>".$productos[$x]["nombre"]."</td>
	<td> ". number_format($productos[$x]["precio"])." Colones</td></tr>
	 "; } 
?>
</tbody>
</table>

<table id='tablacarrito' >
<thead>
<tr><th colspan='2'>Carrito</th></tr>
</thead>
<tbody>
<tr>
<?php
  if(count($carrito)==0)
    echo "<td colspan='2'>vac&iacute;o</td>";
  else{
     $total=0 ;
     $cant=0;
     for($x=0;$x<count($carrito);$x++){
          $total += $carrito[$x]["cantidad"] * $carrito[$x]["precio"];
          $total += $carrito[$x]["cantidad"]*$carrito[$x]["comision"];
          $cant += $carrito[$x]["cantidad"] ;
     }
     echo"<td><span id='spotrosven'> ".$cant."</span> Tiquetes <br/>
     <a href='carrito.php' class='masterTooltip' title='Entre aqu&iacute; para ver el detalle de lo ingresado, 
         tambi&eacute;n podr&aacute; hacer su pago'>ver detalle  </a> </td> 
    <td> ". number_format($total). " Colones</td> "; 
 }
?>
</tr>
</tbody>
</table>
<div id='div-mensaje-parada'>
   Atención!!  los horarios extras toman la ruta 27 (Autopista a Caldera)  por lo que no hace las paradas regulares
</div>

</div>
    </div>
<div id='divcondi'>
<p style='padding:20px;'>
Algunas consideraciones: <br/>
1.<span style='color:red'> Es muy importante que indique la parada donde abordar&aacute; porque el autobus solo se detendr&aacute; en las paradas donde el sistema le indique</span><br/>
2. Los montos son expresados en colones de Costa Rica.<br/>
3. Despu&eacute;s de 15 minutos de inactividad el carrito se limpiar&aacute; solo<br/>
4. No podrá comprar tiquetes de viajes con menos de 20 minutos de antelaci&oacute;n por lo que no se presentar&aacute;n en la pantalla<br/>
5. Su asiento se reservar&aacute; al inicio del proceso de compra y se confirmar&aacute; luego de la verificaci&oacute;n de pago por parte del Banco.<br/>
6. Para los tiquetes de adulto mayor es obligatorio la presentaci&oacute;n de la c&eacute;dula de identidad al momento de abordar el bus.<br/>
7. El tiquete comprado desde este sitio no es revendible.<br/>
<?php $estoesloqueestabaantes = "8. Recuerde llevar sus tiquetes impresos, es obligatorio para abordar el bus." ?>
<span class="mensajeamarillo">8. A partir del 1 de junio del 2015 NO ES OBLIGATORIO presentar sus tiquetes impresos, puede presentar el correo que se le envió de manera digital.</span>
</p>    
</div>
    
</form>

<div class="logotarjeta">
<div style='display:inline-block;margin:5px;height:120px;'>
<a href="https://usa.visa.com/personal/security/vbv/index.html?it=wb|/|Learn%20More">
<img src="img/visa.jpg" alt="Verified by Visa" >
</a>
</div>
<div style='display:inline-block;margin:5px;height:120px;'>
<a href="http://www.mastercard.com/us/merchant/security/what_can_do/SecureCode/index.html">
  <img src="img/mastercard.jpg" alt="Master Card Secure Code" >
  <p>learn more</p>
</a>

</div>
<div style='display:inline-block;margin:5px;height:120px;'>
    <span id="siteseal"><script type="text/javascript" src="https://seal.godaddy.com/getSeal?sealID=G0NhU47Y09OVq0JstjoUyujj5ZGP5y3PzxSHAWh7vdCf3JaTXsOHOFUOl"></script></span>
</div>


</div>
<div id='divpie'>
 Hecho por  <a href='http://www.rialze.com' target='_blank'>Rialze.Ltda</a>
</div> 

</div>
</div>
<div class="modal ow-closed">
  <div id="mensajetiempo">Su tiempo está apunto de vencer </div>
  <p style="text-align:center;padding-top:20px;">
       <input type="button" id="btseguircomprando"   value="Seguir comprando"</input>
  </p>
</div>
</body>
</html>

