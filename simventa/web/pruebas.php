<?php
include('lib/puerta1.php');
$pur= new Puerta1();
echo "<p>probando Precios<br/>";
echo $pur->Precios(67,2,2,1);
echo "</p>";

echo "<p>probando Rutas<br/>";
echo var_dump( $pur->Rutas());
echo "</p>";

echo "<p>probando Paradas<br/>";
echo var_dump($pur->Paradas());
echo "</p>";

echo "<p>probando Viajes<br/>";
echo var_dump( $pur->Viajes("1","2012-12-12","2012-12-13"));
echo "</p>";

echo "<p>probando Apartado<br/>";
$apar=$pur->Apartar(58,3,1,2);
echo var_dump( $apar);
echo "</p>";
echo "<p>probando Vender<br/>";
$apar=$pur->Vender($apar);
echo var_dump( $apar);
echo "</p>";



?>
