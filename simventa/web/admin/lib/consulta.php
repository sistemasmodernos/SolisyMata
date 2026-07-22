<?php
include_once('utiles.php');

class Consulta{
	
	function __construct() {
		$this->limpiar();
   }
   
   function limpiar(){
   }
   
	function reporte($txtnombre,$txtcorreo,$txtfecha,$txttarjeta,$txtaproba,$txtfechaviaje,$txtip,$soloventas,$matriz){
		$tira = "";
		//$tira .= "txtnombre: " . $txtnombre . "<br/>";
		//$tira .= "txtcorreo: " . $txtcorreo . "<br/>";
		//$tira .= "txtfecha: " . $txtfecha . "<br/>";
		//$tira .= "txttarjeta: " . $txttarjeta . "<br/>";
		//$tira .= "txtaproba: " . $txtaproba . "<br/>";
		//$tira .= "txtfechaviaje: " . $txtfechaviaje . "<br/>";
		//$tira .= "ip: " . $txtip . "<br/>";
		$donde = "";
		$titulo = "B&uacute;squeda: ";
		if (strlen(ltrim(rtrim($txtnombre))) > 0){
			$donde .= " and venta.nombre like '%" . ltrim(rtrim($txtnombre)) . "%' ";
			$titulo .= " Nombre = <b>" . ltrim(rtrim($txtnombre)) . "</b>,";
		}
		if (strlen(ltrim(rtrim($txtcorreo))) > 0){
			$donde .= " and venta.correo like '%" . ltrim(rtrim($txtcorreo)) . "%' ";
			$titulo .= " Correo = <b>" . ltrim(rtrim($txtcorreo)) . "</b>,";
		}
		if (strlen(ltrim(rtrim($txtfecha))) > 0){
			$fechaUtc = fechatoUTC($txtfecha);
			//$tira .= "FechaUTC: " . $fechaUtc . "<br/>";
			$donde .= " and venta.fecha = '" . $fechaUtc . "' ";
			$titulo .= " Compra = <b>" . ltrim(rtrim($txtfecha)) . "</b>,";
		}
		if (strlen(ltrim(rtrim($txttarjeta))) > 0){
			$donde .= " and substr(venta.numtar,13) = '" . ltrim(rtrim($txttarjeta)) . "' ";
			$titulo .= " Tarjeta = <b>" . ltrim(rtrim($txttarjeta)) . "</b>,";
		}
		if (strlen(ltrim(rtrim($txtaproba))) > 0){
			$donde .= " and venta.aprobacion = '" . ltrim(rtrim($txtaproba)) . "' ";
			$titulo .= " Autorizaci&oacute;n = <b>" . ltrim(rtrim($txtaproba)) . "</b>,";
		}
		if (strlen(ltrim(rtrim($txtfechaviaje))) > 0){
			$fechaviajeUtc = fechatoUTC($txtfechaviaje);
			//$tira .= "FechaviajeUTC: " . $fechaviajeUtc . "<br/>";
			$donde .= " and dventa.fechaviaje = '" . $fechaviajeUtc . "' ";
			$titulo .= " Viaje = <b>" . ltrim(rtrim($txtfechaviaje)) . "</b>,";
		}
		if (strlen(ltrim(rtrim($txtip))) > 0){
			$donde .= " and venta.ip = '" . ltrim(rtrim($txtip)) . "' ";
			$titulo .= " IP = <b>" . ltrim(rtrim($txtip)) . "</b>,";
		}
		if ($soloventas == 1){
			$donde .= " and venta.factura != ' ' ";
			$titulo .= " Solo ventas efectivas</b>,";
		}
		if ($soloventas == 2){
			$donde .= " and venta.factura = ' ' ";
			$titulo .= " Solo intentos no concretados</b>,";
		}
		if ($soloventas == 3){
			$titulo .= " Todos los intentos</b>,";
		}
		//$tira .= $donde + "<br />";
		$titulo = "<h3 align='center'>" . substr($titulo, 0, -1) . "</h3>";
		return $tira . $this->devuelvetabla($donde,$titulo,$matriz);
	}
	
