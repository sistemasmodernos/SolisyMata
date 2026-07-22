<?php

class Cierrevta {
    var $idcierre;
    var $fecha;
    var $totalvta;
    var $totalcomi;
    function __construct() {
         $this->idcierre=0;
         $this->fecha='';
         $this->totalvta=0;
         $this->totalcomi=0;
    }
    function devFacturas($pidclie){
          $sql=sprintf(" select v.ip,v.idventa,v.fecha,v.factura,v.nombre,v.correo,v.ultimosdig
       ,d.iddventa,d.factura as tiquete,d.fechaviaje,d.hora,d.comision,d.producto,d.asiento
       from venta v inner join dventa d on v.idventa=d.idventa
        where d.factura!=' '
        and v.fecha <='%s'  and v.idcierre=%d and v.idcliente=%d ",$this->fecha,$this->idcierre,$pidclie) ;
                $link= new mimysql();
       $res=$link->bdEjecutar($sql);
       return $res;     

    } 
     function cerrar($pidclie){
         if( $this->idcierre!=0)
           return;
         $link= new mimysql();
         $link->bdAbreTran();
         $link->bdEjecutar("update parametro  set vint=vint+1
         where idcliente=".$pidclie." and identifica='consecierre' ");
         $this->idcierre = $link->PrimerValorD("select vint from parametro 
         where idcliente=".$pidclie." and identifica='consecierre' ");
                
         $sql= sprintf("update venta set idcierre=%d 
          where idcliente=%d and idcierre=0 and fecha<='%s' "
          ,$this->idcierre , $pidclie,$this->fecha);
         
         //echo "<p> ".$sql."</p>";
         $link->bdEjecutar($sql); 
         
         $link->bdCierraTran();
         return $this->idcierre;
         
         }
}


?>