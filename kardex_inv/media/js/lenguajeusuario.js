$(document).ready(function() {	
	var sucu = document.getElementById('sucu').value;
	var bode = document.getElementById('bode').value;
	var prod = encodeURIComponent(document.getElementById('prod').value);
	var prod2 = encodeURIComponent(document.getElementById('prod2').value);
	var op = document.getElementById('op').value;
	$('#example').DataTable( {	
		keys: {
			focus: ':eq(0)'
    	},
		"searching": true,
		"pageLength": 30,
		"bDeferRender": true,	
		"sPaginationType": "full_numbers",
		"ajax": {
			"url": "busca_inventario.php?prod="+prod+"&bode="+bode+"&sucu="+sucu+"&prod2="+prod2+"&op="+op,
	    	"type": "POST"
		},					
		"columns": [
			{ "data": "prbo_cod_prod" },
			{ "data": "prod_nom_prod" },
			{ "data": "prod_cod_barra" },
			{ "data": "prbo_cod_unid" },
			{ "data": "prbo_dis_prod" },
			{ "data": "selecciona" }
		],
		"keys": {
            "columns": ":not(:first-child)",
            "editor":  "editor"
        },
		"oLanguage": {
            "sProcessing":     "Procesando...",
		    "sLengthMenu": 'Mostrar <select>'+
		        '<option value="30">30</option>'+
		        '<option value="60">60</option>'+
		        '<option value="90">90</option>'+
		        '<option value="120">120</option>'+
		        '<option value="150">150</option>'+
		        '<option value="-1">Todo</option>'+
		        '</select> registros',    
		    "sZeroRecords":    "No se encontraron resultados",
		    "sEmptyTable":     "Ningún dato disponible en esta tabla",
		    "sInfo":           "Mostrando del (_START_ al _END_) de un total de _TOTAL_ registros",
		    "sInfoEmpty":      "Mostrando del 0 al 0 de un total de 0 registros",
		    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
		    "sInfoPostFix":    "",
		    "sSearch":         "Filtrar:",
		    "sUrl":            "",
		    "sInfoThousands":  ",",
		    "sLoadingRecords": "Por favor espere - cargando...",
		    "oPaginate": {
		        "sFirst":    "Primero",
		        "sLast":     "Último",
		        "sNext":     "Siguiente",
		        "sPrevious": "Anterior"
		    },
		    "oAria": {
		        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
		        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
		    }
        }
	});
});