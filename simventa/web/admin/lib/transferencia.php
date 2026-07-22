<?php
include_once('utiles.php');

class Transferencia{
    var $idCierre;
    var $numero;
    var $fecha;
    var $fechaini;
    var $fechafin;
    var $transfGio;
    var $transfTom;
    var $transfSim;
    var $monto;
	var $totalvta;
	var $totalcomi;
	var $liquida;
	var $fechadi;
	var $cuenta;
	var $montoComision;
	var $imponible;
	var $montoComisionBanco;
	var $montoRealTransf;
	var $montoTransfRialze;
	var $montoTransfGio;
	var $montoTransfTom;
	var $montoTransfSim;
	var $mensaje;
	var $horaini;
	var $horafin;
	
	function __construct() {
		$this->limpiar();
   }
   
   function limpiar(){
        $this->fechaini = new DateTime('1900-01-01');
        $this->fechafin = new DateTime('1900-01-01');
		$this->totalvta = 0.00;
		$this->totalcomi = 0.00;
		$this->transfGio = "";
		$this->transfTom = "";
		$this->transfSim = "";
        $this->monto = 0.00;
        $this->numero = "";
        $this->liquida = "";
        $this->fecha = new DateTime('1900-01-01');
        $this->fechadi = new DateTime('1900-01-01 00:00:00');
		$this->cuenta = 0;
		$this->montoComision = 0;
		$this->imponible = 0;
		$this->montoComisionBanco = 0;
		$this->montoRealTransf = 0;
		$this->montoTransfRialze = 0;
		$this->montoTransfGio = 0;
		$this->montoTransfTom = 0;
		$this->montoTransfSim = 0;
		$this->mensaje = "";
		$this->horaini = " 20:02:30";
		$this->horafin = " 20:02:29";

   }
   
    function Cargar(){
        $link= new mimysql();
        $res =  $link->bdEjecutar("select * from cierre where idcierre = ".$this->idCierre);
        if($link->bdCantLineas($res)>0){
            $lin=mysql_fetch_array($res);
            $this->fechaini = new Datetime($lin["fechaini"]);
            $this->fechafin = new Datetime($lin["fechafin"]);
			$this->totalvta = $lin["totalvta"];
			$this->totalcomi = $lin["totalcomi"];
			$this->transfGio = $lin["transfgio"];
			$this->transfTom = $lin["transftom"];
			$this->transfSim = $lin["transfsim"];
            $this->monto=$lin["montobanco"];
            $this->numero=$lin["numtransf"];
            $this->liquida=$lin["numliquida"];
            $this->fecha = $lin["fecha"];
            $this->fechadi = $lin["fechadi"];
			
        }
        else
          return 0;
    }
	
	function guardar(){
		$link= new mimysql();
	    $nueva= ($this->idCierre==0);
		if ($nueva){
			$elsql = "insert into cierre (fechaini,fechafin,totalvta,totalcomi,transfgio,transftom,transfsim,montobanco,numtransf,numliquida,fechadi,fecha) values (";
			$elsql .= "'" . date_format($this->fechaini, 'Y-m-d') . $this->horaini . "',";
			$elsql .= "'" . date_format($this->fechafin, 'Y-m-d') . $this->horafin . "',";
			$elsql .= $this->monto . ",";
			$elsql .= $this->montoComisionBanco . ",";
			$elsql .= "'" . sqlClearText($this->transfGio) . "',";
			$elsql .= "'" . sqlClearText($this->transfTom) . "',";
			$elsql .= "'" . sqlClearText($this->transfSim) . "',";
			$elsql .= $this->monto . ",";
			$elsql .= "'" . sqlClearText($this->numero) . "',";
			$elsql .= "'" . sqlClearText($this->liquida) . "',";
			$elsql .= "'" . date("Y-m-d H:i:s") . "',";		
			$elsql .= "'" . date_format($this->fecha, 'Y-m-d') . "')";
		}else{
			$elsql = "update cierre set ";
			$elsql .= "fechaini = '" . date_format($this->fechaini, 'Y-m-d') . $this->horaini . "',";
			$elsql .= "fechafin = '" . date_format($this->fechafin, 'Y-m-d') . $this->horafin . "',";
			$elsql .= "totalvta = " . $this->monto . ",";
			$elsql .= "totalcomi = " . $this->montoComisionBanco . ",";
			$elsql .= "transfgio = '" . sqlClearText($this->transfGio) . "',";
			$elsql .= "transftom = '" . sqlClearText($this->transfTom) . "',";
			$elsql .= "transfsim = '" . sqlClearText($this->transfSim) . "',";
			$elsql .= "montobanco = " . $this->imponible . ",";
			$elsql .= "numtransf = '" . sqlClearText($this->numero) . "',";
			$elsql .= "numliquida = '" . sqlClearText($this->liquida) . "',";
			$elsql .= "fechadi = '" . date("Y-m-d H:i:s") . "',";		
			$elsql .= "fecha = '" . date_format($this->fecha, 'Y-m-d') . "' ";
			$elsql .= " where idCierre = " . $this->idCierre ;
		}
		$res = $link->bdEjecutar($elsql);
		if($nueva){
			$this->idCierre = $link->bdUltimoId();
			if ($this->idCierre == 0){
				$res =  $link->bdEjecutar("select idcierre from cierre where numtransf = '" . $this->numero . "'");
				if($link->bdCantLineas($res)>0){
					$linea =  mysql_fetch_array($res);
					$this->idCierre = $linea['idcierre'];
				}
			}
			if ($this->idCierre != 0){
				$elsql = "update venta set idCierre = " . $this->idCierre;
				list($year,$mon,$day) = explode('-',date_format($this->fechaini, 'Y-m-d'));
				$fecha2Utc = date('Y-m-d',mktime(0,0,0,$mon,$day-1,$year));     
				$elsql .= " where venta.fechaapro >= '" . $fecha2Utc . $this->horaini . "' and venta.fechaapro <= '" . date_format($this->fechafin, 'Y-m-d')  . $this->horafin . "' and idcierre = 0";
				$res = $link->bdEjecutar($elsql);
			}
		}
		if ($this->idCierre != 0){
			$this->mensaje = "SI";
		}
	}

