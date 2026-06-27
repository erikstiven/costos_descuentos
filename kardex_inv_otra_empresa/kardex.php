<?

/********************************************************************/ ?>
<? /* NO MODIFICAR ESTA SECCION*/ ?>
<? include_once('../_Modulo.inc.php'); ?>
<? include_once(HEADER_MODULO); ?>
<? if ($ejecuta) { ?>
    <? /********************************************************************/ ?>


    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/css/AdminLTE.min.css">
    <!-- Style -->
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/style.css">

    <!--JavaScript-->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- AdminLTE App -->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/js/adminlte.min.js"></script>


    <!--CSS-->
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/bootstrap-3.3.7-dist/css/bootstrap.css"
        media="screen">
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/bootstrap-3.3.7-dist/css/bootstrap.min.css" media="screen">
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/treeview/css/bootstrap-treeview.css"
        media="screen">
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/bootstrap/dist/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/dataTables/dataTables.buttons.min.css"
        media="screen">
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/ventanas/dhtmlwindow.css"
        rel="stylesheet" media="screen" />
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>Clases/Formulario/Css/Formulario.css"
        media="screen" />
    <link rel="stylesheet" type="text/css"
        href='<?= $_COOKIE["JIREH_INCLUDE"] ?>Clases/Formulario/Calendario/calendario.css' media="screen">
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/general.css" media="screen">
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/arbol/simpletree.css" media="screen" />

    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/lightbox/css/lightbox.css"
        media="screen" />

    <!--JavaScript-->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/jquery/jquery-3.3.1.min.js.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/bootstrap-3.3.7-dist/js/bootstrap.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/bootstrap-3.3.7-dist/js/bootstrap.min.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/comun.js"></script>
    <script type="text/javascript" language="JavaScript" src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/process.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>Clases/Formulario/Js/Formulario.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/ventanas/dhtmlwindow.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/arbol/simpletreemenu.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>Clases/fc/js/FusionCharts.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>Clases/HTML_TreeMenuXL-2.0.2/TreeMenu.js"></script>
    <!-- Select2 -->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/select2/dist/js/select2.full.min.js"></script>
    <!--Sweetalert2-->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/sweetalert2/sweetalert2.min.js"></script>
    <!--Valid-->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/jqueryValidate/jquery.validates.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/jqueryValidate/localization/messages_es.min.js"></script>


    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/dataTables/dataTables.buttons.min.css"
        media="screen">
    <!-- Font Awesome -->
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>bower_components/Ionicons/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/css/AdminLTE.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skinsfolder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" type="text/css"
        href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/dataTables/dataTables.bootstrap.min.css" media="screen">
    <!-- Style -->
    <link rel="stylesheet" type="text/css" href="<?= $_COOKIE["JIREH_INCLUDE"] ?>css/style.css">

    <!--JavaScript-->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/jquery.dataTables.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.bootstrap.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.flash.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.jszip.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.pdfmake.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.vfs_fonts.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.html5.min.js"></script>
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_INCLUDE"] ?>js/dataTables/dataTables.buttons.print.min.js"></script>
    <!-- AdminLTE App -->
    <script type="text/javascript" language="JavaScript"
        src="<?= $_COOKIE["JIREH_COMPONENTES"] ?>dist/js/adminlte.min.js"></script>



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

                var empresa = <?= $_SESSION['U_EMPRESA'] ?>;
                var sucursal = document.getElementById('sucursal').value;
                var bodega = document.getElementById('bodega').value;

                var precio = 0;
                var para_num_des = 6;

                var pagina_in = 'view/_buscar_productos.php?sesionId=<?= session_id() ?>&empresa=' + empresa + '&sucursal=' + sucursal + '&bodega=' + bodega + '&producto=' + encodeURIComponent(producto) + '&precio=' + precio + '&decimales=' + para_num_des;
                document.getElementById('producto').value = '';
                $('#modal_load_body').load(encodeURI(pagina_in), function () {
                    $("#miModalLoad").modal("show");
                    $("#modal_load_titulo").html('<b>Buscar Productos</b>');
                });

                                                /*
                                                var arrayPametros = [sucursal, bodega, encodeURIComponent(producto), encodeURIComponent(producto2), op];

                                                // console.log(arrayPametros);

                                                var opciones = "toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=no, width=900, height=500, top=255, left=130";
                                                var pagina = '../kardex_inv/buscar_prod.php?sesionId=<?= session_id() ?>& mOp=true & mVer=false & array=' + arrayPametros;
                window.open(pagina, "", opciones);
                                                */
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
                html: `
                        <div class="col-md-12" style="margin-top: 5px !important">
                            <div class="form-row">
                                
                                <div class="col-md-6">
                                    <label for="empresa">* Ingrese la contraseña para continuar:</label>
                                    <input type="password" class="form-control input-sm" placeholder="" value="" id="password_costos_all" name="password_costos_all"  />
                                </div>


                            </div>
                        </div>`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                width: '40%',
            }).then((result) => {
                if (result.value) {
                    var password_costos_all = document.getElementById('password_costos_all').value;
                    if (password_costos_all == '') {
                        xajax_sincronizar_costos_all(xajax.getFormValues("form1"));
                    } else {
                        alert('Contraseña incorrecta, vuelve a intentarlo');
                    }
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


        function sincronizar_costos_empresa() {
            Swal.fire({
                title: 'Estas seguro que deseas actualizar los costos de los productos ?',
                html: `
                        <div class="col-md-12" style="margin-top: 5px !important">
                            <div class="form-row">
                                
                                <div class="col-md-6">
                                    <label for="empresa">* Ingrese la contraseña para continuar:</label>
                                    <input type="password" class="form-control input-sm" placeholder="" value="" id="password_costos_all" name="password_costos_all"  />
                                </div>


                            </div>
                        </div>`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                width: '40%',
            }).then((result) => {
                if (result.value) {
                    var password_costos_all = document.getElementById('password_costos_all').value;
                    if (password_costos_all == '') {
                        xajax_sincronizar_costos_empresa(xajax.getFormValues("form1"));
                    } else {
                        alert('Contraseña incorrecta, vuelve a intentarlo');
                    }
                }
            });
        }

        function sincronizar_costos_produccion() {
            Swal.fire({
                title: 'Estas seguro que deseas actualizar los costos de los productos ?',
                html: `
                        <div class="col-md-12" style="margin-top: 5px !important">
                            <div class="form-row">
                                
                                <div class="col-md-6">
                                    <label for="empresa">* Ingrese la contraseña para continuar:</label>
                                    <input type="password" class="form-control input-sm" placeholder="" value="" id="password_costos_all" name="password_costos_all"  />
                                </div>


                            </div>
                        </div>`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                width: '40%',
            }).then((result) => {
                if (result.value) {
                    var password_costos_all = document.getElementById('password_costos_all').value;
                    if (password_costos_all == '') {
                        xajax_sincronizar_costos_produccion(xajax.getFormValues("form1"));
                    } else {
                        alert('Contraseña incorrecta, vuelve a intentarlo');
                    }
                }
            });
        }

        function sincronizar_costos_laboreo() {
            Swal.fire({
                title: 'Estas seguro que deseas actualizar los costos de los productos ?',
                html: `
                        <div class="col-md-12" style="margin-top: 5px !important">
                            <div class="form-row">
                                
                                <div class="col-md-6">
                                    <label for="empresa">* Ingrese la contraseña para continuar:</label>
                                    <input type="password" class="form-control input-sm" placeholder="" value="" id="password_costos_all" name="password_costos_all"  />
                                </div>


                            </div>
                        </div>`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                allowOutsideClick: false,
                width: '40%',
            }).then((result) => {
                if (result.value) {
                    var password_costos_all = document.getElementById('password_costos_all').value;
                    if (password_costos_all == '') {
                        xajax_sincronizar_costos_laboreo(xajax.getFormValues("form1"));
                    } else {
                        alert('Contraseña incorrecta, vuelve a intentarlo');
                    }
                }
            });
        }

        function generar_kardex_formulario() {
            Swal.fire({
                title: 'Exportar Kardex en EXCEL de esta sucursal ?',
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
                    jsShowWindowLoad();
                    xajax_generar_kardex_formulario(xajax.getFormValues("form1"));
                }
            });
        }

    </script>

    <!--DIBUJA FORMULARIO FILTRO-->

    <body>
        <div class="container-fluid">
            <a type="hidden" id="enlace_descarga"></a>
            <form id="form1" name="form1" action="javascript:void(null);">
                <div class="main row">
                    <div id="divFormularioCabecera" class="col-md-12"></div>
                    <div id="divFormularioDetalle" class="col-md-12"></div>
                </div>
                <div style="width: 100%;">
                    <div class="modal fade" id="miModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                        aria-hidden="true"></div>
                </div>


                <!-- MODAL LOAD-->
                <div style="width: 100%; margin: 0px;">
                    <div class="modal fade" id="miModalLoad" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document" style="width: 90%;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="modal_load_titulo"> TITULO </h4>
                                </div>
                                <div class="modal-body" id="modal_load_body">

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">
                                        Cerrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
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