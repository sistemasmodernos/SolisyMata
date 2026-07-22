<?php
class Estadistica {
  function indicador(){
   
     $link= new mimysql();
     $link->bdEjecutar("set @unmes = DATE_SUB(CURDATE(),INTERVAL 7 DAY) ;");
     $sql="
       select * from (
       select sum(case when inicio>=@unmes then 1 else 0 end) as sesion_mes
       ,sum(case when inicio>=curdate() then 1 else 0 end) as sesion_dia
       ,count(*) as sesion_total
       from sesion ) as s,
       (select sum(case when fecha>=@unmes then 1 else 0 end) as vta_mes
       ,sum(case when fecha>=curdate() then 1 else 0 end) as vta_dia
       ,count(*) as vta_total
       from venta v inner join dventa d
       on v.idventa=d.idventa
       where d.factura!='' 
       ) as v ";

     $res=$link->bdEjecutar($sql);
    return $res;     
  }
}
?>