	function yaexiste($pNumTransf,$xtipo){
		$link= new mimysql();
		$this->idCierre = 0;
		switch ($xtipo) {
			case "N":
				$var = "numtransf";
				$xid = "existetransf";
				break;
			case "S":
				$var = "transfsim";
				$xid = "existesim";
				break;
			case "T":
				$var = "transftom";
				$xid = "existetom";
				break;
			case "G":
				$var = "transfgio";
				$xid = "existegio";
				break;
		}
		$res =  $link->bdEjecutar("select idcierre from cierre where " . $var . " = '" . $pNumTransf . "'");
		$this->mensaje = "select idcierre from cierre where " . $var . " = '" . $pNumTransf . "'";
		if($link->bdCantLineas($res)>0){
			$linea =  mysql_fetch_array($res);
			$this->idCierre = $linea['idcierre'];
			$this->cargar();
		}else{
			$this->limpiar();
		}
		if ($this->idCierre == 0){
			$this->mensaje = "NO";
			$respuesta = "<span id='" . $xid . "' existe='NO' style='font-weight:bold;color:red;'>N&uacute;mero de transacción no existe</span>";
		}else{
			$this->mensaje = "SI";
			$respuesta = "<span id='" . $xid . "' existe='SI' style='font-weight:bold;color:blue;'>N&uacute;mero de transacción ya existe (" . date_format($this->fechaini, 'd/m/Y') . ")</span>";
		}
		return $respuesta;
	}
	
	function guardaRialze($pTransf,$pSimosa,$pTommy,$pGiovanni){
		$tira = "";
		$this->yaexiste($pSimosa,"S");
		if ($this->mensaje == "SI"){
			$tira .= $this->mensaje . " " . $this->idCierre . "<h2 align='center'>No se pueden guardar las transferencias porque la transferencia de Simosa " . $pSimosa . " ya existe</h2>";
		}else{
			$this->yaexiste($pTommy,"T");
			if ($this->mensaje == "SI"){
				$tira .= "<h2 align='center'>No se pueden guardar las transferencias porque la transferencia de Tommy " . $pTommy . " ya existe</h2>";
			}else{
				$this->yaexiste($pGiovanni,"G");
				if ($this->mensaje == "SI"){
					$tira .= "<h2 align='center'>No se pueden guardar las transferencias porque la transferencia de Giovanni " . $pGiovanni . " ya existe</h2>";
				}else{
					$this->yaexiste($pTransf,"N");
					if ($this->mensaje == "SI"){
						$this->transfSim = $pSimosa;
						$this->transfTom = $pTommy;
						$this->transfGio = $pGiovanni;
						$this->guardar();
						if ($this->mensaje == "SI")
						{
							$tira .= "<h2 align='center'>La transferencia se guard&oacute; correctamente</h2>";
						}else{
							$tira .= "<h3 align='center'>La transferencia no se guard&oacute;</h3>";
						}
					}else{
						$tira .= "<h2 align='center'>No se pueden guardar las transferencias porque la transferencia " . $pTransf . " no existe</h2>";
					}
				}
			}
		}
		return $tira;
	}
	
