function traeajax(nombrediv,ruta,parametros,funciondespues){
	if(parametros==null)
          parametros={};
	inicioEnvio();
	$.post(ruta,parametros,function(data){
	var res = data;
	llegadaDatos(res,nombrediv,funciondespues);
	});
}

function abrir(direccion, pantallacompleta, herramientas, direcciones, estado, barramenu, barrascroll, cambiatamano, ancho, alto, izquierda, arriba, sustituir){ 
    var opciones = "fullscreen=" + pantallacompleta + 
                 ",toolbar=" + herramientas + 
                 ",location=" + direcciones + 
                 ",status=" + estado + 
                 ",menubar=" + barramenu + 
                 ",scrollbars=" + barrascroll + 
                 ",resizable=" + cambiatamano + 
                 ",width=" + ancho + 
                 ",height=" + alto + 
                 ",left=" + izquierda + 
                 ",top=" + arriba; 
    var ventana = window.open(direccion,"venta",opciones,sustituir); 

}
function llegadaDatos(dat,nombrediv,funciondespues){
	var res = $(dat);
	var estadiv = $("#"+nombrediv);
	var revihtml = $("#"+nombrediv,res).html();
	estadiv.html(revihtml);
	llegadacustom(nombrediv,funciondespues);

}     
function inicioEnvio() 
{

}
function enlace(ruta,nombrefuncion){
	$.post(ruta,{},function(data){
	var res = data;
	fin_enlace(res,nombrefuncion);
	});

}
function fin_enlace(datos,nombrefuncion){
  nombrefuncion(datos);
}









/***************************/
//@Author: Adrian "yEnS" Mato Gondelle
//@website: www.yensdesign.com
//@email: yensamg@gmail.com
//@license: Feel free to use it, but keep this credits please!					
/***************************/

//SETTING UP OUR POPUP
//0 means disabled; 1 means enabled;
var popupStatus = 0;

///esta es la parte m'ia  para insertar las divisiones dentro del document din'amicamente
// Tommy 24/06/2011
function createPopup(theTitle,theHtml){
 var xdiv=   document.createElement('div');
  xdiv.id='popupContact';
  document.body.appendChild(xdiv);

 var xclose = document.createElement('a');
 xclose.id='popupContactClose';
  xdiv.appendChild(xclose);
 $(xclose).html('X');

 var xtitle = document.createElement('h1');
 xdiv.appendChild(xtitle);
 $(xtitle).html(theTitle);

 var xbody = document.createElement('p');
 xbody.id='contactArea';
 xdiv.appendChild(xbody);
 $(xbody).html(theHtml);

 var xdivbk = document.createElement('div');
 xdivbk.id='backgroundPopup';
 document.body.appendChild(xdivbk);

 preparePopup();
//centering with css
 centerPopup();
//load popup
 loadPopup();
}


//loading popup with jQuery magic!
function loadPopup(){
	//loads popup only if it is disabled
	if(popupStatus==0){
		$("#backgroundPopup").css({
			"opacity": "0.7"
		});
		$("#backgroundPopup").fadeIn("slow");
		$("#popupContact").fadeIn("slow");
		popupStatus = 1;
	}
}

//disabling popup with jQuery magic!
function disablePopup(){
	//disables popup only if it is enabled
	if(popupStatus==1){
		$("#backgroundPopup").fadeOut("slow");
		$("#popupContact").fadeOut("slow");
		popupStatus = 0;
		document.body.removeChild(document.getElementById("backgroundPopup"));
		document.body.removeChild(document.getElementById("popupContact"));
	}
}

//centering popup
function centerPopup(){
	//request data for centering
	var windowWidth = document.documentElement.clientWidth;
	var windowHeight = document.documentElement.clientHeight;
	var popupHeight = $("#popupContact").height();
	var popupWidth = $("#popupContact").width();
	//centering
	$("#popupContact").css({
		"position": "absolute",
		"top": windowHeight/2-popupHeight/2,
		"left": windowWidth/2-popupWidth/2
	});
	//only need force for IE6
	
	$("#backgroundPopup").css({
		"height": windowHeight
	});
	
}


//CONTROLLING EVENTS IN jQuery
function preparePopup(){
	
	//CLOSING POPUP
	//Click the x event!
	$("#popupContactClose").click(function(){
		disablePopup();
	});
	//Click out event!
	$("#backgroundPopup").click(function(){
		disablePopup();
	});
	//Press Escape event!
	$(document).keypress(function(e){
		if(e.keyCode==27 && popupStatus==1){
			disablePopup();
		}
	});

}




