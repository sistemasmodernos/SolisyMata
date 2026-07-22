<?php 

class oventa{
 var $idventa;
 var $factura;
 var $fecha;
 var $ip;
 var $cantidad;
 var $fechaapro;
 var $numtar;
 var $ultimosdig;
 var $idcliente ;
 var $aprobacion; 
 var $montototal;
 var $nombre;
 var $correo;
 var $tiquetes=array();
 var $razon;
 function crear(){
     $this->factura="";
     $elsql="";
     $link= new mimysql();     
     $link->bdAbreTran();
     $comibanco = 0;
     $comirialze=0;
     if(count($this->tiquetes)>0){
         $comibanco = $this->tiquetes[0]->comibanco;
         $comirialze  = $this->tiquetes[0]->comirialze;
     }
    
     $elsql=sprintf("insert into venta (factura,fecha,ip,cantidad,fechaapro,numtar,
           ultimosdig,idcliente,montototal,numsession,nombre,correo,comibanco,comirialzeext) 
             values ('%s', '%s','%s',%d,'%s','%s','%s',%d,%f,'%s' ,'%s' ,'%s' ,%f,%f)
            ",
            $this->factura,
            $this->fecha,
            $this->ip,
            $this->cantidad,
            $this->fechaapro,
            $this->numtar,
            $this->ultimosdig,
            $this->idcliente,
            $this->montototal,
            session_id(),
            $this->nombre,
            $this->correo,
            $comibanco,
            $comirialze
            );
      $link->bdEjecutar($elsql);
      $this->idventa = $link->bdUltimoId();
      for($x=0;$x<count($this->tiquetes);$x++){
          $elsql=sprintf("insert into dventa (idventa,idtiquete,monto,asiento
          ,fechaviaje,hora,idviaje,idruta,ruta,comision,idproducto,producto,factura,comirialze,comibanco ) 
          values (%d,%d,%f,%d,'%s','%s',%d,%d,'%s',%f,%d,'%s','%s',%f,%f) ",
          $this->idventa,
          $this->tiquetes[$x]->idtiquete,
          $this->tiquetes[$x]->monto,
          $this->tiquetes[$x]->asiento,
          $this->tiquetes[$x]->fechaviaje,
          $this->tiquetes[$x]->hora,
          $this->tiquetes[$x]->idviaje,
          $this->tiquetes[$x]->idruta,
          $this->tiquetes[$x]->ruta,
          $this->tiquetes[$x]->comision,
          $this->tiquetes[$x]->idproducto,
          $this->tiquetes[$x]->producto,
          $this->tiquetes[$x]->factura,
          $this->tiquetes[$x]->comirialze,
          $this->tiquetes[$x]->comibanco
          );
          $link->bdEjecutar($elsql);
          $this->tiquetes[$x]->iddventa= $link->bdUltimoId();
          
  }
   return $this->idventa;
}