	function reporte($tiporepo,$txttransf,$txtfecha,$txtliquida,$txtmonto,$guardar,$txtfecha2,$ruta,$boleto,$excel,$resu,$punto,$tipo,$formato){
		$tira = "";
		//$tira .= "Tiporeporte: " . $tiporepo . "<br/>";
		//$tira .= "Transf: " . $txttransf . "<br/>";
		//$tira .= "Fecha1: " . $txtfecha . "<br/>";
		//$tira .= "Liquida: " . $txtliquida . "<br/>";
		//$tira .= "Guardar: " . $guardar . "<br/>";
		//$tira .= "Fecha2: " . $txtfecha2 . "<br/>";
		//$tira .= "Resu: " . $resu . "<br/>";
		//$tira .= "Punto: " . $punto . "<br/>";
		//$tira .= "Monto: " . $txtmonto . "<br/>";
		//$tira .= "Ruta: " . $ruta . "<br/>";
		//$tira .= "Boleto: " . $boleto . "<br/>";
		//$tira .= "FechaUTC: " . $fechaUtc . "<br/>";
		//$tira .= "Excel: " . $excel . "<br/>";
		//$tira .= "Tipo: " . $tipo . "<br/>";
		//$tira .= "Rialze: " . $tipo . "<br/>";
		//$tira .= "Formato: " . $formato . "<br/>";
		$txtmonto = str_replace(",", "", $txtmonto); 
		$this->limpiar();
		$donde = "XX";
		$encabeza = "";
		switch ($tiporepo) {
			case "1":
				$resu = 0;
				$fechaUtc = fechatoUTC($txtfecha);
				$this->numero = $txttransf;
				$this->liquida = $txtliquida;
				$this->fecha = new DateTime($fechaUtc);
				$this->fechaini = new DateTime($fechaUtc);
				if (empty($txtfecha2)){
					$fecha2Utc = $fechaUtc;
				}else{
					$fecha2Utc = fechatoUTC($txtfecha2);
				}
				$this->fechafin = new DateTime($fecha2Utc);
				list($year,$mon,$day) = explode('-',$fechaUtc);
				$fechaXUtc = date('Y-m-d',mktime(0,0,0,$mon,$day-1,$year));     
				$this->monto = $txtmonto;
				$donde = "where venta.fechaapro >= '" . $fechaXUtc . $this->horaini . "' and venta.fechaapro <= '" .date_format($this->fechafin, 'Y-m-d')  . $this->horafin . "' and venta.idcierre = 0";
				$encabeza = "Nueva Transferencia";
				if ($guardar == "1"){
					$this->yaexiste($txttransf,"N");
				    if ($this->Mensaje == "SI"){
					    //$tira .= $this->mensaje;
						$tira .= "<h2 align='center'>No se puede guardar la transferencia porque ya existe</h2>";
					}else{
						$this->numero = $txttransf;
						$this->liquida = $txtliquida;
						$this->fecha = new DateTime($fechaUtc);
						$this->fechaini = new DateTime($fechaUtc);
						$this->fechafin = new DateTime($fecha2Utc);
						list($year,$mon,$day) = explode('-',$fechaUtc);
						$fechaXUtc = date('Y-m-d',mktime(0,0,0,$mon,$day-1,$year));     
						$this->monto = $txtmonto;
						$this->guardar();
						if ($this->mensaje == "SI")
						{
							$tira .= "<h2 align='center'>La transferencia se guard&oacute; correctamente</h2>";
							$this->numero = $txttransf;
							$donde = "where cierre.numtransf = '" . $this->numero . "' ";
							$encabeza = "Transferencia Cerrada";

						}else{
							$tira .= "<h3 align='center'>La transferencia no se guard&oacute;</h3>";
						}
					}
				}
				break;
			case "2":
				$resu = 0;
				$this->numero = $txttransf;
				$this->yaexiste($txttransf,"N");
				if ($this->Mensaje == "NO"){
					$this->numero = $txttransf;
					$tira .= "<h2 align='center'>La transferencia no existe</h2>";
				}
				$donde =  "where cierre.numtransf = '" . $this->numero . "' ";
				$encabeza = "Transferencia Cerrada";
				break;
			case "3":
				$fechaUtc = fechatoUTC($txtfecha);
				$fecha2Utc = fechatoUTC($txtfecha2);
				$this->fecha = new DateTime($fechaUtc);
				$this->fechaini = new DateTime($fechaUtc);
				$this->fechafin = new DateTime($fecha2Utc);
				list($year,$mon,$day) = explode('-',$fechaUtc);
				$fechaUtc = date('Y-m-d',mktime(0,0,0,$mon,$day-1,$year));     
				$donde = "where venta.fechaapro >= '" . $fechaUtc . $this->horaini . "' and venta.fechaapro <= '" . date_format($this->fechafin, 'Y-m-d') . $this->horafin . "'";
				$encabeza = "Reporte Por Fechas";
				break;
			case "5":
				//$this->numero = $boleto;
				$resu = 0;
				$donde = "where dventa.factura = '" . $boleto . "' ";
				$encabeza = "Por N&uacute;mero de Boleto";
				break;
		}
		//$tira .= $donde;
		if ($resu == 0){
			if ($formato == "1"){
				$tira .= $this->devuelvetabanco($donde,$tipo,$encabeza,$excel,$punto);
			}else{
				$tira .= $this->devuelvetabla($donde,$tipo,$encabeza,$excel,$punto);
			}
		}else{
			$tira .= $this->devuelvetablaresu($donde,$tipo,$encabeza,$excel,$punto);
		}
		//$tira .= $this->seleccion($donde). " order by venta.fecha,1,venta.factura ";
		return $tira;
	}
	
