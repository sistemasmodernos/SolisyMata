<?php
      $xy = $_POST['b'];
      $xtip = $_POST['tipo'];
      if(!empty($xy)) {
        comprobar($xy,$xtip);
      }
       
      function comprobar($b,$xtip) {
        include_once('mysql.php');
		include_once('transferencia.php');   
		$transf = new Transferencia();
		echo $transf->yaexiste($b,$xtip);
      }     
?>