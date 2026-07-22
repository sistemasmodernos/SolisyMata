		//Inicia todos los objetos de la p'agina
		$(document).ready(function() {
			var date = new Date();
			var d = date.getDate();
			var m = date.getMonth();
			var y = date.getFullYear();
			$('.fecha').datepicker({inline: true});
			$('.fecha').datepicker('option', {dateFormat: 'dd/mm/yy'});                
			$(".fecha").datepicker($.datepicker.regional['es']);
			});
		
			function validacion(){
				var tira = "";
				var valor = $("#tiporepo").val();
				var vuelta = true;
				var todovacio = true;
				if (!esVacio("#txtnombre")){
					todovacio = false ;
				}
				if (!esVacio("#txtfecha")){
					todovacio = false ;
					if (!esFecha($("#txtfecha").val())){
						vuelta = false ;
						tira += "la fecha está mal digitada\n";
					}
				}
				if (!esVacio("#txtcorreo")){
					todovacio = false ;
				}
				if (!esVacio("#txttarjeta")){
					todovacio = false ;
				}
				if (!esVacio("#txtaproba")){
					todovacio = false ;
				}
				if (!esVacio("#txtfechaviaje")){
					todovacio = false ;
					if (!esFecha($("#txtfechaviaje").val())){
						vuelta = false ;
						tira += "la fecha final está mal digitada\n";
					}
				}
				if (!esVacio("#txtip")){
					todovacio = false ;
				}
				if (todovacio){
					vuelta = false;
					tira += "Debe digitar al menos un dato para buscar\n";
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
