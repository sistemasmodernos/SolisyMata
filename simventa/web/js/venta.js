var ultimodispo='';
var ultimodispoDP='';

function pasos(num){
 switch (num){
  case 1:
	 $("#divpaso1").css("display","block");
	 $("#divpaso2").css("display","none");
	 $("#divpaso3").css("display","none");
  break;
  case 2:
         if($('#cbruta:checked').val()==null){
            alert("Por favor escoga primero la ruta");
            return;
         }
           
	 $("#divpaso1").css("display","none");
	 $("#divpaso2").css("display","block");
	 $("#divpaso3").css("display","none");
  break;
  case 3:
        lmen=validacampos();
        if(lmen!="")
        {
          alert(lmen);
          return;
        }

	$("#txtaccion").val("A");
 	$('#txtnomruta').val($('#cbruta:checked').next('label:first').html());
   	$('#txtnomparada').val($('#cbparada option:selected').text());
   	$('#txtnomproducto').val($('#cbproducto option:selected').text());
   	$('#txthora').val($('#cbhora option:selected').text());
        $('#txtram').val(Math.floor((Math.random()*1000)+1));
        document.forms["formventa"].submit();
  break;

}

}

function cambiadia(){
  var ruta ="enlacev.php?op=hora&fecha="+fechatoUTC($("#txtfecha").val())+
   "&ruta="+$('#cbruta:checked').val();

  enlace(ruta,fincambiadia);
}
function fincambiadia(dat){
  $("#cbhora").html(''); 
  $("#cbhora").append(dat);
  cambiahora();

}
function cambiahora(){
  var lahora;
  lahora = $('#cbhora option:selected').text();
  if(lahora.indexOf('EXTRA')!= -1)
    $("#div-mensaje-parada").css("display","block");
  else
    $("#div-mensaje-parada").css("display","none");
  habilitaparada();
  actudisponible();

}

function llegadacustom(datos,lafuncion){
  lafuncion();
}

function actudisponible(){
 var ruta ="enlacev.php?op=libre&viaje="+$("#cbhora").val();
 traeajax("divdisponible",ruta,null,fin_actudisponible);

}
function fin_actudisponible(){
  if(ultimodispo!=$("#divdisponible").html()){
    ultimodispo=$("#divdisponible").html();
    parpadeo();
  }
  if((ultimodispo.indexOf("de")==-1) && (ultimodispo.indexOf("dispo")==-1))
  {
    $("#trDP").css("display","table-row");
      if(ultimodispo.indexOf(" 0 ")!=-1){
    $("#txtcantidad").attr("disabled",true);
    $("#txtcantidad").val("0");
   }
    actudisponibleDP();
  }
  else{
    $("#trDP").css("display","none");
    $("#txtdepie").val("0");
    $("#txtcantidad").removeAttr("disabled");
  }

 setTimeout(actudisponible,5000);  
}

function parpadeo(){
 setTimeout(fin_parpadeo,4000);
  startBlink('blink');
}
function fin_parpadeo(){
 stopBlink('blink');

}
function actudisponibleDP(){
 var ruta ="enlacev.php?op=libreDP&viaje="+$("#cbhora").val();
 traeajax("divdisponibleDP",ruta,null,fin_actudisponibleDP);

}
function fin_actudisponibleDP(){
  fin_parpadeoDP();
  if(ultimodispoDP!=$("#divdisponibleDP").html()){
    ultimodispoDP=$("#divdisponibleDP").html();
    parpadeoDP();
  }
}

function parpadeoDP(){
 setTimeout(fin_parpadeoDP,4000);
  startBlinkDP('blinkDP');
}
function fin_parpadeoDP(){
 stopBlinkDP('blinkDP');

}

function calculamonto(){
 var ruta ="enlacev.php?op=precio"+
 "&viaje="+$("#cbhora").val()+
 "&cantidad="+$("#txtcantidad").val()+
 "&parada="+$("#cbparada").val();

 traeajax("tablaprecios",ruta,null,fincalculamonto);

}

