<? /* * ***************************************************************** */ ?>
<? /* NO MODIFICAR ESTA SECCION */ ?>
<? include_once('../_Modulo.inc.php'); ?>
<? include_once(HEADER_MODULO); ?>
<? if ($ejecuta) { ?>
    <? /*     * ***************************************************************** */ ?>
    <!-- Bootstrap 3.3.7 -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/Ionicons/css/ionicons.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/select2/dist/css/select2.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skinsfolder instead of downloading all of them to reduce the load. -->

    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/dataTables/dataTables.buttons.min.css" media="screen">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= path(DIR_COMPONENTES) ?>bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/Ionicons/css/ionicons.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="<?= path(DIR_COMPONENTES) ?>bower_components/select2/dist/css/select2.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= path(DIR_COMPONENTES) ?>dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skinsfolder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/css/skins/_all-skins.min.css">

    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/dataTables/dataTables.bootstrap.min.css" media="screen">

    <!--JavaScript-->
    <!--JavaScript-->
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.flash.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.jszip.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.pdfmake.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.vfs_fonts.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.html5.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.print.min.js"></script>

    <!-- Select2 -->
    <script src="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/select2/dist/js/select2.full.min.js"></script>


    <!-- AdminLTE App -->
    <script src="<?= path(DIR_COMPONENTES) ?>dist/js/adminlte.min.js"></script>

    <!--CSS-->
    <link rel="stylesheet" type="text/css" href="<?= path(DIR_INCLUDE) ?>css/bootstrap-3.3.7-dist/css/bootstrap.css" media="screen">
    <link rel="stylesheet" type="text/css" href="<?= path(DIR_INCLUDE) ?>css/bootstrap-3.3.7-dist/css/bootstrap.min.css" media="screen">
    <link rel="stylesheet" type="text/css" href="<?= path(DIR_INCLUDE) ?>js/treeview/css/bootstrap-treeview.css" media="screen">
    <link rel="stylesheet" href="<?= path(DIR_INCLUDE) ?>css/dataTables/dataTables.bootstrap.min.css">
    <!--LECTURA DE EXCEL DESDE JAVASCRIPT-->

    <script>
        function genera_formulario() {
            xajax_genera_formulario_pedido();
        }

        function autocompletar(empresa, event) {
            if (event.keyCode == 13 || event.keyCode == 115) { // F4
                var cliente_nom = document.getElementById('cliente_nombre').value;
                var fecha_compra = document.getElementById('fecha_pedido').value;
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=830, height=380, top=255, left=130";
                var pagina = '../inventario_mov_recepcion/buscar_cliente.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false&cliente=' + cliente_nom + '&fcompra=' + fecha_compra;
                window.open(pagina, "", opciones);
            }
        }

        function cargar_secuencial() {
            var sucursal = document.getElementById("sucursal").value;
            xajax_genera_formulario_pedido(sucursal, 'nuevo', xajax.getFormValues("form1"));
        }

        function guardar_pedido(id_op) {
            if (ProcesarFormulario() == true) {
                var ctrl = document.getElementById("ctrl").value;
                if (ctrl == 1) {
                    document.getElementById("ctrl").value = 2;
                    xajax_guarda_pedido(id_op, xajax.getFormValues("form1"));
                } else {
                    var codigo = document.getElementById("nota_compra").value;
                    var cont = codigo.length;
                    if (cont > 0) {
                        alert('!!!!....Error La Compra ya esta Ingresado....!!!!!...');
                    }
                    /*else {
                                           alert('Procesando Informacion...');
                                       } // fin if*/
                }
            }
        }


        function validar_fecha_elaboracion() {
            var fecha_elaboracion = document.getElementById('fecha_ela').value;

            var date = new Date();
            var day_actual = date.getDate()
            var month_actual = date.getMonth() + 1;
            var year_actual = date.getFullYear();
            const arrayFecha = fecha_elaboracion.split("-");
            var year_form = arrayFecha[0];
            var month_form = arrayFecha[1];
            var day_form = arrayFecha[2];
            if (year_form > year_actual || month_form > month_actual) {
                alert('La fecha de elaboracion no puede ser mayor al ultimo dia del mes actual');
                document.getElementById('fecha_ela').value = "'" + year_actual + "-" + month_actual + "-" + day_actual + "'"
            }
        }

        function validar_fecha_caducidad() {
            var fecha_caducidad = document.getElementById('fecha_cad').value;
            var fecha_elaboracion = document.getElementById('fecha_ela').value;

            const arrayFechaElaboracion = fecha_elaboracion.split("-");
            var year_ela = arrayFechaElaboracion[0];
            var month_ela = arrayFechaElaboracion[1];
            var day_ela = arrayFechaElaboracion[2];
            const arrayFechaCaducidad = fecha_caducidad.split("-");
            var year_cad = arrayFechaCaducidad[0];
            var month_cad = arrayFechaCaducidad[1];
            var day_cad = arrayFechaCaducidad[2];

            if (year_ela > year_cad || month_ela > month_cad || (day_ela > day_cad && month_ela == month_cad)) {
                alert('La fecha de caducidad no puede ser menor a la fecha de elaboracion');
                document.getElementById('fecha_cad').value = "'" + year_ela + "-" + month_ela + "-" + day_ela + "'"
            }
        }

        function cancelar_pedido() {
            confirmar = confirm("Deseas Guardar los cambios..?");
            if (confirmar) {
                guardar_pedido();
            } else {
                genera_formulario();
            }
        }

        function totales() {
            // IMPRIME EL TOTAL DEL PEDIDO
            // descuento general


            //alert('1');
            if (!document.getElementById("descuento_general")) {
                var desc = 0;
            } else {
                var desc = document.getElementById("descuento_general").value;
            }
            // flete
            if (!document.getElementById("flete")) {
                var flete = 0;
            } else {
                var flete = document.getElementById("flete").value;
                if (flete == '') {
                    flete = 0;
                }
            }
            // otros
            if (!document.getElementById("otros")) {
                var otro = 0;
            } else {
                var otro = document.getElementById("otros").value;
                if (otro == '') {
                    otro = 0;
                }
            }
            //anticipo
            if (!document.getElementById("anticipo")) {
                var anticipo = 0;
            } else {
                var anticipo = document.getElementById("anticipo").value;
                if (anticipo == '') {
                    anticipo = 0;
                }
            }
            xajax_total_grid(desc, flete, otro, anticipo, xajax.getFormValues("form1"));
        }

        function cargar_descuento(desc, fac, iva) {
            // descuento
            var a = document.getElementById("descuento_general").value;
            if (a == '') {
                a = 0;
                document.getElementById("descuento_general").value = a;
            }

            if (desc < a) {
                alert('El valor maximo de descuento para este usuario es de ' + desc + ' %');
                a = desc;
                document.getElementById("descuento_general").value = desc;
            }
            xajax_agrega_modifica_grid_update(a, xajax.getFormValues("form1"));
        }


        function cargar_descuento_oc(desc) {
            xajax_agrega_modifica_grid_update(desc, xajax.getFormValues("form1"));
        }


        function cerrar_ventana() {
            CloseAjaxWin();
        }

        function focus_ruc() {
            var ruc = document.getElementById("ruc");
            ruc.focus();
            var value = ruc.value;
            ruc.value = "";
            ruc.value = value;
        }

        function tecla_ruc(event) {
            // F4 115
            // ENTER 13
            if (event.keyCode == 13) {
                var sucursal = document.getElementById("sucursal").value;
                xajax_genera_formulario_pedido(sucursal, 'cargar_ruc', xajax.getFormValues("form1"));
            }
        }

        function cargar_tran() {
            xajax_cargar_tran(xajax.getFormValues("form1"));
        }

        function eliminar_lista_tran() {
            var sel = document.getElementById("tran");
            for (var i = (sel.length - 1); i >= 1; i--) {
                aBorrar = sel.options[i];
                aBorrar.parentNode.removeChild(aBorrar);
            }
        }

        function anadir_elemento_tran(x, i, elemento) {
            var lista = document.form1.tran;
            var option = new Option(elemento, i);
            lista.options[x] = option;
        }

        function cargar_bode() {
            xajax_cargar_bode(xajax.getFormValues("form1"));
        }

        function eliminar_lista_bode() {
            var sel = document.getElementById("bodega");
            for (var i = (sel.length - 1); i >= 1; i--) {
                aBorrar = sel.options[i];
                aBorrar.parentNode.removeChild(aBorrar);
            }
        }

        function anadir_elemento_bode(x, i, elemento) {
            var lista = document.form1.bodega;
            var option = new Option(elemento, i);
            lista.options[x] = option;
        }

        function cargar_fpago() {
            xajax_cargar_fpago(xajax.getFormValues("form1"));
        }

        function eliminar_lista_fpago() {
            var sel = document.getElementById("forma_pago_prove");
            for (var i = (sel.length - 1); i >= 1; i--) {
                aBorrar = sel.options[i];
                aBorrar.parentNode.removeChild(aBorrar);
            }
        }

        function anadir_elemento_fpago(x, i, elemento) {
            var lista = document.form1.forma_pago_prove;
            var option = new Option(elemento, i);
            lista.options[x] = option;
        }

        function autocompletar_producto(empresa, event, op) {
            if (event.keyCode == 13 || event.keyCode == 115) { // F4
                var prod_nom = document.getElementById('producto').value;
                var cod_nom = document.getElementById('codigo_producto').value;
                var sucu = document.getElementById('sucursal').value;
                var bodega = document.getElementById('bodega').value;
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=830, height=380, top=255, left=130";
                var pagina = '../inventario_mov_recepcion/buscar_prod.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false&producto=' + prod_nom + '&codigo=' + cod_nom + '&opcion=' + op + '&sucursal=' + sucu + '&bodega=' + bodega;
                window.open(pagina, "", opciones);
            }
        }

        function cargar_producto() {

            var lote_visible = document.getElementById('lote').style.display;
            var serie_visible = document.getElementById('serie').style.display;


            var lote = document.getElementById('lote').value;
            var serie = document.getElementById('serie').value;
            var fecha_ela = document.getElementById('fecha_ela').value;
            var fecha_cad = document.getElementById('fecha_cad').value;

            var control_lote = 'S'
            var control_serie = 'S'


            if (lote_visible == 'block') {
                if (fecha_ela == '' || fecha_cad == '' || lote == '') {
                    alert('Debe llenar todos los campos: Lote, Fecha Elaboracion y Fecha Caducidad');
                    control_lote = 'N'
                }
            }

            if (serie_visible == 'block') {
                if (serie == '') {
                    alert('Debe llenar todos los campos: Serie');
                    control_serie = 'N'
                }
            }

            if (control_lote == 'S' && control_serie == 'S') {
                xajax_agrega_modifica_grid(0, 0, '', xajax.getFormValues("form1"));
                limpiar_prod();
            }
        }

        function cargar_update_cant(id) {
            var a = document.getElementById(id + "_cantidad").value;
            xajax_actualiza_grid(id, xajax.getFormValues("form1"));
        }

        function cargar_update_grid(id, producto, cantidad, costo_prod, iva, desc1, desc2, bode, cuenta1, cuenta2) {
            var desc = document.getElementById("descuento_general").value;
            xajax_agrega_modifica_grid(1, desc, producto, xajax.getFormValues("form1"), id, cantidad, costo_prod, iva, desc1, desc2, bode, cuenta1, cuenta2);
        }

        function limpiar_prod() {
            foco('producto');
            document.getElementById("producto").value = '';
            document.getElementById("cantidad").value = 1;
            document.getElementById("codigo_producto").value = '';
            document.getElementById("costo").value = 0;
            document.getElementById("iva").value = 0;
            document.getElementById("cuenta_inv").value = '';
            document.getElementById("cuenta_iva").value = '';


            document.getElementById("lote").value = '';
            document.getElementById("serie").value = '';
            document.getElementById("fecha_ela").value = '';
            document.getElementById("fecha_cad").value = '';

            document.getElementById("lote").style.display = 'none';
            document.getElementById("serie").style.display = 'none';
            document.getElementById("fecha_ela").style.display = 'none';
            document.getElementById("fecha_cad").style.display = 'none';

            document.getElementById("lote_lbl").style.display = 'none';
            document.getElementById("felaboracion_lbl").style.display = 'none';
            document.getElementById("felaboracion_cad").style.display = 'none';
            document.getElementById("serie_lbl").style.display = 'none';
        }

        function foco(idElemento) {
            document.getElementById(idElemento).focus();
        }

        // busqueda de autorizacion proveedor
        function auto_proveedor(empresa, event) {
            if (event.keyCode == 115) { // F4
                var serie_prove = document.getElementById('serie_prove').value;
                var prove = document.getElementById('cliente').value;
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
                var pagina = '../inventario_mov_recepcion/buscar_auto_prove.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false&serie=' + serie_prove + '&prove=' + prove;
                window.open(pagina, "", opciones);
            }
        }

        // FORMAS PAGO
        // F O R M A    D E    P A G O
        function anadir_detalle_fp(sucursal) {
            xajax_formulario_detalle_fp('nuevo', sucursal, xajax.getFormValues("form1"));

        }

        function anadir_forma_pago() {
            xajax_agrega_modifica_grid_fp(0, '', xajax.getFormValues("form1"));
        }

        function calculo_fecha_fp() {
            xajax_calculo_fecha_fp(xajax.getFormValues("form1"));
        }

        function totales_fp() {
            xajax_total_grid_fp();
        }

        function limpiar_fp() {
            document.getElementById("dias_fp").value = 0;
            document.getElementById("porcentaje").value = 0;
            document.getElementById("valor").value = 0;
            document.getElementById("forma_pago").value = "";
            ocultar();
        }

        function ocultar() {
            xajax_ocultar_detalle_fp();
        }

        function guardar_forma_pago() {
            xajax_guardar_forma_pago(xajax.getFormValues("form1"));
        }

        function tipo_fp() {
            xajax_tipo_fp(xajax.getFormValues("form1"));
        }

        function num_digito() {
            xajax_num_digito(xajax.getFormValues("form1"));
        }

        //FUNCIONES SRI 
        function firmar(nombre_archivo, clave_acceso, ruc, id_docu, correo, clpv, fact, ejer, asto, fecha) {
            xajax_firmar(nombre_archivo, clave_acceso, ruc, id_docu, correo, clpv, fact, ejer, asto, fecha);
        }

        function validaAutoriza(nombre_archivo, clave_acceso, id_docu, correo, clpv, fact, ejer, asto, fecha) {
            //   alert("asdasdasdasd");
            xajax_validaAutoriza(nombre_archivo, clave_acceso, id_docu, correo, clpv, fact, ejer, asto, fecha);
        }

        function update_comprobante(numeroAutorizacion, fechaAutorizacion, id_docu) {
            //alert("asdasdasdasdasdasd");
            xajax_update_comprobante(numeroAutorizacion, fechaAutorizacion, id_docu);
        }

        function autorizaComprobante(clave_acceso, id_docu, correo, clpv, fact, ejer, asto, fecha) {
            //  alert("asdasdasdasd");
            xajax_autorizaComprobante(clave_acceso, id_docu, correo, clpv, fact, ejer, asto, fecha);
        }


        //TIPO DE FACTURA
        function cargar_factura() {
            var op = document.getElementById("tipo_factura").value;
            if (op != '') {
                var clpv = document.getElementById("cliente").value;
                if (clpv != '') {
                    xajax_tipo_factura(xajax.getFormValues("form1"));
                } else {
                    alert('Elija Proveedor para Continuar...');
                    document.getElementById("cliente_nombre").focus();
                }
            }
        }


        //TIPO DE FACTURA
        function validar_fact() {
            xajax_validar_factura(xajax.getFormValues("form1"));
        }

        function generar_pdf() {
            if (ProcesarFormulario() == true) {
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=.370, top=255, left=130";
                var pagina = '../../Include/documento_pdf3.php?sesionId=<?= session_id() ?>';
                //         var pagina = '../pedido/vista_previa.php?sesionId=<?= session_id() ?>&codigo='+codigo;
                //AjaxWin('<?= $_COOKIE["JIREH_INCLUDE"] ?>', '/documento_pdf3.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false, 'DetalleShow', 'iframe', 'Pedidos', '590', '200', '10', '10', '1', '1');
                window.open(pagina, "", opciones);
            }
        }

        function cargar_lista_correo() {
            //alert("asdasda");
            xajax_cargar_lista_correo(xajax.getFormValues("form1"));
        }

        function eliminar_lista_correo() {
            // alert("asd");
            var sel = document.getElementById("correo_prove");
            for (var i = (sel.length - 1); i >= 1; i--) {
                aBorrar = sel.options[i];
                aBorrar.parentNode.removeChild(aBorrar);
            }
        }

        function anadir_elemento_correo(x, i, elemento) {
            var lista = document.form1.correo_prove;
            var option = new Option(elemento, i);
            lista.options[x] = option;
        }


        function validaAutorizacion(tipo, opcion) {
            // alert('adasdasd');
            var auto_prove = document.getElementById('auto_prove').value;
            var tamano = auto_prove.length;
            switch (tipo) {
                case 'electronica':
                    /*if (opcion == 'escribir' && tamano > 49) {
                        alert('LA LONGITUD MAXIMA ES 49 DIGITOS');
                        document.getElementById('auto_prove').value = auto_prove.substring(0, 49);
                    }
                    else if (opcion == 'enfoque' && tamano < 49) {
                        alert('LA LONGITUD DEBE SER DE 49 DIGITOS');
                        document.getElementById('auto_prove').value = '';
                    }*/
                    break;
                case 'impresa':
                    if (opcion == 'escribir' && tamano > 10) {
                        alert('LA LONGITUD MAXIMA ES 10 DIGITOS');
                        document.getElementById('auto_prove').value = auto_prove.substring(0, 10);
                    } else if (opcion == 'enfoque' && tamano < 10) {
                        alert('LA LONGITUD DEBE SER DE 10 DIGITOS');
                        document.getElementById('auto_prove').value = '';
                    }
                    break
            }

        }


        function validaSerie(opcion, tipo_fact) {

            var serie_prove = document.getElementById('serie_prove').value;
            var tamano = serie_prove.length;

            if (tipo_fact == 1) {
                //electronico
                <?php
                $u_pais_dig_sere = '0';
                if ($_SESSION['U_PAIS_DIG_SERE']) {
                    $u_pais_dig_sere = $_SESSION['U_PAIS_DIG_SERE'];
                }
                ?>
                var num_dig = <?php echo $u_pais_dig_sere; ?>;
            } else {
                // preimpresa
                <?php
                $u_pais_dig_serp = '0';
                if ($_SESSION['U_PAIS_DIG_SERP']) {
                    $u_pais_dig_serp = $_SESSION['U_PAIS_DIG_SERP'];
                }
                ?>
                var num_dig = <?php echo $u_pais_dig_serp; ?>;
            }

            if (opcion == 'escribir' && tamano > num_dig) {
                var mensaje = 'LA LONGITUD MAXIMA ES ' + num_dig + ' DIGITOS';
                var tipo = "info";
                alerts(mensaje, tipo);

                document.getElementById('serie_prove').value = serie_prove.substring(0, num_dig);
                document.getElementById('serie_prove').focus();
            } else if (opcion == 'enfoque' && tamano < num_dig) {
                var mensaje = 'LA LONGITUD MAXIMA ES ' + num_dig + ' DIGITOS';
                var tipo = "info";
                alerts(mensaje, tipo);

                document.getElementById('serie_prove').value = '';
                document.getElementById('serie_prove').focus();
            }

        }

        //alertas
        function alerts(mensaje, tipo) {
            if (tipo == 'success') {
                Swal.fire({
                    type: tipo,
                    title: mensaje,
                    showCancelButton: false,
                    showConfirmButton: false,
                    timer: 2000,
                    width: '600',
                })
            } else {

                Swal.fire({
                    type: tipo,
                    title: mensaje,
                    showCancelButton: false,
                    showConfirmButton: true,
                    width: '600',

                })
            }

        }

        function validaFactura(tipo, opcion) {
            var factura = document.getElementById('factura').value;
            var tamano = factura.length;

            switch (tipo) {
                case 'electronica':
                    <?php
                    $u_pais_dig_face = '0';
                    if ($_SESSION['U_PAIS_DIG_FACE']) {
                        $u_pais_dig_face = $_SESSION['U_PAIS_DIG_FACE'];
                    }
                    ?>
                    var num_dig = <?php echo $u_pais_dig_face; ?>;
                    if (opcion == 'escribir' && tamano > num_dig) {
                        var mensaje = 'LA LONGITUD MAXIMA ES ' + num_dig + ' DIGITOS';
                        var tipo = "info";
                        alerts(mensaje, tipo);
                        document.getElementById('factura').value = factura.substring(0, num_dig);
                    } else if (opcion == 'enfoque' && tamano < num_dig)
                        num_digito();
                    break;
                case 'impresa':
                    <?php
                    $u_pais_dig_facp = '0';
                    if ($_SESSION['U_PAIS_DIG_FACP']) {
                        $u_pais_dig_facp = $_SESSION['U_PAIS_DIG_FACP'];
                    }
                    ?>
                    var num_dig = <?php echo $u_pais_dig_facp; ?>;
                    if (opcion == 'escribir' && tamano > num_dig) {
                        var mensaje = 'LA LONGITUD MAXIMA ES ' + num_dig + ' DIGITOS';
                        var tipo = "info";
                        alerts(mensaje, tipo);
                        document.getElementById('factura').value = factura.substring(0, num_dig);
                    } else if (opcion == 'enfoque' && tamano < num_dig) {
                        num_digito();
                        validar_fact();
                    }
                    break
            }
        }

        function reporte_retencionInve() {
            //alert("Por favor primero guarde la factura");
            var nota_compra = document.getElementById('nota_compra').value;
            if (nota_compra != '')
                xajax_reporte(xajax.getFormValues("form1"));
            else
                alert("Por favor primero guarde la Factura");
        }

        function cargar_oc() {
            var empresa = <?= $_SESSION['U_EMPRESA'] ?>;
            var sucu = document.getElementById('sucursal').value;

            var clpv = document.getElementById('cliente').value;
            if (clpv != '')
                AjaxWin('<?= $_COOKIE["JIREH_INCLUDE"] ?>', '../inventario_mov_recepcion/orden_compra.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false&empresa=' + empresa + '&sucursal=' + sucu + '&cliente=' + clpv, 'DetalleShow', 'iframe', 'ORDEN DE COMPRA', '700', '200', '10', '10', '1', '1');
            else
                alert("Ingrese un cliente ... ");
        }

        function cargar_portafolio(empresa, sucursal) {
            //var empresa = document.getElementById("empresa").value;
            //var sucursal = document.getElementById("sucursal").value;
            var cliente = document.getElementById("cliente").value;
            if (cliente != '') {
                AjaxWin('<?= $_COOKIE["JIREH_INCLUDE"] ?>', '../inventario_mov_recepcion/portafolio.php?sesionId=<?= session_id() ?>&mOp=false&mVer=false&cliente=' + cliente + '&empresa=' + empresa + '&sucursal=' + sucursal, 'DetalleShow', 'iframe', 'Portafolio-Productos', '980', '500', '0', '0', '0', '0');
            } else {
                alert("Ingrese Cliente para generar Portafolio");
            }
        }

        function redireccionar() {
            var url = "https://declaraciones.sri.gob.ec/tuportal-internet/";
            window.open(url, '_blank');
            //location.href=pagina
        }

        function clave_acceso_sri() {
            var clave = document.getElementById("clave_acceso").value;
            if (clave.length == 49) {
                xajax_clave_acceso(xajax.getFormValues("form1"));
            } else {
                alert('Debe ingresar los 49 digitos de la clave de acceso');
            }

        }

        function formulario_etiqueta() {
            //alert('h');
            var codigo = document.getElementById("codMinv").value;
            if (codigo != '') {
                AjaxWin('<?= $_COOKIE["JIREH_INCLUDE"] ?>', '../inventario_mov_recepcion/etiqueta.php?sesionId=<?= session_id() ?>&id=' + codigo, 'DetalleShow', 'iframe', 'Generar Etiquetas', '900', '300', '10', '10', '1', '1');
            } else {
                alert('Ingrese Compra para continuar...');
            }
        }


        function cod_retencion(empresa, event) {
            if (event.keyCode == 13 || event.keyCode == 115) { // F4
                var codret = '';
                codret = document.getElementById('cod_ret').value;
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
                var pagina = '../inventario_mov_recepcion/buscar_codret.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false&codret=' + codret + '&empresa=' + empresa;
                window.open(pagina, "", opciones);
            }
        }


        function anadir_ret() {
            xajax_agrega_modifica_grid_ret(0, xajax.getFormValues("form1"));
        }





        function vista_previa_(id, empr, sucu) {
            var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
            var pagina = '../reporte_movimiento_inv/vista_previa.php?sesionId=<?= session_id() ?>&codigo=' + id + '&empr=' + empr + '&sucu=' + sucu;
            window.open(pagina, "", opciones);
        }


        function impresion_mov() {
            var id = document.getElementById('codMinv').value;
            var empr = 0;
            var sucu = document.getElementById('sucursal').value;
            var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
            var pagina = '../inventario_mov_recepcion/vista_previa_inv.php?sesionId=<?= session_id() ?>&codigo=' + id + '&empr=' + empr + '&sucu=' + sucu;
            window.open(pagina, "", opciones);
        }


        function totales_oc(desc) {
            // IMPRIME EL TOTAL DEL PEDIDO

            // flete
            if (!document.getElementById("flete")) {
                var flete = 0;
            } else {
                var flete = document.getElementById("flete").value;
                if (flete == '') {
                    flete = 0;
                }
            }
            // otros
            if (!document.getElementById("otros")) {
                var otro = 0;
            } else {
                var otro = document.getElementById("otros").value;
                if (otro == '') {
                    otro = 0;
                }
            }
            //anticipo
            if (!document.getElementById("anticipo")) {
                var anticipo = 0;
            } else {
                var anticipo = document.getElementById("anticipo").value;
                if (anticipo == '') {
                    anticipo = 0;
                }
            }
            xajax_total_grid(desc, flete, otro, anticipo, xajax.getFormValues("form1"));
        }




        function orden_compra_consulta() {
            xajax_orden_compra_reporte(xajax.getFormValues("form1"));
        }


        function abre_modal() {
            $("#mostrarmodal").modal("show");
        }


        function cargar_oc_det_gen(serial, empresa, sucursal) {
            xajax_orden_compra_reporte_det(serial, empresa, sucursal, xajax.getFormValues("form1"));
        }


        function abre_modal2() {
            $("#mostrarmodal2").modal("show");
        }

        function generaReporteCompras() {
            var cliente = document.getElementById('cliente').value;
            if (cliente != '') {
                $("#miModal").modal("show");
                xajax_generaReporteCompras(xajax.getFormValues("form1"));
            } else {
                alert('Ingrese Proveedor para continuar...!');
            }
        }



        function cargar_recepcion() {
            xajax_orden_compra(xajax.getFormValues("form1"));
        }

        function abre_modal3() {
            $("#mostrarmodal3").modal("show");
        }



        function cargar_pedido(empresa, sucursal, cliente) {
            xajax_cargar_orden_compra(empresa, sucursal, cliente, xajax.getFormValues("form1"));
            cerrar_modal3();

        }


        function cerrar_modal3() {
            $("#mostrarmodal3").modal("hide");
        }


        function elimina_detalle(id) {
            xajax_elimina_detalle(id, xajax.getFormValues("form1"));
        }


        function agregar_detalle(i, id) {
            xajax_form_lote(id, xajax.getFormValues("form1"));
        }


        function abre_modal3() {
            $("#mostrarmodal3").modal("show");
        }

        function procesar_lote(id) {
            xajax_procesar_lote(id, xajax.getFormValues("form1"));
            $("#mostrarmodal3").modal("hide");
        }

        function recalcular_fpago(tipo) {
            xajax_recalcular_fpago(xajax.getFormValues("form1"), tipo);
        }


        function anio_fecha_abierto() {
            xajax_anio_fecha_abierto(xajax.getFormValues("form1"));
        }


        function fecha_pago(num) {
            if (num == 1) {
                var fecha_pago = document.getElementById('fecha_entrega').value;
                document.getElementById('fecha_final').value = fecha_pago;
            } else {
                var fecha_pago = document.getElementById('fecha_final').value;
                document.getElementById('fecha_entrega').value = fecha_pago;
            }
            var fecha_entrega = document.getElementById('fecha_entrega').value;
            var fecha_pedido = document.getElementById('fecha_pedido').value;
            if (fecha_pedido > fecha_entrega) {
                var fecha_actual = new Date();
                document.getElementById('fecha_final').value = fecha_pedido;
                document.getElementById('fecha_entrega').value = fecha_pedido;
                alert('La fecha de entrega no puede ser menor a la fecha de pedido');
            }
        }

        function cargar_electronica() {
            xajax_cargar_electronica(xajax.getFormValues("form1"));
        }


        function cargar_digito_ret() {
            xajax_cargar_digito_ret(xajax.getFormValues("form1"));
        }


        function archivosAdjuntos() {
            var id = document.getElementById("cliente").value;
            if (id != '') {
                document.getElementById("miAdjunto").innerHTML = '';
                xajax_archivosAdjuntos(xajax.getFormValues("form1"));
            } else {
                alert('Seleccione Proveedor para continuar..');
            }
        }


        function abre_modal5() {
            $("#mostrarmodal5").modal("show");
        }


        function agregarArchivo() {
            xajax_agrega_modifica_gridAdj(0, xajax.getFormValues("form1"), '', '');
        }


        function impresion_asto() {
            var sucursal = document.getElementById('sucursal').value;
            var empresa = <? echo  $_SESSION['U_EMPRESA']; ?>;
            var ejer_cod = document.getElementById('ejercicio').value;
            var prdo_cod = document.getElementById('periodo').value;
            var asto_cod = document.getElementById('asiento').value;
            var cod_prove = document.getElementById("cliente").value;

            xajax_genera_pdf_doc(empresa, sucursal, asto_cod, ejer_cod, prdo_cod);
        }

        // -----------------------------------------------------------------------------------------
        // Cierre de anticipo en compras de inventario
        // -----------------------------------------------------------------------------------------

        function cerrar_anticipo_modulo() {
            //var nota_compra = document.getElementById('nota_compra').value;
            codpedi = 0;
            tipo_solicitud = 0;
            //num_comp_cierre_ant = 753;
            var num_comp_cierre_ant = document.getElementById('codMinv').value;
            var nota_compra = document.getElementById('nota_compra').value;
            if (nota_compra != '') {

                alertSwal('Cargando Diario', 'success');
                var pagina = '../comprobante_base/comprobante.php?sesionId=<?= session_id() ?>&codigo_solicitud=' + codpedi + '&tipo_solicitud=' + tipo_solicitud + '&num_comp_cierre_ant=' + num_comp_cierre_ant;
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
                window.open(pagina, "", opciones);

            } else {
                alert("Por favor primero guarde la Factura");
            }
        }

        // -----------------------------------------------------------------------------------------
        // FIN Cierre de anticipo en compras de inventario
        // -----------------------------------------------------------------------------------------
    </script>

    <!--DIBUJA FORMULARIO FILTRO-->

    <body>
        <div class="container-fluid">
            <form id="form1" name="form1" action="javascript:void(null);">
                <div class="col-md-8" id="pestanas" style="float:left; width: 100%;">
                    <!-- Nav tabs -->
                    <?

                    $pais_cod = $_SESSION['U_PAIS_COD'];
                    $sql = "SELECT pais_ret_sn from saepais where pais_cod_pais='$pais_cod'";
                    $pais_retencion_sn = consulta_string($sql, 'pais_ret_sn', $oIfx, '');

                    if ($pais_retencion_sn == 'S') {
                        $retencion_sn = ' <li onclick="muestra_botones()" role="presentation"><a href="#divRetencionMenu" aria-controls="divCag" role="tab" data-toggle="tab">RETENCION</a></li>';
                    } else {
                        $retencion_sn = '';
                    }
                    ?>
                    <ul class="nav nav-tabs" role="tablist">
                        <li onclick="muestra_botones()" role="presentation" class="active"><a href="#divCompraMenu" aria-controls="divFormularioGenerales" role="tab" data-toggle="tab">COMPRA</a></li>
                        <li onclick="muestra_botones()" role="presentation"><a href="#divPagoMenu" aria-controls="divFormularioDatosSalario" role="tab" data-toggle="tab">FORMA PAGO</a></li>
                        <?php echo $retencion_sn ?>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content" style="width: 100%;">
                        <div role="tabpanel" class="tab-pane active" id="divCompraMenu" style="width: 100%;">
                            <div id="divFormularioCabecera" class="table-responsive"></div>
                            <div id="divFormularioDetalle" class="table-responsive"></div>
                            <div id="divTotal" class="table-responsive"></div>
                        </div>
                        <div role="tabpanel" class="tab-pane" id="divPagoMenu">
                            <div id="divFormularioFp" class="table-responsive"></div>
                            <div id="divFormularioDetalleFP_DET" class="table-responsive"></div>
                            <div id="divFormularioDetalle_FP" class="table-responsive"></div>
                            <div id="divTotalFP" class="table-responsive"></div>
                        </div>
                        <div role="tabpanel" class="tab-pane" id="divRetencionMenu">
                            <div id="divFormularioRET" class="table-responsive"></div>
                            <div id="divFormularioCabeceraRET" class="table-responsive"></div>
                            <div id="divFormularioDetalleRET" class="table-responsive"></div>
                        </div>
                    </div>
                </div>

                <div style="width: 100%;">
                    <div id="extra"></div>
                    <div id="extra2"></div>
                    <div id="extra3"></div>
                    <div id="precio_modal"></div>
                    <div id="miAdjunto"></div>
                    <div class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
                </div>

            </form>
        </div>
        <div id="divGrid"></div>
    </body>
    <script>
        genera_formulario();
    </script>
    <? /*     * ***************************************************************** */ ?>
    <? /* NO MODIFICAR ESTA SECCION */ ?>
<? } ?>
<? include_once(FOOTER_MODULO); ?>
<? /* * ***************************************************************** */ ?>