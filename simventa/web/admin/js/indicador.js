function actualice(){
        traeajax("divtodo","indicador.php?op="+op,null,fin_actualice);
} 
function fin_actualice(dat){
 setTimeout(actualice,5000);  
   }
function llegadacustom(datos,lafuncion){
  lafuncion();
}
function cambio(){
  if(op=="1") //esto es un truco para que cambie y no espere a que se termine de desplazar
    traeajax("divtodo","indicador.php?op=2",null,fin_cambio);
  else
    traeajax("divtodo","indicador.php?op=1",null,fin_cambio);
  desplaza();
}
function fin_cambio(){

}
function desplaza(){
 var velocidad=10;
 var tampix=5;
 var tam = $("#tdizq").width();
 $("#tdizq").html('');
 $("#tdder").html('');
 if(op=="1"){
   if(tam<200){
     $("#tdizq").width(tam+tampix);
     setTimeout(desplaza,velocidad);
   }
   else{
      op="2";
     $("#tdflecha").css("background-image","url('flechaizq.png')");
     $("#tdizq").html('Tiquetes vendidos');
     $("#tdder").html('&nbsp;');
     $("#tdflecha").css("background-color","#2049be");
   }
 }
 else{
   if(tam>30){
     $("#tdizq").width(tam-tampix);
     setTimeout(desplaza,velocidad);
   }
   else{
      op="1";
     $("#tdflecha").css("background-color","#8632d8");
     $("#tdflecha").css("background-image","url('flechader.png')");
     $("#tdizq").html('&nbsp;');
     $("#tdder").html('Sesiones iniciadas');
   }
 }

}


