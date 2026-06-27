<?php
//include_once('../../../Include/config.inc.php');
//include_once(path(DIR_INCLUDE) . 'conexiones/db_conexion.php');
////include_once(path(DIR_INCLUDE) . 'comun.lib.php');
//session_start();
?>

<body>
    <?php
    $idempresa = $_GET['empresa'];
    $sucursal = $_GET['sucursal'];
    $bodega = $_GET['bodega'];
    $producto = urldecode($_GET['producto']);
    $precio = $_GET['precio'];
    $decimales = $_GET['decimales'];

    if (!$decimales) {
        $decimales = 2;
    }

    $para_num_des = $decimales;
    ?>
    <div class="col-sm-12">
        <div class="col-sm-12">
            <br>
            <div class="panel panel-primary">
                <div class="panel-heading text-center">
                    Buscador de Productos
                </div>
                <div class="panel-body">

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="form-group input-group">
                            <input class="form-control form-control-sm" type="text" id="search_producto"
                                name="search_producto" placeholder="Buscar producto" value="<?= $producto ?>" style="text-transform: none;" />
                            <span class="input-group-addon primary" style="cursor: pointer;" onclick="consultarProductos();"><i
                                    class="fa fa-search"></i></span>
                        </div>
                    </div>

                    <div class="col-xs-12 col-sm-12 col-md-12">
                        <div class="table-responsive">
                            <table id="table_productos"
                                class="table table-condensed table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th align="left">Código</th>
                                        <th align="left">Nombre</th>
                                        <th align="left" style="display:none;">Cod Barras</th>
                                        <th align="left" style="display:none;">Descripción</th>
                                        <th align="left">Aplicación</th>
                                        <th align="left">Marca</th>
                                        <th class="text-right" style="display:none;">Reserva</th>
                                        <th align="left" style="display:none;">S.Neg</th>
                                        <th align="left" style="display:;">Unidad Medida</th>
                                        <th align="left" style="display:;">Lote</th>
                                        <th align="left" style="display:;">Serie</th>
                                        <th class="text-right" style="display:none;">Disponible</th>
                                        <th class="text-right" style="display:none;">PVP</th>
                                        <th class="text-right">Stock</th>
                                    </tr>
                                </thead>
                                <tbody id="table_productos_info">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<script>
    var input = document.getElementById("search_producto");
    input.addEventListener("keypress", function(event) {
        if (event.key === "Enter") {
            event.preventDefault();
            consultarProductos();
        }
    });

    function datos_producto_modal(codigo, bodega, precio, stock, nombre, cuenta, cuenta_iva, lote, serie, tipo_prod, stock_neg, ccosn, costo, iva_porc) {

        document.form1.codigo_producto.value = codigo;
        document.form1.producto.value = nombre;
        document.form1.cuenta_inv.value = cuenta;
        document.form1.cuenta_iva.value = cuenta_iva;
        document.form1.costo.value = costo;
        document.form1.iva.value = iva_porc;

        mac_prod = 'N'; // prod_cod_barr3;
        vaciar_validacion_fecha();


        if (lote == 'S') {
            habilita(1);
        }

        if (serie == 'S') {
            if (mac_prod == 'S') {
                habilita(47);
            } else {
                habilita(3);
            }
        }

        if (serie != 'S' && lote != 'S') {
            habilita(5);
        }

        document.getElementById("label_codigo_producto").innerHTML = codigo;
        
        $("#miModalLoad").modal("hide");
    }

    function consultarProductos() {
        $('#table_productos').DataTable().destroy();
        document.getElementById("table_productos_info").innerHTML = "";

        var empresa = '<?= $idempresa ?>';
        var sucursal = '<?= $sucursal ?>';
        var bodega = '<?= $bodega ?>';
        var producto = $('#search_producto').val();
        var precio = '<?= $precio ?>';
        var num_des = '<?= $para_num_des ?>';
        var url = "view/_productos.php?empresa=" + empresa + "&sucursal=" + sucursal + "&bodega=" + bodega + "&producto=" + producto + "&precio=" + precio + "&num_des=" + num_des;
        var mensaje = 'Cargando <br>Espere por favor';
        jsShowWindowLoadVistaProductos(mensaje);
        $.get(url, function(data) {
            // console.log("data:");
            // console.log(data);
            document.getElementById("table_productos_info").innerHTML = data;
            initTableProductosModal();
            jsRemoveWindowLoad();
            //hacer algo cuando hay respuesta del AJAX
        }).fail(function(fail) {
            console.log(fail);
            jsRemoveWindowLoad();
            //hacer algo cuando se produce un error
        });

    }


    function initTableProductosModal() {
        var producto = $('#search_producto').val();
        var table = $('#table_productos').DataTable({
            processing: "<i class='fa fa-spinner fa-spin' style='font-size:24px; color: #34495e;'></i>",
            "language": {
                "search": "<i class='fa fa-search'></i>",
                "searchPlaceholder": "Buscar",
                'paginate': {
                    'previous': 'Anterior',
                    'next': 'Siguiente'
                },
                "zeroRecords": "No se encontro datos",
                "info": "Mostrando _START_ a _END_ de  _TOTAL_ Total",
                "infoEmpty": "",
                "infoFiltered": "(Mostrando _MAX_ Registros Totales)",
            },
            "paging": false,
            "ordering": true,
            "info": true,
            "bPaginate": false,
            "searching": false,
        });

        // table.search(producto).draw();

    }

    consultarProductos();
</script>