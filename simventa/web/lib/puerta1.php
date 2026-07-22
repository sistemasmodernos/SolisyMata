<?php 
include_once('lib/mysql.php');
include_once('lib/oventa.php');
include_once('lib/doventa.php');
include_once('lib/utiles.php');
$ini = ini_set("soap.wsdl_cache_enabled", 0);

class Puerta1{
    var $usu;
    var $pass;
    var $idventa;
    var $tarjeta;
    var $aprobacion;
    function __construct(){
        $this->usu='vtaonline';
        $this->pass='123456';
    }
    function Precios($matriztiq){
        
        $elxml= new SimpleXMLElement("<?xml version='1.0' ?>\n<tabla></tabla>");
        for($x=0;$x<count($matriztiq);$x++){
          $linea=$elxml->addChild("reg");
          $linea->addChild("idlincompra",$matriztiq[$x]["idlincompra"]);
          $linea->addChild("idruta",$matriztiq[$x]["idruta"]);
          $linea->addChild("idviaje",$matriztiq[$x]["idviaje"]);
          $linea->addChild("idparada1",$matriztiq[$x]["idparada"]);
          $linea->addChild("idparada2",$matriztiq[$x]["idparada"]);
          $linea->addChild("idproducto",$matriztiq[$x]["idproducto"]);
          $linea->addChild("cantidad",$matriztiq[$x]["cantidad"]);
          $linea->addChild("precio","0");          
        }
        $ws=$this->DevWS();
        $res=$ws->wsPrecios($this->usu,$this->pass,$elxml->asXML());
        return $this->xml2array($res);
            
    }
    function Apartar($matriztiq,$pnombre,$pcorreo){
        $cli = new Cliente();
        $cli->idCliente=1;
        $cli->Cargar();
        

      //aqui graba  la petición pero en la base de datos administrativa
      $oven = new oventa();
      $oven->fecha= date('Y-m-d M:s');
      $oven->ip  = $_SERVER['REMOTE_ADDR'] ;
      $oven->cantidad = 0;
      $oven->nombre = $pnombre;
      $oven->correo = $pcorreo;
      $oven->idcliente=1;


      $elxml= new SimpleXMLElement("<?xml version='1.0' ?>\n<tabla></tabla>");
        for($x=0;$x<count($matriztiq);$x++){
          $linea=$elxml->addChild("reg");
          $linea->addChild("idlincompra",$matriztiq[$x]["idlincompra"]);
          $linea->addChild("idruta",$matriztiq[$x]["idruta"]);
          $linea->addChild("idviaje",$matriztiq[$x]["idviaje"]);
          $linea->addChild("idparada1",$matriztiq[$x]["idparada"]);
          $linea->addChild("idparada2",$matriztiq[$x]["idparada"]);
          $linea->addChild("idproducto",$matriztiq[$x]["idproducto"]);
          $linea->addChild("cantidad",$matriztiq[$x]["cantidad"]);
          $linea->addChild("depie",$matriztiq[$x]["depie"]);
          $linea->addChild("precio",$matriztiq[$x]["precio"]); 
          $linea->addChild("nomruta",$matriztiq[$x]["nomruta"]." ".$matriztiq[$x]["fecha"]." ".$matriztiq[$x]["hora"]);
          
          for($ww=0;$ww<$matriztiq[$x]["cantidad"];$ww++){
              $doven= $oven->agregaTiquete();
              $doven->idtiquete     =0 ;
              $doven->monto         = $matriztiq[$x]["precio"];
              $doven->asiento        = 0;
              $doven->fechaviaje   = fechatoUTC($matriztiq[$x]["fecha"]);
              $doven->hora            = $matriztiq[$x]["hora"];
              $doven->idviaje         = $matriztiq[$x]["idviaje"]+0;
              $doven->idruta          = $matriztiq[$x]["idruta"]+0;
              $doven->ruta             = trim($matriztiq[$x]["nomruta"]);
              $doven->comision     = $matriztiq[$x]["comision"]+0;
              $doven->idproducto  = $matriztiq[$x]["idproducto"];
              $doven->producto     = trim($matriztiq[$x]["nomproducto"]);
              $doven->comirialze    = $cli->comirialze;
              $doven->comibanco = $cli->comibanco;
          }
                

          for($ww=0;$ww<$matriztiq[$x]["depie"];$ww++){
              $doven= $oven->agregaTiquete();
              $doven->idtiquete     =0 ;
              $doven->monto         = $matriztiq[$x]["precio"];
              $doven->asiento        = -1;
              $doven->fechaviaje   = $matriztiq[$x]["fecha"];
              $doven->hora            = $matriztiq[$x]["hora"];
              $doven->idviaje         = $matriztiq[$x]["idviaje"]+0;
              $doven->idruta          = $matriztiq[$x]["idruta"]+0;
              $doven->ruta             = trim($matriztiq[$x]["nomruta"]);
              $doven->comision     = $matriztiq[$x]["comision"]+0;
              $doven->idproducto  = $matriztiq[$x]["idproducto"];
              $doven->producto     = trim($matriztiq[$xj]["nomproducto"]);
               $doven->comirialze    = $cli->comirialze;
              $doven->comibanco = $cli->comibanco;
          }
        }        
        $ws=$this->DevWS();
        //echo $elxml->asXML(); 
        $res=$ws->wsApartar($this->usu,$this->pass,$elxml->asXML(),$pnombre);
        if(substr($res,0,5)=="ERROR")
          return  $res;
        $numeros=explode(",",$res);
        for($x=0;$x<count($numeros);$x++)
           $oven->tiquetes[$x]->idtiquete=$numeros[$x] ; 
        $oven->crear();
        $this->idventa= $oven->idventa;
        return $res;
        
}
  function GuardaRespuesta($respuesta,$prazon){
       $stringrespuesta=implode(",",$respuesta);
        $oven = new oventa();
        $oven->idventa = $this->idventa;
        $oven->cargar();
        $oven->GuardaRespuesta($stringrespuesta,$prazon);
      }

