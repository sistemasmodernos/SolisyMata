function cerrarjs(){
  var res= confirm ("Esta seguro(a) que desea realizar el cierre?");
 if(res){
   $("#formcierre").attr("action","cierrevta.php?do=cerrar");
   $("#formcierre").submit();
}
}
