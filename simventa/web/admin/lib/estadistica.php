<?php
class Estadistica {
  function indicador(){
   
     $link= new mimysql();
     $sql="
       select * from (
       select sum(case when inicio>=DATE_SUB(CURDATE(),INTERVAL day(curdate())-1 DAY) then 1 else 0 end) as sesion_mes
       ,sum(case when inicio>=curdate() then 1 else 0 end) as sesion_dia
       ,count(*) as sesion_total
       from sesion ) as s,
       (select sum(case when fecha>=DATE_SUB(CURDATE(),INTERVAL day(curdate())-1 DAY) then 1 else 0 end) as vta_mes
       ,sum(case when fecha>=curdate() then 1 else 0 end) as vta_dia
       ,count(*) as vta_total
       from venta v inner join dventa d
       on v.idventa=d.idventa
       where d.factura!='' 
       ) as v ";

     $res=$link->bdEjecutar($sql);
    return $res;     
}
  function visitasVentas(){
   
     $link= new mimysql();
     $sql="select s.fecha,sesion,ifnull(v.vta,0) as venta ,ifnull(z.vta,0) as persona
 from (
       select substring(inicio,1,10) as fecha ,count(distinct ip) as sesion
       from sesion 
       where inicio>DATE_SUB(curdate(), interval 30 day)
       group by 1 
  ) as s left join (
       select substring(fecha,1,10) as fecha
       ,count(*) as vta
       from venta v inner join dventa d
       on v.idventa=d.idventa
       where d.factura!='' 
       and fecha>DATE_SUB(curdate(), interval 30 day)
       group by 1
  ) as v 
on s.fecha=v.fecha
left join (
       select substring(fecha,1,10) as fecha
       ,count(distinct correo) as vta
       from venta v inner join dventa d
       on v.idventa=d.idventa
       where d.factura!='' 
       and fecha>DATE_SUB(curdate(), interval 30 day)
       group by 1
  ) as z 
on s.fecha=z.fecha
order by 1;
";

     $res=$link->bdEjecutar($sql);
    return $res;     
}


  function ventas($pfechai,$pfechaf,$pcierre){
       if ($pcierre==0)
       $sql=sprintf(" select v.ip,v.idventa,v.fecha,v.factura,v.nombre,v.correo,v.ultimosdig
       ,d.iddventa,d.factura as tiquete,d.fechaviaje,d.hora,d.comision,d.producto,d.asiento
       from venta v inner join dventa d on v.idventa=d.idventa
        where d.factura!=' '
        and v.fecha between '%s' and '%s' and v.idcierre=0 ",$pfechai,$pfechaf) ;
        else
       $sql=sprintf(" select v.ip,v.idventa,v.fecha,v.factura
       ,d.iddventa,d.factura as tiquete,d.fechaviaje,d.hora,d.comision,d.producto,d.asiento
       from venta v inner join dventa d on v.idventa=d.idventa
        where d.factura!=' '
        and v.idcierre=%d ",$pcierre) ;
        
        $link= new mimysql();
     $res=$link->bdEjecutar($sql);
    return $res;     

}
  function buscavta($idcliente,$palabra){
       
  }
}
?>