	function devuelvetabla($donde,$titulo,$lamatriz){
		$link= new mimysql();
		$elsql = "select venta.idventa,venta.fecha,venta.fechaapro,venta.nombre,venta.correo, ";
		$elsql .= "substr(venta.numtar,13) as numtar,venta.aprobacion,venta.factura,venta.ip, ";
		$elsql .= "dventa.factura as idtiquete,dventa.fechaviaje,dventa.hora,dventa.ruta,dventa.producto, ";
		$elsql .= "dventa.asiento,dventa.monto,venta.razon,venta.aprobado,ifnull(r.matriz,'Sin respuesta del Banco') as matriz ";
		$elsql .= "from venta ";
		$elsql .= "inner join dventa on venta.idventa = dventa.idventa ";
		$elsql .= "left join (select * from respuesta group by idventa) r on venta.idventa = r.idventa ";
		$elsql .= "where true " . $donde;
		$elsql .= " order by venta.fecha desc,venta.idventa desc,dventa.idtiquete";
		$res =  $link->bdEjecutar($elsql);
		$tabla = $titulo . "No existen datos para listar";
		$primero = 1;
		$lasventas = 0;
		$lostiq = 0;
		$lanoresp = 0;
		if($link->bdCantLineas($res)>0){
			$xidventa = "XXXX";
			$tabla = $titulo;
	        while($linea =  mysql_fetch_array($res)){
				$idventa = $linea["idventa"];
				if ($idventa != $xidventa){
				    if ($primero == 0)
					{
						$tabla .= "</table><br>";
					}
					$lasventas++;
					$primero = 0;
					$xidventa = $idventa;
					$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
					$tabla .= "<tr> ";
					$tabla .= "<th class='encabTabla' scope='col'>Pedido</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>Fecha</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>Aprobaci&oacuten</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>Nombre</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>Correo</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>Tarjeta</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>Autorizaci&oacute;n</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>F.Rialze</th> ";
					$tabla .= "<th class='encabTabla' scope='col'>IP</th> ";
					$tabla .= "</tr> ";
					$tabla .= "<tr> ";
					$tabla .= "<td>" . $idventa . "</td> ";
					$tabla .= "<td>" . date_format(new DateTime($linea["fecha"]), 'd/m/Y') . "</td> ";
					$tabla .= "<td>" . date_format(new DateTime($linea["fechaapro"]), 'd/m/Y H:i:s') . "</td> ";
					$tabla .= "<td>" . $linea["nombre"] . "</td> ";
					$tabla .= "<td>" . $linea["correo"] . "</td> ";
					$tabla .= "<td>" . $linea["numtar"] . "</td> ";
					$tabla .= "<td>" . $linea["aprobacion"] . "</td> ";
					if (strlen(ltrim(rtrim($linea["factura"]))) > 0){
						$tabla .= "<td>" . $linea["factura"] . "</td> ";
					}else{
						$tabla .= "<td><b>NO VENTA</b></td> ";
					}
					$tabla .= "<td>" . $linea["ip"] . "</td> ";
					$tabla .= "</tr> ";
					if ($lamatriz == 1){
						$tabla .= "<tr> ";
						$tabla .= "<td colspan='2'>Raz&oacute;n: " . $linea["razon"] . "</td> ";
						$tabla .= "<td colspan='7'>Matriz del Banco: " . $linea["matriz"] . "</td> ";
						$tabla .= "</tr> ";
					}
					if (strnatcasecmp($linea["matriz"],'Sin respuesta del Banco') == 0){
						$lanoresp++;
					}
					$tabla .= "</table> ";
					$tabla .= "<table border='1' class='centrado' style='border-collapse:collapse'> ";
					$tabla .= "<tr> ";
					$tabla .= "<th scope='col'>Tiquete</th> ";
					$tabla .= "<th scope='col'>Viaje</th> ";
					$tabla .= "<th scope='col'>Ruta</th> ";
					$tabla .= "<th scope='col'>Asiento</th> ";
					$tabla .= "<th scope='col'>Tipo</th> ";
					$tabla .= "<th scope='col'>Monto</th> ";
					$tabla .= "</tr> ";
				}
				$tabla .= "<tr> ";
				
				if (strlen(ltrim(rtrim($linea["idtiquete"]))) > 0){
					$tabla .= "<td>" . $linea["idtiquete"] . "</td> ";
				}else{
					$tabla .= "<td><b>NO VENTA</b></td> ";
				}
				$tabla .= "<td>" . date_format(new DateTime($linea["fechaviaje"]), 'd/m/Y') . " " . $linea["hora"] . "</td> ";
				$tabla .= "<td>" . $linea["ruta"] . "</td> ";
				$tabla .= "<td>" . $linea["asiento"] . "</td> ";
				$tabla .= "<td>" . $linea["producto"] . "</td> ";
				$tabla .= "<td class='izq'>" . number_format($linea["monto"], 2, '.', ',') . "</td> ";
				$tabla .= "</tr> ";
				$lostiq++;
			}
 			$tabla .= "</table>";
		}
		$titulo = "<h4 align='center'>Pedidos: " . $lasventas . ", Tiquetes: " . $lostiq;
		if ($lanoresp > 0){
			$titulo .=  ", Sin Respuesta: " . $lanoresp ;
		}
		$titulo .= "</h4>";
		return $titulo . $tabla;
	}
}


?>