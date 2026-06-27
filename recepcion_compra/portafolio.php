<? /* * ***************************************************************** */ ?>
<? /* NO MODIFICAR ESTA SECCION */ ?>
<? include_once('../_Modulo.inc.php'); ?>
<? include_once(HEADER_MODULO); ?>
<?
if ($ejecuta) {
    if (isset($_REQUEST['cliente']))
        $cliente = $_REQUEST['cliente'];
    else
        $cliente = null;

    if (isset($_REQUEST['empresa']))
        $empresa = $_REQUEST['empresa'];
    else
        $empresa = null;

    if (isset($_REQUEST['sucursal']))
        $sucursal = $_REQUEST['sucursal'];
    else
        $sucursal = null;
    ?>

    <? /*     * **************************************************************** */ ?>

    <script>

        function genera_formulario() {
            var op = 1;
            xajax_genera_formulario_portafolio(xajax.getFormValues("form1"), <?= $cliente ?>, op, <?= $empresa ?>, <?= $sucursal ?>);
        }

        function ordenar(ab) {
            xajax_genera_formulario_portafolio(xajax.getFormValues("form1"), <?= $cliente ?>, ab, <?= $empresa ?>, <?= $sucursal ?>);
        }

        function genera_totales(i, prod, prec1, caja) {
            prec = document.getElementById(i + '_ppvpr_pre_pac_' + prod).value;
            cantidad = document.getElementById(i + '_cant_' + prod).value;
            if (caja > 0) {
                if(cantidad > 0 && prec > 0){
                    total = parseFloat((cantidad * caja));
                    precio = parseFloat((total * prec));
                    costo = parseFloat((precio / caja));
                    precio_u = parseFloat((costo / total));

                    document.getElementById(i + '_total_' + prod).value = total.toFixed(2);
                    document.getElementById(i + '_precio_' + prod).value = costo.toFixed(2);
                    document.getElementById(i + '_costo_' + prod).value = precio_u.toFixed(6);
               }else{
                    document.getElementById(i + '_total_' + prod).value = '';
                    document.getElementById(i + '_precio_' + prod).value = '';
                    document.getElementById(i + '_costo_' + prod).value = '';
                } 
            } else {
                if(cantidad > 0 && prec > 0){
                    caj = parseFloat((cantidad * 1));
                    tot = parseFloat((cantidad * prec));
                    cos = parseFloat((tot / caj));
                    document.getElementById(i + '_total_' + prod).value = caj;
                    document.getElementById(i + '_precio_' + prod).value = tot.toFixed(2);
                    document.getElementById(i + '_costo_' + prod).value = cos.toFixed(6);
                }else{
                    document.getElementById(i + '_total_' + prod).value = '';
                    document.getElementById(i + '_precio_' + prod).value = '';
                    document.getElementById(i + '_costo_' + prod).value = '';
                } 
            }
        }

        function datos(a, b, c, d, e, f) {
            window.opener.document.form1.codigo_producto.value = a;
            window.opener.document.form1.producto.value = b;
            window.opener.document.form1.producto_stock.value = c;
            window.opener.document.form1.prodPrec.value = d;
            window.opener.document.form1.cantidad.value = '';
            window.opener.document.form1.prod_stock_neg.value = e;
            window.opener.document.form1.prod_cod_tpro.value = f;
            window.opener.document.form1.cantidad.focus();
            window.close();
        }

        function cargar_productos_portafolio(bodega) {
            parent.xajax_cargar_productos(xajax.getFormValues("form1"), bodega, <?= $empresa ?>, <?= $sucursal ?>);
            parent.cerrar_ventana();
        }


    </script>

    <!--DIBUJA FORMULARIO FILTRO-->
    <div align="center">
        <form id="form1" name="form1" action="javascript:void(null);">
            <input type="hidden" id="cliente" name="cliente" value="<?= $cliente ?>">
            <table align="center" border="0" cellpadding="2" cellspacing="0" width="100%">
                <tr>
                    <td valign="top" align="center">
                        <div id="divFormularioCabecera"></div>
                    </td>
                </tr>
                <tr>
                    <td valign="top" align="center">
                        <br>
                        <div id="divFormularioDetallePortafolio"></div>
                    </td>
                </tr>
                <tr>
                    <td valign="top" align="center">
                        <div id="divAbono"></div>
                    </td>
                </tr>
                <tr>
                    <td valign="top" align="center">
                        <div id="divReporte"></div>
                    </td>
                </tr>
                <tr>
                    <td valign="top" align="center">
                        <div id="divTotal"></div>
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <div id="divGrid" ></div>
    <script>genera_formulario();/*genera_detalle();genera_form_detalle();*/</script>
    <? /*     * ***************************************************************** */ ?>
    <? /* NO MODIFICAR ESTA SECCION */ ?>
<? } ?>
<? include_once(FOOTER_MODULO); ?>
<? /* * ***************************************************************** */ ?>