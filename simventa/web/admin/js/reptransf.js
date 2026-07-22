		//Inicia todos los objetos de la p'agina
		$(document).ready(function() {
			var date = new Date();
			var d = date.getDate();
			var m = date.getMonth();
			var y = date.getFullYear();
			$('.fecha').datepicker({inline: true});
			$('.fecha').datepicker('option', {dateFormat: 'dd/mm/yy'});                
			$(".fecha").datepicker($.datepicker.regional['es']);
			cambia();
			$("#tiporepo").change(cambia);
			$("#excel").change(excelcambia);
			//comprobamos si se pulsa una tecla
			$(".NumTrans").keyup(existetransferencia);
			$(".resultado").css("display", "inline");
		});
		
		function existetransferencia(e){
 			switch($(this).attr("id")) {
				case "txttransf":
					xtipo = "N";
					xdiv = "#resultado";
					$("#txtliquida").val($(this).val());
					break;
				case "txttransfSim":
					xtipo = "S";
					xdiv = "#resSimosa";
					break;
				case "txttransfTom":
					xtipo = "T";
					xdiv = "#resTommy";
					break;
				case "txttransfGio":
					xtipo = "G";
					xdiv = "#resGio";
					break;
			}
             consulta = $(this).val();
             //hace la búsqueda
             $("#resultado").delay(1000).queue(function(n) {      
				//$("#resultado").html('<img src="img/ajax-loader.gif" />');
                $.ajax({ type: "POST",url: "lib/existetransf.php",
                              data: "b="+consulta+"&tipo="+xtipo,
                              dataType: "html",
                              error: function (xhr, ajaxOptions, thrownError) {
										alert(xhr.status);
										alert(thrownError);
								},
                              success: function(data){                                                      
                                    $(xdiv).html(data);
                                    n();
                              }
                  });
             });
      }
		
		function excelcambia(){
		    if ($("#excel").is(':checked')){
				$("#formconsulta").attr('action', 'exctransf.php');
				$("#Enviar").attr('value', 'Descargar Excel');
				$("#guardar").attr('checked', false);
			}else{
				$("#formconsulta").attr('action', 'reptransfm.php');
				$("#Enviar").attr('value', 'Ver Reporte');
			}
		}

		function cambia() {
		        excelcambia();
				var valor = $("#tiporepo").val();
				$("#divExcel").show();
				if (valor=="1"){
					$("#divTrasnf").show();
					$("#divNueva").show();
					$("#divFechai").show();
					$("#divFechaf").show();
					$("#divResu").hide();
					$("#divRuta").hide();
					$("#divBoleto").hide();
					$("#divRialze").hide();
					$("#resu").attr('checked', false);
				}
				if (valor=="2"){
					$("#divTrasnf").show();
					$("#divNueva").hide();
					$("#divFechai").hide();
					$("#divFechaf").hide();
					$("#divResu").hide();
					$("#divRuta").hide();
					$("#divBoleto").hide();
					$("#divRialze").hide();
					$("#resu").attr('checked', false);
				}
				if (valor=="3"){
					$("#divTrasnf").hide();
					$("#divNueva").hide();
					$("#divFechai").show();
					$("#divFechaf").show();
					$("#divResu").show();
					$("#divRuta").hide();
					$("#divRialze").hide();
					$("#divBoleto").hide();
				}
				if (valor=="4"){
					$("#divTrasnf").hide();
					$("#divNueva").hide();
					$("#divFechai").hide();
					$("#divFechaf").hide();
					$("#divResu").hide();
					$("#divRuta").show();
					$("#divBoleto").hide();
					$("#divRialze").hide();
					$("#resu").attr('checked', false);
				}
				if (valor=="5"){
					$("#divTrasnf").hide();
					$("#divNueva").hide();
					$("#divFechai").hide();
					$("#divFechaf").hide();
					$("#divResu").hide();
					$("#divRuta").hide();
					$("#divBoleto").show();
					$("#divRialze").hide();
					$("#resu").attr('checked', false);
				}
				if (valor=="6"){
					$("#divTrasnf").show();
					$("#divNueva").hide();
					$("#divFechai").hide();
					$("#divFechaf").hide();
					$("#divResu").hide();
					$("#divRuta").hide();
					$("#divBoleto").hide();
					$("#divRialze").show();
					$("#resu").attr('checked', false);
					$("#divExcel").hide();
					$("#formconsulta").attr('action', 'guarialze.php');
					$("#Enviar").attr('value', 'Guardar datos rialze');
				}
			}

			function formatoNumero(input)
			{
				var ini = input.value;
				var num = input.value.replace(/\,/g,'');
				var deci = "";
				if(num.indexOf(".")>=0) 
				{
					deci = num.substring(num.indexOf("."));
					num = num.substring(0,num.indexOf("."));
				}
				if(!isNaN(num)){
					num = num.toString().split('').reverse().join('').replace(/(?=\d*\,?)(\d{3})/g,'$1,');
					num = num.split('').reverse().join('').replace(/^[\,]/,'');
					input.value = num.concat(deci);
				}
				else{ alert('Solo se permiten numeros');
				num = input.value.replace(/[^\d\,]*/g,'');
				input.value = num.concat(deci);
				}
			}
			
			function validacion(){
				//existetransferencia();
				var tira = "";
				var valor = $("#tiporepo").val();
				var vuelta = true;
				//excelcambia();
				if (valor=="1"){
					if (esVacio("#txttransf")){
						vuelta = false ;
						tira += "debe digitar el número de transferencia\n";
					}
					if ($("#existetransf").attr('existe')){
						if ($("#existetransf").attr('existe')=='SI'){
							vuelta = false ;
							tira += "el número de transferencia ya existe\n";
						}
					}
					if (esVacio("#txtfecha")){
						vuelta = false ;
						tira += "debe digitar la fecha de la transferencia\n";
					}else{
						if (!esFecha($("#txtfecha").val())){
							vuelta = false ;
							tira += "la fecha está mal digitada\n";
						}
					}
					if (!esVacio("#txtfecha2")){
						if (!esFecha($("#txtfecha2").val())){
							vuelta = false ;
							tira += "la fecha final está mal digitada\n";
						}
					}
					if (esVacio("#txtliquida")){
						vuelta = false ;
						tira += "debe digitar el número de liquidación\n";
					}
					if (esVacio("#txtmonto")){
						vuelta = false ;
						tira += "debe digitar el monto de transferencia\n";
					}
					$("#resu").attr('checked', false);
				}
				if (valor=="2"){
					if (esVacio("#txttransf")){
						vuelta = false ;
						tira += "debe digitar el número de transferencia\n";
					}
					if ($("#existetransf").attr('existe')){
						if ($("#existetransf").attr('existe')=='NO'){
							vuelta = false ;
							tira += "el número de transferencia no existe\n";
						}
					}

					$("#resu").attr('checked', false);
				}
				if (valor=="3"){
					if (esVacio("#txtfecha")){
						vuelta = false ;
						tira += "debe digitar la fecha inicial\n";
					}else{
						if (!esFecha($("#txtfecha").val())){
							vuelta = false ;
							tira += "la fecha inicial está mal digitada\n";
						}
					}
					if (esVacio("#txtfecha2")){
						vuelta = false ;
						tira += "debe digitar la fecha final\n";
					}else{
						if (!esFecha($("#txtfecha2").val())){
							vuelta = false ;
							tira += "la fecha final está mal digitada\n";
						}
					}
				}
				if (valor=="4"){
					$("#resu").attr('checked', false);
				}
				if (valor=="5"){
					if (esVacio("#boleto")){
						vuelta = false ;
						tira += "debe digitar el número de boleto\n";
					}
				}

				if (valor=="6"){
					if (esVacio("#txttransf")){
						vuelta = false ;
						tira += "debe digitar el número de transferencia\n";
					}
					if ($("#existetransf").attr('existe')){
						if ($("#existetransf").attr('existe')=='NO'){
							vuelta = false ;
							tira += "el número de transferencia no existe\n";
						}
					}
					if (esVacio("#txttransfSim")){
						vuelta = false ;
						tira += "debe digitar el número de transferencia de Simosa\n";
					}
					if ($("#existesim").attr('existe')){
						if ($("#existesim").attr('existe')=='SI'){
							vuelta = false ;
							tira += "el número de transferencia de Simosa ya existe\n";
						}
					}
					if (esVacio("#txttransfTom")){
						vuelta = false ;
						tira += "debe digitar el número de transferencia de Tommy\n";
					}
					if ($("#existetom").attr('existe')){
						if ($("#existetom").attr('existe')=='SI'){
							vuelta = false ;
							tira += "el número de transferencia de Tommy ya existe\n";
						}
					}
					if (esVacio("#txttransfGio")){
						vuelta = false ;
						tira += "debe digitar el número de transferencia de Giovanni\n";
					}
					if ($("#existegio").attr('existe')){
						if ($("#existegio").attr('existe')=='SI'){
							vuelta = false ;
							tira += "el número de transferencia de Giovanni ya existe\n";
						}
					}
					$("#resu").attr('checked', false);
				}
				if (!vuelta){
					alert(tira);
				}
				return vuelta;
			}
			
			function esVacio(campo){
			    var retorno = false;
				var eldato = $(campo).val();
				if(eldato == ""){
					retorno = true;
					//tira = tira + "Debe digitar " + campo.placeholder + " ";
				};
				return retorno;
			}
			
			function esFecha(string) 
			{ //string estará en formato dd/mm/yyyy (dí­as < 32 y meses < 13)
				var ExpReg = /^([0][1-9]|[12][0-9]|3[01])(\/|-)([0][1-9]|[1][0-2])\2(\d{4})$/ ;
				return (ExpReg.test(string));
			}