    function Vender($ptiquetes){
        $oven = new oventa();
        $oven->idventa = $this->idventa;
        
        $oven->cargar();
        //aquí carga los número de tiquetes de la bd y no de la variable
        $ptiquetes="";
        for($x=0;$x< count($oven->tiquetes);$x++)
            $ptiquetes.=$oven->tiquetes[$x]->idtiquete.",";
        $ptiquetes=substr($ptiquetes,0,strlen($ptiquetes)-1);
        if($oven->factura==""){
        $ws=$this->DevWS();
        $res=$ws->wsVender($this->usu,$this->pass,$ptiquetes);
        if(substr($res,0,5)=="ERROR")
         {
        $oven = new oventa();
        $oven->idventa = $this->idventa;
        $oven->cargar();
        $ppara=$oven->correo.",soporte@rialze.com";
        $ptitulo="Correo automático: Situación Tipo  A3";
        $pmensaje="Estimado ".$oven->nombre.", 
        al momento de enviar  la consulta el sistema le reservó su espacio, 
        pero por situaciones ajenas a nuestro control, su tiquete no pudo ser asignado aunque el dinero si fue rebajado de su cuenta.
       Ya el departamento de Servicio el Cliente fue notificado y se estará comunicando con usted para resolver esta situación ";
            enviarcorreo($ppara,$ptitulo,$pmensaje);
            echo $res;
        }     
        $arr = $this->xml2array($res);
        $oven = new oventa();
        $oven->idventa = $this->idventa;
        $oven->cargar();
        $oven->fechaapro=date('Y-m-d H:i:s') ;
        $oven->numtar = $this->tarjeta;
        $oven->aprobacion = $this->aprobacion;
        for($x=0;$x<count($arr);$x++){
            for($y2=0;$y2<count($oven->tiquetes);$y2++){
               
               $num1= $arr[$x]["idtiquete"];
               $num2= $oven->tiquetes[$y2]->idtiquete;
        //       echo "Revisando ".$y2." ".$num1." -- ". $num2."<br/> ";        
               if($num1 == $num2)
                   {
         //             echo "encontro ".$arr[$x]["factura"]."<br/> "; 
                       $oven->tiquetes[$y2]->factura=$arr[$x]["factura"];
                       $oven->tiquetes[$y2]->asiento=$arr[$x]["asiento"]; 
                }
                }
    }
       $oven->aplicaventa();
       }
       array_push($arr,array("numero"=>$oven->factura,"impresion"=>$oven->comprobante()));
       
        return $arr;

    }
    function Rutas(){
        $ws=$this->DevWS();
        $res=$ws->wsRutas($this->usu,$this->pass);
        //echo $res;
         if(substr($res,0,5)=="ERROR")
            echo $res;
         else   
            $arr = $this->xml2array($res);
        return $arr;
    }
    function Paradas(){
        $ws=$this->DevWS();
        $res=$ws->wsParadas($this->usu,$this->pass);
        $arr = $this->xml2array($res);
        return $arr;
        
    }
    function Viajes($pruta,$pdesde,$phasta){
        $ws=$this->DevWS();
        $res=$ws->wsViajes($this->usu,$this->pass,$pruta,$pdesde,$phasta);
//        "aqui la vara" .$this->usu.$this->pass.$pruta.$pdesde.$phasta;
        $arr = $this->xml2array($res);
        $r1 = $arr;
        if($r1==null)
          return array();
        else
          return $r1;
        
    }
    function AsientosDisponibles($pviaje){
        $ws=$this->DevWS();
        $res=$ws->wsDispo($this->usu,$this->pass,$pviaje);
        return $res;
    }
    
    function AsientosDisponiblesDP($pviaje){
        $ws=$this->DevWS();
        $res=$ws->wsDispoDP($this->usu,$this->pass,$pviaje);
        return $res;
    }
    
    function DevWS(){
        $servicio="http://transportesjacoruta655.com/webservice/webservice.php?wsdl"; //url del servicio
       // $servicio="http://localhost/webservice/webservice.php?wsdl"; //url del servicio
        $client = new SoapClient($servicio);
        return $client;
    }
   function Productos(){
        $ws=$this->DevWS();
        $res=$ws->wsProductos($this->usu,$this->pass);
        $arr = $this->xml2array($res);
        return $arr;
       
    }
   
    function xml2array($contents) { 
        if(!$contents) 
            return array(); 
        $res=array();
        $tabla=  new SimpleXMLElement($contents);
       
        foreach($tabla->reg as $reg){
            $nreg=array();
            foreach($reg->children() as $reg2){
               $nom = $reg2->getName();
              $nreg[$nom] =(string) $reg->$nom ;
            }
            array_push($res,$nreg);
        }
     return $res;
    }
}
?>