/**
 * This method is for Cross-site Origin Resource Sharing (CORS) POSTs
 *
 * @param string   url      the url to post to
 * @param mixed    data     additional data to send [optional]
 * @param function callback a function to call on success [optional]
 * @param string   type     the type of data to be returned [optional]
 */
function postCORS(url, data, callback, type)
{
    try {
        // Try using jQuery to POST
        jQuery.post(url, data, callback, type);
    } catch(e) {
        // jQuery POST failed
        var params = '';
        for (key in data) {
            params = params+'&'+key+'='+data[key];
        }
        // Try XDR, or use the proxy
        if (jQuery.browser.msie && window.XDomainRequest) {
            // Use XDR
            var xdr = new XDomainRequest();
            xdr.open("post", url);
            xdr.send(params);
            xdr.onload = function() {
                callback(xdr.responseText, 'success');
            };
        } else {
            try {
                // Use the proxy to post the data.
                request = new proxy_xmlhttp();
                request.open('POST', url, true);
                request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                request.send(params);
            } catch(e) {
                // could not post using the proxy
            }
        }
    }
}

//cambia formato de fecha 01/12/2011 a 2011-12-01

            function fechatoUTC(lcfecha){
                var cad = lcfecha.split('/');
                return cad[2]+"-"+cad[1]+"-"+cad[0];
            }

            function fechatoNormal(lcfecha){
                var cad = lcfecha.split('-');
                return cad[2]+"/"+cad[1]+"/"+cad[0];
            }




      <!-- Begin
      function getTime() {
         now = new Date(intStamp); // Trabajar con el formato timestamp
         // Obtener la fecha y hora en la que deberá terminar la sessión
         // en mi caso, la sesión la tengo establecida a 3600 segundos
         y2k = new Date($("#txthoraservidor").val());
         days = (y2k - now) / 1000 / 60 / 60 / 24;
         daysRound = Math.floor(days);
         hours = (y2k - now) / 1000 / 60 / 60 - (24 * daysRound);
         hoursRound = Math.floor(hours);
         minutes = (y2k - now) / 1000 /60 - (24 * 60 * daysRound) - (60 * hoursRound);
         minutesRound = Math.floor(minutes);
         seconds = (y2k - now) / 1000 - (24 * 60 * 60 * daysRound) - (60 * 60 * hoursRound) - (60 * minutesRound);
         secondsRound = Math.round(seconds);
         sec = (secondsRound == 1) ? " segundo" : " segundos";
         min = (minutesRound == 1) ? " minuto, " : " minutos, ";
         hr = (hoursRound == 1) ? " hora, " : " horas, ";
         dy = (daysRound == 1)  ? " d\355a, " : " d\355as, "
         //document.timeForm.input1.value = "Time remaining: " + daysRound  + dy + hoursRound + hr + minutesRound + min + secondsRound + sec;
         if (daysRound+hoursRound+minutesRound+secondsRound == '0000'){
            $("#session_timeout").html( '<span style="color: red;">La sesi\363n ha expirado,<br/>su carrito de compras fue vaciado</span><br />' + hoursRound + hr + minutesRound + min + secondsRound + sec);
                $('#btseguircomprando').click(function(e){
                   e.preventDefault();
                   terminasesion();
              });
                        
            
         } else {
            $("#session_timeout").html("Tiempo restante de esta sesi\363n: <br />" +  minutesRound + min + secondsRound + sec);
            newtime = window.setTimeout("getTime();", 1000);
            intStamp = intStamp + 1000; // Para avanzar un segundo en cada iteracion a partir de la fecha y hora actual obtenida desde el servidor
            if((minutesRound)==0 && (secondsRound==20)){
                var $modal = $('div.modal').omniWindow();
                $('#btseguircomprando').click(function(e){
                   e.preventDefault();
                   renuevasesion();
              });
              $modal.trigger('show');
          }
          
         } // endif
         $("#mensajetiempo").html($("#session_timeout").html());
      } // end function

      //  End -->

function renuevasesion(){
    $.post("enlacev.php?op=renuevasesion",{},
     function(retorno){
        $("#txthoraservidor").val($("#divtiempo",retorno).html());
        var $modal = $('div.modal').omniWindow();
        $modal.trigger('hide');

     });
}

function terminasesion(){
    $.post("enlacev.php?op=terminasesion",{},
     function(retorno){
        var $modal = $('div.modal').omniWindow();
        $modal.trigger('hide');
        location.href='venta.php';
     });

}