	function devuelvetabla($donde,$tipo,$encabeza,$excel,$ppunto){
       $link= new mimysql();
	   $coma = ',';
	   $punto = '.';
	   if ($excel == 1)
	   {
	       $coma = '';
		   $punto = $ppunto;
	   }
		$lacons = $this->seleccion($donde) . " order by venta.fecha,1,venta.factura ";
		$res =  $link->bdEjecutar($lacons);
		$tabla = "";
		$monto = 0;
		$cuenta = 0;
		$comision = 0;
		$imponible = 0;
		$mcomibanco = 0;
		$transf = 0;
		$tranrialze = 0;
		$transgio = 0;
		$transtom = 0;
		$transsim = 0;
       if($link->bdCantLineas($res)>0){
			$tabla .= "<h2 class='centro'>Transportes Jaco S.A.</h2> ";
			$tabla .= "<h3 class='centro'>" . $encabeza . "</h3> ";
			$tabla .= "<table border='1' style='border-collapse:collapse'> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Transferencia</th> ";
			$tabla .= "<td>" . $this->numero . "</td> ";
			$tabla .= "<th scope='col'>Liquidaci&oacute;n</th> ";
			$tabla .= "<td>" . $this->liquida . "</td> ";
			$tabla .= "<th colspan='5' scope='col' class='izq'>Fecha de Reporte</th> ";
			$tabla .= "<td>" . date_format(new DateTime(), 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . date_format(new DateTime(), 'H:i') . "</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			if ($tipo==1){
				$tabla .= "<td class='centro'>&nbsp</td> ";
				$tabla .= "<td class='centro'>&nbsp</td> ";
				$tabla .= "<td class='centro'>&nbsp</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Monto Total</th> ";
			$tabla .= "<td style=\"mso-number-format:'#,##0.00';\">" . number_format($this->monto, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td>&nbsp</td> ";
			$tabla .= "<td>&nbsp</td> ";
			$tabla .= "<th scope='col' colspan='5' class='izq'>Comisi&oacute;n Banco</th> ";
			$tabla .= "<td class='izq'>4.50%</td> ";
			$tabla .= "<td>&nbsp</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq'>15.00%</td> ";
			}else{
				$tabla .= "<td>&nbsp</td> ";
			}
			if ($tipo==1){
				$tabla .= "<td colspan='3' class='centro'># Transferencias</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Desde/Hasta</th> ";
			$tabla .= "<td>" . date_format($this->fechaini, 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . date_format($this->fechafin, 'd/m/Y') . "</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<th scope='col' colspan='6' class='centro'><<------------------------ MONTOS ------------------------>></th> ";
			$tabla .= "<th scope='col'># Autoriza</th> ";
			$tabla .= "<th scope='col'>Factura de</th> ";
			if ($tipo==1){
				$tabla .= "<td class='centro'>" . $this->transfGio . "</td> ";
				$tabla .= "<td class='centro'>" . $this->transfTom . "</td> ";
				$tabla .= "<td class='centro'>" . $this->transfSim . "</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'># Boleto</th> ";
			$tabla .= "<th scope='col'>Fecha</th> ";
			$tabla .= "<th scope='col'>Fecha Viaje</th> ";
			$tabla .= "<th scope='col'>Tipo Boleto</th> ";
			$tabla .= "<th scope='col' class='izq'>Boleto</th> ";
			$tabla .= "<th scope='col' class='izq'>Servicio</th> ";
			$tabla .= "<th scope='col' class='izq'>Imponible</th> ";
			$tabla .= "<th scope='col' class='izq'>Com. BNCR</th> ";
			$tabla .= "<th scope='col' class='izq'>A Jac&oacute;</th> ";
			$tabla .= "<th scope='col' class='izq'>A Rialze</th> ";
			$tabla .= "<th scope='col'>Banco</th> ";
			$tabla .= "<th scope='col'>Rialze</th> ";
			if ($tipo==1){
				$tabla .= "<th scope='col' class='izq'>Giovanni</th> ";
				$tabla .= "<th scope='col' class='izq'>Tommy</th> ";
				$tabla .= "<th scope='col' class='izq'>Simosa</th> ";
			}
			$tabla .= "</tr> ";
	        while($linea =  mysql_fetch_array($res)){
				$tabla .= "<tr> ";
				$tabla .= "<td>" . $linea["idtiquete"] . "</td> ";
				$tabla .= "<td>" . date_format(new DateTime($linea["fecha"]), 'd/m/Y') . "</td> ";
				$tabla .= "<td>" . date_format(new DateTime($linea["fechaviaje"]), 'd/m/Y') . " " . $linea["hora"] . "</td> ";
				$tabla .= "<td>" . $linea["ruta"] . " " . $linea["producto"] . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["monto"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["comision"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["imponible"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["mcomibanco"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transf"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["tranrialze"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td>" . $linea["aprobacion"] . "</td> ";
				$tabla .= "<td>" . $linea["factura"] . "</td> ";
				if ($tipo==1){
					$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transgio"], 2, $punto, $coma) . "</td> ";
					$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transtom"], 2, $punto, $coma) . "</td> ";
					$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transsim"], 2, $punto, $coma) . "</td> ";
				}
				$tabla .= "</tr> ";
				$cuenta++;
				$monto += $linea["monto"];
				$comision += $linea["comision"];
				$imponible += $linea["imponible"];
				$mcomibanco += $linea["mcomibanco"];
				$transf += $linea["transf"];
				$tranrialze += $linea["tranrialze"];
				$transgio += $linea["transgio"];
				$transtom += $linea["transtom"];
				$transsim += $linea["transsim"];
			}
			$tabla .= "<tr class='totales'> ";
			$tabla .= "<td  colspan='3'>Totales Finales</td> ";
			if ($cuenta == 1){
			$tabla .= "<td class='izq'>un boleto</td> ";
			}else{
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($cuenta, 0, $punto, $coma) . " boletos </td> ";
			}
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($monto, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($comision, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($imponible, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($mcomibanco, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transf, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($tranrialze, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transgio, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transtom, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transsim, 2, $punto, $coma) . "</td> ";
			}
			$tabla .= "</tr> ";

			$tabla .= "<tr> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td colspan='2' class='izq'>Prueba de Revisi&oacute;n</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($this->monto - $transf, 2, $punto, $coma) . "</td> ";
			//if ($tipo==1){
			//	$tabla .= "<td colspan='3' class='izq'>Prueba de Revisi&oacute;n 2</td> ";
			//	$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($tranrialze - $transgio - $transtom - $transsim, 2, $punto, $coma) . "</td> ";
			//	$tabla .= "<td>&nbsp;</td> ";
			//}
			//else{
				$tabla .= "<td>&nbsp;</td> ";
				$tabla .= "<td>&nbsp;</td> ";
			//}
			$tabla .= "</tr> ";
 			$tabla .= "</table>";


		}else{
			$tabla = "No se encontraron datos";
		}
		$this->cuenta = $cuenta;
		$this->montoComision = $comision;
		$this->imponible = $imponible;
		$this->montoComisionBanco = $mcomibanco;
		$this->montoRealTransf = $transf;
		$this->montoTransfRialze = $tranrialze;
		$this->montoTransfGio = $transgio;
		$this->montoTransfTom = $transtom;
		$this->montoTransfSim = $transsim;
	   return $tabla;
	}

	function devuelvetablaresu($donde,$tipo,$encabeza,$excel,$ppunto){
		$link= new mimysql();
		$coma = ',';
		$punto = '.';
		if ($excel == 1)
		{	
			$coma = '';
			$punto = $ppunto;
		}
		$elsql = $this->seleccion($donde) . " order by 1,venta.fecha,venta.factura ";
		$res =  $link->bdEjecutar($elsql);
		$tabla = "";
		$monto = 0;
		$cuenta = 0;
		$comision = 0;
		$imponible = 0;
		$mcomibanco = 0;
		$transf = 0;
		$tranrialze = 0;
		$transgio = 0;
		$transtom = 0;
		$transsim = 0;
       if($link->bdCantLineas($res)>0){
			$tabla .= "<h2 class='centro'>Transportes Jaco S.A.</h2> ";
			$tabla .= "<h3 class='centro'>" . $encabeza . "</h3> ";
			$tabla .= "<table border='1' style='border-collapse:collapse' align='center'> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>&nbsp;</th> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<th colspan='4' scope='col' class='izq'>Fecha de Reporte</th> ";
			$tabla .= "<td>" . date_format(new DateTime(), 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . date_format(new DateTime(), 'H:i') . "</td> ";
			if ($tipo==1){
				$tabla .= "<td class='centro'>&nbsp</td> ";
				$tabla .= "<td class='centro'>&nbsp</td> ";
				$tabla .= "<td class='centro'>&nbsp</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Resumen</th> ";
			$tabla .= "<td style=\"mso-number-format:'#,##0.00';\"><AQUI></td> ";
			$tabla .= "<td>&nbsp</td> ";
			$tabla .= "<th scope='col' colspan='5' class='izq'>Comisi&oacute;n Banco</th> ";
			$tabla .= "<td class='izq'>4.50%</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq'>15.00%</td> ";
				$tabla .= "<td colspan='3' class='centro'># Transferencias</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Desde/Hasta</th> ";
			$tabla .= "<td>" . date_format($this->fechaini, 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . date_format($this->fechafin, 'd/m/Y') . "</td> ";
			$tabla .= "<th scope='col' colspan='6' class='centro'><<------------------------ MONTOS ------------------------>></th> ";
			if ($tipo==1){
				$tabla .= "<td class='centro'>" . $this->transfGio . "</td> ";
				$tabla .= "<td class='centro'>" . $this->transfTom . "</td> ";
				$tabla .= "<td class='centro'>" . $this->transfSim . "</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>#Liquidaci&oacute;n</th> ";
			$tabla .= "<th scope='col'>Fecha</th> ";
			$tabla .= "<th scope='col'>Cantidad</th> ";
			$tabla .= "<th scope='col' class='izq'>Boleto</th> ";
			$tabla .= "<th scope='col' class='izq'>Servicio</th> ";
			$tabla .= "<th scope='col' class='izq'>Imponible</th> ";
			$tabla .= "<th scope='col' class='izq'>Com. BNCR</th> ";
			$tabla .= "<th scope='col' class='izq'>A Jac&oacute;</th> ";
			$tabla .= "<th scope='col' class='izq'>A Rialze</th> ";
			if ($tipo==1){
				$tabla .= "<th scope='col' class='izq'>Giovanni</th> ";
				$tabla .= "<th scope='col' class='izq'>Tommy</th> ";
				$tabla .= "<th scope='col' class='izq'>Simosa</th> ";
			}
			$tabla .= "</tr> ";
			$primero = "SI";
			$numtransf = "XXCXC";
			$subcuenta = 0;
			$submonto = 0;
			$subcomision = 0;
			$subimponible = 0;
			$submcomibanco = 0;
			$subtransf = 0;
			$subtranrialze = 0;
			$subtransgio = 0;
			$subtranstom = 0;
			$subtranssim = 0;
			$montobanco = 0;
	        while($linea =  mysql_fetch_array($res)){
			    if ($linea["numtransf"] != $numtransf){
					if ($primero == "SI"){
						$primero = "NO";
					}else{
						$tabla .= "<tr> ";
						$tabla .= "<td>" . $numtransf . "</td> ";
						$tabla .= "<td>" . date_format(new DateTime($lafecha), 'd/m/Y') . "</td> ";
						$tabla .= "<td>" . number_format($subcuenta, 0, $punto, $coma) . " boletos </td> ";
						$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($submonto, 2, $punto, $coma) . "</td> ";
						$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subcomision, 2, $punto, $coma) . "</td> ";
						$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subimponible, 2, $punto, $coma) . "</td> ";
						$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($submcomibanco, 2, $punto, $coma) . "</td> ";
						$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtransf, 2, $punto, $coma) . "</td> ";
						$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtranrialze, 2, $punto, $coma) . "</td> ";
						if ($tipo==1){
							$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtransgio, 2, $punto, $coma) . "</td> ";
							$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtranstom, 2, $punto, $coma) . "</td> ";
							$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtranssim, 2, $punto, $coma) . "</td> ";
						}
						$tabla .= "</tr> ";
					}
					$numtransf = $linea["numtransf"];
					$lafecha = $linea["fecha"];
					$montobanco += $linea["montobanco"];
					$subcuenta = 0;
					$submonto = 0;
					$subcomision = 0;
					$subimponible = 0;
					$submcomibanco = 0;
					$subtransf = 0;
					$subtranrialze = 0;
					$subtransgio = 0;
					$subtranstom = 0;
					$subtranssim = 0;
				}
				$cuenta++;
				$monto += $linea["monto"];
				$comision += $linea["comision"];
				$imponible += $linea["imponible"];
				$mcomibanco += $linea["mcomibanco"];
				$transf += $linea["transf"];
				$tranrialze += $linea["tranrialze"];
				$transgio += $linea["transgio"];
				$transtom += $linea["transtom"];
				$transsim += $linea["transsim"];
				$subcuenta++;
				$submonto += $linea["monto"];
				$subcomision += $linea["comision"];
				$subimponible += $linea["imponible"];
				$submcomibanco += $linea["mcomibanco"];
				$subtransf += $linea["transf"];
				$subtranrialze += $linea["tranrialze"];
				$subtransgio += $linea["transgio"];
				$subtranstom += $linea["transtom"];
				$subtranssim += $linea["transsim"];
			}
			$tabla .= "<tr> ";
			$tabla .= "<td>" . $numtransf . "</td> ";
			$tabla .= "<td>" . date_format(new DateTime($lafecha), 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . number_format($subcuenta, 0, $punto, $coma) . " boletos </td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($submonto, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subcomision, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subimponible, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($submcomibanco, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtransf, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtranrialze, 2, $punto, $coma) . "</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtransgio, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtranstom, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($subtranssim, 2, $punto, $coma) . "</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr class='totales'> ";
			$tabla .= "<td  colspan='2'>Totales Finales</td> ";
			if ($cuenta == 1){
			$tabla .= "<td class='izq'>un boleto</td> ";
			}else{
			$tabla .= "<td class='izq'>" . number_format($cuenta, 0, $punto, $coma) . " boletos </td> ";
			}
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($monto, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($comision, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($imponible, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($mcomibanco, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transf, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($tranrialze, 2, $punto, $coma) . "</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transgio, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transtom, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transsim, 2, $punto, $coma) . "</td> ";
			}
			$tabla .= "</tr> ";

			$tabla .= "<tr> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td colspan='2' class='izq'>Prueba de Revisi&oacute;n</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($montobanco - $transf, 2, $punto, $coma) . "</td> ";
			if ($tipo==1){
				$tabla .= "<td colspan='3' class='izq'>Prueba de Revisi&oacute;n 2</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($tranrialze - $transgio - $transtom - $transsim, 2, $punto, $coma) . "</td> ";
			}
			else{
				$tabla .= "<td>&nbsp;</td> ";
			}
			$tabla .= "</tr> ";
 			$tabla .= "</table>";
			$tabla = str_replace("<AQUI>", number_format($montobanco, 2, $punto, $coma), $tabla); ;

		}else{
			$tabla = "No se encontraron datos";
		}
	   return $tabla;
	}

	
	
	function calcula($donde){
		$link= new mimysql();
	   $elsql = $this->seleccion($donde);
		$res =  $link->bdEjecutar($elsql);
		$monto = 0;
		$cuenta = 0;
		$comision = 0;
		$imponible = 0;
		$mcomibanco = 0;
		$transf = 0;
		$tranrialze = 0;
		$transgio = 0;
		$transtom = 0;
		$transsim = 0;
		if($link->bdCantLineas($res)>0){
	        while($linea =  mysql_fetch_array($res)){
				$cuenta++;
				$monto += $linea["monto"];
				$comision += $linea["comision"];
				$imponible += $linea["imponible"];
				$mcomibanco += $linea["mcomibanco"];
				$transf += $linea["transf"];
				$tranrialze += $linea["tranrialze"];
				$transgio += $linea["transgio"];
				$transtom += $linea["transtom"];
				$transsim += $linea["transsim"];
			}
		}
		$this->cuenta = $cuenta;
		$this->montoComision = $comision;
		$this->imponible = $imponible;
		$this->montoComisionBanco = $mcomibanco;
		$this->montoRealTransf = $transf;
		$this->montoTransfRialze = $tranrialze;
		$this->montoTransfGio = $transgio;
		$this->montoTransfTom = $transtom;
		$this->montoTransfSim = $transsim;
	}
	
	function seleccion($pDonde){
		$sentencia = "select IFNULL(cierre.numtransf,concat('Sin ',substring(venta.fecha,9,2),'/',substring(venta.fecha,6,2),'/',substring(venta.fecha,1,4))) as numtransf,  ";
		$sentencia .= "dventa.factura as idtiquete,venta.fecha,venta.fechaapro,dventa.fechaviaje,dventa.hora,  ";
		$sentencia .= "dventa.ruta,dventa.producto,dventa.monto,dventa.comision,  ";
		$sentencia .= "dventa.monto+dventa.comision as imponible,  ";
		$sentencia .= "round((dventa.monto+dventa.comision) * venta.comibanco / 100,2) as mcomibanco,  ";
		$sentencia .= "(dventa.monto+dventa.comision) - round((dventa.monto+dventa.comision) * venta.comibanco / 100,2) as transf,  ";
		$sentencia .= "dventa.comision - (round((dventa.monto+dventa.comision) * venta.comibanco / 100,2)) as tranrialze,  ";
		$sentencia .= "venta.aprobacion,venta.factura,  ";
		$sentencia .= "round((dventa.comision - (round((dventa.monto+dventa.comision) * venta.comibanco / 100,2))) * venta.comirialzeext / 100,2) as transtom,  ";
		$sentencia .= "round((dventa.comision - (round((dventa.monto+dventa.comision) * venta.comibanco / 100,2))) * venta.comirialzeext / 100,2) as transgio,  ";
		$sentencia .= "dventa.comision - (round((dventa.monto+dventa.comision) * venta.comibanco / 100,2)) - ((round((dventa.comision - (round((dventa.monto+dventa.comision) * venta.comibanco / 100,2))) * venta.comirialzeext / 100,2))*2) as transsim,  ";
		$sentencia .= "venta.idventa,venta.ip,venta.correo,venta.nombre, ";
		$sentencia .= "IFNULL(cierre.fechaini,'1900-01-01 00:00:00') as fechaini,IFNULL(cierre.fechafin,'1900-01-01 00:00:00') as fechafin, ";
		$sentencia .= "IFNULL(cierre.transfgio,'  ') as transfgio,IFNULL(cierre.transftom,'   ') as transftom, ";
		$sentencia .= "IFNULL(cierre.transfsim,'  ') as transfsim,IFNULL(cierre.montobanco,0) as montobanco, ";
		$sentencia .= "IFNULL(cierre.numliquida,' ') as numliquida,IFNULL(cierre.fechadi,'1900-01-01 00:00:00') as fechadi, ";
		$sentencia .= "IFNULL(cierre.fecha,'1900-01-01 00:00:00') as fechacierre ";
		$sentencia .= "from venta  ";
		$sentencia .= "inner join dventa ";
		$sentencia .= "on dventa.idventa = venta.idventa ";
		$sentencia .= "left join cierre on venta.idcierre = cierre.idcierre ";
		$sentencia .= $pDonde	. ' and venta.factura != " "';
		return $sentencia;
	}

    function selecbanco($pDonde){
		$sentence = "select b.idventa,case when substring(venta.numtar,1,1)='4' then 'Visa' else 'Mastercard' end as tipo, ";
		$sentence .= "b.imponible,substr(venta.numtar,13) as numtar,venta.aprobacion,venta.fechaapro,venta.nombre,venta.factura, ";
		$sentence .= "b.monto,b.comision,b.mcomibanco,b.transf,b.tranrialze,b.transtom,b.transgio,b.transsim,b.losbole ";
		$sentence .= "from  ";
		$sentence .= "( ";
		$sentence .= "select a.idventa,sum(a.monto) as monto,sum(a.comision) as comision,sum(a.imponible) as imponible,sum(a.mcomibanco) as mcomibanco, ";
		$sentence .= "sum(a.transf) as transf,sum(a.tranrialze) as tranrialze,sum(a.transtom) as transtom,sum(a.transgio) as transgio,";
		$sentence .= "sum(a.transsim) as transsim,count(*) as losbole ";
		$sentence .= "from ( ";
		$sentence .= $this->seleccion($pDonde);
		$sentence .= ") a ";
		$sentence .= "group by a.idventa ";
		$sentence .= ") b  ";
		$sentence .= "inner join venta on b.idventa = venta.idventa ";
		return $sentence;
	}
	
	function devuelvetabanco($donde,$tipo,$encabeza,$excel,$ppunto){
       $link= new mimysql();
	   $coma = ',';
	   $punto = '.';
	   if ($excel == 1)
	   {
	       $coma = '';
		   $punto = $ppunto;
	   }
		$lacons = $this->selecbanco($donde) . " order by venta.fecha,venta.idventa ";
		$res =  $link->bdEjecutar($lacons);
		$tabla = "";
		$monto = 0;
		$cuenta = 0;
		$comision = 0;
		$imponible = 0;
		$mcomibanco = 0;
		$transf = 0;
		$tranrialze = 0;
		$transgio = 0;
		$transtom = 0;
		$transsim = 0;
		$xlosbole = 0;
       if($link->bdCantLineas($res)>0){
			$tabla .= "<h2 class='centro'>Transportes Jaco S.A.</h2> ";
			$tabla .= "<h3 class='centro'>" . $encabeza . "</h3> ";
			$tabla .= "<table border='1' style='border-collapse:collapse'> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Transferencia</th> ";
			$tabla .= "<td>" . $this->numero . "</td> ";
			$tabla .= "<th scope='col'>Liquidaci&oacute;n</th> ";
			$tabla .= "<td>" . $this->liquida . "</td> ";
			$tabla .= "<th colspan='7' scope='col' class='izq'>Fecha de Reporte</th> ";
			$tabla .= "<td>" . date_format(new DateTime(), 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . date_format(new DateTime(), 'H:i') . "</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			if ($tipo==1){
				$tabla .= "<td class='centro'>&nbsp</td> ";
				$tabla .= "<td class='centro'>&nbsp</td> ";
				$tabla .= "<td class='centro'>&nbsp</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Monto Total</th> ";
			$tabla .= "<td style=\"mso-number-format:'#,##0.00';\">" . number_format($this->monto, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td>&nbsp</td> ";
			$tabla .= "<td>&nbsp</td> ";
			$tabla .= "<th scope='col' colspan='7' class='izq'>Comisi&oacute;n Banco</th> ";
			$tabla .= "<td class='izq'>4.50%</td> ";
			$tabla .= "<td>&nbsp</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq'>15.00%</td> ";
			}else{
				$tabla .= "<td>&nbsp</td> ";
			}
			if ($tipo==1){
				$tabla .= "<td colspan='3' class='centro'># Transferencias</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Desde/Hasta</th> ";
			$tabla .= "<td>" . date_format($this->fechaini, 'd/m/Y') . "</td> ";
			$tabla .= "<td>" . date_format($this->fechafin, 'd/m/Y') . "</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<th scope='col' colspan='6' class='centro'><<------------------------ MONTOS ------------------------>></th> ";
			$tabla .= "<th scope='col'>Factura de</th> ";
			if ($tipo==1){
				$tabla .= "<td class='centro'>" . $this->transfGio . "</td> ";
				$tabla .= "<td class='centro'>" . $this->transfTom . "</td> ";
				$tabla .= "<td class='centro'>" . $this->transfSim . "</td> ";
			}
			$tabla .= "</tr> ";
			$tabla .= "<tr> ";
			$tabla .= "<th scope='col'>Pedido</th> ";
			$tabla .= "<th scope='col'>Marca</th> ";
			$tabla .= "<th scope='col' class='izq'>Monto</th> ";
			$tabla .= "<th scope='col'>Tarjeta</th> ";
			$tabla .= "<th scope='col'>Autorizaci&oacute;n</th> ";
			$tabla .= "<th scope='col'>Fecha Registro</th> ";
			$tabla .= "<th scope='col'>Nombre</th> ";
			$tabla .= "<th scope='col' class='izq'>Boleto</th> ";
			$tabla .= "<th scope='col' class='izq'>Servicio</th> ";
			$tabla .= "<th scope='col' class='izq'>Imponible</th> ";
			$tabla .= "<th scope='col' class='izq'>Com. BNCR</th> ";
			$tabla .= "<th scope='col' class='izq'>A Jac&oacute;</th> ";
			$tabla .= "<th scope='col' class='izq'>A Rialze</th> ";
			$tabla .= "<th scope='col'>Rialze</th> ";
			if ($tipo==1){
				$tabla .= "<th scope='col' class='izq'>Giovanni</th> ";
				$tabla .= "<th scope='col' class='izq'>Tommy</th> ";
				$tabla .= "<th scope='col' class='izq'>Simosa</th> ";
			}
			$tabla .= "</tr> ";
	        while($linea =  mysql_fetch_array($res)){
				$tabla .= "<tr> ";
				$tabla .= "<td>" . $linea["idventa"] . "</td> ";
				$tabla .= "<td>" . $linea["tipo"] . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["imponible"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td>" . $linea["numtar"] . "</td> ";
				$tabla .= "<td>" . $linea["aprobacion"] . "</td> ";
				$tabla .= "<td>" . date_format(new DateTime($linea["fechaapro"]), 'd/m/Y H:i:s') . "</td> ";
				$tabla .= "<td>" . $linea["nombre"] . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["monto"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["comision"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["imponible"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["mcomibanco"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transf"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["tranrialze"], 2, $punto, $coma) . "</td> ";
				$tabla .= "<td>" . $linea["factura"] . "</td> ";
				if ($tipo==1){
					$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transgio"], 2, $punto, $coma) . "</td> ";
					$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transtom"], 2, $punto, $coma) . "</td> ";
					$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($linea["transsim"], 2, $punto, $coma) . "</td> ";
				}
				$tabla .= "</tr> ";
				$cuenta++;
				$monto += $linea["monto"];
				$comision += $linea["comision"];
				$imponible += $linea["imponible"];
				$mcomibanco += $linea["mcomibanco"];
				$transf += $linea["transf"];
				$tranrialze += $linea["tranrialze"];
				$transgio += $linea["transgio"];
				$transtom += $linea["transtom"];
				$transsim += $linea["transsim"];
				$xlosbole += $linea["losbole"];
			}
			$tabla .= "<tr class='totales'> ";
			$tabla .= "<td  colspan='2'>Totales Finales</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($imponible, 2, $punto, $coma) . "</td> ";
			if ($cuenta == 1){
				$tabla .= "<td class='izq' >una compra</td> ";
			}else{
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($cuenta, 0, $punto, $coma) . " compras </td> ";
			}
			if ($xlosbole == 1){
				$tabla .= "<td class='izq' >un boleto</td> ";
			}else{
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($xlosbole, 0, $punto, $coma) . " boletos </td> ";
			}
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($monto, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($comision, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($imponible, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($mcomibanco, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transf, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($tranrialze, 2, $punto, $coma) . "</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			if ($tipo==1){
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transgio, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transtom, 2, $punto, $coma) . "</td> ";
				$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($transsim, 2, $punto, $coma) . "</td> ";
			}
			$tabla .= "</tr> ";

			$tabla .= "<tr> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td>&nbsp;</td> ";
			$tabla .= "<td colspan='2' class='izq'>Prueba de Revisi&oacute;n</td> ";
			$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($this->monto - $transf, 2, $punto, $coma) . "</td> ";
			//if ($tipo==1){
			//	$tabla .= "<td colspan='3' class='izq'>Prueba de Revisi&oacute;n 2</td> ";
			//	$tabla .= "<td class='izq' style=\"mso-number-format:'#,##0.00';\">" . number_format($tranrialze - $transgio - $transtom - $transsim, 2, $punto, $coma) . "</td> ";
			//	$tabla .= "<td>&nbsp;</td> ";
			//}
			//else{
				$tabla .= "<td>&nbsp;</td> ";
				$tabla .= "<td>&nbsp;</td> ";
			//}
			$tabla .= "</tr> ";
 			$tabla .= "</table>";


		}else{
			$tabla = "No se encontraron datos";
		}
		$this->cuenta = $cuenta;
		$this->montoComision = $comision;
		$this->imponible = $imponible;
		$this->montoComisionBanco = $mcomibanco;
		$this->montoRealTransf = $transf;
		$this->montoTransfRialze = $tranrialze;
		$this->montoTransfGio = $transgio;
		$this->montoTransfTom = $transtom;
		$this->montoTransfSim = $transsim;
	   return $tabla;
	}
	
	
}


?>