function cargar(){
    $elsql="select * from venta where idventa=".$this->idventa;
    $link= new mimysql();     
    $res =  $link->bdEjecutar($elsql) ; 
    if($link->bdCantLineas($res)>0)
           $linea = mysql_fetch_array($res); 
    else
          return false;
    $this->factura= $linea["factura"];
     $this->fecha = $linea["fecha"] ;
     $this->ip = $linea["ip"] ;
     $this->fechaapro= $linea["fechaapro"] ;
     $this->numtar = $linea["numtar"];
     $this->ultimosdig= $linea["ultimosdig"] ;
     $this->aprobacion= $linea["aprobacion"] ;
     $this->idcliente = $linea["idcliente"] ;
     $elsql = " select * from dventa where idventa=".$this->idventa." order by iddventa";
     $res=$link->bdEjecutar($elsql);
     while($linea =  mysql_fetch_array($res)){
         $lin = $this->agregaTiquete();
         $lin->iddventa = $linea["iddventa"] ;
         $lin->idtiquete = $linea["idtiquete"] ;
         $lin->monto = $linea["monto"] ;
         $lin->asiento = $linea["asiento"] ;
         $lin->fechaviaje = $linea["fechaviaje"] ;
         $lin->hora = $linea["hora"] ;
         $lin->idviaje=$linea["idviaje"] ;
         $lin->idruta=$linea["idruta"] ;
         $lin->ruta=$linea["ruta"] ;
         $lin->comision =  $linea["comision"] ;
         $lin->idproducto = $linea["idproducto"] ;
         $lin->producto = $linea["producto"] ;
         $lin->factura = $linea["factura"] ;
    }
}
function GuardaRespuesta($respuesta,$prazon){
     $link= new mimysql(); 
     $scanlin =$link->bdCantLineas($link->bdEjecutar("select idventa from respuesta where idventa=".$this->idventa));
     if($scanlin==0){
     $elsql=sprintf("insert into respuesta (idventa,fecha,matriz) values (%d,now(),'%s')",
     $this->idventa,$this->sqlClearText($respuesta)    );
     $link->bdEjecutar($elsql);
     $link->bdEjecutar("update venta set razon='".$prazon."' where idventa=".$this->idventa);
     }
}

function aplicaventa(){
   $link= new mimysql(); 
    
     $elsql="update cliente set consecutivo=consecutivo+1 where idcliente=".$this->idcliente;
     $link->bdEjecutar($elsql);
     $nuevafa  = $link->PrimerValorD("select consecutivo from cliente where idcliente=".$this->idcliente);
     
     $this->factura=str_pad($nuevafa, 7, "0", STR_PAD_LEFT);
   
   $elsql = sprintf("update venta set fechaapro='%s', 
      numtar='%s', 
      ultimosdig='%s',
      aprobacion='%s',
      montototal = %f,
      factura='%s'
      where idventa= %d ",
      $this->fechaapro,
      $this->numtar,
      $this->ultimosdig,
      $this->aprobacion,
      $this->montototal,
      $this->factura,
      $this->idventa ) ; 
   
    $link->bdEjecutar($elsql);
    //var_dump($this) ; 
    for($x=0;$x<count($this->tiquetes);$x++){
        $elsql=sprintf("update dventa set asiento=%d, factura='%s'
        where iddventa= %d",
        $this->tiquetes[$x]->asiento ,
        $this->tiquetes[$x]->factura,
        $this->tiquetes[$x]->iddventa);
         $link->bdEjecutar($elsql);   
    }
         
}


function agregaTiquete(){
   $tiq= new doventa();    
   array_push($this->tiquetes,$tiq);
   return $tiq;
}

function comprobante(){
$cmd="<div class='divtiq'>";
$cmd.=" Rialze LTDA <br/>
Ced. 3-102-620663<br/>
Tel (506) 2237-8477<br/>
www.rialze.com<br/>
<br/>
Factura : ".$this->factura."<br/>
Fecha    : ".$this->fechaapro."<br/>
--------------------------------------------<br/>
Detalle<br/>
--------------------------------------------<br/>
";
$total=0;
$can=0;
    for($x=0;$x<count($this->tiquetes);$x++){
        $cmd.="Tiquete ".$this->tiquetes[$x]->factura." cargo ".number_format($this->tiquetes[$x]->comision,2)." colones<br/>";
        $total=$total+$this->tiquetes[$x]->comision;
        $can++;
    }
$cmd.="--------------------------------------------<br/>
Total cargos por servicios de ".$can." tiquetes: ".number_format($total,2)." colones <br/><br/>" ;
$cmd.="Autorizada mediante Oficio # 0553 del 26/nov/2001 de la DGTD ";
$cmd.="</div>";
return $cmd;
}

function sqlClearText($sqltext){
 $nopermitidos = array("'",'\\','<','>',"\"",";"); 
 $mensaje = str_replace($nopermitidos, "", $sqltext); 
 return $mensaje; 
 //return addcslashes(mysql_real_escape_string($sqltext),'%_');
}

}



?>