function fincalculamonto(){
   	$('#spanruta').html($('#cbruta option:selected').text());
   	$('#spanparada').html($('#cbparada option:selected').text());
   	$('#spanhora').html($('#cbhora option:selected').text());
	 $("#divpaso1").css("display","none");
	 $("#divpaso2").css("display","none");
	 $("#divpaso3").css("display","block");

}

function hora12(lahora){
 
 xhor =lahora.substr(0,2);
 xmin = lahora.substr(4,2) 
 if(xhor>12)
  lahora=((xhor)-13)+":"+xmin+" pm";
 else
   if(xhor==12)
     lahora=xhor+":"+xmin+" pm";
   else
     lahora=lahora+" am";

 return lahora;
     
}


function cambiaproducto(){
     var ltipo = $("#cbproducto").val(); 
     if(ltipo==2  || ltipo==5){
        $("#trcedula").css("display","table-row");
        $("#tradulto").css("display","table-row");
        $("#trfecha").css("display","table-row");
     }   
     else
     {
        $("#trcedula").css("display","none");
        $("#tradulto").css("display","none");
        $("#trfecha").css("display","none");

}
}
function revisacheck(elcheck){
 if ($("#ckacepto").attr("checked")==true)
    $("#btpago").attr("disabled",false);
 else
    $("#btpago").attr("disabled",true); 

}

//validación de los campos

function validacampos(){
  var vmensaje="";

  //revisa ruta
  if($('input[name=cbruta]:radio:checked').val()=='')
    vmensaje+="- Debe escoger la ruta primero\n";

  //revisa la parada
  if($("#cbparada").val()=="NO")
   vmensaje=+"- Debe escoger la parada donde abordará el autobus\n";

  //revisa la cantidad de tiquetes
  if(parseInt($("#txtcantidad").val())>parseInt($("#divdisponible").html()))
    vmensaje+="- No existe la cantidad suficiente de asientos\n"+
    " disponibles ("+$("#divdisponible").html()+") para la cantidad solicitada ("+ $("#txtcantidad").val()+")\n";

//revisa la cantidad total
  if(parseInt($("#txtcantidad").val())>10)
    vmensaje+="- No puede comprar más de 10 tiquetes a la vez\n";

  //revisa la cantidad de tiquetes de pie
  if(parseInt($("#txtdepie").val())>0){
    if(parseInt($("#txtdepie").val())>parseInt($("#divdisponibleDP").html()))
       vmensaje+="- No existe la cantidad suficiente de espacios\n"+
       " disponibles ("+$("#divdisponibleDP").html()+") para la cantidad solicitada ("+ $("#txtdepie").val()+")\n";
   };
if(parseInt($("#txtdepie").val())<0)
  vmensaje+="No puede digitar la cantidad en negativo \n" ;
if(parseInt($("#txtcantidad").val())<0)
  vmensaje+="No puede digitar la cantidad en negativo \n" ;

//revisa la cantidad total
  if((parseInt($("#txtdepie").val())+parseInt($("#txtcantidad").val())+parseInt($("#spotrosven").html()))>10)
    vmensaje+="- No puede comprar más de 10 tiquetes en una sola compra\n";

 if((parseInt($("#txtdepie").val())+parseInt($("#txtcantidad").val()))<1)
    vmensaje+="- No ha escogido la cantidad\n";

 if((parseInt($("#cbproducto").val())==2 || parseInt($("#cbproducto").val()) == 5) && parseInt($("#txtdepie").val())+parseInt($("#txtcantidad").val()) > 1 )
   vmensaje+="- Para adulto mayor solo puede comprar un tiquete a la vez\n";

//revisa la fecha
  var fechahoy =  new Date();
  fechahoy =  new Date(fechahoy.getFullYear(),fechahoy.getMonth(),fechahoy.getDate());
  var cadefe = $("#txtfecha").val().split("/");
  ldia = cadefe[0];
  if(ldia.substr(0,1)=="0")
    ldia=ldia.substr(1,1);
  lmes = cadefe[1];
  if(lmes.substr(0,1)=="0")
   lmes=lmes.substr(1,1);
  lano= cadefe[2] ;
  var fecha2= new Date() ; 
  fecha2 = new Date(parseInt(lano),parseInt(lmes)-1,parseInt(ldia));
  if(fecha2<fechahoy)
   vmensaje+="- No puede comprar tiquetes con fecha menor a hoy\n";

//Adulto mayor
  var lproducto = $("#cbproducto").val()
  if(lproducto=="2" || lproducto=="5"){
    if($("#txtcedula").val()=="")
     vmensaje+="- Para comprar tiquetes de adulto mayor es necesario que digite la cédula del mismo\n";
    if($("#txtadulto").val()=="")
     vmensaje+="- Para comprar tiquetes de adulto mayor es necesario que digite el nombre del mismo\n";
    if($("#txtfechanac").val()=="")
     vmensaje+="- Para comprar tiquetes de adulto mayor es necesario que digite la fecha de nacimiento del mismo\n"; 
    else{
        cadefe = $("#txtfechanac").val().split("/");
        ldia = cadefe[0];
        if(ldia.substr(0,1)=="0")
         ldia=ldia.substr(1,1);
        lmes = cadefe[1];
        if(lmes.substr(0,1)=="0")
         lmes=lmes.substr(1,1);
        lano= cadefe[2] ;
        fecha2 = new Date(parseInt(lano),parseInt(lmes)-1,parseInt(ldia));
        ldif =Math.floor((fechahoy.getTime()-fecha2.getTime())/(1000*60*60*24*365))
        if(ldif<65)
         vmensaje+="- La fecha de nacimiento no corresponde a un adulto mayor\n";
   }

  }
  
  if($("#cbhora").val()=="NO")
     vmensaje+="No existe viaje disponible para esta fecha \n";
   

  return vmensaje;
  
}


