<?

/********************************************************************/ ?>
<? /* NO MODIFICAR ESTA SECCION*/ ?>
<? include_once('../_Modulo.inc.php'); ?>
<? include_once(HEADER_MODULO); ?>
<? if ($ejecuta) { ?>
    <? /********************************************************************/ ?>

    <!--CSS-->
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/bootstrap-3.3.7-dist/css/bootstrap.min.css" media="screen" />
    <link type="text/css" href="css/style.css" rel="stylesheet" />
    <link type="text/css" href="datetime/jquery.datetimepicker.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="js/jquery/plugins/simpleTree/style.css" />
    <link rel="stylesheet" href="media/css/bootstrap.css">
    <link rel="stylesheet" href="media/font-awesome/css/font-awesome.css">

    <!--Javascript-->
    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/jquery.min.js"></script>
    <script type="text/javascript" src="datetime/jquery.js"></script>
    <script type="text/javascript" src="datetime/jquery.datetimepicker.js"></script>
    <script src="media/js/jquery-1.10.2.js"></script>
    <script src="media/js/bootstrap.js"></script>
    <script type="text/javascript" language="javascript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/bootstrap-3.3.7-dist/js/bootstrap.min.js"></script>



    <script>
        function reporte_kardex_pdf() {
            xajax_reporte_kardex_pdf(xajax.getFormValues("form1"));
        }

        function genera_formulario() {
            xajax_genera_formulario_reporte();
        }

        function guardar() {
            if (ProcesarFormulario() == true) {
                document.getElementById("guardar").style.display = "none";
                xajax_guardar(xajax.getFormValues("form1"));
            }
        }


        function cargar_arbol() {
            xajax_cargar_arbol(xajax.getFormValues("form1"));
        }

        function cargar_bode() {
            xajax_cargar_bode(xajax.getFormValues("form1"));
        }


        function anadir_elemento(x, i, elemento, form) {
            var lista = document.getElementById(form);
            var option = new Option(elemento, i);
            lista.options[x] = option;
        }

        function borrar_lista(form) {
            document.getElementById(form).options.length = 0;
        }


        function autocompletar_producto(event, op) {
            if (event.keyCode == 115 || event.keyCode == 13) { // F4
                var producto = document.getElementById('producto').value;
                var producto2 = document.getElementById('producto2').value;
                var sucursal = document.getElementById('sucursal').value;
                var bodega = document.getElementById('bodega').value;

                var arrayPametros = [sucursal, bodega, encodeURIComponent(producto), encodeURIComponent(producto2), op];

                // console.log(arrayPametros);

                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=900, height=500, top=255, left=130";
                var pagina = '../kardex_inv/buscar_prod.php?sesionId=<?= session_id() ?>&mOp=true&mVer=false&array=' + arrayPametros;
                window.open(pagina, "", opciones);
            }
        }

        function reporte_kardex() {
            xajax_reporte_kardex(xajax.getFormValues("form1"));
        }

        // abrir archivo excel
        function abrir() {
            document.location = "../kardex_inv/excel.php";
        }

        function vista_previa() {
            var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
            var pagina = '../kardex_inv/vista_previa_nuevo.php?sesionId=<?= session_id() ?>&codigo=';
            window.open(pagina, "", opciones);
        }

        function verDetalleMovimiento(id, tran) {
            document.getElementById('miModal').innerHTML = '';
            $("#miModal").modal("show");
            xajax_verDetalleMovimiento(xajax.getFormValues("form1"), id, tran);
        }

        function genera_documento(tipo_documento, id, clavAcce, clpv, num_fact, ejer, asto, fec_emis, sucu) {
            xajax_genera_documento(tipo_documento, id, clavAcce, clpv, num_fact, ejer, asto, fec_emis, sucu);
        }

        function generar_pdf() {
            if (ProcesarFormulario() == true) {
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=370, top=255, left=130";
                var pagina = '../../Include/documento_pdf.php?sesionId=<?= session_id() ?>';
                window.open(pagina, "", opciones);
            }
        }

        function generar_pdf_kardex() {
            if (ProcesarFormulario() == true) {
                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=370, top=255, left=130";
                var pagina = '../../Include/documento_pdf_kardex.php?sesionId=<?= session_id() ?>';
                window.open(pagina, "", opciones);
            }
        }

        function sincronizar_costos() {
            xajax_sincronizar_costos(xajax.getFormValues("form1"));
        }

        function sincronizar_costos_all() {
            Swal.fire({
                title: 'Estas seguro que deseas actualizar los costos de los productos ?',
                text: "",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                width: '40%',
            }).then((result) => {
                if (result.value) {
                    xajax_sincronizar_costos_all(xajax.getFormValues("form1"));
                }
            });
        }

        function guardar_cantidades_actualizadas(minv_num_comp) {
            Swal.fire({
                title: 'Estas seguro que deseas actualizar los costos de los productos ?',
                text: "",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                width: '40%',
            }).then((result) => {
                if (result.value) {
                    xajax_guardar_cantidades_actualizadas(minv_num_comp, xajax.getFormValues("form1"));
                }
            });
        }

        function abrir_modulo_actualziacion() {
            var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=730, height=380, top=255, left=130";
            var pagina = '../inventario_actualizacion_existencias/inventario.php?sesionId=<?= session_id() ?>';
            window.open(pagina, "", opciones);
        }
    </script>

    <!--DIBUJA FORMULARIO FILTRO-->

    <body>
        <div class="container-fluid">
            <form id="form1" name="form1" action="javascript:void(null);">
                <div class="main row">
                    <div id="divFormularioCabecera" class="col-md-12"></div>
                    <div id="divFormularioDetalle" class="col-md-12"></div>
                </div>
                <div style="width: 100%;">
                    <div class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
                </div>
            </form>
        </div>
    </body>
    <script>
        genera_formulario();
    </script>
    <? /********************************************************************/ ?>
    <? /* NO MODIFICAR ESTA SECCION*/ ?>
<? } ?>
<? include_once(FOOTER_MODULO); ?>
<? /********************************************************************/ ?>