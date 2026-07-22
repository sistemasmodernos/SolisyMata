<?php
class Cliente{
    var $idCliente;
    var $nombre;
    var $fechaven;
    var $puerta; //este es el archivo php que se encargará de consumir el webservice
    var $webservice;
    var $vermenos;
    var $comirialze;
    var $comibanco;
    
    function Cargar(){
        $link= new mimysql();
        $res =  $link->bdEjecutar("select * from cliente where idcliente=".$this->idCliente);
        if($link->bdCantLineas($res)>0){
            $lin=mysql_fetch_array($res);
            $this->nombre=$lin["nombre"];
            $this->comision=$lin["comision"];
            $this->fechaven=$lin["fechaven"];
            $this->puerta=$lin["puerta"];
            $this->webservice=$lin["webservice"];
            $this->vermenos = $lin["vermenos"];
            $this->comirialze = $lin["comirialze"];
            $this->comibanco = $lin["comibanco"];
        }
        else
          return 0;
    }
    function comision($pidproducto){
        $link= new mimysql();
        $elsql = sprintf("select monto from comision where idcliente=%d and idproducto=%d ",
          $this->idCliente,$pidproducto) ; 
        $res = $link->primerValorD($elsql);
        return $res; 
    }
    function registrasesion(){
          $link= new mimysql();
          $elsql = sprintf("insert into sesion (numsesion,inicio,ip,idcliente) 
            values ( '%s',now(),'%s',%d) "
            ,session_id()
            ,$_SERVER['REMOTE_ADDR']
            ,$this->idCliente ) ;
         $link->bdEjecutar($elsql);
    }
}


?>