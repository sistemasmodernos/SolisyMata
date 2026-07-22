<?php
include_once('mysql.php');
class TablAbanual{


	function PorcentajeVenta($pAnno){
    $link= new mimysql();
    $sql="
		select 
		mes,concat(dmes,' ',xanno) as periodo,xmes,
		sum(case when idimpresora = 5 then 1 else 0 end) as web,
		count(*) as total
		from 
		(    
			select date_format(fecha, '%m-%Y') as mes,
			CONCAT(ELT(MONTH(fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
			CONCAT(ELT(MONTH(fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
			date_format(fecha, '%Y') as xanno,
			idparada1,idparada2,idimpresora,fecha 
			from tiquetesjaco.tiquete 
			where date_format(fecha, '%Y') = '" . $pAnno . "' and factura != 'APARTA' and estado = 0
		) a		
		group by mes order by mes";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$tabla = "<h3 class='alineado'>Porcentaje de la compra total (A&ntilde;o " . $pAnno . ")</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Mes</th> ";
		$tabla .= "<th>Venta Total</th> ";
		$tabla .= "<th>Venta Web</th> ";
		$tabla .= "<th>Porcentaje</th> ";
		$tabla .= "</tr> ";
		$totnor = 0;
		$totweb = 0;
		$smps = '[';
		$dato1 = '[';
		$dato2 = '[';
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["periodo"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["web"], 0, '.', ',') . "</td> ";
			if ($linea["web"] > 0){
				$tabla .= "<td class='dere'>" . number_format($linea["web"] / $linea["total"] * 100, 2, '.', ',') . "%</td> ";
			}else{
				$tabla .= "<td class='dere'>0.00%</td> ";
			}
			$tabla .= "</tr> ";
			$totnor += $linea["total"];
			$totweb += $linea["web"];
			$smps .= "'" . $linea["xmes"] . "',";
			$dato1 .= $linea["total"] . ',';
			$dato2 .= $linea["web"] . ',';
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($totnor, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($totweb, 0, '.', ',') . "</th> ";
		if ($totweb > 0){
			$tabla .= "<th class='dere'>" . number_format($totweb / $totnor * 100, 2, '.', ',') . "%</th> ";
		}else{
			$tabla .= "<th class='dere'>0.00%</th> ";
		}
		$tabla .= "</tr> ";
		$tabla .= "</table>";
		$dato1 = substr($dato1,0,strlen($dato1)-1) . "]"; 
		$dato2 = substr($dato2,0,strlen($dato2)-1) . "]"; 
		$smps = substr($smps,0,strlen($smps)-1) . "]"; 
	}
	$arreglo = [
	    "tabla"  => $tabla,
		"vari" => "['Normal', 'Web']",
		"smps" => $smps,
		"dato" => "[" . $dato1 . "," . $dato2 . "]",
		"titu" => "Compra Total",
		"descri" => "Tiquetes"
	];
    return $arreglo;
	}

	function Ocupacion($pAnno){
    $link= new mimysql();
    $sql="
		select  mes,concat(dmes,' ',xanno) as periodo,xmes,sum(cantpas) as tcapa,sum(cuenta) as tocup
		from (
			select date_format(fecha, '%m-%Y') as mes,
			CONCAT(ELT(MONTH(fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
			CONCAT(ELT(MONTH(fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(fecha, '%Y') as xanno,
			viaje.idviaje,viaje.fecha,Bus.cantpas,a.cuenta
			from tiquetesjaco.viaje
			inner join tiquetesjaco.Bus on viaje.idbus = Bus.idbus
			inner join (
			select viaje.idviaje,count(*) as cuenta
			from tiquetesjaco.tiquete
			inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
			where factura != 'APARTA' and estado = 0 and viaje.fecha < curdate() and
			date_format(viaje.fecha, '%Y') = '" . $pAnno . "'
			group by viaje.idviaje
		) a on viaje.idviaje = a.idviaje
		) x group by mes";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$tabla = "<h3 class='alineado'>Ocupaci&oacute;n Promedio (A&ntilde;o " . $pAnno .")</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Mes</th> ";
		$tabla .= "<th>Asientos Disponibles</th> ";
		$tabla .= "<th>Asientos Ocupados</th> ";
		$tabla .= "<th>Porcentaje</th> ";
		$tabla .= "</tr> ";
		$totcapa = 0;
		$totocup = 0;
		$smps = '[';
		$dato1 = '[';
		$dato2 = '[';
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["periodo"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tcapa"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tocup"], 0, '.', ',') . "</td> ";
			if ($linea["tcapa"] != 0){
				$tabla .= "<td class='dere'>" . number_format($linea["tocup"] / $linea["tcapa"] * 100, 2, '.', ',') . "%</td> ";
			}else{
				$tabla .= "<td class='dere'>&nbsp;</td> ";
			}
			$tabla .= "</tr> ";
			$smps .= "'" . $linea["xmes"] . "',";
			$dato1 .= $linea["tcapa"] . ',';
			$dato2 .= $linea["tocup"] . ',';
			$totcapa += $linea["tcapa"];
			$totocup += $linea["tocup"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($totcapa, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($totocup, 0, '.', ',') . "</th> ";
		if ($totcapa != 0){
			$tabla .= "<th class='dere'>" . number_format($totocup / $totcapa * 100, 2, '.', ',') . "%</th> ";
		}else{
			$tabla .= "<th class='dere'>&nbsp;</th> ";
		}
		$tabla .= "</tr> ";
		$tabla .= "</table>";
		$tabla .= "<p class='alineado' style='margin-top: 0;'>* Se incluyen viajes de ayer hacia atr&aacute;s</p>";
		$dato1 = substr($dato1,0,strlen($dato1)-1) . "]"; 
		$dato2 = substr($dato2,0,strlen($dato2)-1) . "]"; 
		$smps = substr($smps,0,strlen($smps)-1) . "]"; 
	}
	$arreglo = [
	    "tabla"  => $tabla,
		"vari" => "['Disponibles', 'Ocupados']",
		"smps" => $smps,
		"dato" => "[" . $dato1 . "," . $dato2 . "]",
		"titu" => "Ocupación Promedio",
		"descri" => "Asientos"
	];
    return $arreglo;
	}
	
	function PorDiaDeLaSemana(){
    $link= new mimysql();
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
				select fecha,count(*) as cuenta
				from tiquetesjaco.tiquete 
				inner join tiquetesjaco.parada on tiquete.idparada1 = parada.idparada 
				where factura != 'APARTA' and estado = 0
				group by fecha
			) b
		) a
		group by diasem";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$ctotal = 0;
	$canno = 0;
	$cmes = 0;
	$cmesant = 0;
	$tabla = "<h3 class='alineado'>Por Día de Compra</h3>";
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
		$tabla .= "<th>D&iacute;as</th> ";
		$tabla .= "<th>Promerio</th> ";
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
		$tabla .= "<th class='dere'>" . number_format($xmesant/$cmesant, 2, '.', ',') . "</th> ";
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
		sum(monto) as mtotal,
		sum( case when date_format(fecha, '%m-%Y') = date_format(now(), '%m-%Y') then monto else 0 end ) as mmes,
		sum( case when date_format(fecha, '%Y') = date_format(now(), '%Y') then monto else 0 end ) as manno,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant,
		sum(case when MONTH(Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then monto else 0 end) as mmesant
		from 
		(    
			select idimpresora,parada.nombre,fecha,monto 
			from tiquetesjaco.tiquete 
			inner join tiquetesjaco.parada on tiquete.idparada1 = parada.idparada 
			where factura != 'APARTA' and estado = 0
		) a
		group by nombre	";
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
		$tabla .= "<th colspan='2'>Este Mes</th> ";
		$tabla .= "<th colspan='2'>Mes Anterior</th> ";
		$tabla .= "<th colspan='2'>Este a&ntilde;o</th> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Parada</th> ";
		$tabla .= "<th>Tiquetes</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Tiquetes</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Tiquetes</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Tiquetes</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["nombre"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mmes"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mmesant"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["manno"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["total"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mtotal"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["total"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$ctotal += $linea["mtotal"];
			$canno += $linea["manno"];
			$cmes += $linea["mmes"];
			$xmesant += $linea["mesant"];
			$cmesant += $linea["mmesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</td> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmes, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($cmesant, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($canno, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ctotal, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    return $tabla;
	}
	
	function PorRuta($pAnno){
    $link= new mimysql();
    $sql="
		select ruta.nombre as ruta,
		date_format(tiquete.fecha, '%m-%Y') as mes,
        ruta.idruta,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(tiquete.fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as cuentot
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
		inner join tiquetesjaco.ruta on viaje.idruta = ruta.idruta
		where factura != 'APARTA' and estado = 0 and date_format(tiquete.fecha, '%Y') = '" . $pAnno . "'
		group by 3
		order by 3";
    $res=$link->bdEjecutar($sql);
	$indices = array();
	$nombres = array();
	$xy = 0;
	if($link->bdCantLineas($res)>0){
        while($linea =  mysql_fetch_array($res)){
		    $xy++;
			$indices[$linea["idruta"]] = $xy;
			$nombres[$linea["idruta"]] = $linea["ruta"];
		}
	}
    $sql="
		select ruta.nombre as ruta,
		date_format(tiquete.fecha, '%m-%Y') as mes,
        ruta.idruta,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(tiquete.fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as cuentot
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
		inner join tiquetesjaco.ruta on viaje.idruta = ruta.idruta
		where factura != 'APARTA' and estado = 0 and date_format(tiquete.fecha, '%Y') = '" . $pAnno . "'
		group by 2,3
		order by 2,3";
    $res=$link->bdEjecutar($sql);
	$tabla = "<h3 class='alineado'>Por Ruta (A&ntilde;o " . $pAnno . ")</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>&nbsp;</th> ";
		foreach ($nombres as $elvalor){
				$tabla .= "<th colspan='2'>" . $elvalor ."</th> ";;
		}	
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Mes</th> ";
		foreach ($nombres as $elvalor){
			$tabla .= "<th>Boletos</th> ";
			$tabla .= "<th>Monto</th> ";
		}	
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
		$elmes = "XX";
		$arrcant = array();
		$arrmont = array();
		$totcant = array();
		$totmont = array();
		foreach ($indices as $elvalor){
			$totcant[$elvalor] = 0;
			$totmont[$elvalor] = 0;
		}	
		$canlin = 0;
		$monlin = 0;
        while($linea =  mysql_fetch_array($res)){
		    if ($linea["mes"] != $elmes)
			{
				if ($elmes!="XX"){
					$tabla .= "<td>" . $texmes . "</td> ";
					foreach ($indices as $elvalor){
						$tabla .= $arrcant[$elvalor];
						$tabla .= $arrmont[$elvalor];
					}	
					$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
					$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
					$tabla .= "</tr> ";
				}
				$elmes = $linea["mes"];
				$texmes = $linea["dmes"] . " " . $linea["xanno"];
				$arrcant = array();
				$arrmont = array();
				foreach ($indices as $elvalor){
					$arrcant[$elvalor] = "<td class='dere'>0</td> ";
					$arrmont[$elvalor] = "<td class='dere'>0.00</td> ";
				}	
				$canlin = 0;
				$monlin = 0;
				$tabla .= "<tr> ";
			}
			$arrcant[$indices[$linea["idruta"]]] = "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$arrmont[$indices[$linea["idruta"]]] = "<td class='dere'>" . number_format($linea["cuentot"], 2, '.', ',') . "</td> ";
			$totcant[$indices[$linea["idruta"]]] += $linea["cuenta"];
			$totmont[$indices[$linea["idruta"]]] += $linea["cuentot"];
			$canlin += $linea["cuenta"];
			$monlin += $linea["cuentot"];
		}
		$tabla .= "<td>" . $texmes . "</td> ";
		foreach ($indices as $elvalor){
			$tabla .= $arrcant[$elvalor];
			$tabla .= $arrmont[$elvalor];
		}	
		$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
		$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$canlin = 0;
		$monlin = 0;
		foreach ($indices as $elvalor){
			$tabla .= "<th class='dere'>" . number_format($totcant[$elvalor], 0, '.', ',') . "</th> ";
			$tabla .= "<th class='dere'>" . number_format($totmont[$elvalor], 2, '.', ',') . "</th> ";
			$canlin += $totcant[$elvalor];
			$monlin += $totmont[$elvalor];
		}	
		$tabla .= "<th class='dere'>" . number_format($canlin, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($monlin, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    $arreglo = [
	    "tabla"  => $tabla,
		"vari" => "['Normal', 'Web']",
		"smps" => "smps",
		"dato" => "[" . "dato1" . "," . "dato2" . "]",
		"titu" => "Compra Total",
		"descri" => "Tiquetes"
	];
    return $arreglo;
	}
	
	function PorProducto($pAnno){
    $link= new mimysql();
    $sql="
		select producto.nombre as producto,
		date_format(tiquete.fecha, '%m-%Y') as mes,
        producto.idproducto,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(tiquete.fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as cuentot
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
		inner join tiquetesjaco.ruta on viaje.idruta = ruta.idruta
		inner join tiquetesjaco.producto on tiquete.idproducto = producto.idproducto
		where factura != 'APARTA' and estado = 0 and date_format(tiquete.fecha, '%Y') = '" . $pAnno . "'
		group by 3
		order by 3";
    $res=$link->bdEjecutar($sql);
	$indices = array();
	$nombres = array();
	$xy = 0;
	if($link->bdCantLineas($res)>0){
        while($linea =  mysql_fetch_array($res)){
		    $xy++;
			$indices[$linea["idproducto"]] = $xy;
			$nombres[$linea["idproducto"]] = $linea["producto"];
		}
	}
    $sql="
		select producto.nombre as producto,
		date_format(tiquete.fecha, '%m-%Y') as mes,
        producto.idproducto,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(tiquete.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(tiquete.fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as cuentot
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
		inner join tiquetesjaco.ruta on viaje.idruta = ruta.idruta
		inner join tiquetesjaco.producto on tiquete.idproducto = producto.idproducto
		where factura != 'APARTA' and estado = 0 and date_format(tiquete.fecha, '%Y') = '" . $pAnno . "'
		group by 2,3
		order by 2,3";
    $res=$link->bdEjecutar($sql);
	$tabla = "<h3 class='alineado'>Por Producto (A&ntilde;o " . $pAnno . ")</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>&nbsp;</th> ";
		foreach ($nombres as $elvalor){
				$tabla .= "<th colspan='2'>" . $elvalor ."</th> ";;
		}	
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Mes</th> ";
		foreach ($nombres as $elvalor){
			$tabla .= "<th>Boletos</th> ";
			$tabla .= "<th>Monto</th> ";
		}	
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
		$elmes = "XX";
		$arrcant = array();
		$arrmont = array();
		$totcant = array();
		$totmont = array();
		foreach ($indices as $elvalor){
			$totcant[$elvalor] = 0;
			$totmont[$elvalor] = 0;
		}	
		$canlin = 0;
		$monlin = 0;
        while($linea =  mysql_fetch_array($res)){
		    if ($linea["mes"] != $elmes)
			{
				if ($elmes!="XX"){
					$tabla .= "<td>" . $texmes . "</td> ";
					foreach ($indices as $elvalor){
						$tabla .= $arrcant[$elvalor];
						$tabla .= $arrmont[$elvalor];
					}	
					$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
					$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
					$tabla .= "</tr> ";
				}
				$elmes = $linea["mes"];
				$texmes = $linea["dmes"] . " " . $linea["xanno"];
				$arrcant = array();
				$arrmont = array();
				foreach ($indices as $elvalor){
					$arrcant[$elvalor] = "<td class='dere'>0</td> ";
					$arrmont[$elvalor] = "<td class='dere'>0.00</td> ";
				}	
				$canlin = 0;
				$monlin = 0;
				$tabla .= "<tr> ";
			}
			$arrcant[$indices[$linea["idproducto"]]] = "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$arrmont[$indices[$linea["idproducto"]]] = "<td class='dere'>" . number_format($linea["cuentot"], 2, '.', ',') . "</td> ";
			$totcant[$indices[$linea["idproducto"]]] += $linea["cuenta"];
			$totmont[$indices[$linea["idproducto"]]] += $linea["cuentot"];
			$canlin += $linea["cuenta"];
			$monlin += $linea["cuentot"];
		}
		$tabla .= "<td>" . $texmes . "</td> ";
		foreach ($indices as $elvalor){
			$tabla .= $arrcant[$elvalor];
			$tabla .= $arrmont[$elvalor];
		}	
		$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
		$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$canlin = 0;
		$monlin = 0;
		foreach ($indices as $elvalor){
			$tabla .= "<th class='dere'>" . number_format($totcant[$elvalor], 0, '.', ',') . "</th> ";
			$tabla .= "<th class='dere'>" . number_format($totmont[$elvalor], 2, '.', ',') . "</th> ";
			$canlin += $totcant[$elvalor];
			$monlin += $totmont[$elvalor];
		}	
		$tabla .= "<th class='dere'>" . number_format($canlin, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($monlin, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    $arreglo = [
	    "tabla"  => $tabla,
		"vari" => "['Normal', 'Web']",
		"smps" => "smps",
		"dato" => "[" . "dato1" . "," . "dato2" . "]",
		"titu" => "Compra Total",
		"descri" => "Tiquetes"
	];
    return $arreglo;
	}

	function PorEstacion($pAnno){
    $link= new mimysql();
    $sql="
		select estacion.nombre as estacion,
		date_format(fecha, '%m-%Y') as mes,
        estacion.idestacion,
		CONCAT(ELT(MONTH(fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as cuentot
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.estacion on tiquete.idestacion = estacion.idestacion
		where factura != 'APARTA' and estado = 0 and date_format(fecha, '%Y') = '" . $pAnno . "'
		group by 3
		order by 3";
    $res=$link->bdEjecutar($sql);
	$indices = array();
	$nombres = array();
	$xy = 0;
	if($link->bdCantLineas($res)>0){
        while($linea =  mysql_fetch_array($res)){
		    $xy++;
			$indices[$linea["idestacion"]] = $xy;
			$nombres[$linea["idestacion"]] = $linea["estacion"];
		}
	}
    $sql="
		select estacion.nombre as estacion,
		date_format(fecha, '%m-%Y') as mes,
        estacion.idestacion,
		CONCAT(ELT(MONTH(fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as cuentot
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.estacion on tiquete.idestacion = estacion.idestacion
		where factura != 'APARTA' and estado = 0 and date_format(fecha, '%Y') = '" . $pAnno . "'
		group by 2,3
		order by 2,3";
    $res=$link->bdEjecutar($sql);
	$tabla = "<h3 class='alineado'>Por Estación (A&ntilde;o " . $pAnno . ")</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>&nbsp;</th> ";
		foreach ($nombres as $elvalor){
				$tabla .= "<th colspan='2'>" . $elvalor ."</th> ";;
		}	
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Mes</th> ";
		foreach ($nombres as $elvalor){
			$tabla .= "<th>Boletos</th> ";
			$tabla .= "<th>Monto</th> ";
		}	
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
		$elmes = "XX";
		$arrcant = array();
		$arrmont = array();
		$totcant = array();
		$totmont = array();
		foreach ($indices as $elvalor){
			$totcant[$elvalor] = 0;
			$totmont[$elvalor] = 0;
		}	
		$canlin = 0;
		$monlin = 0;
        while($linea =  mysql_fetch_array($res)){
		    if ($linea["mes"] != $elmes)
			{
				if ($elmes!="XX"){
					$tabla .= "<td>" . $texmes . "</td> ";
					foreach ($indices as $elvalor){
						$tabla .= $arrcant[$elvalor];
						$tabla .= $arrmont[$elvalor];
					}	
					$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
					$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
					$tabla .= "</tr> ";
				}
				$elmes = $linea["mes"];
				$texmes = $linea["dmes"] . " " . $linea["xanno"];
				$arrcant = array();
				$arrmont = array();
				foreach ($indices as $elvalor){
					$arrcant[$elvalor] = "<td class='dere'>0</td> ";
					$arrmont[$elvalor] = "<td class='dere'>0.00</td> ";
				}	
				$canlin = 0;
				$monlin = 0;
				$tabla .= "<tr> ";
			}
			$arrcant[$indices[$linea["idestacion"]]] = "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$arrmont[$indices[$linea["idestacion"]]] = "<td class='dere'>" . number_format($linea["cuentot"], 2, '.', ',') . "</td> ";
			$totcant[$indices[$linea["idestacion"]]] += $linea["cuenta"];
			$totmont[$indices[$linea["idestacion"]]] += $linea["cuentot"];
			$canlin += $linea["cuenta"];
			$monlin += $linea["cuentot"];
		}
		$tabla .= "<td>" . $texmes . "</td> ";
		foreach ($indices as $elvalor){
			$tabla .= $arrcant[$elvalor];
			$tabla .= $arrmont[$elvalor];
		}	
		$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
		$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$canlin = 0;
		$monlin = 0;
		foreach ($indices as $elvalor){
			$tabla .= "<th class='dere'>" . number_format($totcant[$elvalor], 0, '.', ',') . "</th> ";
			$tabla .= "<th class='dere'>" . number_format($totmont[$elvalor], 2, '.', ',') . "</th> ";
			$canlin += $totcant[$elvalor];
			$monlin += $totmont[$elvalor];
		}	
		$tabla .= "<th class='dere'>" . number_format($canlin, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($monlin, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    $arreglo = [
	    "tabla"  => $tabla,
		"vari" => "['Normal', 'Web']",
		"smps" => "smps",
		"dato" => "[" . "dato1" . "," . "dato2" . "]",
		"titu" => "Compra Total",
		"descri" => "Tiquetes"
	];
    return $arreglo;
	}

	function PorProductoRuta(){
    $link= new mimysql();
    $sql="
		select producto.nombre as producto,ruta.nombre as ruta,count(*) as cuenta,sum(monto) as cuentot,
		sum( case when date_format(tiquete.fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(tiquete.fecha, '%m-%Y') = date_format(now(), '%m-%Y') then monto else 0 end ) as tmes,
		sum( case when date_format(tiquete.fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum( case when date_format(tiquete.fecha, '%Y') = date_format(now(), '%Y') then monto else 0 end ) as tanno,
		sum(case when MONTH(tiquete.Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(tiquete.Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant,
		sum(case when MONTH(tiquete.Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(tiquete.Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then monto else 0 end) as tmesant
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
		inner join tiquetesjaco.ruta on viaje.idruta = ruta.idruta
		inner join tiquetesjaco.producto on tiquete.idproducto = producto.idproducto
		where factura != 'APARTA' and estado = 0
		group by producto.nombre,ruta.nombre";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$ytotal = 0;
	$yanno = 0;
	$ymes = 0;
	$ymesant = 0;
	$tabla = "<h3 class='alineado'>Por Producto y Ruta</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th colspan='2'>&nbsp;</th> ";
		$tabla .= "<th colspan='2'>Este Mes</th> ";
		$tabla .= "<th colspan='2'>Mes Anterior</th> ";
		$tabla .= "<th colspan='2'>Este a&ntilde;o</th> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Producto</th> ";
		$tabla .= "<th>Ruta</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["producto"] . "</td> ";
			$tabla .= "<td>" . $linea["ruta"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tmes"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tmesant"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tanno"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuentot"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cuenta"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
			$ytotal += $linea["cuentot"];
			$yanno += $linea["tanno"];
			$ymes += $linea["tmes"];
			$ymesant += $linea["tmesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ymes, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ymesant, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($yanno, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ytotal, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    return $tabla;
	}

	function PorRutaProducto(){
    $link= new mimysql();
    $sql="
		select producto.nombre as producto,ruta.nombre as ruta,count(*) as cuenta,sum(monto) as cuentot,
		sum( case when date_format(tiquete.fecha, '%m-%Y') = date_format(now(), '%m-%Y') then 1 else 0 end ) as mes,
		sum( case when date_format(tiquete.fecha, '%m-%Y') = date_format(now(), '%m-%Y') then monto else 0 end ) as tmes,
		sum( case when date_format(tiquete.fecha, '%Y') = date_format(now(), '%Y') then 1 else 0 end ) as anno,
		sum( case when date_format(tiquete.fecha, '%Y') = date_format(now(), '%Y') then monto else 0 end ) as tanno,
		sum(case when MONTH(tiquete.Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(tiquete.Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then 1 else 0 end) as mesant,
		sum(case when MONTH(tiquete.Fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) AND
				YEAR(tiquete.Fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL DAY(CURDATE()) DAY)) then monto else 0 end) as tmesant
		from tiquetesjaco.tiquete
		inner join tiquetesjaco.viaje on tiquete.idviaje = viaje.idviaje
		inner join tiquetesjaco.ruta on viaje.idruta = ruta.idruta
		inner join tiquetesjaco.producto on tiquete.idproducto = producto.idproducto
		where factura != 'APARTA' and estado = 0
		group by ruta.nombre,producto.nombre";
    $res=$link->bdEjecutar($sql);
	$xtotal = 0;
	$xanno = 0;
	$xmes = 0;
	$xmesant = 0;
	$ytotal = 0;
	$yanno = 0;
	$ymes = 0;
	$ymesant = 0;
	$tabla = "<h3 class='alineado'>Por Ruta y Producto</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th colspan='2'>&nbsp;</th> ";
		$tabla .= "<th colspan='2'>Este Mes</th> ";
		$tabla .= "<th colspan='2'>Mes Anterior</th> ";
		$tabla .= "<th colspan='2'>Este a&ntilde;o</th> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Ruta</th> ";
		$tabla .= "<th>Producto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
        while($linea =  mysql_fetch_array($res)){
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $linea["ruta"] . "</td> ";
			$tabla .= "<td>" . $linea["producto"] . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mes"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tmes"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["mesant"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tmesant"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["anno"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["tanno"], 2, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$tabla .= "<td class='dere'>" . number_format($linea["cuentot"], 2, '.', ',') . "</td> ";
			$tabla .= "</tr> ";
			$xtotal += $linea["cuenta"];
			$xanno += $linea["anno"];
			$xmes += $linea["mes"];
			$xmesant += $linea["mesant"];
			$ytotal += $linea["cuentot"];
			$yanno += $linea["tanno"];
			$ymes += $linea["tmes"];
			$ymesant += $linea["tmesant"];
		}
		$tabla .= "<tr> ";
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmes, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ymes, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xmesant, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ymesant, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xanno, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($yanno, 2, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($xtotal, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($ytotal, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    return $tabla;
	}

	function Encomiendas($pAnno){
    $link= new mimysql();
    $sql="
		select encomienda.idproducto,producto.nombre as producto,
		encomienda.idestacion,estacion.nombre as estacion,
		date_format(encomienda.fecha, '%m-%Y') as mes,
		concat(encomienda.idproducto,encomienda.idestacion) as corte,
		concat(estacion.nombre,' ',substr(producto.nombre,locate('Encomienda',producto.nombre)+11)) as descorte,
		CONCAT(ELT(MONTH(encomienda.fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(encomienda.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(encomienda.fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as monto 
		from tiquetesjaco.encomienda 
		inner join tiquetesjaco.producto on encomienda.idproducto = producto.idproducto
		inner join tiquetesjaco.estacion on encomienda.idestacion = estacion.idestacion
		where estado = 0 and date_format(encomienda.fecha, '%Y') = '" . $pAnno . "'
		group by 6";
    $res=$link->bdEjecutar($sql);
	$indices = array();
	$nombres = array();
	$xy = 0;
	if($link->bdCantLineas($res)>0){
        while($linea =  mysql_fetch_array($res)){
		    $xy++;
			$indices[$linea["corte"]] = $xy;
			$nombres[$linea["corte"]] = $linea["descorte"];
		}
	}
    $sql="
		select encomienda.idproducto,producto.nombre as producto,
		encomienda.idestacion,estacion.nombre as estacion,
		date_format(encomienda.fecha, '%m-%Y') as mes,
		concat(encomienda.idproducto,encomienda.idestacion) as corte,
		concat(estacion.nombre,' ',substr(producto.nombre,locate('Encomienda',producto.nombre)+11)) as descorte,
		CONCAT(ELT(MONTH(encomienda.fecha), 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio','Agosto','Setiembre','Octubre','Noviembre','Diciembre')) AS dmes,
		CONCAT(ELT(MONTH(encomienda.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul','Ago','Set','Oct','Nov','Dic')) AS xmes,    
		date_format(encomienda.fecha, '%Y') as xanno,
		count(*) as cuenta,sum(monto) as monto 
		from tiquetesjaco.encomienda 
		inner join tiquetesjaco.producto on encomienda.idproducto = producto.idproducto
		inner join tiquetesjaco.estacion on encomienda.idestacion = estacion.idestacion
		where estado = 0 and date_format(encomienda.fecha, '%Y') = '" . $pAnno . "'
		group by 5,idestacion,idproducto";
    $res=$link->bdEjecutar($sql);
	$tabla = "<h3 class='alineado'>Encomiendas (A&ntilde;o " . $pAnno . ")</h3>";
	if($link->bdCantLineas($res)>0){
		$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>&nbsp;</th> ";
		foreach ($nombres as $elvalor){
				$tabla .= "<th colspan='2'>" . $elvalor ."</th> ";;
		}	
		$tabla .= "<th colspan='2'>Total</th> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Mes</th> ";
		foreach ($nombres as $elvalor){
			$tabla .= "<th>Boletos</th> ";
			$tabla .= "<th>Monto</th> ";
		}	
		$tabla .= "<th>Boletos</th> ";
		$tabla .= "<th>Monto</th> ";
		$tabla .= "</tr> ";
		$elmes = "XX";
		$arrcant = array();
		$arrmont = array();
		$totcant = array();
		$totmont = array();
		foreach ($indices as $elvalor){
			$totcant[$elvalor] = 0;
			$totmont[$elvalor] = 0;
		}	
		$canlin = 0;
		$monlin = 0;
        while($linea =  mysql_fetch_array($res)){
		    if ($linea["mes"] != $elmes)
			{
				if ($elmes!="XX"){
					$tabla .= "<td>" . $texmes . "</td> ";
					foreach ($indices as $elvalor){
						$tabla .= $arrcant[$elvalor];
						$tabla .= $arrmont[$elvalor];
					}	
					$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
					$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
					$tabla .= "</tr> ";
				}
				$elmes = $linea["mes"];
				$texmes = $linea["dmes"] . " " . $linea["xanno"];
				$arrcant = array();
				$arrmont = array();
				foreach ($indices as $elvalor){
					$arrcant[$elvalor] = "<td class='dere'>0</td> ";
					$arrmont[$elvalor] = "<td class='dere'>0.00</td> ";
				}	
				$canlin = 0;
				$monlin = 0;
				$tabla .= "<tr> ";
			}
			$arrcant[$indices[$linea["corte"]]] = "<td class='dere'>" . number_format($linea["cuenta"], 0, '.', ',') . "</td> ";
			$arrmont[$indices[$linea["corte"]]] = "<td class='dere'>" . number_format($linea["monto"], 2, '.', ',') . "</td> ";
			$totcant[$indices[$linea["corte"]]] += $linea["cuenta"];
			$totmont[$indices[$linea["corte"]]] += $linea["monto"];
			$canlin += $linea["cuenta"];
			$monlin += $linea["monto"];
		}
		$tabla .= "<td>" . $texmes . "</td> ";
		foreach ($indices as $elvalor){
			$tabla .= $arrcant[$elvalor];
			$tabla .= $arrmont[$elvalor];
		}	
		$tabla .= "<td class='dere'>" . number_format($canlin, 0, '.', ',') . "</td> ";
		$tabla .= "<td class='dere'>" . number_format($monlin, 2, '.', ',') . "</td> ";
		$tabla .= "</tr> ";
		$tabla .= "<tr> ";
		$tabla .= "<th>Total</th> ";
		$canlin = 0;
		$monlin = 0;
		foreach ($indices as $elvalor){
			$tabla .= "<th class='dere'>" . number_format($totcant[$elvalor], 0, '.', ',') . "</th> ";
			$tabla .= "<th class='dere'>" . number_format($totmont[$elvalor], 2, '.', ',') . "</th> ";
			$canlin += $totcant[$elvalor];
			$monlin += $totmont[$elvalor];
		}	
		$tabla .= "<th class='dere'>" . number_format($canlin, 0, '.', ',') . "</th> ";
		$tabla .= "<th class='dere'>" . number_format($monlin, 2, '.', ',') . "</th> ";
		$tabla .= "</tr> ";
		$tabla .= "</table>";
	}
    $arreglo = [
	    "tabla"  => $tabla,
		"vari" => "['Normal', 'Web']",
		"smps" => "smps",
		"dato" => "[" . "dato1" . "," . "dato2" . "]",
		"titu" => "Compra Total",
		"descri" => "Tiquetes"
	];
    return $arreglo;
	}
}

?>
