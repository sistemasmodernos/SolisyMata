<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8"/>
<title>Sistemas de ventas de tiquetes</title>
<link type="text/css" href="css/venta.css" rel="stylesheet"/>
<link type="text/css" href="css/general.css" rel="stylesheet"/>
<link type="text/css" href="css/ayuda.css" rel="stylesheet"/>
<style>
.ayumenu
{
	display:block;
	height:40px;
}
.ayumenu ul{
	margin:0;
	padding:0;
	list-style:none;
}
.ayumenu ul li{
	width:100px;
	height:20px;
	text-align:center;
	float:left;
	line-height:1.7;
}
.ayumenu ul li a{
	display:block;
	width:inherit;
	height:inherit;
	text-decoration:none;
	color: gray;
	font-weight: bold;
}
.ayumenu ul li a:visited{
	color: gray;
}

.ayumenu ul li a:hover{
	color:#FFF;
}
</style>
</head>
<body >
<div style='width:100%;position:absolute;left:0;top:0;'>
<div id='cuerpo'>
<div class="ayumenu titulo">
<ul>
<li><a href="#informacion">Proceso de compra</a></li>
<li><a href="#mapa">Mapa del Sitio</a></li>
<li><a href="#preguntas">Preguntas Frecuentes</a></li>
<li><a href="#pagar">Como Pagar</a></li>
<li><a href="#seguridad">Seguridad</a></li>
</ul>
</div>
<form id='formventa' action='pago.php' method='post'>
  
  <div  class='divdatosayuda'>

     <div >


<p style='text-align:justify'>
         <h1 id="informacion">Información del proceso de compra</h1>
              <div id='divpasos'>
                 <h3>1- Escoger la ruta</h3> 
                 <p>
                 Se refiere al sentido que viaja el bus sobre el cual desea comprar sus tiquetes<br/>
                 <br/>
                 </p> <img src='img/paso1.png'>
                 <h3>2- Información de la compra</h3>
                 <p>
                     Debe completar la información necesaria  para la compra de los tiquetes, si desea comprar tiquetes de diferente tipo o diferente horario debe agregar al carrito cada uno empezando del paso 1 cada vez
                   <br/>
                   Si escoge un horario que tiene la palabra EXTRA son buses extras que toman la ruta 27 (Autopista a Caldera) por lo que no hace las paradas regulares. Si la ruta es de San Jos&eacute; – Jac&oacute; la &uacute;nica parada de abordaje es el Mercado de la Cocacola y si es de Jac&oacute; – San Jos&eacute;, las paradas le saldrán habilitadas en la opci&oacute;n de escoger parada.
                 <br/>
                 </p>
                 <img src='img/paso2.png'>  
                    <h3>3- Revisar el carrito y aceptar la compra </h3>
                 <p>
                    En este paso encontrar&aacute; un resumen de todos los tiquetes que ha agregado al carrito.<br/>
                    <ul>
                    <li>Si ya tiene todos los tiquetes que desea comprar en su carrito, para finalizar la compra debe aceptar los pol&iacute;ticas de venta para continuar con el paso 4 dando click en el botón "Continuar con el Pago".</li>
                    <li>Si desea agregar m&aacute;s tiquetes al carrito seleccionar  el bot&oacute;n "Seguir Comprando" y volverá al paso 1 para seleccionar la ruta y su(s) nuevo(s) tiquete(s)</li>
                    <li>Si desea eliminar tiquetes del carrito, lo puede hacer desde la opción "Eliminar" en el tiquete que desea eliminar</li>
                    </ul>
                    <br/>
                 <br/>
                 </p>
                 <img src='img/paso3.png'>
                 <h3>4 - Impresión de tiquetes</h3>
                 <p>
                   Una vez completada la compra debe imprimir sus tiquetes, lo puede hacer desde aquí o desde el correo que llegará al correo que usted asoció
                   <br/>
                 <br/>
                 </p>
                 <img src='img/paso4.png'>
              </div>
       </p>
         <h1 id="mapa">Mapa del sitio</h1>
        <p style='text-align:justify'>
              <div id='divmapa'>
                <a href='venta.php'>Inicio</a> <br/>
                <div class='nodo'>
                       <a href='http://www.transportesjacoruta655.com/quienessomos.php'>Nosotros</a>
                </div>
                <div class='nodo'>
                       <a href="politica.php">Pol&iacute;ticas</a>
                </div>
                <div class='nodo'>
                       <a href="http://www.transportesjacoruta655.com/contactenos.php">Contacto</a>
                </div>
                <div class='nodo'>
                       <a href="ayuda.php">Ayuda</a>
                </div>
              </div>
       </p>
         <h1 id="preguntas">Preguntas frecuentes</h1>
       <p style='text-align:justify'>
              <h2>1. ¿Cu&aacute;ntos tiquetes puedo comprar a la vez ?</h2>
                R\  Puede comprar un máximo de 10 por transacci&oacute;n <br/>
              <h2>2. ¿Qu&eacute; debo presentar a la hora de abordar el bus? </h2>
                R\ Debe presentar copia impresa de los tiquetes 
              <h2>3. ¿C&oacute;mo saber que mi compra se realizó correctamente? </h2>
               R\  Cuando en la pantalla se le desplega la imagen del (los) tiquete(s) con el n&uacute;mero correspondiente entonces su compra se realiz&oacute; correctamente, ademas recibir&aacute; un correo con su(s) tiquete(s) comprado(s). Tambi&eacute;n puede llamar al 2290-2922 para re-confirmarlo.
               <h2>4. ¿C&uacute;anto tiempo tengo para realizar la compra? </h2>
               R\  Los tiquetes que vaya agregando al carrito se mantendrán ahí por  un m&aacute;ximo de 15 minutos, pero cada vez que usted cambia de p&aacute;gina entre pasos, su contador de tiempo regresa a 15 obteniendo nuevamente los 15 minutos de tiempo. Cabe resaltar que 
               los asientos NO estarán reservados hasta que inicie el proceso de pago por lo que si usted dura mucho en la transacción y existe poco espacio es posible que otro comprador obtenga el espacio primero.
               <h2>5. ¿Qu&eacute; son los cargos por servicio (Rialze)? </h2>
               R\  Es el importe que le cobra la empresa Rialze Ltda. por brindarle la opción de asegurar y comprar su tiquete (y espacio), sin necesidad de trasladarse a comprarlo en las ventanillas habituales.
       </p>
       <p style='text-align:justify'>
         <h1 id="pagar">Como pagar</h1>
                El pago se realizar&aacute; por medio de la interfaz del Banco Nacional de Costa Rica  la cual asegura que el cargo a su tarjeta se hará por el monto correcto y de una forma segura.<br/>
                En esta interfaz puede utilizar los siguientes emisores de tarjetas:<br/>
                
       </p>
       <p style='text-align:justify'><img src="img/CreditCardLogo.jpg" width="306" height="96" alt="Tarjetas de Crédito Aceptadas">
         <h1 id="seguridad">Seguridad</h1>
             Para mayor seguridad usted puede verificar la autenticidad de nuestro sitio dando click al candado junto a la URL en su navegador, ah&iacute; se deber&aacute;n ver los datos tal y como se muestran en la imagen:
            <img src='img/certificado.png'>  
       </p>

	 </div>
  </div>
</form>
<div id='divpie'>
  Hecho por  <a href='http://www.rialze.com' target='_blank'>Rialze.Ltda</a>
</div> 

</div>
</div>
</body>
</html>