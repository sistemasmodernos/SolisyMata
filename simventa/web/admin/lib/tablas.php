<?php
include_once('mysql.php');
class Tablas {

	function CompraPromedio(){
    $link= new mimysql();
    $sql="
		select sum(cuenta) as total,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as cmes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as canno,
		count(*) as cant,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then cuenta else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then cuenta else 0 end ) as anno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as cmesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then cuenta else 0 end) as mesant
		from 
		(
			select venta.idventa,venta.fecha,count(*) as cuenta 
			from dventa 
			inner join venta on dventa.idventa = venta.idventa 
			where venta.factura != ' ' 
			group by venta.idventa
		) a";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$tabla = "<h3 class='alineado'>Promedio de Compra</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Periodo</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Compras</th> ";
		$tabla .= "<th>Promedio</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>Este Mes</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cmes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"] / $linea["cmes"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<td>Mes Anterior</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cmesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"] / $linea["cmesant"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<td>Este A&ntilde;o</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["canno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"] / $linea["canno"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<td>Total</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["total"] / $linea["cant"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
		}
		$tabla .= "</table>";
	}
    return $tabla;
	}

	function CompraAdelante(){
    $link= new mimysql();
    $sql="select count(*) as cantidad,sum(cuenta) as total,max(cuenta) as mtotal,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then cuenta else 0 end ) as mes,
		max( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then cuenta else 0 end ) as mmes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then cuenta else 0 end ) as anno,
		max( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then cuenta else 0 end ) as manno,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mescant,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as annocant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then cuenta else 0 end) as mesant,
		max(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then cuenta else 0 end) as mmesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as cmesant
		from 
		(
			select venta.fecha,dventa.fechaviaje,DATEDIFF(dventa.fechaviaje,venta.fecha) as cuenta 
					from dventa inner join venta on dventa.idventa = venta.idventa 
					where venta.factura != ' ' 
		) a";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$tabla = "<h3 class='alineado'>Compra Adelantada</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Periodo</th> ";
		$tabla .= "<th>Promedio de D&iacute;s</th> ";
		$tabla .= "<th>M&aacute;ximo</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>Este Mes</td> ";
			if ($linea["mescant"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["mes"] / $linea["mescant"], 2, '.', ',') . "</td> ";
			}else{
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["mmes"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<td>Mes Anterior</td> ";
			if ($linea["cmesant"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["mesant"] / $linea["cmesant"], 2, '.', ',') . "</td> ";
			}else{
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["mmesant"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<td>Este A&ntilde;o</td> ";
			if ($linea["annocant"]>0){
			$tabla .= "<td class='dere'>" . number_format($linea["anno"] / $linea["annocant"], 2, '.', ',') . "</td> ";
			}else{
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["manno"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<td>Total</td> ";
			if ($linea["cantidad"]>0){
				$tabla .= "<td class='dere'>" . number_format($linea["total"] / $linea["cantidad"], 2, '.', ',') . "</td> ";
			}else{
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["mtotal"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
		}
		$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorcentajeVenta(){
    $link= new mimysql();
    $sql="
		select 
		count(*) as total,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum(case when idimpresora = 5 then 1 else 0 end) as wtotal,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then case when idimpresora = 5 then 1 else 0 end else 0 end ) as wmes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then case when idimpresora = 5 then 1 else 0 end else 0 end ) as wanno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then case when idimpresora = 5 then 1 else 0 end else 0 end) as wmesant
		from 
		(    
			select idparada1,idparada2,idimpresora,fecha from tiquetesjaco.tiquete where fecha >= '2014-05-19' and factura != 'APARTA' and estado = 0
		) a		";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$tabla = "<h3 class='alineado'>Porcentaje de la compra total</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Periodo</th> ";
		$tabla .= "<th>Venta Total</th> ";
		$tabla .= "<th>Venta Web</th> ";
		$tabla .= "<th>Porcentaje</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>Este Mes</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wmes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wmes"] / $linea["mes"] * 100, 2, '.', ',') . "%</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<td>Mes Anterior</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wmesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wmesant"] / $linea["mesant"] * 100, 2, '.', ',') . "%</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<td>Este A&ntilde;o</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wanno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wanno"] / $linea["anno"] * 100, 2, '.', ',') . "%</td> ";
			$tabla .= "</tr> ";
			$tabla .= "<td>Total</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wtotal"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wtotal"] / $linea["total"] * 100, 2, '.', ',') . "%</td> ";
			$tabla .= "</tr> ";
		}
		$tabla .= "</table>";
	}
    return $tabla;
	}
	
	function CompraAdelantada2(){
    $link= new mimysql();
    $sql="
		select cuenta,count(*) as cantidad,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mescant,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as annocant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as cmesant
		from 
		(
			select venta.fecha,dventa.fechaviaje,DATEDIFF(dventa.fechaviaje,venta.fecha) as cuenta 
					from dventa inner join venta on dventa.idventa = venta.idventa 
					where venta.factura != ' ' 
		) a group by cuenta";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$ymesant = 0;
	$tabla = "<h3 class='alineado'>Cantidad de Boletos en D&iacute;as Futuros</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>D&iacute;as a Futuro</th> ";
		$tabla .= "<th>Este Mes</th> ";
		$tabla .= "<th>Mes Anterior</th> ";
		$tabla .= "<th>Este a&ntilde;o</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			if ($linea["cuenta"]==0){
				$tabla .= "<td>Mismo d&iacute;a</td> ";
			}else{
				$tabla .= "<td>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["mescant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cmesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["annocant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cantidad"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cantidad"];
			$xanno += $linea["annocant"];
			$xmes += $linea["mescant"];
			$ymesant += $linea["cmesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</td> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ymesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    return $tabla;
	}	
	
	function CantidadComprada(){
    $link= new mimysql();
    $sql="
		select cuenta,
		count(*) as total,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant
		from 
		(    
			select venta.idventa,venta.fecha,count(*) as cuenta 
			from dventa 
			inner join venta on dventa.idventa = venta.idventa 
			where venta.factura != ' ' group by venta.idventa
		) a
		group by cuenta";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$ymesant = 0;
	$tabla = "<h3 class='alineado'>Por Cantidad de Boletos Comprados</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Este Mes</th> ";
		$tabla .= "<th>Mes Anterior</th> ";
		$tabla .= "<th>Este a&ntilde;o</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["total"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$ymesant += $linea["mesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</td> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ymesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
			$tabla .= "</table>";
	}
    return $tabla;
	}

	function QuinceDias2(){
    $link= new mimysql();
    $sql="select date_format(venta.fecha, '%d-%m') as dia,venta.fecha,
			CONCAT(ELT(WEEKDAY(venta.fecha) + 1, 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')) AS diasem,
			count(*) as cuenta 
			from dventa 
			inner join venta on dventa.idventa = venta.idventa 
			where venta.factura != ' ' and fecha between date_sub(now(), interval 2 week) and now()
			group by venta.fecha";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$ymesant = 0;
	$tabla = "<h3 class='alineado'>&Uacute;ltimas 2 semanas</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$linea1 = "<tr><th class='dere'>Boletos</th>";
		$linea2 = "<tr><th class='dere'>D&iacute;as</th>";
		$linea3 = "<tr><th class='dere'>&nbsp;</th>";
        while($linea =  mysql_fetch_array($res)){
			$linea1 .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$linea2 .= "<td>" . $linea["dia"] . "</td> ";
			$linea3 .= "<td>" . $linea["diasem"] . "</td> ";
		}
		$linea1 .= "</tr>";
		$linea2 .= "</tr>";
		$linea3 .= "</tr>";
		$tabla .= $linea1 . $linea2 . $linea3;
		$tabla .= "</table>";
	}
    return $tabla;
	}

	function QuinceDias(){
    $link= new mimysql();
    $sql="select date_format(venta.fecha, '%d-%m') as dia,venta.fecha,
			CONCAT(ELT(WEEKDAY(venta.fecha) + 1, 'Lunes', 'Martes', 'Mi&eacute;rcoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo')) AS diasem,
			count(*) as cuenta 
			from dventa 
			inner join venta on dventa.idventa = venta.idventa 
			where venta.factura != ' ' and fecha between date_sub(now(), interval 3 week) and now()
			group by venta.fecha";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$ymesant = 0;
	$tabla = "<h3 class='alineado'>&Uacute;ltimas 3 semanas</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$linea1 = "<tr>";
		$linea2 = "<tr>";
		$linea3 = "<tr>";
		$x = 1;
		$fila = 1;
        while($linea =  mysql_fetch_array($res)){
			$linea1 .= "<th>" . $linea["dia"] . "</th><td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$linea2 .= "<td>" . $linea["dia"] . "</td> ";
			if ($fila == 1){
				$linea3 .= "<th class='centrado' colspan='2'>" . $linea["diasem"] . "</th> ";
			}
			$x++;
			if ($x >= 8){
			   $fila++;
			   $x = 1;
			   $linea1 .= "</tr> <tr> ";
			}
		}
		$linea1 .= "</tr>";
		$linea2 .= "</tr>";
		$linea3 .= "</tr>";
		$tabla .= $linea3 . $linea1;
		$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorDiaDeLaSemana($pTipo){
    $link= new mimysql();
	$tabla = "<h3 class='alineado'>Por Día de Compra</h3>";
	if ($pTipo == 1){
    $sql="
		select diasem,count(*) as cantidad,sum(cuenta) as total,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then cuenta else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then cuenta else 0 end ) as anno,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mescant,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as annocant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then cuenta else 0 end) as mesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as cmesant
		from 
		(
			select fecha,CONCAT(ELT(WEEKDAY(b.fecha) + 1, '1- Lunes', '2- Martes', '3- Miercoles', '4- Jueves', '5- Viernes', '6- Sabado', '7- Domingo')) AS diasem,
			cuenta 
			from (
				select venta.fecha,count(*) as cuenta 
				from dventa inner join venta on dventa.idventa = venta.idventa 
				where venta.factura != ' ' group by fecha
			) b
		) a
		group by diasem";
		}
	if ($pTipo == 2){
		$tabla = "<h3 class='alineado'>Por Día de Viaje</h3>";
		$sql="select z.diasem,z.total,z.mes,z.anno,z.mesant,
			cantidad,mescant,annocant,cmesant
			from (
			select diasem,sum(cuenta) as total,
				sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then cuenta else 0 end ) as mes,
				sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then cuenta else 0 end ) as anno,
				sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
						YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then cuenta else 0 end) as mesant
				from 
				(
					select fecha,CONCAT(ELT(WEEKDAY(b.fechaviaje) + 1, '1- Lunes', '2- Martes', '3- Miercoles', '4- Jueves', '5- Viernes', '6- Sabado', '7- Domingo')) AS diasem,
					cuenta 
					from (
						select venta.fecha,dventa.fechaviaje,count(*) as cuenta 
						from dventa inner join venta on dventa.idventa = venta.idventa 
						where venta.factura != ' ' group by venta.fecha,dventa.fechaviaje
					) b
				) a
				group by diasem
			) z
			left join (
			select diasem,count(*) as cantidad,
			sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mescant,
			sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as annocant,
			sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
					YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as cmesant
				from 
				(
					select fecha,CONCAT(ELT(WEEKDAY(b.fecha) + 1, '1- Lunes', '2- Martes', '3- Miercoles', '4- Jueves', '5- Viernes', '6- Sabado', '7- Domingo')) AS diasem,
					cuenta 
					from (
						select venta.fecha,count(*) as cuenta 
						from dventa inner join venta on dventa.idventa = venta.idventa 
						where venta.factura != ' ' group by fecha
					) b
				) a
				group by diasem
			) y on z.diasem = y.diasem";
		}
	if ($pTipo == 3){
		$tabla = "<h3 class='alineado'>Por Día de Viaje MZ</h3>";
    $sql="select diasem,count(*) as cantidad,sum(cuenta) as total,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then cuenta else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then cuenta else 0 end ) as anno,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mescant,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as annocant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then cuenta else 0 end) as mesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as cmesant
		from 
		(
			select fecha,CONCAT(ELT(WEEKDAY(b.fecha) + 1, '1- Lunes', '2- Martes', '3- Miercoles', '4- Jueves', '5- Viernes', '6- Sabado', '7- Domingo')) AS diasem,
			cuenta 
			from (
				select dventa.fechaviaje as fecha,count(*) as cuenta 
				from dventa inner join venta on dventa.idventa = venta.idventa 
				where venta.factura != ' ' group by dventa.fechaviaje
			) b
		) a
		group by diasem";
		}

    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$ctotal = 0;
	$canno = 0;
	$cmes = 0;
	$cmesant = 0;
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>&nbsp;</th> ";
		$tabla .= "<th colspan='3'>Este Mes</th> ";
		$tabla .= "<th colspan='3'>Mes Anterior</th> ";
		$tabla .= "<th colspan='3'>Este a&ntilde;o</th> ";
		$tabla .= "<th colspan='3'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>D&iacute;a</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Días</th> ";
		$tabla .= "<th>Promedio</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Días</th> ";
		$tabla .= "<th>Promedio</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Días</th> ";
		$tabla .= "<th>Promedio</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Días</th> ";
		$tabla .= "<th>Promedio</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["diasem"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mescant"], 0, '.', ',') . "</td> ";
			if ($linea["mescant"] == 0){
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}else{
				$tabla .= "<td class='dere'>" . number_format($linea["mes"]/$linea["mescant"] , 2, '.', ',') . "</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cmesant"], 0, '.', ',') . "</td> ";
			if ($linea["cmesant"] == 0){
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}else{
				$tabla .= "<td class='dere'>" . number_format($linea["mesant"]/$linea["cmesant"] , 2, '.', ',') . "</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["annocant"], 0, '.', ',') . "</td> ";
			if ($linea["annocant"] == 0){
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}else{
				$tabla .= "<td class='dere'>" . number_format($linea["anno"]/$linea["annocant"] , 2, '.', ',') . "</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cantidad"], 0, '.', ',') . "</td> ";
			if ($linea["cantidad"] == 0){
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}else{
				$tabla .= "<td class='dere'>" . number_format($linea["total"]/$linea["cantidad"] , 2, '.', ',') . "</td> ";
			}
			$tabla .= "</tr> ";
			$xtotal += $linea["total"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
			$ctotal += $linea["cantidad"];
			$canno += $linea["annocant"];
			$cmes += $linea["mescant"];
			$cmesant += $linea["cmesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</td> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmes/$cmes , 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmesant, 0, '.', ',') . "</th> ";
		if ($cmesant == 0 || $xmesant == 0){
			$tabla .= "<th class='dere'>0.00</th> ";
		}else{
			$tabla .= "<th class='dere'>" . number_format($xmesant/$cmesant, 2, '.', ',') . "</th> ";
		}
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($canno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno/$canno , 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ctotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal/$ctotal, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
			$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorParada(){
    $link= new mimysql();
    $sql="
		select nombre,
		count(*) as total,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum(case when idimpresora = 5 then 1 else 0 end) as wtotal,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then case when idimpresora = 5 then 1 else 0 end else 0 end ) as wmes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then case when idimpresora = 5 then 1 else 0 end else 0 end ) as wanno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then case when idimpresora = 5 then 1 else 0 end else 0 end) as wmesant
		from 
		(    
			select idimpresora,parada.nombre,fecha 
			from tiquetesjaco.tiquete 
			inner join tiquetesjaco.parada on tiquete.idparada1 = parada.idparada 
			where fecha >= '2014-05-19' and factura != 'APARTA' and estado = 0
		) a
		group by nombre
	";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$ctotal = 0;
	$canno = 0;
	$cmes = 0;
	$cmesant = 0;
	$xmesant = 0;
	$tabla = "<h3 class='alineado'>Por Parada</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>&nbsp;</th> ";
		$tabla .= "<th colspan='3'>Este Mes</th> ";
		$tabla .= "<th colspan='3'>Mes Anterior</th> ";
		$tabla .= "<th colspan='3'>Este a&ntilde;o</th> ";
		$tabla .= "<th colspan='3'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Parada</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th>Web</th> ";
		$tabla .= "<th>%</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th>Web</th> ";
		$tabla .= "<th>%</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th>Web</th> ";
		$tabla .= "<th>%</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th>Web</th> ";
		$tabla .= "<th>%</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["nombre"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wmes"], 0, '.', ',') . "</td> ";
			if ($linea["wmes"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["wmes"]/$linea["mes"] * 100, 2, '.', ',') . "%</td> ";
			}else{
				$tabla .= "<td>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wmesant"], 0, '.', ',') . "</td> ";
			if ($linea["wmesant"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["wmesant"]/$linea["mesant"] * 100, 2, '.', ',') . "%</td> ";
			}else{
				$tabla .= "<td>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wanno"], 0, '.', ',') . "</td> ";
			if ($linea["wanno"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["wanno"]/$linea["anno"] * 100, 2, '.', ',') . "%</td> ";
			}else{
				$tabla .= "<td>&nbsp;</td> ";
			}
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["wtotal"], 0, '.', ',') . "</td> ";
			if ($linea["wtotal"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["wtotal"]/$linea["total"] * 100, 2, '.', ',') . "%</td> ";
			}else{
				$tabla .= "<td>&nbsp;</td> ";
			}
			$tabla .= "</tr> ";
			$xtotal += $linea["total"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$ctotal += $linea["wtotal"];
			$canno += $linea["wanno"];
			$cmes += $linea["wmes"];
			$xmesant += $linea["mesant"];
			$cmesant += $linea["wmesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</td> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmes/$xmes * 100 , 2, '.', ',') . "%</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmesant/$xmesant * 100 , 2, '.', ',') . "%</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($canno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($canno/$xanno * 100 , 2, '.', ',') . "%</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ctotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ctotal/$xtotal * 100, 2, '.', ',') . "%</th> ";
		$tabla .= "</tr> ";
			$tabla .= "</table>";
	}
    return $tabla;
	}
	
	function PorRuta(){
    $link= new mimysql();
    $sql="
		select dventa.ruta,count(*) as cuenta,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant
		from dventa 
		inner join venta on dventa.idventa = venta.idventa 
		where venta.factura != ' ' 
		group by dventa.ruta";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$tabla = "<h3 class='alineado'>Por Ruta</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Ruta</th> ";
		$tabla .= "<th>Este Mes</th> ";
		$tabla .= "<th>Mes Anterior</th> ";
		$tabla .= "<th>Este a&ntilde;o</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["ruta"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cuenta"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
			$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorProducto(){
    $link= new mimysql();
    $sql="
		select dventa.producto,count(*) as cuenta, 
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes, 
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno, 
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant	
		from dventa  
		inner join venta on dventa.idventa = venta.idventa  
		where venta.factura != ' '  
		group by dventa.producto";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$tabla = "<h3 class='alineado'>Por Producto</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Producto</th> ";
		$tabla .= "<th>Este Mes</th> ";
		$tabla .= "<th>Mes Anterior</th> ";
		$tabla .= "<th>Este a&ntilde;o</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["producto"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cuenta"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</td> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
			$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorProductoRuta(){
    $link= new mimysql();
    $sql="
		select dventa.producto,dventa.ruta,count(*) as cuenta,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant	
		from dventa 
		inner join venta on dventa.idventa = venta.idventa 
		where venta.factura != ' '
		group by dventa.producto,dventa.ruta ";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$tabla = "<h3 class='alineado'>Por Producto y Ruta</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Producto</th> ";
		$tabla .= "<th>Ruta</th> ";
		$tabla .= "<th>Este Mes</th> ";
		$tabla .= "<th>Mes Anterior</th> ";
		$tabla .= "<th>Este a&ntilde;o</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["producto"] . "</td> ";
			$tabla .= "<td>" . $linea["ruta"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cuenta"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
			$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorRutaProducto(){
    $link= new mimysql();
    $sql="
		select dventa.producto,dventa.ruta,count(*) as cuenta,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant	
		from dventa 
		inner join venta on dventa.idventa = venta.idventa 
		where venta.factura != ' '
		group by dventa.ruta,dventa.producto ";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$tabla = "<h3 class='alineado'>Por Ruta y Producto</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Ruta</th> ";
		$tabla .= "<th>Producto</th> ";
		$tabla .= "<th>Este Mes</th> ";
		$tabla .= "<th>Mes Anterior</th> ";
		$tabla .= "<th>Este a&ntilde;o</th> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["ruta"] . "</td> ";
			$tabla .= "<td>" . $linea["producto"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cuenta"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    return $tabla;
	}
	
	function MaximosCompradores(){
    $link= new mimysql();
	$compras = array();
	for ($i = 1; $i <= 5; $i++) {
		$compras[$i] = array();
		$compras[$i][1] = "";
		$compras[$i][2] = 0;
		$compras[$i][3] = "";
		$compras[$i][4] = 0;
		$compras[$i][5] = "";
		$compras[$i][6] = 0;
	}	
    $sql="
		select venta.nombre,count(*) as cuenta
		from dventa 
		inner join venta on dventa.idventa = venta.idventa 
		where venta.factura != ' ' and 
		date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y')
		group by venta.nombre 
		order by 2 desc
		limit 0,5";
    $res=$link->bdEjecutar($sql);
	$y1 = 1;
	$y2 = 2;
	if($link->bdCantLineas($res)>0){
	    $i = 1;
        while($linea =  mysql_fetch_array($res)){
		    $compras[$i][$y1] = $linea["nombre"];
			$compras[$i][$y2] = $linea["cuenta"];
			$i++;
		}
	}
    $sql="
		select venta.nombre,count(*) as cuenta
		from dventa 
		inner join venta on dventa.idventa = venta.idventa 
		where venta.factura != ' ' and 
		date_format(fecha, '%Y') = date_format(now(), '%Y')
		group by venta.nombre 
		order by 2 desc
		limit 0,5";
    $res=$link->bdEjecutar($sql);
	$y1 = 3;
	$y2 = 4;
	if($link->bdCantLineas($res)>0){
	    $i = 1;
        while($linea =  mysql_fetch_array($res)){
		    $compras[$i][$y1] = $linea["nombre"];
			$compras[$i][$y2] = $linea["cuenta"];
			$i++;
		}
	}
    $sql="
		select venta.nombre,count(*) as cuenta
		from dventa 
		inner join venta on dventa.idventa = venta.idventa 
		where venta.factura != ' ' 
		group by venta.nombre 
		order by 2 desc
		limit 0,5";
    $res=$link->bdEjecutar($sql);
	$y1 = 5;
	$y2 = 6;
	if($link->bdCantLineas($res)>0){
	    $i = 1;
        while($linea =  mysql_fetch_array($res)){
		    $compras[$i][$y1] = $linea["nombre"];
			$compras[$i][$y2] = $linea["cuenta"];
			$i++;
		}
	}
	$tabla = "<h3 class='alineado'>M&aacute;ximos Compradores</h3>";
	$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
	$tabla .= "<tr> ";
	$tabla .= "<th colspan='2'>Este Mes</th> ";
	$tabla .= "<th colspan='2'>Este a&ntilde;o</th> ";
	$tabla .= "<th colspan='2'>Total</th> ";
	$tabla .= "</tr> ";
	$tabla .= "<tr> ";
	$tabla .= "<th>Nombre</th> ";
	$tabla .= "<th>Boletos</th> ";
	$tabla .= "<th>Nombre</th> ";
	$tabla .= "<th>Boletos</th> ";
	$tabla .= "<th>Nombre</th> ";
	$tabla .= "<th>Boletos</th> ";
	$tabla .= "</tr> ";
	for ($i = 1; $i <= 5; $i++) {
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $compras[$i][1] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($compras[$i][2], 0, '.', ',') . "</td> ";
			$tabla .= "<td>" . $compras[$i][3] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($compras[$i][4], 0, '.', ',') . "</td> ";
			$tabla .= "<td>" . $compras[$i][5] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($compras[$i][6], 0, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
	}	
	$tabla .= "</table>";
    return $tabla;
	}
}
?>