function startBlink(laclase){
    window.blinker = setInterval(function(){
    $('.'+laclase).css('font-weight','bold');
    $('.'+laclase).css('background-color','yellow');
    	if(window.blink){
    	   $('.'+laclase).css('color','blue');
    	   window.blink=false;
    	 }
    	else{
    		$('.'+laclase).css('color','black');

    		window.blink = true;
    	}

    },300);
  }

function stopBlink(laclase){
    if(window.blinker){
       clearInterval(window.blinker);
       window.blinker=0;
    }
    $('.'+laclase).css('background-color','white');
    $('.'+laclase).css('color','blue');
    $('.'+laclase).css('font-weight','normal');
  } 

function startBlinkDP(laclase){
    window.blinkerDP = setInterval(function(){
    $('.'+laclase).css('font-weight','bold');
    $('.'+laclase).css('background-color','yellow');
    	if(window.blinkDP){
    	   $('.'+laclase).css('color','blue');
    	   window.blinkDP=false;
    	 }
    	else{
    		$('.'+laclase).css('color','black');

    		window.blinkDP = true;
    	}

    },300);
  }

function stopBlinkDP(laclase){
    if(window.blinkerDP){
       clearInterval(window.blinkerDP);
       window.blinkerDP=0;
   }
    $('.'+laclase).css('background-color','white');
    $('.'+laclase).css('color','blue');
    $('.'+laclase).css('font-weight','normal');
  } 

function validar_email(valor)
    {
        // creamos nuestra regla con expresiones regulares.
        var filter = /[\w-\.]{3,}@([\w-]{2,}\.)*([\w-]{2,}\.)[\w-]{2,4}/;
        // utilizamos test para comprobar si el parametro valor cumple la regla
        if(filter.test(valor))
            return true;
        else
            return false;
}




function submitpago(){
  var lmen="";
  if($("#txtnombre").val()=="")
     lmen+="No puede dejar el nombre ni el correo en blanco\n";
  if(!validar_email($("#txtcorreo").val()))
     lmen+="El correo no tiene un correcto formato\n ";
  if($("#txtcorreo").val()!=$("#txtcorreo2").val())
     lmen+="Los correos no son identicos";
  if(lmen!="")
   alert(lmen);
  else
   document.forms["formventa"].submit();
}

function seguircomprando(){
 var par={txtnombre:$("#txtnombre").val() , txtcorreo:$("#txtcorreo").val(), txtcorreo2:$("#txtcorreo2").val()};
 $.post("enlacev.php?op=guardadat",par,despuesseguircomprando);
}
function despuesseguircomprando(dat){
location.href='venta.php';
}


