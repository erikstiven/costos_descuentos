
<!DOCTYPE html>

<? 
	$array = $_GET['array']; 
	list($sucu, $bode, $prod, $prod2, $op) = explode(",", $array);

?>

<html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Productos - Inventario</title>
        
		<!--CSS-->    
        <link rel="stylesheet" href="media/css/bootstrap.css">
        <link rel="stylesheet" href="media/css/dataTables.bootstrap.min.css">
        <link rel="stylesheet" href="media/font-awesome/css/font-awesome.css">
        
		<!--Javascript-->    
        <script src="media/js/jquery-1.10.2.js"></script>
        <script src="media/js/jquery.dataTables.min.js"></script>
        <script src="media/js/dataTables.bootstrap.min.js"></script>          
        <script src="media/js/bootstrap.js"></script>
        <script src="media/js/lenguajeusuario.js"></script>     
        <script src="js/teclaEvent.js" type="text/javascript"></script>  
        
		<script>
		
			shortcut.add("Esc", function() {
                close();
            });
			
            $(document).ready(function(){
                $('[data-toggle="tooltip"]').tooltip(); 
            });

            function seleccionaItem(a,b,op){
                if(op == 1){
                    window.opener.document.form1.codigo_producto.value = a;
                    window.opener.document.form1.producto.value = b;
                    window.opener.document.form1.codigo_producto2.value = a;
                    window.opener.document.form1.producto2.value = b;
                }else if(op == 2){
                    window.opener.document.form1.codigo_producto2.value = a;
                    window.opener.document.form1.producto2.value = b;
                }
                //window.opener.document.form1.codigo_producto_temp.value = a;

                window.close();
            }
        </script>   
		
    </head>

    <body>
        <div class="container-fluid">
            <div class="col-md-12 table-responsive">   
                <table id="example" class="table table-striped table-bordered table-hover table-condensed" cellspacing="0" width="100%">
                    <thead>
                        <tr class="info">
                            <th>Codigo</th>
                            <th>Producto</th>
							<th>Cod. Barras</th>
                            <th>Unidad</th>
                            <th>Stock</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                        <tr class="info">
                            <th>Codigo</th>
                            <th>Producto</th>
							<th>Cod. Barras</th>
                            <th>Unidad</th>
                            <th>Stock</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>  
				<input type="hidden" id="sucu" name="sucu" value="<?=$sucu?>"/>				
				<input type="hidden" id="bode" name="bode" value="<?=$bode?>"/>		
                <input type="hidden" id="prod" name="prod" value="<?=$prod?>"/>
                <input type="hidden" id="prod2" name="prod2" value="<?=$prod2?>"/>
                <input type="hidden" id="op" name="op" value="<?=$op?>"/> 
            </div>
        </div>
    </body>
</html>
