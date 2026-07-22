<?php

/* Parametro de cual es el código del cliente accesado desde esta web */
$gidcliente=1 ;


if(!isset($rutapri))
  $rutapri='';
include_once($rutapri.'lib/usuario.php');
include_once($rutapri.'lib/mysql.php');
include_once($rutapri.'lib/bitacora.php');
include_once($rutapri.'lib/simerror.php');
include_once($rutapri.'lib/perfil.php');
include_once($rutapri.'lib/seguridad.php');
include_once($rutapri.'lib/parametro.php');
include_once($rutapri.'lib/estadistica.php');
include_once($rutapri.'lib/utiles.php');
include_once($rutapri.'lib/cierrevta.php');

/*Esta biblioteca se encarga de utlizar los objetos 
Ningun objeto debería ser utilizado por otra capa
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
*/ 


function Mantenimiento($objeto,$parametros,$opcion){
    $ob = new $objeto();
    $bit=NuevaBitacora();
    $retorno = null;
    if ($ob->CargarArreglo($parametros,$opcion)){
    $ob->HeredaBitacora($bit);        
    	switch($opcion) {
   		/* 1: Agregar un registo
   		   2: Modificar un registro
   		   3: Borrar un registro
    		 */
    		case 1: $retorno = $ob->Guardar(null) > 0;
    		        break;
    		case 2: $retorno = $ob->Guardar(null) > 0;
    		        break;
    		case 3: $retorno = $ob->Borrar();
    		        break;
    	}
    }
 

       
    return $retorno;
}

function ListaMantenimiento($objeto,$filtro,$paginacion){
    $ob = new $objeto();
    $result=$ob->Listar($filtro,$paginacion);
    $kk=ResultArray($result);
    return $kk;
}

function Paginas($objeto,$filtro){
    $ob = new $objeto();
    $result=$ob->Cantidad($filtro);
    return $result;
}



function ListaActivos($objeto,$filtro){
    $ob = new $objeto();
    $result=$ob->ListarActivos($filtro);
    $kk=ResultArray($result);
    return $kk;
}

function ArrayMantenimiento($objeto,$idobjeto){
    
}







//funciones generales
function CapturaUsuario(){
    if(!isset($_SESSION["idusuario"])){
      return null;
      }
    $usuario = new Usuario();
    $usuario->idUsuario = $_SESSION["idusuario"];
    
    return $usuario;
}

function NuevaBitacora(){
        $bit = new Bitacora();
    $bit->nivel=1;
    $usu = CapturaUsuario();
    $bit->usuario=$usu;
    $bit->idPadre=0;
    return $bit;
}
function Bitacorizar($detalle){
    $bit=NuevaBitacora();
    if($bit->usuario==null)
      $bit->usuario=CapturaUsuario();
    $bit->Bitacorizar($detalle);
}

function AutorizarSesion($pusername,$pass){
    $usuario= new Usuario();
    $res=$usuario->AutorizarSesion($pusername,$pass,session_id(), $_SERVER['REMOTE_ADDR']);
    if($res>0){
       $_SESSION["idusuario"]=$res;
       //Corregir esto
       $_SESSION["estaciondefault"]=1;
       }
     return $res;  
}
function SesionActiva(){
    $usuario=CapturaUsuario();
    if($usuario==null)
      return false;
    return $usuario->SesionActiva(session_id());
}

function FechatoNatural($pfecha){
    $ar=explode("-",$pfecha);
    return $ar[2] ."/" . $ar[1] . "/" . $ar[0];
}

function ResultArray($result){
    $res = array();
    while($rows = mysql_fetch_array($result))
        array_push($res,$rows);
    return $res;    
}

function ElevaError($ex){
    $_SESSION["parametros"]["mensaje_error"] = $ex->getMessage();
}


function DatosDefault($pruta,$pestacion){
     $usu =CapturaUsuario();
      $res = array();
     
     return $res;
}



function CambiaClave($passant,$passnuevo){
    $us = new Usuario();
    $us->HeredaBitacora(NuevaBitacora());
    $res=$us->VerificaUsuario(sqlClearText($_SESSION["parametros"]["nombreusuario"]),sqlClearText($passant));
    
    if($res>0){
         $us->idUsuario=$res;
         $us->Cargar();
         $cam=$us->CambiarClave(sqlClearText($passnuevo));
         if($cam)
           return "La contrase&ntilde;a se actualiz&oacute; correctamente";
        else
          return "Ocurri&oacute; un problema al actualizar la contrase&ntilde;a";
    }
    else
      return "La contrase&ntilde;a anterior no es la correcta";

}


function ObjetoValido($pobjeto){
    $seg= new Seguridad();
    $bit=NuevaBitacora();
    $bit->usuario->Cargar();
   // echo "Objeto valido ".$pobjeto." usuario ".$bit->usuario->perfil->idPerfil;
    $res2=$seg->ObjetoValido($pobjeto,$bit->usuario->perfil->idPerfil);
    return $res2;
    
}

function DevObjetos($pidusuario){
    $seg= new Seguridad();
    $bit=NuevaBitacora();
    if($pidusuario)
      $pidusuario=$bit->usuario->idUsuario;
    $res=$seg->DevObjetos($pidusuario);
    return ResultArray($res);
}

function TodosObjetos($pidperfil){
        $seg= new Seguridad();
        if($pidperfil==null){
             $bit=NuevaBitacora();
             $bit->usuario->Cargar();
             $pidperfil=$bit->usuario->idUsuario->perfil->idPerfil;
        }
        
        $res=$seg->TodosObjetos($pidperfil);
        return ResultArray($res);
}
function MarcarObjeto($pidperfil,$pidobjeto,$pvalor){
    
    $seg= new Seguridad();
    $bit=NuevaBitacora();
    $seg->HeredaBitacora($bit);
    $res=$seg->MarcarObjeto($pidperfil,$pidobjeto,$pvalor);
    return $res;

}




function DevParametro($pnombre,$ptipo){
    $par1= new Parametro();
    return $par1->Retorna($pnombre,$ptipo);
}
function CambiaParametro($pnombre,$ptipo,$pvalor){
    $par1= new Parametro();
     $bit=NuevaBitacora();
     $par1->HeredaBitacora($bit);
    $par1->Establece($pnombre,$ptipo,$pvalor);
    return true;
}

function indicador(){
     $esta = new Estadistica();
     $result= $esta->indicador();
     return ResultArray($result);
}

function visitasVentas(){
     $esta = new Estadistica();
     $result= $esta->visitasVentas();
     return ResultArray($result);
  
}

function ventas($pfechai,$pfechaf,$pcierre){
     $esta = new Estadistica();
     $result= $esta->ventas($pfechai,$pfechaf,$pcierre);
     return ResultArray($result);
  
}

function ventasCierre($pfecha,$pidcierre){
    $cie = new Cierrevta();
    $cie->idcierre = $pidcierre;
    $cie->fecha = $pfecha;
    $result = $cie->devFacturas(devCliente());
     return ResultArray($result);
}
function cerrar($pfecha){
    $cie = new Cierrevta();
    $cie->idcierre = 0;
    $cie->fecha = $pfecha;
    $result = $cie->cerrar(devCliente());
    return $result;
}



function devCliente(){
     return 1;
}




?>
