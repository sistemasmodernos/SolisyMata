<?php
function inicio($pantalla){
    session_cache_expire(600*3);
    session_start();
    if(!SesionActiva())
       echo "<script> location.href='login.php?type=nologin&lurl=".$pantalla.".php'; </script> ";
/*    if(!isset($pantalla) || ($pantalla!="sinpermiso" && !ObjetoValido($pantalla)))
       echo "<script> location.href='sinpermiso.php'; </script> ";
*/
//   AutorizarSesion("tommy","4321");
    error_reporting(E_ALL);
   ini_set('error_reporting', E_ALL);
   ini_set('display_errors','On');
    $_SESSION["parametros"]["mensaje_error"]=""  ;
}
include_once('lib/nucleo.php');

function Encabezado(){
 echo "<div class='header_detail' ></div>";
  echo "<div id='encabezado' class='header'>
              <div class='titulo'> Administraci&oacute;n de tiquetes en l&iacute;nea <span class='titulo_2'>Simosa</span></div>
              <div class='user'>
               <div class='name'>Nombre de usuario registrado:</div> 
               <div class='usuario'> " . $_SESSION["parametros"]["nombreusuario"] ."</div>
            </div></div>";
}
function Pie(){
     
    echo "<div id='pie' class='footer'>
<a href='www.simosa.com'><img src='images/logo.jpg' width='199' height='46'>
</a></div>";
}
function Menu(){
    echo "<div id='menu' class='menu'>
      <ul>
        <li class='inicio'><a href='index.php'>Inicio</a></li>
        <li><div class='mantenimiento'><a href='#'>MANTENIMIENTO</a></div>
            <ul class='mantenimiento2'>
                <li><a href='manperfil.php'>Perfiles</a></li>
                <li><a href='manusuario.php'>Usuarios</a></li>
                <li><a href='parametros.php'>Parametros</a></li>
            </ul>
        </li>

        <li> <div class='procesos'><a href='#'>PROCESOS</a></div>
            <ul class='procesos2'>
                <li><a href='cierrevta.php'>Cierre </a></li>
                <li><a href='constiquete.php'>Consulta de ventas</a></li>
                <li><a href='indicador.php'>Indicadores</a></li>        
            </ul>
        </li>
        <li><div class= 'reporte'><a href='#'>REPORTE</a></div>
            <ul class='reporte2'>
                <li><a href='reptransf.php'>Liquidaci&oacute;n del Banco</a></li>
                <li><a href='constabla.php'>Estad&iacute;sticas</a></li>
                <li><a href='consabajo.php'>Estad&iacute;sticas Abajo</a></li>
                <li><a href='consabanual.php'>Estad&iacute;sticas Anuales</a></li>
            </ul>
        </li>
        <li class='contrasena'><a href='cambiacla.php'>Cambio de contrase&ntilde;a</a></li>
        <li class='permisos'><a href='segu.php'>Asignaci&oacute;n de permisos</a></li>
        <li><a href='login.php?type=salir' onMouseOut='MM_swapImgRestore()' onMouseOver='MM_swapImage('Salir','','images/salir_2.jpg',1)'><img src='images/salir_1.jpg' name= 'Salir' width='118' height='33' border='0' ></a></li>

      </ul>
    </div>";
	
	//<li><a href='lconsetiq.php'>Consecutivo de tiquetes</a></li>
    //<li><a href='vtastipo.php'>Ventas por tipo</a></li>
    //<li><a href='vtaruta.php'>Ventas por viaje</a></li>

	
}
function PasaHtml($cadena){
    $cadena=str_replace("\n","<br/>",$cadena);
    $cadena=str_replace("á","&aacute;",$cadena);
    $cadena=str_replace("é","&eacute;",$cadena);
    $cadena=str_replace("í","&iacute;",$cadena);
    $cadena=str_replace("ó","&oacute;",$cadena);
    $cadena=str_replace("ú","&uacute;",$cadena);
    $cadena=str_replace("ñ","&ntilde;",$cadena);
    return $cadena;
}
?>
