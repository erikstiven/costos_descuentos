<?php

require("_Ajax.comun.php"); // No modificar esta linea
include_once './mayorizacion.inc.php';
/* :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
  // S E R V I D O R   A J A X //
  :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::: */

/**
  Herramientas de apoyo
 */
function genera_grid($aData = null, $aLabel = null, $sTitulo = 'Reporte', $iAncho = '400', $aAccion = null, $Totales = null, $aOrden = null)
{
    if (is_array($aData) && is_array($aLabel)) {
        $iLabel = count($aLabel);
        $iData = count($aData);
        $sClass = 'on';
        $sStyle = 'border:#999999 1px solid; padding:2px; width:' . $iAncho . '%';
        $sHtml = '';

        $sHtml .= '<form id="DataGrid">';
        $sHtml .= '<table align="center" border="0" class="table table-hover table-bordered table-striped table-condensed" style="width: 98%; margin-bottom: 0px;">';
        $sHtml .= '<tr class="warning" ><td colspan="' . $iLabel . '">Su consulta genero ' . $iData . ' registros de resultado</td></tr>';
        $sHtml .= '<tr>';
        // Genera Columnas de Grid
        for ($i = 0; $i < $iLabel; $i++) {
            $sLabel = explode('|', $aLabel[$i]);
            if ($sLabel[1] == '')
                //				$sHtml .= '<th class="diagrama" align="center">'.$sLabel[0].'</th>';
                if ($i == 130) {
                    $sHtml .= '<td class="info" align="center" style="display:none">' . $sLabel[0] . '</th>';
                } else {
                    $sHtml .= '<td class="info" align="center">' . $sLabel[0] . '</th>';
                }
            else {
                if ($sLabel[1] == $aOrden[0]) {
                    if ($aOrden[1] == 'ASC') {
                        $sLabel[1] .= '|DESC';
                        $sImg = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico_down.png" align="absmiddle" />';
                    } else {
                        $sLabel[1] .= '|ASC';
                        $sImg = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico_up.png" align="absmiddle" />';
                    }
                } else {
                    $sImg = '';
                    $sLabel[1] .= '|ASC';
                }

                $sHtml .= '<th onClick="xajax_' . $sLabel[2] . '(xajax.getFormValues(\'form1\'),\'' . $sLabel[1] . '\')" 
								style="cursor: hand !important; cursor: pointer !important;" >' . $sLabel[0] . ' ';
                $sHtml .= $sImg;
                $sHtml .= '</th>';
            }
        }
        $sHtml .= '</tr>';
        // Genera Filas de Grid

        for ($i = 0; $i < $iData; $i++) {
            if ($sClass == 'off')
                $sClass = 'on';
            else
                $sClass = 'off';

            $sHtml .= '<tr>';
            for ($j = 0; $j < $iLabel; $j++)
                if (is_float($aData[$i][$aLabel[$j]]))
                    $sHtml .= '<td align="right">' . number_format($aData[$i][$aLabel[$j]], 2, ',', '.') . '</td>';
                else
                    //				$sHtml .= '<td align="left">'.$aData[$i][$aLabel[$j]].'</td>';
                    if ($j == 130) {
                        $sHtml .= '<td align="left" style="display:none">' . $aData[$i][$aLabel[$j]] . '</td>';
                    } else {
                        $sHtml .= '<td align="left">' . $aData[$i][$aLabel[$j]] . '</td>';
                    }
            $sHtml .= '</tr>';
        }

        //Totales 
        $sHtml .= '<tr>';
        if (is_array($Totales)) {
            for ($i = 0; $i < $iLabel; $i++) {
                if ($i == 0)
                    $sHtml .= '<th class="total_reporte">Totales</th>';
                else {
                    if ($Totales[$i] == '')
                        if ($Totales[$i] == '0.00')
                            $sHtml .= '<th align="right" class="total_reporte">' . number_format($Totales[$i], 2, ',', '.') . '</th>';
                        else
                            $sHtml .= '<th align="right"></th>';
                    else
                        $sHtml .= '<th align="right" class="total_reporte">' . number_format($Totales[$i], 2, ',', '.') . '</th>';
                }
            }
        }

        $sHtml .= '</tr></table>';
        $sHtml .= '</form>';
    }
    return $sHtml;
}

function genera_grid_ret($aData = null, $aLabel = null, $sTitulo = 'Reporte', $iAncho = '400', $aAccion = null, $Totales = null, $aOrden = null)
{
    if (is_array($aData) && is_array($aLabel)) {
        $iLabel = count($aLabel);
        $iData = count($aData);
        $sClass = 'on';
        $sStyle = 'border:#999999 1px solid; padding:2px; width:' . $iAncho . '%';
        $sHtml = '';

        $sHtml .= '<form id="DataGrid">';
        $sHtml .= '<table align="left" border="0" class="table table-hover table-bordered table-striped table-condensed" style="width: 60%; margin-bottom: 0px;">';
        $sHtml .= '<tr class="warning" ><td colspan="' . $iLabel . '">Su consulta genero ' . $iData . ' registros de resultado</td></tr>';
        $sHtml .= '<tr>';
        // Genera Columnas de Grid
        for ($i = 0; $i < $iLabel; $i++) {
            $sLabel = explode('|', $aLabel[$i]);
            if ($sLabel[1] == '')
                //				$sHtml .= '<th class="diagrama" align="center">'.$sLabel[0].'</th>';
                if ($i == 13) {
                    $sHtml .= '<td  class="info" align="center" style="display:none">' . $sLabel[0] . '</th>';
                } else {
                    $sHtml .= '<td  class="info" align="center">' . $sLabel[0] . '</th>';
                }
            else {
                if ($sLabel[1] == $aOrden[0]) {
                    if ($aOrden[1] == 'ASC') {
                        $sLabel[1] .= '|DESC';
                        $sImg = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico_down.png" align="absmiddle" />';
                    } else {
                        $sLabel[1] .= '|ASC';
                        $sImg = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico_up.png" align="absmiddle" />';
                    }
                } else {
                    $sImg = '';
                    $sLabel[1] .= '|ASC';
                }

                $sHtml .= '<th onClick="xajax_' . $sLabel[2] . '(xajax.getFormValues(\'form1\'),\'' . $sLabel[1] . '\')"
								style="cursor: hand !important; cursor: pointer !important;" >' . $sLabel[0] . ' ';
                $sHtml .= $sImg;
                $sHtml .= '</th>';
            }
        }
        $sHtml .= '</tr>';
        // Genera Filas de Grid

        for ($i = 0; $i < $iData; $i++) {
            if ($sClass == 'off')
                $sClass = 'on';
            else
                $sClass = 'off';

            $sHtml .= '<tr class="' . $sClass . '"
							onMouseOver="javascript:this.className=\'link\';"
							onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
            for ($j = 0; $j < $iLabel; $j++)
                if (is_float($aData[$i][$aLabel[$j]]))
                    $sHtml .= '<td align="right">' . number_format($aData[$i][$aLabel[$j]], 2, ',', '.') . '</td>';
                else
                    //				$sHtml .= '<td align="left">'.$aData[$i][$aLabel[$j]].'</td>';
                    if ($j == 13) {
                        $sHtml .= '<td align="left" style="display:none">' . $aData[$i][$aLabel[$j]] . '</td>';
                    } else {
                        $sHtml .= '<td align="left">' . $aData[$i][$aLabel[$j]] . '</td>';
                    }
            $sHtml .= '</tr>';
        }

        //Totales
        $sHtml .= '<tr>';
        if (is_array($Totales)) {
            for ($i = 0; $i < $iLabel; $i++) {
                if ($i == 0)
                    $sHtml .= '<th class="total_reporte">Totales</th>';
                else {
                    if ($Totales[$i] == '')
                        if ($Totales[$i] == '0.00')
                            $sHtml .= '<th align="right" class="total_reporte">' . number_format($Totales[$i], 2, ',', '.') . '</th>';
                        else
                            $sHtml .= '<th align="right"></th>';
                    else
                        $sHtml .= '<th align="right" class="total_reporte">' . number_format($Totales[$i], 2, ',', '.') . '</th>';
                }
            }
        }

        $sHtml .= '</tr></table>';
        $sHtml .= '</form>';
    }
    return $sHtml;
}

function genera_grid_detalle_fp($aData = null, $aLabel = null, $sTitulo = 'Reporte', $iAncho = '400', $aAccion = null, $Totales = null, $aOrden = null)
{
    if (is_array($aData) && is_array($aLabel)) {
        $iLabel = count($aLabel);
        $iData = count($aData);
        $sClass = 'on';
        $sStyle = 'border:#999999 1px solid; padding:2px; width:' . $iAncho . '%';

        $sHtml = '';
        $sHtml .= '<form id="DataGrid">';
        $sHtml .= '<table align="left" border="0" class="table table-hover table-bordered table-striped table-condensed" style="width: 60%; margin-bottom: 0px;">';
        $sHtml .= '<tr class="warning" ><td colspan="' . $iLabel . '">Su consulta genero ' . $iData . ' registros de resultado</td></tr>';
        $sHtml .= '<tr>';
        // Genera Columnas de Grid
        for ($i = 0; $i < $iLabel; $i++) {
            $sLabel = explode('|', $aLabel[$i]);
            if ($sLabel[1] == '')
                if ($i == 7 || $i == 8 || $i == 9 || $i == 10) {
                    $sHtml .= '<td class="info" align="center" style="display:none">' . $sLabel[0] . '</th>';
                } else {
                    $sHtml .= '<td class="info" align="center">' . $sLabel[0] . '</th>';
                }
            else {
                if ($sLabel[1] == $aOrden[0]) {
                    if ($aOrden[1] == 'ASC') {
                        $sLabel[1] .= '|DESC';
                        $sImg = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico_down.png" align="absmiddle" />';
                    } else {
                        $sLabel[1] .= '|ASC';
                        $sImg = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico_up.png" align="absmiddle" />';
                    }
                } else {
                    $sImg = '';
                    $sLabel[1] .= '|ASC';
                }

                $sHtml .= '<th onClick="xajax_' . $sLabel[2] . '(xajax.getFormValues(\'form1\'),\'' . $sLabel[1] . '\')"
                                                                    style="cursor: hand !important; cursor: pointer !important;" >' . $sLabel[0] . ' ';
                $sHtml .= $sImg;
                $sHtml .= '</td>';
            }
        }
        $sHtml .= '</tr>';
        // Genera Filas de Grid

        for ($i = 0; $i < $iData; $i++) {
            if ($sClass == 'off')
                $sClass = 'on';
            else
                $sClass = 'off';

            $sHtml .= '<tr class="' . $sClass . '"
							onMouseOver="javascript:this.className=\'link\';"
							onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
            for ($j = 0; $j < $iLabel; $j++)
                if (is_float($aData[$i][$aLabel[$j]]))
                    $sHtml .= '<td align="right" style="display:none">' . number_format($aData[$i][$aLabel[$j]], 2, ',', '.') . '</td>';
                else
                if ($j == 7 || $j == 8 || $j == 9 || $j == 10) {
                    $sHtml .= '<td align="left" style="display:none">' . $aData[$i][$aLabel[$j]] . '</td>';
                } else {
                    $sHtml .= '<td align="left" >' . $aData[$i][$aLabel[$j]] . '</td>';
                }
            $sHtml .= '</tr>';
        }

        //Totales
        $sHtml .= '<tr>';
        if (is_array($Totales)) {
            for ($i = 0; $i < $iLabel; $i++) {
                if ($i == 0)
                    $sHtml .= '<th class="total_reporte">Totales</th>';
                else {
                    if ($Totales[$i] == '')
                        if ($Totales[$i] == '0.00')
                            $sHtml .= '<th align="right" class="total_reporte">' . number_format($Totales[$i], 2, ',', '.') . '</th>';
                        else
                            $sHtml .= '<th align="right"></th>';
                    else
                        $sHtml .= '<th align="right" class="total_reporte">' . number_format($Totales[$i], 2, ',', '.') . '</th>';
                }
            }
        }

        $sHtml .= '</tr></table>';
        $sHtml .= '</form>';
    }
    return $sHtml;
}

/* * **************************************************************** */
/* DF01 :: G E N E R A    F O R M U L A R I O    P E D I D O       */
/* * **************************************************************** */

function genera_formulario_pedido($tmp = 0, $sAccion = 'nuevo', $aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oIfxC = new Dbo;
    $oIfxC->DSN = $DSN_Ifx;
    $oIfxC->Conectar();

    //oIfxC

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $idbodega = $_SESSION['U_BODEGA'];
    $usuario_informix = $_SESSION['U_USER_INFORMIX'];
    unset($_SESSION['U_OTROS']);
    unset($_SESSION['Print']);
    unset($_SESSION['aDataGirdAdj']);

    // D E T A L L E     D E S C R I P C I O N
    $aDataGrid = $_SESSION['aDataGird'];

    $array_imp = $_SESSION['U_EMPRESA_IMPUESTO'];

    switch ($sAccion) {
        case 'nuevo':
            //validar campos
            $cliente = $cliente != '' ? "'" . $cliente . "'" : "NULL";
            // SECUENCIAL DEL PEDIDO DE LA SEAPARA						
            //Consulta de Clientes
            $ifu->AgregarCampoTexto('ruc', 'Ruc|left', true, '', 120, 120, true);
            $ifu->AgregarCampoTexto('cliente_nombre', 'Proveedor|left', true, '', 250, 200, true);
            $ifu->AgregarComandoAlEscribir('cliente_nombre', 'autocompletar(' . $idempresa . ', event ); form1.cliente_nombre.value=form1.cliente_nombre.value.toUpperCase();');
            $lista_cliente = '<select class= "CampoFormulario" name="select" size="5" id="select" style="width: auto;display:none" onclick="envio_autocompletar();">
                                          </select>';
            $ifu->AgregarCampoTexto('cliente', 'Proveedor|left', true, '', 50, 50, true);
            $ifu->AgregarComandoAlPonerEnfoque('cliente', 'this.blur()');
            $ifu->AgregarComandoAlCambiarValor('cliente', 'cargar_datos()');
            $ifu->AgregarCampoTexto('cuenta_prove', 'Cuenta Prove|left', true, '', 50, 50, true);
            $ifu->AgregarCampoTexto('dir_prove', 'Direccion Prove|left', true, '', 250, 150, true);
            $ifu->AgregarCampoTexto('tel_prove', 'Telefono Prove|left', true, '', 250, 150, true);

            $ifu->AgregarCampoListaSQL('correo_prove', 'Email|left', "select emai_ema_emai from saeemai where 
                                            emai_cod_empr=$idempresa and emai_cod_sucu =$idsucursal and emai_cod_clpv = $cliente", true, 150, true, true);
            $ifu->AgregarCampoNumerico('codMinv', '|left', false, '', 70, 10, true);
            $ifu->AgregarComandoAlPonerEnfoque('codMinv', 'this.blur()');
            $ifu->AgregarCampoTexto('nota_compra', 'No. SECU|right', false, '', 100, 200, true);
            $ifu->AgregarComandoAlPonerEnfoque('nota_compra', 'this.blur()');

            $ifu->AgregarCampoFecha('fecha_pedido', 'Fecha Compra|left', true, date('Y') . '/' . date('m') . '/' . date('d'), '', true);
            $ifu->AgregarCampoFecha('fecha_entrega', 'Fecha Pago|left', true, date('Y') . '/' . date('m') . '/' . date('d'), '', true);

            $sql = "select t.tran_cod_tran, t.tran_des_tran  from saetran t, saedefi d  where
                                    t.tran_cod_tran = d.defi_cod_tran and
                                    t.tran_cod_empr = $idempresa and
                                    t.tran_cod_sucu = $idsucursal and
                                    t.tran_cod_modu = 10 and
                                    d.defi_cod_empr = $idempresa and
                                    d.defi_tip_defi = '0' and
                                    d.defi_cod_modu = 10 and
									d.defi_sin_fact = 'S'	order by 2";

            $ifu->AgregarCampoLista('tran', 'Tipo|left', true, 170, 150, true);
            if ($oIfx->Query($sql)) {
                if ($oIfx->NumFilas() > 0) {
                    do {
                        $ifu->AgregarOpcionCampoLista('tran', $oIfx->f('crtr_cod_crtr') . ' ' . $oIfx->f('tran_des_tran'), $oIfx->f('tran_cod_tran'));
                    } while ($oIfx->SiguienteRegistro());
                }
            }
            $oIfx->Free();

            $ifu->AgregarCampoListaSQL('moneda', 'Moneda|left', "select  mone_cod_mone , mone_des_mone  from saemone where
                                                                                mone_cod_empr = $idempresa ", true, 80, '', true);

            $ifu->AgregarCampoLista('tipo_factura', 'Tipo Factura|left', true, 180, 100, true);
            $ifu->AgregarOpcionCampoLista('tipo_factura', 'ELECTRONICA', 1);
            $ifu->AgregarOpcionCampoLista('tipo_factura', 'PREIMPRESA', 2);
            $ifu->AgregarComandoAlCambiarValor('tipo_factura', 'cargar_factura()');


            $ifu->AgregarCampoTexto('observaciones', 'Observaciones|left', false, '', 700, 1000, true);


            // ---------------------------------------------------------------------------------------------------------
            // CONTROL CLPV POR USUARIO, SUCURSALES
            // ---------------------------------------------------------------------------------------------------------
            $id_usuario_comercial = $_SESSION['U_ID'];
            $bloqueo_sucu_sn = 'N';
            $sucursales_usuario = '';
            $sql_data_usuario_sucu = "SELECT bloqueo_sucu_sn, sucursales_usuario from comercial.usuario where usuario_id = $id_usuario_comercial";
            if ($oIfx->Query($sql_data_usuario_sucu)) {
                if ($oIfx->NumFilas() > 0) {
                    do {
                        $bloqueo_sucu_sn = $oIfx->f('bloqueo_sucu_sn');
                        $sucursales_usuario = $oIfx->f('sucursales_usuario');
                    } while ($oIfx->SiguienteRegistro());
                }
            }
            $sql_adicional_sucu = "";
            $oIfx->Free();
            if ($bloqueo_sucu_sn == 'S') {
                if (!empty($sucursales_usuario)) {
                    $sql_adicional_sucu = ' and sucu_cod_sucu in (' . $sucursales_usuario . ')';
                }
            }
            // ---------------------------------------------------------------------------------------------------------
            // FIN CONTROL CLPV POR USUARIO, SUCURSALES
            // ---------------------------------------------------------------------------------------------------------




            $ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where 
												sucu_cod_empr = $idempresa $sql_adicional_sucu", true, 'auto', '', true);
            $ifu->AgregarComandoAlCambiarValor('sucursal', 'cargar_tran();cargar_bode();cargar_fpago();');

            $ifu->AgregarCampoNumerico('plazo', 'No Plazo|left', true, '', 35, 50, true);
            $ifu->AgregarCampoTexto('contri_prove', 'Contribuyente Especial|left', true, '', 50, 100, true);

            // AUTORIZACION DEL PROVEEDOR
            /* $ifu->AgregarCampoTexto('auto_prove', 'No Autorizacion|left', true, '', 250, 100);
              $ifu->AgregarCampoTexto('serie_prove', 'Serie|left', true, '', 50, 100);
              $ifu->AgregarComandoAlEscribir('serie_prove', 'auto_proveedor(' . $idempresa . ', event)');
              $ifu->AgregarCampoTexto('fecha_validez', 'Fecha Validez|left', true, date('Y') . '/' . date('m') . '/' . date('d'), 70, 100); */

            $ifu->AgregarCampoListaSQL('tipo_pago', 'Tipo Pago|left', "select tpago_cod_tpago,
                                                                                        (saetpago.tpago_cod_tpago||' '||saetpago.tpago_des_tpago) as tipo_pago
                                                                                        from saetpago where
                                                                                        tpago_cod_empr = $idempresa ", true, '130', '', true);

            $ifu->AgregarCampoListaSQL('forma_pago1', 'Forma de Pago|left', "SELECT saefpagop.fpagop_cod_fpagop,
                                                                                             (saefpagop.fpagop_cod_fpagop||' '||saefpagop.fpagop_des_fpagop) as fpagop
                                                                                             FROM saefpagop   where
                                                                                             fpagop_cod_empr = $idempresa ", true, '120', '', true);

            //
            // PRODUCTO
            $ifu->AgregarCampoTexto('producto', 'Producto|LEFT', false, '', 250, 200, true);
            $ifu->AgregarComandoAlEscribir('producto', 'autocompletar_producto(' . $idempresa . ', event, 1 )');
            $ifu->AgregarCampoTexto('codigo_producto', 'Cod. Prod|left', false, '', 120, 100, true);
            $ifu->AgregarComandoAlEscribir('codigo_producto', 'autocompletar_producto(' . $idempresa . ', event, 2)');
            $ifu->AgregarCampoNumerico('cantidad', 'Cantidad|LEFT', true, 1, 50, 40, true);
            $ifu->AgregarCampoNumerico('costo', 'Costo|LEFT', true, 0, 50, 40, true);
            $ifu->AgregarCampoNumerico('iva', '' . $array_imp['IVA'] . '|LEFT', true, 0, 50, 40, true);
            $ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', "select  b.bode_cod_bode, b.bode_nom_bode from saebode b, saesubo s where
                                                                                b.bode_cod_bode = s.subo_cod_bode and
                                                                                b.bode_cod_empr = $idempresa and
                                                                                s.subo_cod_empr = $idempresa and
                                                                                s.subo_cod_sucu = $idsucursal ", true, '130', '', true);
            $ifu->AgregarCampoTexto('cuenta_inv', 'Cuenta|LEFT', false, '', 100, 100, true);
            $ifu->AgregarCampoTexto('cuenta_iva', 'Cuenta Iva|LEFT', false, '', 100, 100, true);
            $ifu->AgregarCampoNumerico('desc1', 'Descto1|LEFT', true, 0, 50, 40, true);


            $op = '';
            unset($_SESSION['aDataGird']);
            unset($_SESSION['aDataGirdRete']);
            unset($_SESSION['aDataGird_Pago']);
            $cont = count($aDataGird);
            if ($cont > 0) {
                $sHtml2 = mostrar_grid();
            } else {
                $sHtml2 = "";
            }

            $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml2);
            $oReturn->assign("divFormularioDetalle_FP", "innerHTML", $sHtml2);
            $oReturn->assign("divFormularioDetalleRET", "innerHTML", $sHtml2);
            $oReturn->assign("divTotal", "innerHTML", "");

            // control
            $fu->AgregarCampoOculto('ctrl', 'Control');
            $fu->cCampos["ctrl"]->xValor = 1;
            $ifu->cCampos["sucursal"]->xValor = $idsucursal;
            $ifu->cCampos["bodega"]->xValor = $idbodega;
            $ifu->cCampos["moneda"]->xValor = 1;


            // F O R M A    D E    P A G O
            unset($_SESSION['aDataGird_Pago']);
            $aDataGrid_Pago = $_SESSION['aDataGird_Pago'];
            $cont = count($aDataGrid_Pago);
            if ($cont > 0) {
                $sHtml2 = mostrar_grid_fp();
            } else {
                $sHtml2 = "";
            }

            $oReturn->assign("divFormularioDetalle_FP", "innerHTML", $sHtml2);
            $oReturn->assign("divFormularioDetalleFP_DET", "innerHTML", "");
            $oReturn->assign("divTotalFP", "innerHTML", "");

            $ifu->AgregarCampoListaSQL('forma_pago_prove', 'Forma de Pago|LEFT', "select  fpag_cod_fpag, fpag_des_fpag  from saefpag where
                                                                                            fpag_cod_empr = $idempresa and
                                                                                            fpag_cod_modu = 10 and
																							fpag_cod_sucu = $idsucursal	", false, 'auto', '', true);
            $ifu->AgregarComandoAlCambiarValor('forma_pago_prove', 'tipo_fp();');
            $fu->AgregarCampoFecha('fecha_inicio', 'Fecha|left', true, date('Y') . '/' . date('m') . '/' . date('d'),  70, 20, true);
            $fu->AgregarCampoNumerico('dias_fp', 'No- Dias|left', true, 0, 25, 4, true);
            $fu->AgregarComandoAlCambiarValor('dias_fp', 'calculo_fecha_fp()');
            $fu->AgregarCampoTexto('fecha_final', 'Fecha Final|left', true, date('Y') . '/' . date('m') . '/' . date('d'), 70, 20, true);
            $fu->AgregarComandoAlPonerEnfoque('fecha_final', 'this.blur()');
            $fu->AgregarCampoNumerico('porcentaje', 'Porcentaje|left', true, 100, 40, 3, true);
            $fu->AgregarCampoNumerico('valor', 'Valor|left', true, 0, 100, 10, true);
            $fu->AgregarCampoNumerico('ingreso', 'Ingreso|left', true, 0, 100, 10, true);
            $fu->AgregarCampoTexto('tipo_fp_tmp', 'tipo_fp_tmp', false, '', 80, 10, true);
            $fu->AgregarCampoTexto('total_fact_fp', 'Total FP|left', false, 0, 100, 10, true);
            $fu->AgregarComandoAlPonerEnfoque('total_fact_fp', 'this.blur()');

            $ifu->AgregarCampoListaSQL('ccosn', 'Centro de Costo|left', "select ccosn_cod_ccosn,  ccosn_nom_ccosn
                                                                from saeccosn where
                                                                ccosn_cod_empr = $idempresa and
                                                                ccosn_mov_ccosn = 1 order by 2", false, 120, '', true);

            //$oReturn->alert($cliente);

            $sHtml_Fp .= '<table align="left" class="table table-striped table-condensed" style="width: 60%; margin-bottom: 0px;">
                                   <tr><td colspan="4" align="center" class="bg-primary">FORMAS DE PAGO ONLINE</td></tr>';
            $sHtml_Fp .= '<tr>
                                            <td class="total_fact"  bgcolor="#EBEBEB" height="25px">TOTAL: </td>
                                            <td colspan="2" class="total_fact">' . $fu->ObjetoHtml('total_fact_fp') . '</td>
                                   </tr>';
            $sHtml_Fp .= '<tr>
                                            <td class="labelFrm" >' . $ifu->ObjetoHtmlLBL('forma_pago_prove') . '</td>
                                            <td colspan="3">' . $ifu->ObjetoHtml('forma_pago_prove') . '</td>
                                   </tr>';
            $sHtml_Fp .= '<tr>
                                            <td class="labelFrm">' . $fu->ObjetoHtmlLBL('fecha_inicio') . '</td>
                                            <td colspan="3">
                                                <table width="99%">
                                                    <tr>
                                                        <td>' . $fu->ObjetoHtml('fecha_inicio') . '&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                        <td>*No Dias:</td>
                                                        <td>
                                                            <input type="number" class="form-control input-sm" id="dias_fp" name="dias_fp" style="width:150px; text-align:right"  onchange="recalcular_fpago(2);" /> 
                                                        </td>
                                                        <td>Fecha Final:</td>
                                                        <td><input type="date" name="fecha_final"  id="fecha_final" step="1" value="' . $diaHoy . '" onchange="fecha_pago(2)"></td>
                                                    </tr>
                                                </table>
                                            </td>
                                    </tr>';
            $sHtml_Fp .= '<tr>
                                            <td class="labelFrm">' . $fu->ObjetoHtmlLBL('valor') . '</td>
                                            <td colspan="3">
                                                <table  width="99%" border="0">
                                                    <tr>
                                                        <td width="43%">' . $fu->ObjetoHtml('valor') . '</td>
                                                        <td class="labelFrm" width="29%">' . $fu->ObjetoHtmlLBL('porcentaje') . '</td>
                                                        <td>' . $fu->ObjetoHtml('porcentaje') . '</td>
                                                    </tr>
                                                </table>
                                            </td>
                                    </tr>';
            $sHtml_Fp .= '<tr style="display:none">
                                            <td colspan="2">' . $fu->ObjetoHtml('tipo_fp_tmp') . '</td>
                                   </tr>';
            $sHtml_Fp .= '<tr>
                                            <td colspan="4" align="center">
                                                    <input type="button" value="A&ntilde;adir"
                                                            onClick="javascript:anadir_detalle_fp(' . $idsucursal . ')"
                                                            class="myButton_BT" 
															style="width:100px; height:25px;" />
                                            </td>
                                   </tr';
            $sHtml_Fp .= '</table>';

            // OTROS
            $sql = "select  rcgo_cod_rcgo, rcgo_des_rcgo, rcgo_cta_debi ,
                                    ( select  cuen_nom_cuen  from saecuen where
                                            cuen_cod_empr = $idempresa and
                                            cuen_cod_cuen = rcgo_cta_debi ) as cuenta
                                    from saercgo where
                                    rcgo_cod_empr = $idempresa ";
            unset($array_otros);
            if ($oIfx->Query($sql)) {
                if ($oIfx->NumFilas() > 0) {
                    do {
                        $array_otros[] = array($oIfx->f('rcgo_cod_rcgo'), $oIfx->f('rcgo_des_rcgo'), $oIfx->f('rcgo_cta_debi'), $oIfx->f('cuenta'));
                    } while ($oIfx->SiguienteRegistro());
                }
            }
            $oIfx->Free();

            $_SESSION['U_OTROS'] = $array_otros;

            $fu->AgregarCampoTexto('serie', 'Serie', false, '', 180, 100);
            $fu->AgregarCampoTexto('lote', 'Lote', false, '', 180, 100);
            $fu->AgregarCampoFecha('fecha_ela', 'Fecha Elaboracion|left', true, date('Y') . '/' . date('m') . '/' . date('d'));
            $fu->AgregarCampoFecha('fecha_cad', 'Fecha Caducidad|left', true, date('Y') . '/' . date('m') . '/' . date('d'));


            // RETENCION
            // DATOS RETENCION EMPRESA
            $sql = "select sucu_fac_elec from saesucu where sucu_cod_sucu = $idsucursal ";
            $sucu_fac_elec = consulta_string($sql, 'sucu_fac_elec', $oIfx, 'N');

            if ($sucu_fac_elec == 'S') {
                $tmp = " and retp_elec_sn = 'S'";
            } else {
                $tmp = " and retp_elec_sn = 'N'";
            }

            $sql = "select retp_sec_retp, retp_num_seri, retp_fech_cadu , retp_num_auto
							from saeretp where 
							retp_cod_empr = $idempresa and
							retp_cod_sucu = $idsucursal and
							retp_act_retp = '1' $tmp";
            //$oReturn->alert($sql);
            $num_rete     = consulta_string($sql, 'retp_sec_retp', $oIfx, '');
            $num_rete     = secuencial(2, '', $num_rete, 9);
            $seri_rete       = consulta_string($sql, 'retp_num_seri', $oIfx, '');
            $ret_fec_auto = consulta_string($sql, 'retp_fech_cadu', $oIfx, date("Y-m-d"));
            $rete_auto    = consulta_string($sql, 'retp_num_auto', $oIfx, '');


            // $ifu->AgregarCampoTexto('num_rete', 'Retencion|left', true, $num_rete, 100, 100);			
            $fu->AgregarCampoSi_No('electronica', 'Electronica|left', $sucu_fac_elec);
            $fu->AgregarComandoAlCambiarValor('electronica', 'cargar_electronica();');
            //$ifu->AgregarComandoAlCambiarValor('num_rete', 'num_digito(1)');

            $pais_cod = $_SESSION['U_PAIS_COD'];
            $sql = "SELECT pais_ret_sn from saepais where pais_cod_pais='$pais_cod'";
            $pais_retencion_sn = consulta_string($sql, 'pais_ret_sn', $oIfx, '');

            if ($pais_retencion_sn == 'N') {
                $ifu->AgregarCampoTexto('serie_rete', 'Serie|left', false, $seri_rete, 50, 100, true);
                $ifu->AgregarCampoTexto('auto_rete', 'Autorizacion|left', false, $rete_auto, 200, 100, true);
            } else {
                $ifu->AgregarCampoTexto('serie_rete', 'Serie|left', true, $seri_rete, 50, 100, true);
                $ifu->AgregarCampoTexto('auto_rete', 'Autorizacion|left', true, $rete_auto, 200, 100, true);
            }



            $ifu->AgregarCampoTexto('cad_rete', 'Caducidad|left', true, $ret_fec_auto, 100, 100, true);

            $ifu->AgregarCampoTexto('cod_ret', 'Cta Ret.|left', false, '', 100, 200, true);
            $ifu->AgregarComandoAlEscribir('cod_ret', 'cod_retencion(' . $idempresa . ', event );');
            $ifu->AgregarCampoNumerico('ret_porc', 'Porc.(%)|left', false, '', 50, 50, true);
            $ifu->AgregarCampoNumerico('ret_base', 'Base Imponible|left', false, '', 50, 200, true);
            $ifu->AgregarCampoNumerico('ret_val', 'Valor|left', false, '', 50, 200, true);
            $ifu->AgregarCampoNumerico('ret_num', 'N.- Retencion|left', false, $num_rete, 100, 200, true);
            $ifu->AgregarComandoAlCambiarValor('ret_num', 'cargar_digito_ret();');

            $ifu->AgregarCampoTexto('ejercicio', 'Ejercicio|right', false, '', 100, 200, true);
            $ifu->AgregarCampoTexto('periodo', 'Periodo|right', false, '', 100, 200, true);
            $ifu->AgregarCampoTexto('asiento', 'Asiento|right', false, '', 100, 200, true);

            $ifu->AgregarCampoSi_No('ret_asumido', 'Retencion Asumida|left', 'N');

            break;
    }


    $sHtml .= '<table class="table table-condensed table-striped" style="width: 98%; margin:0px;" align="center">
                    <tr>
                            <td>							
									<div class="btn btn-primary btn-sm" onclick="genera_formulario();">
										<span class="glyphicon glyphicon-file"></span>
										Nuevo
									</div>
									
                                    <div id ="imagen1" class="btn btn-primary btn-sm" onclick="guardar_pedido(' . $opcion_tmp . ');">
										<span class="glyphicon glyphicon-floppy-disk"></span>
										Guardar
									</div>';
    $pais_cod = $_SESSION['U_PAIS_COD'];
    $sql = "SELECT pais_ret_sn from saepais where pais_cod_pais='$pais_cod'";
    $pais_retencion_sn = consulta_string($sql, 'pais_ret_sn', $oIfxC, '');

    if ($pais_retencion_sn == 'S') {

        $sHtml .= ' <div class="btn btn-primary btn-sm"onclick="javascript:reporte_retencionInve();">
										<span class="glyphicon glyphicon-print"></span>
										Retencion
									</div>';
    }

    $sHtml .= '		<div class="btn btn-primary btn-sm"onclick="javascript:impresion_mov();">
										<span class="glyphicon glyphicon-print"></span>
										Impresion Movimiento
									</div>
									
									<div class="btn btn-primary btn-sm"onclick="javascript:impresion_asto();">
										<span class="glyphicon glyphicon-print"></span>
										Comprobante
									</div>
									
									
									<div class="btn btn-primary btn-sm"onclick="javascript:formulario_etiqueta();">
										<span class="glyphicon glyphicon-print"></span>
										Etiquetas
									</div>							
									
									<div class="btn btn-primary btn-sm"onclick="javascript:orden_compra_consulta();">
										<span class="glyphicon glyphicon-tag"></span>
										Orden de Compra
									</div>	
									
									<div class="btn btn-primary btn-sm" onclick="archivosAdjuntos();">
										<span class="glyphicon glyphicon-folder-open"></span>
										Adjuntos
									</div>
                                    
                                    <div class="btn btn-primary btn-sm" onclick="cerrar_anticipo_modulo()">
                                        <span class="glyphicon glyphicon-th-list"></span>
                                        Cerrar Anticipo
                                    </div> 
									
							</td>
							
							<td align="right">
								<div class="btn btn-danger btn-sm"onclick="javascript:cancelar_pedido();">
									<span class="glyphicon glyphicon-remove"></span>
									Cancelar
								</div>
							</td>
                    </tr>
              </table>';

    $sHtml .= ' <div class="panel panel-primary" style="margin-left:45px; margin-right:45px;">
                    <div class="panel-heading" style="text-align:center"> <b>INVENTARIO COMPRA DE RECEPCION COMPRA ONLINE</b></div>
                        <div class="panel-body">
                        <h5 colspan="8" align="center" class="bg-info">Los campos con * son de ingreso obligatorio</h5>
                        <div class="row" style="margin-left:16px;">
                            <div class="col-md-12">

                                <div class ="col-md-2">
                                </div>
                                <div class="col-md-2">
                                    <h5 class="text-danger" style="text-align:right; float:right;">No. SECU</h5>	
                                </div>
                                <div class ="col-md-3">
                                ' . $ifu->ObjetoHtml('codMinv') . '
                                </div>

                                <div class ="col-md-3">
                                ' . $ifu->ObjetoHtml('nota_compra') . '
                                </div>

                                <div class ="col-md-2">
                                </div>

                            </div>


                            <div class="col-md-12">
                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('cliente_nombre') . '</label>
                                ' . $ifu->ObjetoHtml('cliente') . '' . $ifu->ObjetoHtml('cliente_nombre') . '
                                </div>

                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('sucursal') . '</label>
                                ' . $ifu->ObjetoHtml('sucursal') . '
                                </div>

                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('tran') . '</label>
                                ' . $ifu->ObjetoHtml('tran') . '
                                </div>

                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('moneda') . '</label>
                                ' . $ifu->ObjetoHtml('moneda') . '
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('ruc') . '</label>
                                ' . $ifu->ObjetoHtml('ruc') . '
                                </div>

                                <div class="col-md-3">
                                <label  class="text-danger">* Fecha Compra:</label></td>
                                <input type="date" name="fecha_pedido" id="fecha_pedido" step="1" value="' . date("Y-m-d") . '" class="form-control input-sm" onchange="anio_fecha_abierto();">
					
                                </div>

                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('plazo') . '</label>
                                <input type="number" class="form-control input-sm" id="plazo" name="plazo" style="text-align:right" onchange="recalcular_fpago(1);" />
                                </div>

                                <div class="col-md-3">
                                <label class="text-danger">* Fecha Pago:</label>
                                <input type="date" name="fecha_entrega"  id="fecha_entrega" step="1" value="' . date("Y-m-d") . '" class="form-control input-sm" onchange="fecha_pago(1);">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="col-md-3">
                                <label for="lote">' . $ifu->ObjetoHtmlLBL('correo_prove') . '</label>
                                ' . $ifu->ObjetoHtml('correo_prove') . '
                                </div>

                                <div class="col-md-3">
                                <label  class="">' . $ifu->ObjetoHtmlLBL('tipo_pago') . '</label></td>
                                ' . $ifu->ObjetoHtml('tipo_pago') . '
                                </div>

                                <div class="col-md-3">
                                <label class="text-danger">' . $ifu->ObjetoHtmlLBL('forma_pago1') . '</label>
                                ' . $ifu->ObjetoHtml('forma_pago1') . '
                                </div>

                                <div class="col-md-3">
                                <label class="text-danger">' . $ifu->ObjetoHtmlLBL('tipo_factura') . '</label>
                                ' . $ifu->ObjetoHtml('tipo_factura') . '
                                </div>
                            </div> ';

    //------------------------------------------------------
    // TIPO DE FACTURA
    //------------------------------------------------------

    $sHtml .= '<br><br><div class="row"  id="divFactura"></div>';



    $sHtml .= '   <div class="col-md-12">

                                <div class="col-md-7">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('observaciones') . '</label>
                                    ' . $ifu->ObjetoHtml('observaciones') . '	
                                </div>

                                <div class="col-md-4">
                                <label for="lote">.</label><br>
                                    <div class="btn btn-info btn-sm"onclick="javascript:cargar_recepcion();">
                                    <span class="glyphicon glyphicon-cog"></span>
                                    Recepcion Compra
                                    </div>
                                </div>

                            </div>
                        ';


    $sHtml .= ' </div>
                    </div>
                        </div>';


    $sHtml .= ' <div class="panel panel-primary" style="margin-left:45px; margin-right:45px;">
                    <div class="panel-heading"> <b>Productos</b></div>
                        <div class="panel-body">
                            <div class="row" style="margin-left:16px;">
                                <div class="col-md-12">
                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('bodega') . '</label>
                                    ' . $ifu->ObjetoHtml('bodega') . '
                                    </div>

                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('producto') . '</label>
                                    ' . $ifu->ObjetoHtml('producto') . '
                                    </div>

                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('codigo_producto') . '</label>
                                    ' . $ifu->ObjetoHtml('codigo_producto') . '
                                    </div>

                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('cantidad') . '</label>
                                    ' . $ifu->ObjetoHtml('cantidad') . '
                                    </div>
                                
                                </div>

                                <div class="col-md-12">
                                    <div class="col-md-3">
                                    <label for="lote"><a href="#" onclick="generaReporteCompras();">' . $ifu->ObjetoHtmlLBL('costo') . '</a></label>
                                    ' . $ifu->ObjetoHtml('costo') . '
                                    </div>

                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('iva') . '</label>
                                    ' . $ifu->ObjetoHtml('iva') . '
                                    </div>

                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('desc1') . '</label>
                                    ' . $ifu->ObjetoHtml('desc1') . '
                                    </div>

                                    <div class="col-md-3">
                                    <label for="lote">' . $ifu->ObjetoHtmlLBL('ccosn') . '</label>
                                    ' . $ifu->ObjetoHtml('ccosn') . '
                                    </div>
                                </div>';




    //----------------------------------------------
    //  CAMPOS ADICIONALES PARA PRODUCTOS 
    //----------------------------------------------

    $sHtml .= '<div class="col-md-12">
                            <div class="col-md-3">
                                <div style="display:none" id="serie_lbl" name="serie_lbl"><label>Serie</label></div>
                                <input type="text" style="display:none" class="form-control input-sm" placeholder="Serie" id="serie" name="serie" />
                            </div>

                            <div class="col-md-3">
                                <div style="display:none" id="lote_lbl" name="lote_lbl"><label>Lote</label></div>
                                <input type="text" style="display:none" class="form-control input-sm" placeholder="Lote" id="lote" name="lote" />
                            </div>

                            <div class="col-md-3">
                                <div style="display:none" id="felaboracion_lbl" name="felaboracion_lbl"> <label> Fecha Elaboracion </label> </div>
                                <input style="display:none" type="date" name="fecha_ela" id="fecha_ela" step="1" onchange="validar_fecha_elaboracion();" class="form-control input-sm">
                            </div>

                            <div class="col-md-3">
                                <div style="display:none" id="felaboracion_cad" name="felaboracion_cad"><label>Fecha Caducidad</label></div>
                                <input style="display:none" type="date" name="fecha_cad" id="fecha_cad" step="1" onchange="validar_fecha_caducidad();" class="form-control input-sm">
                            </div>
                     </div>';




    $sHtml .= '<div class="col-md-12">
                                <div class="col-md-4">
                                </div>
                                    <div class="col-md-4"><br><br>
                                        <div class="btn btn-primary btn-sm"onclick="javascript:cargar_producto();">
                                        <span class="glyphicon glyphicon-plus-sign"></span>
                                        Agregar Producto
                                        </div>
                                    </div>
                                <div class="col-md-4">
                                </div>
                                </div>
                                


                        </div>
                    </div>
                </div>';

    $sHtml .= '<table class="table table-condensed table-striped" style="width: 98%; margin: 0px;" align="center">';

    $sHtml .= '<tr>
					<td style="display:none">' . $ifu->ObjetoHtml('cuenta_prove') . '</td>
					<td style="display:none">' . $ifu->ObjetoHtml('dir_prove') . '</td>
					<td style="display:none">' . $ifu->ObjetoHtml('tel_prove') . '</td>
					<td style="display:none">' . $fu->ObjetoHtml('ctrl') . '</td>
					<td style="display:none">' . $ifu->ObjetoHtml('contri_prove') . '</td>
				</tr>';
    $sHtml .= '</table>';


    $sHtml .= '<table class="table table-striped table-condensed" style="width: 98%; margin:0px;" align="center">
					<tr>
                      
                        <td style="display:none">' . $ifu->ObjetoHtml('cuenta_inv') . '</td>
                        <td style="display:none">' . $ifu->ObjetoHtml('cuenta_iva') . '</td>
						<td style="display:none">' . $ifu->ObjetoHtml('ejercicio') . '</td>
						<td style="display:none">' . $ifu->ObjetoHtml('periodo') . '</td>
						<td style="display:none">' . $ifu->ObjetoHtml('asiento') . '</td>
					</tr>
				</table>';



    // RETENCION
    $sHtml_ret .= '<table class="table table-striped table-condensed" style="width: 80%;  margin:0px;">
	               <tr><td colspan="4" align="center" class="bg-primary">RETENCIONES</td></tr>';
    $sHtml_ret .= '<tr>
						<td colspan="4" width="95%">
							<table class="table table-striped table-condensed" style="width: 98%;  margin:0px;">
								<tr>
									<td>' . $fu->ObjetoHtmlLBL('electronica') . '</td>
									<td>' . $fu->ObjetoHtml('electronica') . '</td>
									<td>' . $ifu->ObjetoHtmlLBL('serie_rete') . '</td>
									<td>' . $ifu->ObjetoHtml('serie_rete') . '</td>
									<td>' . $ifu->ObjetoHtmlLBL('cad_rete') . '</td>
									<td>' . $ifu->ObjetoHtml('cad_rete') . '</td>  
									<td>' . $ifu->ObjetoHtmlLBL('auto_rete') . '</td>
									<td>' . $ifu->ObjetoHtml('auto_rete') . '</td>
									<td>' . $ifu->ObjetoHtmlLBL('ret_num') . '</td>
									<td>' . $ifu->ObjetoHtml('ret_num') . '</td>
								</tr>
								<tr>
									<td>' . $ifu->ObjetoHtmlLBL('cod_ret') . '</td>
									<td>' . $ifu->ObjetoHtml('cod_ret') . '</td>   
									<td>' . $ifu->ObjetoHtmlLBL('ret_porc') . '</td>
									<td>' . $ifu->ObjetoHtml('ret_porc') . '</td>
									<td>' . $ifu->ObjetoHtmlLBL('ret_base') . '</td>
									<td>' . $ifu->ObjetoHtml('ret_base') . '</td>
									<td colspan="2">' . $ifu->ObjetoHtmlLBL('ret_asumido') . '</td>
									<td>' . $ifu->ObjetoHtml('ret_asumido') . '</td>
									<td align="center">												
											<div class="btn btn-success btn-sm"onclick="javascript:anadir_ret();">
												<span class="glyphicon glyphicon-plus-sign"></span>
												Agregar
											</div>
									</td>
								</tr>
							</table>
						</td>
			   </tr>';
    $sHtml_ret .= '</table>';



    $oReturn->assign("divFormularioCabecera", "innerHTML", $sHtml);
    //$oReturn->assign("nota_pedido", "disabled", true);
    $oReturn->assign("divReporte", "innerHTML", "");
    $oReturn->assign("divAbono", "innerHTML", "");
    $oReturn->assign("cliente_nombre", "placeholder", "ESCRIBA EL CLIENTE O RUC Y PRESIONE F4 O ENTER...");
    $oReturn->assign("producto", "placeholder", "ESCRIBA EL PROD. Y PRESIONE F4 ....");
    $oReturn->assign("divFormularioFp", "innerHTML", $sHtml_Fp);
    $oReturn->assign("cliente_nombre", "focus()", "");
    $oReturn->assign("divFormularioRET", "innerHTML", $sHtml_ret);


    return $oReturn;
}



function anio_fecha_abierto($aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN_Ifx;

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    $fecha_pedido = $aForm['fecha_pedido'];

    $array_fecha_compra = (explode("-", $fecha_pedido));
    $anio = $array_fecha_compra[0];
    $mes = $array_fecha_compra[1];


    $fecha_compra = $aForm['fecha_pedido'];
    $clpv_pro_pago = $aForm['plazo'];
    if (empty($clpv_pro_pago)) {
        $clpv_pro_pago = 1;
    }
    $fecha_final = date("Y-m-d", strtotime($fecha_compra . "+ " . $clpv_pro_pago . " days"));
    $oReturn->assign('fecha_entrega', 'value', $fecha_final);


    $sql = "select 
    EXTRACT(YEAR FROM ejer_fec_inil) AS anio, ejer_fec_inil, ejer_est_ejer, EXTRACT(MONTH FROM prdo_fec_ini) as mes, prdo_fec_ini, prdo_est_prdo
    from saeejer, saeprdo 
    where
    prdo_cod_ejer = ejer_cod_ejer and
    EXTRACT(YEAR FROM ejer_fec_inil) = $anio and 
		EXTRACT(MONTH FROM prdo_fec_ini) = $mes";

    $estado_anio = '';
    $estado_mes = '';
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            do {
                $estado_anio      = $oIfx->f('ejer_est_ejer');
                $estado_mes     = $oIfx->f('prdo_est_prdo');
            } while ($oIfx->SiguienteRegistro());
        }
    }

    if ($estado_anio != 'A') {
        $oReturn->alert("El periodo " . $anio . " se encuentra cerrado. Consulte con el administrador.");
    } else if ($estado_anio == 'A' && $estado_mes != 'A') {
        $oReturn->alert("El mes " . $mes . " se encuentra cerrado. Consulte con el administrador.");
    }

    return $oReturn;
}

function cargar_tran($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];

    $sucursal = $aForm['sucursal'];

    $sql = "select t.tran_cod_tran, t.tran_des_tran  from saetran t, saedefi d  where
			t.tran_cod_tran = d.defi_cod_tran and
			t.tran_cod_empr = $idempresa and
			t.tran_cod_sucu = $sucursal and
			t.tran_cod_modu = 10 and
			d.defi_cod_empr = $idempresa and
			d.defi_tip_defi = '0' and
			d.defi_cod_modu = 10 order by 2	
            d.defi_sin_fact = 'S'	order by 2";

    $i = 1;
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            $oReturn->script('eliminar_lista_tran();');
            do {
                $detalle = $oIfx->f('tran_cod_tran') . ' - ' . $oIfx->f('tran_des_tran');
                $oReturn->script(('anadir_elemento_tran(' . $i++ . ',\'' . $oIfx->f('tran_cod_tran') . '\', \'' . $detalle . '\' )'));
            } while ($oIfx->SiguienteRegistro());
        }
    }
    $oIfx->Free();

    return $oReturn;
}


function cargar_bode($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];

    $sucursal = $aForm['sucursal'];

    $sql = "select  b.bode_cod_bode, b.bode_nom_bode from saebode b, saesubo s where
			b.bode_cod_bode = s.subo_cod_bode and
			b.bode_cod_empr = $idempresa and
			s.subo_cod_empr = $idempresa and
			s.subo_cod_sucu = $sucursal";
    $i = 1;
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            $oReturn->script('eliminar_lista_bode();');
            do {
                $detalle = $oIfx->f('bode_nom_bode');
                $oReturn->script(('anadir_elemento_bode(' . $i++ . ',\'' . $oIfx->f('bode_cod_bode') . '\', \'' . $detalle . '\' )'));
            } while ($oIfx->SiguienteRegistro());
        }
    }
    $oIfx->Free();

    return $oReturn;
}


function cargar_fpago($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];

    $sucursal = $aForm['sucursal'];

    $sql = "select  fpag_cod_fpag, fpag_des_fpag  from saefpag where
			fpag_cod_empr = $idempresa and
			fpag_cod_modu = 10 and
			fpag_cod_sucu = $sucursal	";
    $i = 1;
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            $oReturn->script('eliminar_lista_fpago();');
            do {
                $detalle = $oIfx->f('fpag_des_fpag');
                $oReturn->script(('anadir_elemento_fpago(' . $i++ . ',\'' . $oIfx->f('fpag_cod_fpag') . '\', \'' . $detalle . '\' )'));
            } while ($oIfx->SiguienteRegistro());
        }
    }
    $oIfx->Free();

    return $oReturn;
}

/* * ************************************* */
/* DF01 :: Etiquetas */
/* * ************************************* */


function formulario_etiqueta($id)
{
    //Definiciones
    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oCon = new Dbo;
    $oCon->DSN = $DSN;
    $oCon->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    //variables de session
    unset($_SESSION['ARRAY_ETIQUETAS']);
    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];

    $fu->AgregarCampoListaSQL('etiquetam', 'Medidas|left', "select id,nombre from medida_etiq", true, 170, 10);

    $sHtml = '<fieldset style="border:#999999 1px solid; padding:2px; text-align:center; width:98%; margin-top:1px;" align="center">
                <legend class="Titulo" style="font-size: 9px;">Generar Etiquetas</legend>
                <table style="width:98%" align="center">
					<tr>
						<td align="left" colspan="2">
						<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/full_page24.png"
						title = "Presione para Cerrar";
						style="cursor: pointer;"
						onclick="genera_formulario();"
						alt="Imprimir"
						align="bottom" />
					   
						<td align="right">
						<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/ico-salir.png"
						title = "Presione para Cerrar";
						style="cursor: pointer;"
						onclick="parent.cerrar_ventana();"
						alt="Imprimir"
						align="bottom" />
						</td>
					</tr>
                <tr>
					<td class="labelFrm" align="left">' . $fu->ObjetoHtmlLBL('etiquetam') . '</td>
					<td  align="left">' . $fu->ObjetoHtml('etiquetam') . '</td>
					<td align="right">
						<input type="button" value="GENERAR"
						onClick="javascript:procesar( )"
						class="myButton_BT"
						style="width:100px; height: 25px;"/> 
					</td>
				</tr>
				</table>
				
                <table style="width: 98%;" align="center">
                </tr>
					<th class="diagrama">#</th>
					<th class="diagrama">CODIGO</th>
					<th class="diagrama">PRODUCTO</th>
					<th class="diagrama">MARCA</th>
					<th class="diagrama">COD. BARRAS</th>
					<th class="diagrama">TALLA</th>
					<th class="diagrama">COLOR</th>
					<th class="diagrama">PRECIO</th>
					<th class="diagrama">CANTIDAD</th>
					<th class="diagrama" style="width: 80px;">CHECK</th>
                <tr>';

    $sql1 = "select minv_num_comp, minv_num_sec, dmov_can_dmov, prod_cod_barra, 
			prbo_cod_bode, prbo_dis_prod, prbo_uco_prod, prod_cod_colr,
			dmov_cod_prod, prod_nom_prod, prod_cod_talla, prod_cod_marc, dmov_cod_dmov
			from saeminv, saedmov, saeprod, saeprbo 
			where minv_num_comp = dmov_num_comp and 
			minv_cod_empr = dmov_cod_empr and
			minv_cod_sucu = dmov_cod_sucu and
			prod_cod_prod = prbo_cod_prod and
			prod_cod_prod = dmov_cod_prod and
			dmov_cod_bode = prbo_cod_bode and
			dmov_cod_empr = prbo_cod_empr and
			minv_num_comp = $id and
			minv_cod_empr = $idempresa and
			minv_cod_sucu = $idsucursal and
			minv_est_minv <> '0'";
    if ($oIfx->Query($sql1)) {
        if ($oIfx->NumFilas() > 0) {
            $i = 1;
            unset($arrayEtiqueta);
            do {
                $minv_num_comp  = $oIfx->f('minv_num_comp');
                $prod_cod_prod  = $oIfx->f('dmov_cod_prod');
                $prod_nom_prod  = $oIfx->f('prod_nom_prod');
                $prod_cod_barra = $oIfx->f('prod_cod_barra');
                $prbo_cod_bode  = $oIfx->f('prbo_cod_bode');
                $prod_cod_talla = $oIfx->f('prod_cod_talla');
                $prbo_dis_prod  = $oIfx->f('prbo_dis_prod');
                $prbo_uco_prod  = $oIfx->f('prbo_uco_prod');
                $dmov_can_dmov  = $oIfx->f('dmov_can_dmov');
                $dmov_cod       = $oIfx->f('dmov_cod_dmov');

                //query precio
                $sql = "select ppr_pre_raun from saeppr where ppr_cod_bode = $prbo_cod_bode and ppr_cod_prod = '$prod_cod_prod' and ppr_cod_nomp = 1";
                $ppr_pre_raun = consulta_string_func($sql, 'ppr_pre_raun', $oIfxA, 0);

                if (empty($prod_cod_talla)) {
                    $nomtalla = '';
                } else {
                    $sqltalla = "select talla_cod_talla,talla_nom_talla from saetalla where talla_cod_talla= $prod_cod_talla  ";
                    $nomtalla = consulta_string_func($sqltalla, 'talla_nom_talla', $oIfxA, '');
                }

                $prod_cod_colr = $oIfx->f('prod_cod_colr');

                if (empty($prod_cod_colr)) {
                    $nomcolor = '';
                } else {
                    $sqlcolor = "select color_cod_serial,color_nom_color from saecolor where color_cod_serial = $prod_cod_colr  ";
                    $nomcolor = consulta_string_func($sqlcolor, 'color_nom_color', $oIfxA, '');
                }

                $prod_cod_marc = $oIfx->f('prod_cod_marc');
                $sqlmacr = "select marc_cod_marc,marc_des_marc from saemarc where marc_cod_marc = $prod_cod_marc";
                $marca = consulta_string_func($sqlmacr, 'marc_des_marc', $oIfxA, '');

                // SERIALES
                $serial = $minv_num_comp . '_' . $dmov_cod;

                $ifu->AgregarCampoCheck($serial . '_check', 'S/N',   false, 'N');
                $ifu->AgregarCampoNumerico($serial . '_stock', '',     false, $dmov_can_dmov, 100, 10);

                $arrayEtiqueta[] = array($prod_cod_prod, $marca, $nomcolor, $nomtalla, $ppr_pre_raun, $serial);

                if ($sClass == 'on')
                    $sClass = 'off';
                else
                    $sClass = 'on';

                $sHtml .= '<tr height="20"  class="' . $sClass . '"
                                onMouseOver="javascript:this.className=\'link\';"
                                onMouseOut="javascript:this.className=\'' . $sClass . '\';">
                                 <td width="10px;" class="fecha_letra">' . $i . '</td>                              
                                 <td align="left">' . $prod_cod_prod . '</td>
                                 <td align="left">' . $prod_nom_prod . '</td>
                                 <td align="left">' . $marca . '</td>
                                 <td align="left">' . $prod_cod_barra . '</td>
                                 <td align="left">' . $nomtalla . '</td>
                                 <td align="left">' . $nomcolor . '</td>
								 <td align="right">' . $ppr_pre_raun . '</td>
                                 <td align="right">' . $ifu->ObjetoHtml($serial . '_stock') . '</td>
                                 <td align="center">' . $ifu->ObjetoHtml($serial . '_check') . '</td>                             
                            </tr>';
                $i++;
            } while ($oIfx->SiguienteRegistro());
        }
    }
    $oIfx->Free();

    $sHtml .= '</table>';
    $sHtml .= '</fieldset>';

    $_SESSION['ARRAY_ETIQUETAS'] = $arrayEtiqueta;

    $oReturn->assign("dive", "innerHTML", $sHtml);

    return $oReturn;
}

function enviar_etiquetas($aForm = '')
{

    global $DSN_Ifx, $DSN;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oCon = new Dbo();
    $oCon->DSN = $DSN;
    $oCon->Conectar();

    $oReturn = new xajaxResponse();

    //variables de session
    unset($_SESSION['LIST_CHECK_ETIQUETAS']);
    $id_empresa = $_SESSION['U_EMPRESA'];
    $id_sucursal = $_SESSION['U_SUCURSAL'];
    $array_etiq = $_SESSION['ARRAY_ETIQUETAS'];

    $desde = $aForm['desde'];
    $cant = $aForm['cantidad'];
    $etiquetam = $aForm['etiquetam'];

    unset($etiqueta);
    if (count($array_etiq) > 0) {
        foreach ($array_etiq as $val) {
            $serial = $val[5];
            $check = $aForm[$serial . '_check'];
            if (!empty($check)) {
                $prod = $val[0];
                $marca = $val[1];
                $color = $val[2];
                $talla = $val[3];
                $preci = $val[4];
                $can = $aForm[$serial . '_stock'];

                $etiqueta[] = array($marca, $color, $talla, $preci, $can, $prod);
            } // fin check


        } // fin foreach

        $_SESSION['LIST_CHECK_ETIQUETAS'] = $etiqueta;

        $oReturn->script('etiquetasPrint();');
    } else {
        $oReturn->alert('Por favor realice una Busqueda...');
    }

    return $oReturn;
}



/* * ************************************* */
/* DF01 :: G U A R D A      P E D I D O */
/* * ************************************* */

function guarda_pedido($opcion_tmp, $aForm = '')
{
    //Definiciones
    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();


    $oIfxC = new Dbo;
    $oIfxC->DSN = $DSN_Ifx;
    $oIfxC->Conectar();

    $oCon = new Dbo;
    $oCon->DSN = $DSN;
    $oCon->Conectar();

    $oReturn = new xajaxResponse();
    //      VARIABLES
    $idempresa = $_SESSION['U_EMPRESA'];
    $sucursal = $aForm['sucursal'];
    $aDataGrid = $_SESSION['aDataGird'];
    $aDataGrid_FP = $_SESSION['aDataGird_Pago'];
    $aDataGrid_Rete = $_SESSION['aDataGirdRete'];
    $contdata = count($aDataGrid);
    $contdatafp = count($aDataGrid_FP);
    $contdataret = count($aDataGrid_Rete);
    $array_otros = $_SESSION['U_OTROS'];

    $pais_cod = $_SESSION['U_PAIS_COD'];
    $sql = "SELECT pais_ret_sn from saepais where pais_cod_pais='$pais_cod'";
    $pais_retencion_sn = consulta_string($sql, 'pais_ret_sn', $oIfxC, '');

    if ($pais_retencion_sn == 'N') {
        $condicion = '$contdata > 0 && $contdatafp > 0';
    } else {
        $condicion = '$contdata > 0 && $contdatafp > 0 && $condicion>0';
    }

    //echo $condicion;exit;

    if ($condicion) {

        // $condicion;

        // TRANSACCIONALIDAD
        try {
            // commit
            $oIfx->QueryT('BEGIN WORK;');
            // transaccion de informix
            /*             * *********************************************************************** */
            /* F E C H A     D E     P E D I D O     Y     V E N C I M I E N T O      */
            /*             * *********************************************************************** */
            $cliente = $aForm['cliente'];
            $cliente_nom = $aForm['cliente_nombre'];
            $ruc = $aForm['ruc'];
            $fecha_pedido = $aForm['fecha_pedido'];
            $fecha_entrega = $aForm['fecha_entrega'];
            $plazo = $aForm['plazo'];
            $tran = $aForm['tran'];
            $moneda = $aForm['moneda'];
            $factura = $aForm['factura'];
            $serie_prove = $aForm['serie_prove'];
            $auto_prove = $aForm['auto_prove'];
            $factura_inicio = $aForm['factura_inicio'];
            $factura_fin = $aForm['factura_fin'];
            $fecha_prove = $aForm['fecha_validez'];
            $tipo_pago = $aForm['tipo_pago'];
            $fpago_prove = $aForm['forma_pago1'];
            $detalle = $aForm['observaciones'];
            $anio = substr($aForm['fecha_pedido'], 0, 4);
            $idprdo = (substr($aForm['fecha_pedido'], 5, 2)) * 1;
            $fecha_ejer = $anio . '/12/31';
            $sql = "select ejer_cod_ejer from saeejer where ejer_fec_finl = '$fecha_ejer' and ejer_cod_empr = $idempresa ";
            $idejer = consulta_string($sql, 'ejer_cod_ejer', $oIfx, 1);
            $fecha_servidor = date("Y-m-d");
            $nombre_cliente = $aForm['cliente_nombre'];
            $usuario_informix = $_SESSION['U_USER_INFORMIX'];
            $usuario_web = $_SESSION['U_ID'];
            $sql2 = "SELECT usua_cod_empl FROM SAEUSUA WHERE USUA_COD_USUA = $usuario_informix";
            $empleado = consulta_string($sql2, 'usua_cod_empl', $oIfx, '');
            $sql_tcambio = "select tcam_fec_tcam, tcam_cod_tcam, tcam_val_tcam from saetcam where
                                                tcam_cod_mone = $moneda and
                                                mone_cod_empr = $idempresa and
                                                tcam_fec_tcam = (select max(tcam_fec_tcam) from saetcam where
                                                                        tcam_cod_mone = $moneda and
                                                                        mone_cod_empr = $idempresa) ";
            $tcambio = consulta_string($sql_tcambio, 'tcam_cod_tcam', $oIfx, 1);
            $val_tcambio = consulta_string($sql_tcambio, 'tcam_val_tcam', $oIfx, 0);

            $desc_general = $aForm['descuento_general'];
            $desc_valor = $aForm['descuento_valor'];
            $iva_total = $aForm['iva_total'];
            $con_iva = $aForm['con_iva'];
            $sin_iva = $aForm['sin_iva'];
            $anticipo = $aForm['anticipo'];
            $fact_tot = $aForm['total_fac'];
            $fac_ini = $aForm['fac_ini'];
            $fac_fin = $aForm['fac_fin'];
            $cuenta_prove = $aForm['cuenta_prove'];
            $dir_prove = $aForm['dir_prove'];
            $tel_prove = $aForm['tel_prove'];
            $hora = date("Y-m-d H:i:s") . '.00000';

            //OTROS PARAMETROS XML SRI
            $codDocSustento = "01";
            $numDocSustento = $serie_prove . $factura;
            $codDoc = '07';
            $fechaEmision = $fecha_pedido;

            //validar campos
            $cliente = $cliente != '' ? "'" . $cliente . "'" : "NULL";



            // --------------------------------------------------------------------------
            // CUENTAS ADICIONALES PERU
            // --------------------------------------------------------------------------
            $class = new mayorizacion_class();

            $empr_cod_pais = $_SESSION['U_PAIS_COD'];
            $sql_codInter_pais = "SELECT pais_codigo_inter from saepais where pais_cod_pais = $empr_cod_pais;";
            $codigo_pais = consulta_string_func($sql_codInter_pais, 'pais_codigo_inter', $oIfx, 0);

            $sql_pcon = "SELECT pcon_cue_niif from saepcon WHERE pcon_cod_empr = $idempresa;";
            $pcon_cue_niif = consulta_string_func($sql_pcon, 'pcon_cue_niif', $oIfx, 0);
            // --------------------------------------------------------------------------
            // FIN CUENTAS ADICIONALES PERU
            // --------------------------------------------------------------------------





            //CORREO ELECTRONICO
            $minv_email_clpv = $aForm['correo_prove'];

            $minv_email_clpv = consulta_string("select emai_ema_emai from saeemai where emai_cod_emai = $minv_email_clpv and emai_cod_clpv = $cliente
                                                    and emai_cod_empr = $idempresa ", "emai_ema_emai", $oIfx, '');

            $sql_control = "select count(*) as contador from saeminv where minv_cod_empr = $idempresa and
                                    minv_cod_sucu = $sucursal and
                                    minv_cod_ejer = $idejer and
                                    minv_ser_docu = '$serie_prove' and  
                                    minv_cod_clpv = $cliente and	
									minv_est_minv <> '0' and 
									minv_fac_prov = '$factura'";
            $contador_ = consulta_string($sql_control, 'contador', $oIfx, '');

            $sql_control_ = "select count(*) as cont
                           from saefprv
                           where 
                           fprv_cod_empr=$idempresa
                           and fprv_cod_sucu = $sucursal
                           and fprv_cod_ejer= $idejer
                           and fprv_cod_clpv= $cliente
                           and fprv_num_fact = '$factura'
                           and fprv_num_seri = '$serie_prove' ";
            //$oReturn->alert($sql_control_);
            $contador_1 = consulta_string($sql_control_, 'contador', $oIfx, '');

            //$oReturn->alert($contador_);

            if ($contador_ > 0 || $contador_1 > 0) {
                $oReturn->alert('Factura numero ' . $factura . ' ya ingresada...');
                $oReturn->assign("ctrl", "value", 1);
            } else {

                if ($factura_inicio != '' && $factura_fin != '') {
                    $sql_update = "update saecoa set coa_fact_ini = '$factura_inicio', coa_fact_fin = '$factura_fin', coa_fec_vali = '$fecha_prove' 
                                where clpv_cod_empr = $idempresa and clpv_cod_clpv = $cliente";

                    $oIfx->QueryT($sql_update);
                    $controles = ($factura >= $factura_inicio && $factura <= $factura_fin);
                } else {
                    $fecha_prove = $fecha_pedido;
                    $controles = ($factura != '');
                }

                if ($controles) {


                    $sql = "select tran_des_tran from saetran where
                                        tran_cod_tran = '$tran' and
                                        tran_cod_empr = $idempresa and
                                        tran_cod_sucu = $sucursal ";
                    $des_tran = consulta_string($sql, 'tran_des_tran', $oIfx, '');

                    // OTROS
                    $total_otros = 0;
                    if (count($array_otros) > 0) {
                        $txt = '';
                        $total_otros = 0;
                        foreach ($array_otros as $val) {
                            $id_otro = $val[0];
                            $det_otro = $val[1];
                            $txt = $id_otro . '_OTRO';
                            $val_txt = $aForm[$txt];
                            if (empty($val_txt)) {
                                $val_txt = 0;
                            }
                            $total_otros += $val_txt;
                        } // fin foreach
                    } // fin otros

                    $total_compra = $fact_tot - $desc_valor + $iva_total + $total_otros;

                    // ASIENTO CONTABLE
                    // TIDU
                    $sql = "select  defi_cod_tidu  from saedefi where
                                    defi_cod_empr = $idempresa and
                                    defi_cod_sucu = $sucursal and
                                    defi_cod_tran = '$tran' ";
                    $tidu = consulta_string($sql, 'defi_cod_tidu', $oIfx, '');

                    // SECUENCIAL DEL ASIENTO
                    $sql = "select  secu_dia_comp, secu_asi_comp from saesecu where
                                    secu_cod_empr = $idempresa and
                                    secu_cod_sucu = $sucursal and
                                    secu_cod_tidu = '$tidu' and
                                    secu_cod_modu = 10 and
                                    secu_cod_ejer = $idejer and
                                    secu_num_prdo = $idprdo ";
                    if ($oIfx->Query($sql)) {
                        if ($oIfx->NumFilas() > 0) {
                            $secu_dia = $oIfx->f('secu_dia_comp');
                            $secu_asto = $oIfx->f('secu_asi_comp');
                        }
                    }
                    $oIfx->Free();

                    $secu_dia_tmp = substr($secu_dia, 5);
                    $secu_asto_tmp = substr($secu_asto, 5);
                    $ini_secu_dia = substr($secu_dia, 0, 5);
                    $ini_secu_asto = substr($secu_asto, 0, 5);

                    $secu_dia = $ini_secu_dia . secuencial(2, '', $secu_dia_tmp, 8);
                    $secu_asto = $ini_secu_asto . secuencial(2, '', $secu_asto_tmp, 8);

                    // UPDATE SECUENCIA SAESECU
                    $sql = "update saesecu set secu_dia_comp = '$secu_dia', secu_asi_comp = '$secu_asto' where
                                            secu_cod_empr = $idempresa and
                                            secu_cod_sucu = $sucursal and
                                            secu_cod_tidu = '$tidu' and
                                            secu_cod_modu = 10 and
                                            secu_cod_ejer = $idejer and
                                            secu_num_prdo = $idprdo ";
                    $oIfx->QueryT($sql);

                    if (empty($detalle)) {
                        $detalle_asto = $des_tran . ' ' . $serie_prove . '-' . $factura . '-000';
                    } else {
                        $detalle_asto = $detalle . ' ' . $serie_prove . '-' . $factura . '-000';
                    }


                    // SAEASTO
                    $sql = "insert into saeasto (  asto_cod_asto,       asto_cod_empr,      asto_cod_sucu,      asto_cod_ejer,
                                                       asto_num_prdo,       asto_cod_mone,      asto_cod_usua,      asto_cod_modu,
                                                       asto_cod_tdoc,       asto_ben_asto,      asto_vat_asto,      asto_fec_asto,
                                                       asto_det_asto,       asto_est_asto,      asto_num_mayo,      asto_fec_emis,
                                                       asto_tipo_mov,       asto_cot_asto,      asto_for_impr,      asto_cod_tidu,
                                                       asto_usu_asto,       asto_fec_serv,      asto_user_web  )
                                          values(  '$secu_asto',            $idempresa,         $sucursal,          $idejer,
                                                    $idprdo,                $moneda,            $usuario_informix,  10,
                                                   '$tran',                '$cliente_nom',      $total_compra,      '$fecha_pedido',
                                                   '$detalle_asto',        'MY',                '$secu_dia',        '$fecha_pedido',
                                                   'DI',                    1,                   8,                  '$tidu',
                                                   '$usua_nom_usua',        CURRENT_DATE,            $usuario_web  )";
                    $oIfx->QueryT($sql);

                    // SAEDIR FACTURA COMPRA
                    $fact_dir = $serie_prove . '-' . $factura . '-000';
                    $sql = "insert into saedir ( dir_cod_dir,          dire_cod_asto,     dire_cod_empr,       dire_cod_sucu,
                                                  asto_cod_ejer,        asto_num_prdo,     dir_cod_cli,         tran_cod_modu,
                                                  dir_cod_tran,         dir_num_fact,      dir_fec_venc,
                                                  dir_detalle,          dire_tip_camb,     dir_deb_ml,          dir_cre_ml,
                                                  dir_deb_mex,          dir_cred_mex,      bandera_cr,          dir_aut_usua,
                                                  dir_aut_impr,         dir_fac_inic,      dir_fac_fina,        dir_ser_docu,
                                                  dir_fec_vali,         dire_suc_clpv,     dir_user_web  )
                                         values(  1,                    '$secu_asto',     $idempresa,          $sucursal,
                                                  $idejer,              $idprdo,          $cliente,            10,
                                                  '$tran',              '$fact_dir',      '$fecha_pedido',
                                                  '$detalle_asto',       1,                 0,                 $total_compra,
                                                   0,                   $total_compra,    'CR',                '$auto_prove',
                                                  '$auto_prove',        '$fac_ini',       '$fac_fin' ,         '$serie_prove',
                                                  '$fecha_prove',       $sucursal,        $usuario_web  ); ";
                    $oIfx->QueryT($sql);


                    // SAEDASI PROVEEDOR COMPRA
                    // NOMBRE PROVEEDOR
                    $sql = "select  cuen_nom_cuen  from saecuen where
                                    cuen_cod_empr = $idempresa and
                                    cuen_cod_cuen = '$cuenta_prove' ";
                    $cuen_prove_nom = consulta_string($sql, 'cuen_nom_cuen', $oIfx, '');

                    $sql = "insert into saedasi (asto_cod_asto,        asto_cod_empr,      asto_cod_sucu,      dasi_num_prdo,
                                                      asto_cod_ejer,        dasi_cod_cuen,      dasi_dml_dasi,      dasi_cml_dasi,
                                                      dasi_dme_dasi,        dasi_cme_dasi,      dasi_tip_camb,      dasi_det_asi,
                                                      dasi_nom_ctac,        dasi_cod_clie,      dasi_cod_tran,      dasi_user_web )
                                            values  ( '$secu_asto',         $idempresa,         $sucursal,          $idprdo,
                                                       $idejer,            '$cuenta_prove',     0,                  $total_compra,
                                                       0,                   $total_compra,      1,                 '$detalle_asto' ,
                                                      '$cuen_prove_nom',    $cliente,           '$tran',            $usuario_web   ); ";
                    $oIfx->QueryT($sql);


                    // --------------------------------------------------------------------------
                    // CUENTAS ADICIONALES PERU
                    // --------------------------------------------------------------------------


                    if ($codigo_pais == 51 && $pcon_cue_niif == 'S') {

                        // Cuando es Peru baja dos cuentas adicionales: cuan_ana_deb y cuen_anal_cre
                        $sql_cuen = "SELECT cuen_ana_deb, cuen_ana_cre from saecuen where cuen_cod_cuen = '$cuenta_prove';";
                        $cuen_ana_deb = consulta_string_func($sql_cuen, 'cuen_ana_deb', $oIfx, '');
                        $cuen_ana_cre = consulta_string_func($sql_cuen, 'cuen_ana_cre', $oIfx, '');

                        if (!empty($cuen_ana_deb) && !empty($cuen_ana_cre)) {
                            $existe_cuenta = 'N';
                        } else {
                            $existe_cuenta = 'S';
                        }

                        if ($existe_cuenta == 'N') {


                            // --------------------------------------
                            // DEBITO
                            // --------------------------------------


                            $detalle_asto_db = 'CUENTA ADICIONAL DEBITO';
                            $class->saedasi(
                                $oIfx,
                                $idempresa,
                                $sucursal,
                                $cuen_ana_deb,
                                $idprdo,
                                $idejer,
                                '',
                                $total_compra,
                                0,
                                $total_compra,
                                0,
                                1,
                                $detalle_asto_db,
                                $cliente,
                                $tran,
                                $usuario_web,
                                $secu_asto
                            );

                            // --------------------------------------
                            // CREDITO
                            // --------------------------------------

                            $detalle_asto_cr = 'CUENTA ADICIONAL CREDITO';
                            $class->saedasi(
                                $oIfx,
                                $idempresa,
                                $sucursal,
                                $cuen_ana_cre,
                                $idprdo,
                                $idejer,
                                '',
                                0,
                                $total_compra,
                                0,
                                $total_compra,
                                1,
                                $detalle_asto_cr,
                                $cliente,
                                $tran,
                                $usuario_web,
                                $secu_asto
                            );
                        }
                    }

                    // --------------------------------------------------------------------------
                    // FIN CUENTAS ADICIONALES PERU
                    // --------------------------------------------------------------------------




                    // SECUENCIAL MINV INGRESO COMPRA
                    $sql_defi = "SELECT DEFI_COD_MODU, DEFI_TRS_DEFI  , DEFI_TIP_DEFI, DEFI_FOR_DEFI FROM SAEDEFI WHERE
                                        DEFI_COD_EMPR = $idempresa AND
                                        DEFI_COD_SUCU = $sucursal and
                                        defi_cod_modu = 10 and
                                        defi_tip_defi = '0' and
                                        defi_cod_tran = '$tran' ";
                    $secu_minv = '';
                    $formato = 0;
                    if ($oIfx->Query($sql_defi)) {
                        if ($oIfx->NumFilas() > 0) {
                            $secu_minv = $oIfx->f('defi_trs_defi');
                            $formato = $oIfx->f('defi_for_defi');
                        }
                    }
                    $oIfx->Free();
                    $secu_minv = secuencial(2, '0', $secu_minv, 8);

                    if ($formato == null || $formato == '') {
                        $formato = 0;
                    }

                    //INGRESO DEL MOVIMIENTO  SAEMINV 
                    $ret_electronica = $aForm['electronica'];

                    $sql_ultimo_id = "select max(minv_num_comp) as minv_num_comp from saeminv";
                    $ultimo_id = consulta_string($sql_ultimo_id, 'minv_num_comp', $oIfxA, '') + 1;

                    $sql_minv = "insert into saeminv(minv_num_comp, minv_num_plaz,  minv_num_sec,       minv_cod_tcam,
                                                          minv_cod_mone,  minv_cod_empr,      minv_cod_sucu,
                                                          minv_cod_tran,  minv_cod_modu,      minv_cod_empl,
                                                          minv_cod_ftrn,  minv_fmov,          minv_dege_minv,
                                                          minv_cod_usua,  minv_num_prdo,      minv_cod_ejer,
                                                          minv_fac_prov,  minv_fec_entr,      minv_fec_ser,   
                                                          minv_est_minv,  minv_tot_minv,      minv_con_iva,
                                                          minv_sin_iva,   minv_dge_valo,      minv_iva_valo,
                                                          minv_otr_valo,  minv_fle_minv,      minv_aut_usua,
                                                          minv_aut_impr,  minv_fac_inic,      minv_fac_fina,
                                                          minv_ser_docu,  minv_fec_valo,      minv_sucu_clpv,
                                                          minv_sno_esta,  minv_usu_minv ,     minv_cm1_minv,
                                                          minv_fec_regc,  minv_cod_fpagop,    minv_cod_tpago,
                                                          minv_ani_minv,  minv_mes_minv,      minv_user_web,
                                                          minv_comp_cont, minv_tran_minv,     minv_cod_clpv,
                                                          minv_email_clpv, minv_elec_sn )
                                                  values( $ultimo_id,     1,             '$secu_minv',        $tcambio,
                                                          $moneda,        $idempresa,         $sucursal,
                                                          '$tran',        10,                '$empleado',
                                                          '$formato',     '$fecha_pedido',    0,
                                                          $usuario_informix, $idprdo,         $idejer,
                                                          '$factura',     '$fecha_entrega',   CURRENT_DATE,        
                                                          'M',             $fact_tot,         0,
                                                          0,              $desc_valor,        $iva_total,
                                                          $total_otros,   0,                 '$auto_prove',
                                                          '',             '$fac_ini',         '$fac_fin',
                                                          '$serie_prove', '$fecha_prove',      $sucursal,
                                                          0,              '$usua_nom_usua',   '$detalle',
                                                          CURRENT_DATE,        '$fpago_prove',     '$tipo_pago',
                                                          $anio,           $idprdo,            $usuario_web,
                                                          '$secu_asto' ,  '$secu_asto',        $cliente,
                                                          '$minv_email_clpv', '$ret_electronica' ) ";
                    $oIfx->QueryT($sql_minv);

                    //UPDATE AL SECUENCIAL SAEDEFI
                    $sql_update = "UPDATE SAEDEFI SET DEFI_TRS_DEFI = '$secu_minv' WHERE
                                            DEFI_COD_EMPR = $idempresa AND
                                            DEFI_COD_SUCU = $sucursal and
                                            defi_cod_modu = 10 and
                                            defi_tip_defi = '0' and
                                            defi_cod_tran = '$tran' ";
                    $oIfx->QueryT($sql_update);

                    //SERIAL DEL SAEDMIV
                    $serial_minv = 0;
                    $sql_serial = "select minv_num_comp from saeminv where
                                            minv_num_sec = '$secu_minv' and
                                            minv_cod_empr = $idempresa and
                                            minv_cod_sucu = $sucursal and
                                            minv_cod_tran = '$tran' ";
                    $serial_minv = consulta_string($sql_serial, 'minv_num_comp', $oIfx, 0);



                    // OTROS
                    if (count($array_otros) > 0) {
                        $txt = '';
                        $total_otros = 0;
                        $x = 1;
                        foreach ($array_otros as $val) {
                            $id_otro = $val[0];
                            $det_otro = $val[1];
                            $cuen_otro = $val[2];
                            $cuen_nom = $val[3];
                            $txt = $id_otro . '_OTRO';
                            $val_txt = $aForm[$txt];
                            if (empty($val_txt)) {
                                $val_txt = 0;
                            }
                            if ($val_txt > 0) {
                                // insertar otros
                                $sql = "insert into saemvre ( mvre_cod_rcgo, mvre_num_comp, mvre_cod_empr, mvre_cod_sucu,
                                                                  mvre_num_prdo, mvre_cod_ejer, mvre_val_mvca, mvre_por_mvca, mvre_ban_decr )
                                                        values (  $x,            $serial_minv, $idempresa,     $sucursal,
                                                                  $idprdo,       $idejer,      $val_txt,       0,            'N' )";
                                $oIfx->QueryT($sql);
                                $x++;

                                // SAEDASI OTROS
                                $sql = "insert into saedasi (asto_cod_asto,        asto_cod_empr,      asto_cod_sucu,      dasi_num_prdo,
                                                                  asto_cod_ejer,        dasi_cod_cuen,      dasi_dml_dasi,      dasi_cml_dasi,
                                                                  dasi_dme_dasi,        dasi_cme_dasi,      dasi_tip_camb,      dasi_det_asi,
                                                                  dasi_nom_ctac,        dasi_cod_clie,      dasi_cod_tran,      dasi_user_web )
                                                        values  ( '$secu_asto',         $idempresa,         $sucursal,          $idprdo,
                                                                   $idejer,            '$cuen_otro',        $val_txt,           0,
                                                                   $val_txt,            0,                  1,                 '$detalle_asto' ,
                                                                  '$cuen_nom',          $cliente,           '$tran',            $usuario_web   ); ";
                                $oIfx->QueryT($sql);


                                // --------------------------------------------------------------------------
                                // CUENTAS ADICIONALES PERU
                                // --------------------------------------------------------------------------


                                if ($codigo_pais == 51 && $pcon_cue_niif == 'S') {

                                    // Cuando es Peru baja dos cuentas adicionales: cuan_ana_deb y cuen_anal_cre
                                    $sql_cuen = "SELECT cuen_ana_deb, cuen_ana_cre from saecuen where cuen_cod_cuen = '$cuen_otro';";
                                    $cuen_ana_deb = consulta_string_func($sql_cuen, 'cuen_ana_deb', $oIfx, '');
                                    $cuen_ana_cre = consulta_string_func($sql_cuen, 'cuen_ana_cre', $oIfx, '');

                                    if (!empty($cuen_ana_deb) && !empty($cuen_ana_cre)) {
                                        $existe_cuenta = 'N';
                                    } else {
                                        $existe_cuenta = 'S';
                                    }

                                    if ($existe_cuenta == 'N') {


                                        // --------------------------------------
                                        // DEBITO
                                        // --------------------------------------


                                        $detalle_asto_db = 'CUENTA ADICIONAL DEBITO';
                                        $class->saedasi(
                                            $oIfx,
                                            $idempresa,
                                            $sucursal,
                                            $cuen_ana_deb,
                                            $idprdo,
                                            $idejer,
                                            '',
                                            $val_txt,
                                            0,
                                            $val_txt,
                                            0,
                                            1,
                                            $detalle_asto_db,
                                            $cliente,
                                            $tran,
                                            $usuario_web,
                                            $secu_asto
                                        );

                                        // --------------------------------------
                                        // CREDITO
                                        // --------------------------------------

                                        $detalle_asto_cr = 'CUENTA ADICIONAL CREDITO';
                                        $class->saedasi(
                                            $oIfx,
                                            $idempresa,
                                            $sucursal,
                                            $cuen_ana_cre,
                                            $idprdo,
                                            $idejer,
                                            '',
                                            0,
                                            $val_txt,
                                            0,
                                            $val_txt,
                                            1,
                                            $detalle_asto_cr,
                                            $cliente,
                                            $tran,
                                            $usuario_web,
                                            $secu_asto
                                        );
                                    }
                                }

                                // --------------------------------------------------------------------------
                                // FIN CUENTAS ADICIONALES PERU
                                // --------------------------------------------------------------------------


                            }
                        } // fin foreach
                    } // fin otros
                    //


                    //ORDEN DE COMPRA
                    $array_oc = $_SESSION['U_PROF_APROB'];
                    if (count($array_oc) > 0) {

                        $numero_documento_recepcion = '';

                        foreach ($array_oc as $val) {
                            $clpv_cod_oc = $val[0];
                            $serial_oc   = $val[2];

                            // SAEMINV
                            $sql = "select dmov_cod_bode, dmov_cod_prod, dmov_can_dmov from saedmov where
											dmov_cod_empr = $idempresa and
											dmov_cod_sucu = $sucursal and
											dmov_num_comp = $serial_oc  ";
                            if ($oIfx->Query($sql)) {
                                if ($oIfx->NumFilas() > 0) {
                                    do {
                                        $dmov_cod_bode  = $oIfx->f('dmov_cod_bode');
                                        $dmov_cod_prod  = $oIfx->f('dmov_cod_prod');
                                        $dmov_can_dmov  = $oIfx->f('dmov_can_dmov');

                                        // ACTUALZIAS EXISTENCIAS
                                        // sctok bodega
                                        $sql = "select prbo_dis_prod, prbo_uco_prod from saeprbo where
														prbo_cod_empr = $idempresa and
														prbo_cod_sucu = $sucursal and
														prbo_cod_bode = $dmov_cod_bode and
														prbo_cod_prod = '$dmov_cod_prod' ";
                                        $stock = consulta_string($sql, 'prbo_dis_prod', $oIfxA, 0);

                                        // actualiza stock en bodega                                                
                                        $sql = "update saeprbo set prbo_dis_prod = ($stock - $dmov_can_dmov) where
																		prbo_cod_empr = $idempresa and
																		prbo_cod_sucu = $sucursal and
																		prbo_cod_bode = $dmov_cod_bode and
																		prbo_cod_prod = '$dmov_cod_prod' ";
                                        $oIfxA->QueryT($sql);
                                    } while ($oIfx->SiguienteRegistro());
                                }
                            }
                            $oIfx->Free();


                            if ($_SESSION['EMPRESA_RUC'] == 1705565933001) {
                                // ACTUALIZAMOS REGISTROS INGRESADOS DESDE LA BALANZA
                                $sql_update_balanza = "UPDATE saebalpc set balpc_num_comp = $serial_minv where balpc_num_comp = $serial_oc";
                                $oIfx->QueryT($sql_update_balanza);

                                $sql_update_balanza2 = "UPDATE saedbalpc set dbalpc_num_comp = $serial_minv where dbalpc_num_comp = $serial_oc";
                                $oIfx->QueryT($sql_update_balanza2);
                            }


                            // SAEMINV
                            $sql = "SELECT minv_ser_docu, minv_fac_prov from saeminv where
                                            minv_num_comp = $serial_oc  ";
                            if ($oIfx->Query($sql)) {
                                if ($oIfx->NumFilas() > 0) {
                                    do {
                                        $minv_ser_docu  = $oIfx->f('minv_ser_docu');
                                        $minv_fac_prov  = $oIfx->f('minv_fac_prov');
                                        $numero_documento_recepcion .= $minv_ser_docu . ' - ' . $minv_fac_prov . ' | ';
                                    } while ($oIfx->SiguienteRegistro());
                                }
                            }
                            $oIfx->Free();


                            $sql_saeasto_minv = "SELECT COALESCE(minv_comp_cont, minv_tran_minv) AS minv_cod_asto, minv_cod_ejer, minv_num_prdo, minv_cod_empr, minv_cod_sucu from saeminv where minv_num_comp = $serial_oc";
                            if ($oIfx->Query($sql_saeasto_minv)) {
                                if ($oIfx->NumFilas() > 0) {
                                    do {
                                        $minv_cod_empr  = $oIfx->f('minv_cod_empr');
                                        $minv_cod_sucu  = $oIfx->f('minv_cod_sucu');
                                        $minv_cod_asto  = $oIfx->f('minv_cod_asto');
                                        $minv_cod_ejer  = $oIfx->f('minv_cod_ejer');
                                        $minv_num_prdo  = $oIfx->f('minv_num_prdo');
                                    } while ($oIfx->SiguienteRegistro());
                                }
                            }
                            $oIfx->Free();

                            if (!empty($minv_cod_asto)) {



                                $sql_insert_dasi_an  = "INSERT into saedasi_an 
                                                                select * from 
                                                                saedasi 
                                                                where 
                                                                asto_cod_asto = '$minv_cod_asto' and 
                                                                asto_cod_empr = $minv_cod_empr and 
                                                                asto_cod_sucu = $minv_cod_sucu and 
                                                                asto_cod_ejer = $minv_cod_ejer
                                                            
                                                            ";
                                $oIfx->QueryT($sql_insert_dasi_an);


                                $sql_delete_dasi  = "UPDATE saedasi set dasi_dml_dasi=0.00,dasi_cml_dasi=0.00,
                                                                dasi_dme_dasi=0.00,dasi_cme_dasi=0.00
                                                                where 
                                                                asto_cod_asto = '$minv_cod_asto' and 
                                                                asto_cod_empr = $minv_cod_empr and 
                                                                asto_cod_sucu = $minv_cod_sucu and 
                                                                asto_cod_ejer = $minv_cod_ejer";
                                $oIfx->QueryT($sql_delete_dasi);


                                // -------------------------------------------------------------------------------


                                $sql_insert_minv_an  = "INSERT into saeasto_an 
                                                            select * from 
                                                            saeasto 
                                                            where asto_cod_asto = '$minv_cod_asto' and
                                                            asto_cod_empr = $minv_cod_empr and
                                                            asto_cod_sucu = $minv_cod_sucu and 
                                                            asto_cod_ejer = $minv_cod_ejer
                                                ";
                                $oIfx->QueryT($sql_insert_minv_an);

                                $id_usuario = $_SESSION['U_ID'];
                                $fecha_actual = date('Y-m-d H:i:s');

                                $sql_delete_asto  = "UPDATE saeasto set 
                                                            asto_est_asto = 'AN',asto_vat_asto = 0.00,
                                                            asto_usu_modi = $id_usuario, asto_fec_modi = '$fecha_actual'

                                                            where asto_cod_asto = '$minv_cod_asto' and
                                                            asto_cod_empr = $minv_cod_empr and
                                                            asto_cod_sucu = $minv_cod_sucu and 
                                                            asto_cod_ejer = $minv_cod_ejer";
                                $oIfx->QueryT($sql_delete_asto);
                            }



                            // ELIMINAR SAECOST,  SAEDMOV,  SAEMINV
                            $sql = "delete from saecost where cost_cod_empr = $idempresa and cost_cod_sucu = $sucursal and cost_num_comp = $serial_oc ";
                            $oIfxA->QueryT($sql);

                            $sql = "delete from saedmov where dmov_num_comp = $serial_oc and dmov_cod_empr = $idempresa and dmov_cod_sucu = $sucursal ";
                            $oIfx->QueryT($sql);

                            $sql = "delete from saeminv where minv_cod_clpv = $clpv_cod_oc and minv_num_comp = $serial_oc and minv_cod_empr = $idempresa and minv_cod_sucu = $sucursal ";
                            $oIfx->QueryT($sql);
                        }

                        $sql_update_saeminv = "UPDATE saeminv set minv_cm2_minv = '$numero_documento_recepcion' where minv_num_comp = $serial_minv";
                        $oIfx->QueryT($sql_update_saeminv);

                        //
                    }

                    //
                    //
                    //
                    //                      DETALLE SAEDMOV
                    $x = 1;
                    $j = 0;
                    unset($array_dmov);
                    foreach ($aDataGrid as $aValues) {
                        $sql_d = 'insert into saedmov(dmov_cod_dmov,   dmov_cod_prod,     dmov_cod_sucu,
                                                             dmov_cod_empr,   dmov_cod_bode,     dmov_cod_unid,
                                                             dmov_cod_ejer,   dmov_num_comp,     dmov_num_prdo,
                                                             dmov_can_dmov,   dmov_can_entr,     dmov_cun_dmov,
                                                             dmov_cto_dmov,   dmov_pun_dmov,     dmov_pto_dmov,
                                                             dmov_ds1_dmov,   dmov_ds2_dmov,     dmov_ds3_dmov,
                                                             dmov_ds4_dmov,   dmov_des_tota,     dmov_imp_dmov,
                                                             dmov_est_dmov,   dmov_iva_dmov,     dmov_iva_porc,
                                                             dmov_dis_dmov,   dmov_ice_dmov,     dmov_hor_crea,
                                                             dmov_cod_tran,   dmov_fac_prov,     dmov_cod_clpv,
                                                             dmov_fmov,       dmov_pto1_dmov,    dmov_cod_lote,   dmov_cod_serie,
															 dmov_ela_lote,   dmov_cad_lote	)
                                                values ';
                        $aux = 0;
                        $total = 0;
                        $pedf_iva = 0;
                        $sql_d .= "(";
                        foreach ($aValues as $aVal) {
                            if ($aux == 0) {
                                $sql_d .= " " . $x . ",";                 //dmov cod dmov
                            } elseif ($aux == 1) {
                                $bod = $aVal;
                            } elseif ($aux == 2) {
                                $prod = $aVal;
                            } elseif ($aux == 4) {
                                $sql_d .= " '" . $prod . "',";
                                $sql_d .= " '" . $sucursal . "',";
                                $sql_d .= " '" . $idempresa . "',";
                                $sql_d .= " '" . $bod . "',";
                                $sql_d .= " " . $aVal . ",";                     //dpef_cod_unid   		UNIDAD
                                $sql_d .= " '" . $idejer . "',";
                                $sql_d .= " '" . $serial_minv . "',";
                                $sql_d .= " '" . $idprdo . "',";
                            } elseif ($aux == 5) {
                                $cant = $aForm[$j . '_cantidad'];
                            } elseif ($aux == 6) {
                                $costo = $aForm[$j . '_costo'];
                            } elseif ($aux == 7) {                                  //IVA
                                $iva = $aForm[$j . '_iva'];
                            } elseif ($aux == 8) {                                  //DESCUENTO 1
                                $descuento = $aForm[$j . '_desc1'];
                            } elseif ($aux == 9) {                                  //DESCUENTO 2
                                $descuento_2 = $aForm[$j . '_desc2'];
                            } elseif ($aux == 10) {
                                $desc_gral = $aVal;
                            } elseif ($aux == 11) {                                 //SUB TOTAL
                                $total = $aVal;
                            } elseif ($aux == 12) {                                 //TOTAL CON IVA
                                $total_iva = $aVal;
                            } elseif ($aux == 19) {
                                $fec_cad = $aVal;
                                $data_fecha_cad = explode('-', $fec_cad);
                                $quitar_coma_cad = str_replace("'", "", $data_fecha_cad);
                                if (empty($fec_cad) || $quitar_coma_cad[2] < 2000) {
                                    $fec_cad = 'NULL';
                                } else {
                                    $fec_cad = "'" . $fec_cad . "'";
                                }
                            } elseif ($aux == 15) {
                                $cuenta_prod = $aVal;
                            } elseif ($aux == 16) {
                                $cuenta_iva = $aVal;
                            } elseif ($aux == 17) {
                                $lote = $aVal;
                            } elseif ($aux == 18) {
                                $fec_ela = $aVal;

                                $data_fecha_ela = explode('-', $fec_ela);
                                $quitar_coma_ela = str_replace("'", "", $data_fecha_ela);
                                if (empty($fec_ela) || $quitar_coma_ela[2] < 2000) {
                                    $fec_ela = 'NULL';
                                } else {
                                    $fec_ela = "'" . $fec_ela . "'";
                                }
                            } elseif ($aux == 23) {
                                $serie = $aVal;
                                if (!empty($serie)) {
                                    $serie = $aVal;
                                }


                                // PORTAFOLIO DE PRODCUTOS
                                $sql = "select count(*) as cont from saeppvpr where
											ppvpr_cod_empr = $idempresa and
											ppvpr_cod_sucu = $sucursal and
											ppvpr_cod_clpv = $cliente and
											ppvpr_cod_prod = '$prod' and
											ppvpr_cod_bode = $bod ";
                                $ru = consulta_string($sql, 'cont', $oIfx, 0);
                                if ($ru == 0) {
                                    // INSRETAR
                                    $sql = "select prod_nom_prod from saeprod where 
													prod_cod_empr = $idempresa and 
													prod_cod_sucu = $sucursal and
													prod_cod_prod = '$prod' ";
                                    $prod_nom = consulta_string($sql, 'prod_nom_prod', $oIfx, '');
                                    /*$sql = "insert into saeppvpr  ( ppvpr_cod_sucu,		ppvpr_cod_empr,			ppvpr_cod_clpv,	
																	ppvpr_cod_prod,		ppvpr_nom_prod,			ppvpr_pre_pac,
																	ppvpr_cod_bode	)
															values ( $sucursal, 		$idempresa,				$cliente,
																	 '$prod',			'$prod_nom',			$costo,
																	 $bod
																	)";
									$oIfx->QueryT($sql);		*/
                                }





                                // ARRAY DE CUENTA PROD Y IVA
                                $arrray_dmov[$cuenta_prod] += $total;
                                $arrray_dmov[$cuenta_iva]   = $iva_total;

                                $cero = 0;
                                $estado = 1;
                                $dis = 'N';
                                $sql_d .= " " . $cant . ",";                      //
                                $sql_d .= " '" . $cero . "',";     //
                                $sql_d .= " '" . $costo . "',";             //
                                $sql_d .= " " . $total . ",";
                                $sql_d .= " " . $costo . ",";        //
                                $sql_d .= " " . $cero . ",";                     //dpef_por_iva		IVA
                                $sql_d .= " '" . $descuento . "',";       //desc1
                                $sql_d .= " '" . $descuento_2 . "',";       //dsc2
                                $sql_d .= " '" . $cero . "',";       //dsc3
                                $sql_d .= " '" . $cero . "',";       //dsc4
                                $sql_d .= " '" . $desc_gral . "',";       //dsc general
                                $sql_d .= " '" . $cero . "',";       //imp
                                $sql_d .= " '" . $estado . "',";       //estado
                                $sql_d .= " '" . $cero . "',";       //iva
                                $sql_d .= " '" . $iva . "',";       //dsc1
                                $sql_d .= " '" . $dis . "',";       //dis
                                $sql_d .= " '" . $cero . "',";       //ic
                                $sql_d .= " '" . $hora . "',";       //hora
                                $sql_d .= " '" . $tran . "',";       //tran
                                $sql_d .= " '" . $factura . "',";       //fac prov
                                $sql_d .= " " . $cliente . ",";       //cliente
                                $sql_d .= " '" . $fecha_servidor . "',";       //fecha server
                                $sql_d .= " '" . $cero . "', ";       //pto1
                                $sql_d .= " '" . $lote . "', ";
                                $sql_d .= " '" . $serie . "', ";
                                $sql_d .= " " . $fec_ela . ", ";
                                $sql_d .= " " . $fec_cad . " ";


                                // COSTO
                                // COSTO PROMEDIO
                                $costo_ult_tmp = ultimo_costo_func($idempresa, $sucursal, $prod, $bod, $fecha_pedido, $oIfx);
                                $cant_ult_tmp = ultimo_cant_func($idempresa, $sucursal, $prod, $bod, $fecha_pedido, $oIfx);
                                $costo_real_tot = ($costo * $cant) + ($costo_ult_tmp * $cant_ult_tmp);
                                $cant_real = $cant_ult_tmp + $cant;
                                if ($cant_real > 0) {
                                    $cost_act = round(($costo_real_tot / $cant_real), 6);
                                } else {
                                    $cost_act = 0;
                                }

                                if ($cost_act < 0) {
                                    $cost_act = $costo;
                                    $cant_real = $cant;
                                }
                                // sctok bodega
                                $sql = "select prbo_dis_prod, prbo_uco_prod from saeprbo where
                                                            prbo_cod_empr = $idempresa and
                                                            prbo_cod_sucu = $sucursal and
                                                            prbo_cod_bode = $bod and
                                                            prbo_cod_prod = '$prod' ";
                                $stock = consulta_string($sql, 'prbo_dis_prod', $oIfx, 0);

                                // actualiza stock en bodega                                                
                                $sql = "update saeprbo set prbo_dis_prod = ($stock+$cant), prbo_uco_prod = $costo where
                                                                prbo_cod_empr = $idempresa and
                                                                prbo_cod_sucu = $sucursal and
                                                                prbo_cod_bode = $bod and
                                                                prbo_cod_prod = '$prod' ";
                                $oIfx->QueryT($sql);

                                // saecost
                                // ID DEL SAECOST
                                $sql_id_cost = "select max(cost_cod_cost) as maximo from saecost where
                                                                    cost_cod_prod = '$prod' and
                                                                    cost_cod_empr = $idempresa ";
                                $cost_cod_cost = consulta_string($sql_id_cost, 'maximo', $oIfx, 0);
                                // INGRESO SAECOST
                                $sql_cost = "insert into saecost(cost_cod_cost,       cost_cod_prod,      cost_num_comp,
                                                                                cost_cod_dmov,        cost_cod_bode,      cost_cod_sucu,
                                                                                cost_cod_empr,        cost_num_prdo,      cost_cod_ejer,
                                                                                cost_fec_cost,        cost_can_cost,      cost_val_unit,
                                                                                cost_est_cost,        cost_tip_cost )
                                                                        values(($cost_cod_cost+1),    '$prod',            $serial_minv,
                                                                                 ($x),              $bod,                 $sucursal,
                                                                                 $idempresa,          $idprdo,            $idejer,
                                                                                 '$fecha_pedido',     ($cant_real),       $cost_act,
                                                                                 1,                   'I' ) ";
                                $oIfx->QueryT($sql_cost);
                            }
                            $aux++;
                        }
                        $sql_d .= ");";

                        $oIfx->QueryT($sql_d);


                        // -----------------------------------------------------------------------------------------
                        // NUEVO PROCESO CALCULO COSTO PROMEDIO ADRIAN47
                        // -----------------------------------------------------------------------------------------
                        //actualizar_costo_promedio_ponderado_prod($oIfx, $idempresa, $sucursal, $bod, $prod);
                        // -----------------------------------------------------------------------------------------
                        // FIN NUEVO PROCESO CALCULO COSTO PROMEDIO ADRIAN47
                        // -----------------------------------------------------------------------------------------



                        $x++;
                        $j++;
                    } // fin foreach dmov


                    // SAEDASI CUENTA PROD I IVA
                    if (count($arrray_dmov) > 0) {
                        $suma = 0;
                        foreach (array_keys($arrray_dmov) as $key) {
                            $suma = $arrray_dmov[$key];
                            // SAEDASI PRODUCTOS
                            // NOMBRE CUENTA PRODUCTOS
                            $sql = "select  cuen_nom_cuen  from saecuen where
                                            cuen_cod_empr = $idempresa and
                                            cuen_cod_cuen = '$key' ";
                            $cuen_prod_nom = consulta_string($sql, 'cuen_nom_cuen', $oIfx, '');

                            $sql = "insert into saedasi (asto_cod_asto,        asto_cod_empr,      asto_cod_sucu,      dasi_num_prdo,
                                                              asto_cod_ejer,        dasi_cod_cuen,      dasi_dml_dasi,      dasi_cml_dasi,
                                                              dasi_dme_dasi,        dasi_cme_dasi,      dasi_tip_camb,      dasi_det_asi,
                                                              dasi_nom_ctac,        dasi_cod_clie,      dasi_cod_tran,      dasi_user_web )
                                                    values  ( '$secu_asto',         $idempresa,         $sucursal,          $idprdo,
                                                               $idejer,            '$key',              $suma,              0,
                                                               $suma,               0,                  1,                 '$detalle_asto' ,
                                                              '$cuen_prod_nom',     $cliente,           '$tran',            $usuario_web   ); ";
                            $oIfx->QueryT($sql);



                            // --------------------------------------------------------------------------
                            // CUENTAS ADICIONALES PERU
                            // --------------------------------------------------------------------------


                            if ($codigo_pais == 51 && $pcon_cue_niif == 'S') {

                                // Cuando es Peru baja dos cuentas adicionales: cuan_ana_deb y cuen_anal_cre
                                $sql_cuen = "SELECT cuen_ana_deb, cuen_ana_cre from saecuen where cuen_cod_cuen = '$key';";
                                $cuen_ana_deb = consulta_string_func($sql_cuen, 'cuen_ana_deb', $oIfx, '');
                                $cuen_ana_cre = consulta_string_func($sql_cuen, 'cuen_ana_cre', $oIfx, '');

                                if (!empty($cuen_ana_deb) && !empty($cuen_ana_cre)) {
                                    $existe_cuenta = 'N';
                                } else {
                                    $existe_cuenta = 'S';
                                }

                                if ($existe_cuenta == 'N') {


                                    // --------------------------------------
                                    // DEBITO
                                    // --------------------------------------


                                    $detalle_asto_db = 'CUENTA ADICIONAL DEBITO';
                                    $class->saedasi(
                                        $oIfx,
                                        $idempresa,
                                        $sucursal,
                                        $cuen_ana_deb,
                                        $idprdo,
                                        $idejer,
                                        '',
                                        $suma,
                                        0,
                                        $suma,
                                        0,
                                        1,
                                        $detalle_asto_db,
                                        $cliente,
                                        $tran,
                                        $usuario_web,
                                        $secu_asto
                                    );

                                    // --------------------------------------
                                    // CREDITO
                                    // --------------------------------------

                                    $detalle_asto_cr = 'CUENTA ADICIONAL CREDITO';
                                    $class->saedasi(
                                        $oIfx,
                                        $idempresa,
                                        $sucursal,
                                        $cuen_ana_cre,
                                        $idprdo,
                                        $idejer,
                                        '',
                                        0,
                                        $suma,
                                        0,
                                        $suma,
                                        1,
                                        $detalle_asto_cr,
                                        $cliente,
                                        $tran,
                                        $usuario_web,
                                        $secu_asto
                                    );
                                }
                            }

                            // --------------------------------------------------------------------------
                            // FIN CUENTAS ADICIONALES PERU
                            // --------------------------------------------------------------------------


                        } // fin for
                    } // fin if

                    // F O R M A     D E    P A G O
                    $x = 1;
                    foreach ($aDataGrid_FP as $aValues) {
                        $sql_d = 'insert into saemxfp(mxfp_cod_mxfp,   mxfp_num_comp,      mxfp_cod_sucu,
                                                              mxfp_cod_empr,   mxfp_cod_fpag,      
                                                              mxfp_num_prdo,   mxfp_cod_ejer,      mxfp_num_dias,
                                                              mxfp_poc_mxfp,   mxfp_val_mxfp,      mxfp_fec_mxfp,
                                                              mxfp_fec_fin )
                                                values ';
                        $aux = 0;
                        $sql_d .= "(";
                        foreach ($aValues as $aVal) {
                            if ($aux == 0) {
                                $sql_d .= " " . $x . ",";                 //mxfp cod 
                            } elseif ($aux == 1) {
                                $fecha_ini = $aVal;
                            } elseif ($aux == 2) {
                                $dia = $aVal;
                            } elseif ($aux == 3) {
                                $fecha_fin = $aVal;
                            } elseif ($aux == 4) {
                                $fp = $aVal;
                            } elseif ($aux == 5) {
                                $porc = $aVal;
                            } elseif ($aux == 6) {                                  //
                                $valor = $aVal;
                                $cero = 0;
                                $sql_d .= " " . $serial_minv . ",";             //
                                $sql_d .= " '" . $sucursal . "',";     //
                                $sql_d .= " '" . $idempresa . "',";             //
                                $sql_d .= " " . $fp . ",";
                                $sql_d .= " " . $idprdo . ",";                  //
                                $sql_d .= " " . $idejer . ", ";
                                $sql_d .= " " . $dia . ", ";
                                $sql_d .= " " . $porc . ", ";
                                $sql_d .= " " . $valor . ", ";
                                $sql_d .= " '" . $fecha_ini . "', ";
                                $sql_d .= " '" . $fecha_fin . "' ";
                            }
                            $aux++;
                        }
                        $sql_d .= ");";
                        $oIfx->QueryT($sql_d);
                        $x++;
                    } // fin foreach saemxfp
                    // R E T E N C I O N
                    if (count($aDataGrid_Rete) > 0) {
                        //AUTOZACION RETENCION EMPRESA
                        $ret_serie         = $aForm['serie_rete'];
                        $ret_auto          = $aForm['auto_rete'];
                        $ret_fec_auto   = $aForm['cad_rete'];

                        if ($ret_electronica == 'S') {
                            // RETENCION ELECTRONICA
                            $sql = "select retp_sec_retp 
									from saeretp  where 
									retp_cod_empr = $idempresa and
									retp_cod_sucu = $sucursal and
									retp_act_retp = '1' and
									retp_elec_sn  = 'S' ";
                            $retp_sec_retp = consulta_string($sql, 'retp_sec_retp', $oIfx, 0);
                            $retp_sec_retp = secuencial(2, '', $retp_sec_retp, 9);

                            $sql = "update saeretp set retp_sec_retp = $retp_sec_retp
										where retp_cod_empr = $idempresa and
										retp_cod_sucu       = $sucursal and
										retp_act_retp       = '1' and
										retp_elec_sn        = 'S' ";
                            $oIfx->QueryT($sql);
                        } else {
                            // RETENCION MANUAL
                            $retp_sec_retp = $aForm['ret_num'];
                            $sql = "update saeretp set retp_sec_retp = $retp_sec_retp
										where retp_cod_empr = $idempresa and
										retp_cod_sucu       = $sucursal and
										retp_act_retp       = '1' and
										retp_elec_sn        = 'N' ";
                            $oIfx->QueryT($sql);
                        }

                        $x = 1;
                        $detalle_ret = $des_tran . ' ' . $serie_prove . '-' . $factura . '-001';
                        $total_ret = 0;
                        foreach ($aDataGrid_Rete as $aValues) {
                            $sql_d = 'insert into saeret( ret_cod_ret,     rete_cod_asto,      asto_cod_empr,
														  asto_cod_sucu,
														  asto_cod_ejer,   asto_num_prdo,      ret_cta_ret,
														  ret_porc_ret,    ret_bas_imp,        ret_valor,
														  ret_num_ret,     ret_detalle,        ret_tip_camb,
														  ret_deb_ml,      ret_cre_ml,         ret_deb_mex,
														  ret_cre_mex,     rete_nom_benf,      rete_dire_benf,
														  rete_telf_benf,  rete_ruci_benf,     ret_num_fact,
														  ret_cod_clpv,    ret_ser_ret,        ret_aut_ret,
														  ret_fec_ret,     ret_email_clpv,     ret_nom_clpv )
													values ';
                            $aux = 0;
                            $sql_d .= "(";
                            $j = 0;
                            foreach ($aValues as $aVal) {
                                if ($aux == 0) {
                                    $sql_d .= " " . $x . ",";                 //ret cod
                                    $sql_d .= " '" . $secu_asto . "',";                 // asto
                                    $sql_d .= " " . $idempresa . ",";                 //
                                    $sql_d .= " " . $sucursal . ",";                 //ret cod
                                    $sql_d .= " " . $idejer . ",";                 //ret cod
                                    $sql_d .= " " . $idprdo . ",";                 //ret cod
                                } elseif ($aux == 1) {
                                    $cod_ret = $aVal;
                                } elseif ($aux == 2) {
                                    $porc_ret = $aVal;
                                } elseif ($aux == 3) {
                                    $base_impo = $aVal;
                                    if ($base_impo == null || $base_impo == '') {
                                        $base_impo = 0;
                                    }
                                } elseif ($aux == 4) {
                                    $val_ret = $aVal;
                                } elseif ($aux == 5) {
                                    //$num_ret = $aForm[$j . '_retencion'];
                                    $num_ret   = $retp_sec_retp;
                                } elseif ($aux == 6) {                                  //
                                    $cta_re = $aVal;
                                    $cero = 0;
                                    $uno = 1;
                                    $sql_d .= " '" . $cod_ret . "',";                      //
                                    $sql_d .= " '" . $porc_ret . "',";     //
                                    $sql_d .= " " . $base_impo . ",";             //
                                    $sql_d .= " " . $val_ret . ",";
                                    $sql_d .= " '" . $num_ret . "',";        //
                                    $sql_d .= " '" . $detalle_ret . "', ";
                                    $sql_d .= " " . $uno . ", ";
                                    $sql_d .= " " . $cero . ", ";
                                    $sql_d .= " " . $val_ret . ", ";
                                    $sql_d .= " '" . $cero . "', ";
                                    $sql_d .= " '" . $val_ret . "', ";
                                    $sql_d .= " '" . $cliente_nom . "', ";
                                    $sql_d .= " '" . $dir_prove . "', ";
                                    $sql_d .= " '" . $tel_prove . "', ";
                                    $sql_d .= " '" . $ruc . "', ";
                                    $sql_d .= " '" . $factura . "', ";
                                    $sql_d .= "" . $cliente . ", ";
                                    $sql_d .= " '" . $ret_serie . "', ";
                                    $sql_d .= " '" . $ret_auto . "', ";
                                    $sql_d .= " '" . $ret_fec_auto . "', ";
                                    $sql_d .= " '" . $minv_email_clpv . "', ";
                                    $sql_d .= " '" . $cliente_nom . "' ";

                                    if (!empty($cod_ret)) {
                                        // SAEDASI RETENCION
                                        // NOMBRE CUENTA PRODUCTOS
                                        $sql = "select  cuen_nom_cuen  from saecuen where
																			cuen_cod_empr = $idempresa and
																			cuen_cod_cuen = '$cta_re' ";
                                        $cuen_ret_nom = consulta_string($sql, 'cuen_nom_cuen', $oIfx, '');
                                        $sql = "insert into saedasi (asto_cod_asto,        asto_cod_empr,      asto_cod_sucu,      dasi_num_prdo,
																							  asto_cod_ejer,        dasi_cod_cuen,      dasi_dml_dasi,      dasi_cml_dasi,
																							  dasi_dme_dasi,        dasi_cme_dasi,      dasi_tip_camb,      dasi_det_asi,
																							  dasi_nom_ctac,        dasi_cod_ret,       dasi_cta_ret,       dasi_cod_clie,
																							  dasi_cod_tran,        dasi_user_web )
																					values  ( '$secu_asto',         $idempresa,         $sucursal,          $idprdo,
																							   $idejer,            '$cta_re',           0,                  $val_ret,
																							   0,                   $val_ret,           1,                 '$detalle_asto' ,
																							  '$cuen_ret_nom',     '$num_ret',          '$cod_ret',         $cliente,
																							  '$tran',            $usuario_web   ); ";
                                        $oIfx->QueryT($sql);
                                        $total_ret += $val_ret;


                                        // --------------------------------------------------------------------------
                                        // CUENTAS ADICIONALES PERU
                                        // --------------------------------------------------------------------------


                                        if ($codigo_pais == 51 && $pcon_cue_niif == 'S') {

                                            // Cuando es Peru baja dos cuentas adicionales: cuan_ana_deb y cuen_anal_cre
                                            $sql_cuen = "SELECT cuen_ana_deb, cuen_ana_cre from saecuen where cuen_cod_cuen = '$cta_re';";
                                            $cuen_ana_deb = consulta_string_func($sql_cuen, 'cuen_ana_deb', $oIfx, '');
                                            $cuen_ana_cre = consulta_string_func($sql_cuen, 'cuen_ana_cre', $oIfx, '');

                                            if (!empty($cuen_ana_deb) && !empty($cuen_ana_cre)) {
                                                $existe_cuenta = 'N';
                                            } else {
                                                $existe_cuenta = 'S';
                                            }

                                            if ($existe_cuenta == 'N') {


                                                // --------------------------------------
                                                // DEBITO
                                                // --------------------------------------


                                                $detalle_asto_db = 'CUENTA ADICIONAL DEBITO';
                                                $class->saedasi(
                                                    $oIfx,
                                                    $idempresa,
                                                    $sucursal,
                                                    $cuen_ana_deb,
                                                    $idprdo,
                                                    $idejer,
                                                    '',
                                                    $val_ret,
                                                    0,
                                                    $val_ret,
                                                    0,
                                                    1,
                                                    $detalle_asto_db,
                                                    $cliente,
                                                    $tran,
                                                    $usuario_web,
                                                    $secu_asto
                                                );

                                                // --------------------------------------
                                                // CREDITO
                                                // --------------------------------------

                                                $detalle_asto_cr = 'CUENTA ADICIONAL CREDITO';
                                                $class->saedasi(
                                                    $oIfx,
                                                    $idempresa,
                                                    $sucursal,
                                                    $cuen_ana_cre,
                                                    $idprdo,
                                                    $idejer,
                                                    '',
                                                    0,
                                                    $val_ret,
                                                    0,
                                                    $val_ret,
                                                    1,
                                                    $detalle_asto_cr,
                                                    $cliente,
                                                    $tran,
                                                    $usuario_web,
                                                    $secu_asto
                                                );
                                            }
                                        }

                                        // --------------------------------------------------------------------------
                                        // FIN CUENTAS ADICIONALES PERU
                                        // --------------------------------------------------------------------------


                                    } // fin if
                                }
                                $aux++;
                            }
                            $sql_d .= ");";
                            $oIfx->QueryT($sql_d);

                            $fechaEmisionDocSustento = $fecha_pedido;

                            //DETALLE DE LAS RETENCIONES
                            if ($cod_ret == '721' || $cod_ret == '725' || $cod_ret == '723') {
                                $codigo = '2';
                                if ($cod_ret == '721')
                                    $cod_ret = '1';
                                elseif ($cod_ret == '723')
                                    $cod_ret = '2';
                                elseif ($cod_ret == '725')
                                    $cod_ret = '3';
                            } else
                                $codigo = '1';

                            $xmlImpu .= '<impuesto>';
                            $xmlImpu .= "<codigo>$codigo</codigo>
                                                            <codigoRetencion>$cod_ret</codigoRetencion>
                                                            <baseImponible>" . round($base_impo, 2) . "</baseImponible>
                                                            <porcentajeRetener>$porc_ret</porcentajeRetener>
                                                            <valorRetenido>" . round($val_ret, 2) . "</valorRetenido>
                                                            <codDocSustento>$codDocSustento</codDocSustento>
                                                            <numDocSustento>$numDocSustento</numDocSustento>
                                                            <fechaEmisionDocSustento>$fechaEmisionDocSustento</fechaEmisionDocSustento>";
                            $xmlImpu .= '</impuesto>';

                            $x++;
                            $j++;
                        } // fin foreach saeret


                        // SAEASTO DASI TOTAL DE LA RET
                        $ret_asumido = $aForm['ret_asumido'];

                        $sql = "select tran_cod_tran  from saetran where
											tran_cod_empr = $idempresa and
											tran_cod_sucu = $sucursal and
											tran_cod_tran like 'RET%' ";
                        $tran_ret = consulta_string($sql, 'tran_cod_tran', $oIfx, 'RET');

                        if ($ret_asumido == 'S') {
                            // RENTENCION ASUMIDO
                            $sql = "select defi_cret_asumi ,cuen_nom_cuen  from saedefi, saecuen where
										cuen_cod_cuen = defi_cret_asumi and
										cuen_cod_empr = $idempresa and
										defi_cod_empr = $idempresa and
										defi_cod_sucu = $sucursal and
										defi_cod_tran = '$tran' ";
                            if ($oIfx->Query($sql)) {
                                if ($oIfx->NumFilas() > 0) {
                                    $defi_cret_asumi = $oIfx->f('defi_cret_asumi');
                                    $cuen_nom_cuen   = $oIfx->f('cuen_nom_cuen');
                                }
                            }
                            $oIfx->Free();

                            $sql = "insert into saedasi ( asto_cod_asto,        asto_cod_empr,      asto_cod_sucu,      dasi_num_prdo,
														  asto_cod_ejer,        dasi_cod_cuen,      dasi_dml_dasi,      dasi_cml_dasi,
														  dasi_dme_dasi,        dasi_cme_dasi,      dasi_tip_camb,      dasi_det_asi,
														  dasi_nom_ctac,        dasi_cod_clie,      dasi_cod_tran,      dasi_user_web,
														  dasi_cod_ret )
												values  ( '$secu_asto',         $idempresa,         $sucursal,          $idprdo,
														   $idejer,            '$defi_cret_asumi',  $total_ret,         0,
														   $total_ret,          0,                  1,                 '$detalle_asto' ,
														  '$cuen_nom_cuen',     $cliente,           '$tran_ret',        $usuario_web ,
														  '$num_ret'  ); ";
                            $oIfx->QueryT($sql);

                            // --------------------------------------------------------------------------
                            // CUENTAS ADICIONALES PERU
                            // --------------------------------------------------------------------------


                            if ($codigo_pais == 51 && $pcon_cue_niif == 'S') {

                                // Cuando es Peru baja dos cuentas adicionales: cuan_ana_deb y cuen_anal_cre
                                $sql_cuen = "SELECT cuen_ana_deb, cuen_ana_cre from saecuen where cuen_cod_cuen = '$defi_cret_asumi';";
                                $cuen_ana_deb = consulta_string_func($sql_cuen, 'cuen_ana_deb', $oIfx, '');
                                $cuen_ana_cre = consulta_string_func($sql_cuen, 'cuen_ana_cre', $oIfx, '');

                                if (!empty($cuen_ana_deb) && !empty($cuen_ana_cre)) {
                                    $existe_cuenta = 'N';
                                } else {
                                    $existe_cuenta = 'S';
                                }

                                if ($existe_cuenta == 'N') {


                                    // --------------------------------------
                                    // DEBITO
                                    // --------------------------------------


                                    $detalle_asto_db = 'CUENTA ADICIONAL DEBITO';
                                    $class->saedasi(
                                        $oIfx,
                                        $idempresa,
                                        $sucursal,
                                        $cuen_ana_deb,
                                        $idprdo,
                                        $idejer,
                                        '',
                                        $total_ret,
                                        0,
                                        $total_ret,
                                        0,
                                        1,
                                        $detalle_asto_db,
                                        $cliente,
                                        $tran,
                                        $usuario_web,
                                        $secu_asto
                                    );

                                    // --------------------------------------
                                    // CREDITO
                                    // --------------------------------------

                                    $detalle_asto_cr = 'CUENTA ADICIONAL CREDITO';
                                    $class->saedasi(
                                        $oIfx,
                                        $idempresa,
                                        $sucursal,
                                        $cuen_ana_cre,
                                        $idprdo,
                                        $idejer,
                                        '',
                                        0,
                                        $total_ret,
                                        0,
                                        $total_ret,
                                        1,
                                        $detalle_asto_cr,
                                        $cliente,
                                        $tran,
                                        $usuario_web,
                                        $secu_asto
                                    );
                                }
                            }

                            // --------------------------------------------------------------------------
                            // FIN CUENTAS ADICIONALES PERU
                            // --------------------------------------------------------------------------


                        } else {
                            // RETENCION NORMAL
                            $sql = "insert into saedasi (asto_cod_asto,        asto_cod_empr,      asto_cod_sucu,      dasi_num_prdo,
                                                      asto_cod_ejer,        dasi_cod_cuen,      dasi_dml_dasi,      dasi_cml_dasi,
                                                      dasi_dme_dasi,        dasi_cme_dasi,      dasi_tip_camb,      dasi_det_asi,
                                                      dasi_nom_ctac,        dasi_cod_clie,      dasi_cod_tran,      dasi_user_web,
                                                      dasi_cod_ret )
                                            values  ( '$secu_asto',         $idempresa,         $sucursal,          $idprdo,
                                                       $idejer,            '$cuenta_prove',     $total_ret,         0,
                                                       $total_ret,          0,                  1,                 '$detalle_asto' ,
                                                      '$cuen_prove_nom',    $cliente,           '$tran_ret',        $usuario_web ,
                                                      '$num_ret'  ); ";
                            $oIfx->QueryT($sql);



                            // --------------------------------------------------------------------------
                            // CUENTAS ADICIONALES PERU
                            // --------------------------------------------------------------------------


                            if ($codigo_pais == 51 && $pcon_cue_niif == 'S') {

                                // Cuando es Peru baja dos cuentas adicionales: cuan_ana_deb y cuen_anal_cre
                                $sql_cuen = "SELECT cuen_ana_deb, cuen_ana_cre from saecuen where cuen_cod_cuen = '$cuenta_prove';";
                                $cuen_ana_deb = consulta_string_func($sql_cuen, 'cuen_ana_deb', $oIfx, '');
                                $cuen_ana_cre = consulta_string_func($sql_cuen, 'cuen_ana_cre', $oIfx, '');

                                if (!empty($cuen_ana_deb) && !empty($cuen_ana_cre)) {
                                    $existe_cuenta = 'N';
                                } else {
                                    $existe_cuenta = 'S';
                                }

                                if ($existe_cuenta == 'N') {


                                    // --------------------------------------
                                    // DEBITO
                                    // --------------------------------------


                                    $detalle_asto_db = 'CUENTA ADICIONAL DEBITO';
                                    $class->saedasi(
                                        $oIfx,
                                        $idempresa,
                                        $sucursal,
                                        $cuen_ana_deb,
                                        $idprdo,
                                        $idejer,
                                        '',
                                        $total_ret,
                                        0,
                                        $total_ret,
                                        0,
                                        1,
                                        $detalle_asto_db,
                                        $cliente,
                                        $tran,
                                        $usuario_web,
                                        $secu_asto
                                    );

                                    // --------------------------------------
                                    // CREDITO
                                    // --------------------------------------

                                    $detalle_asto_cr = 'CUENTA ADICIONAL CREDITO';
                                    $class->saedasi(
                                        $oIfx,
                                        $idempresa,
                                        $sucursal,
                                        $cuen_ana_cre,
                                        $idprdo,
                                        $idejer,
                                        '',
                                        0,
                                        $total_ret,
                                        0,
                                        $total_ret,
                                        1,
                                        $detalle_asto_cr,
                                        $cliente,
                                        $tran,
                                        $usuario_web,
                                        $secu_asto
                                    );
                                }
                            }

                            // --------------------------------------------------------------------------
                            // FIN CUENTAS ADICIONALES PERU
                            // --------------------------------------------------------------------------



                            // SAEDIR RETE
                            $sql = "insert into saedir (  dir_cod_dir,          dire_cod_asto,     dire_cod_empr,       dire_cod_sucu,
														  asto_cod_ejer,        asto_num_prdo,     dir_cod_cli,         tran_cod_modu,
														  dir_cod_tran,         dir_num_fact,      dir_fec_venc,
														  dir_detalle,          dire_tip_camb,     dir_deb_ml,          dir_cre_ml,
														  dir_deb_mex,          dir_cred_mex,      bandera_cr,          dire_suc_clpv,
														  dir_user_web  )
												 values(  2,                    '$secu_asto',     $idempresa,          $sucursal,
														  $idejer,              $idprdo,          $cliente,            10,
														  '$tran_ret',          '$fact_dir',      '$fecha_pedido',
														  '$detalle_asto',       1,               $total_ret,          0,
														   $total_ret,           0,               'DB',                 $sucursal,
														   $usuario_web  ); ";
                            $oIfx->QueryT($sql);
                        }

                        // UPDATE SECUENCIA SAESECU RET
                        $sql = "update saesecu set secu_ret_fuen = '$num_ret' where
                                                    secu_cod_empr = $idempresa and
                                                    secu_cod_sucu = $sucursal and
                                                    secu_cod_tidu = '$tidu' and
                                                    secu_cod_modu = 10 and
                                                    secu_cod_ejer = $idejer and
                                                    secu_num_prdo = $idprdo ";
                        $oIfx->QueryT($sql);
                    } // fin if
                    // UPDATE SAEDMCP
                    $sql = "  update saedmcp set dmcp_cod_fact = $serial_minv , dmcp_est_dcmp = 'MY' where
                                        dmcp_cod_empr = $idempresa and
                                        dmcp_cod_sucu = $sucursal and
                                        dmcp_cod_asto = '$secu_asto' and
                                        dmcp_cod_ejer = $idejer and
                                        dmcp_cod_modu = 10 and
                                        clpv_cod_clpv = $cliente  ";
                    $oIfx->QueryT($sql);


                    //archivos adjuntos
                    $aDataGirdAdj = $_SESSION['aDataGirdAdj'];
                    if (count($aDataGirdAdj) > 0) {
                        foreach ($aDataGirdAdj as $aValues) {
                            $aux = 0;
                            foreach ($aValues as $aVal) {
                                if ($aux == 0) {
                                    $idAdj = $aVal;
                                } elseif ($aux == 1) {
                                    $titulo = $aVal;
                                } elseif ($aux == 2) {
                                    $adjunto = $aVal;

                                    $sql = "insert into adjuntos (id_empresa, id_sucursal, id_clpv, id_ejer, id_prdo,
																tipo_doc, asto, documento, titulo, ruta, estado,
																fecha_server, user_web)
														values($idempresa, $sucursal, $cliente, $idejer, $idprdo,
																'INVEN', '$secu_asto', '$factura', '$titulo', '$adjunto', 'A',
																now(), $usuario_web)";
                                    $oCon->QueryT($sql);
                                    //$oReturn->alert($sql);
                                }
                                $aux++;
                            } //fin foreach
                        } //fin foreach
                    } //fin if


                    // COA
                    $tipo_factura = $aForm['tipo_factura'];
                    $auto_prove   = $aForm['auto_prove'];
                    $serie_prove  = $aForm['serie_prove'];
                    $fecha_val    = $aForm['fecha_validez'];
                    $fact_ini     = $aForm['factura_inicio'];
                    $fact_fin     = $aForm['factura_fin'];

                    /*if($tipo_factura==2){
						// 
						$sql = "insert into saecoa ( clpv_cod_sucu, clpv_cod_empr , clpv_cod_clpv, coa_aut_usua, coa_aut_impr,  coa_fact_ini,
													 coa_fact_fin,  coa_seri_docu,  coa_fec_vali,  coa_est_coa  ) 
											values(  $sucursal,     $idempresa,     $cliente,      '$auto_prove', '',		'$fact_ini',
													 '$fact_fin' ,   '$serie_prove', '$fecha_val',  '1'  );";
						$oIfx->QueryT($sql);							 
					}*/



                    //SACAR DATOS PARA EL XML SRI
                    $sql = "select  sucu_tip_ambi, sucu_tip_emis, sucu_fac_elec  from saesucu where sucu_cod_sucu = $sucursal ";
                    if ($oIfx->Query($sql)) {
                        if ($oIfx->NumFilas() > 0) {
                            $ambiente = $oIfx->f('sucu_tip_ambi');
                            $tipoEmision = $oIfx->f('sucu_tip_emis');
                            $sucu_fac_elec = $oIfx->f('sucu_fac_elec');
                        }
                    }
                    $oIfx->Free();

                    if ($sucu_fac_elec == 'S') {
                        //DATOS DE LA EMPRESA PARA EL XML SRI
                        $sql = "select empr_nom_empr, empr_ruc_empr , empr_dir_empr, empr_conta_sn,
                                    empr_num_resu from saeempr where empr_cod_empr = $idempresa ";
                        if ($oIfx->Query($sql)) {
                            if ($oIfx->NumFilas() > 0) {
                                $razonSocial = trim($oIfx->f('empr_nom_empr'));
                                $ruc_empr = $oIfx->f('empr_ruc_empr');
                                $dirMatriz = trim($oIfx->f('empr_dir_empr'));
                                $conta_sn = $oIfx->f('empr_conta_sn');
                                $empr_num_resu = $oIfx->f('empr_num_resu');
                            }
                        }
                        $oIfx->Free();

                        $fec_xml = fecha_sri($fecha_pedido);

                        // clave de acceso
                        //list ($num8, $dig_verif) = cod_num_sri();
                        $num8 = 12345678;

                        $estab_rete_tmp = substr($ret_serie, 0, 3);
                        $ptoEmi_rete_tmp = substr($ret_serie, 3, 6);
                        $estab = $estab_rete_tmp . $ptoEmi_rete_tmp;


                        //$claveAcceso = $fec_xml . $codDoc . $ruc_empr . $tipoEmision . $estab . $num_ret . $num8 . $ambiente;
                        $claveAcceso = $fec_xml . $codDoc . $ruc_empr . $ambiente . $estab . $num_ret . $num8 . $tipoEmision;
                        $digitoVerificador = digitoVerificador($claveAcceso);
                        //$oReturn->alert($clave_acceso);
                        $claveAcceso = $claveAcceso . $digitoVerificador;

                        // PROVEEDOR
                        $sql = "select  clpv_cod_tprov, clv_con_clpv, clpv_cod_paisp
                                from saeclpv where
                                clpv_cod_clpv = $cliente and
                                clpv_cod_empr = $idempresa and
                                clpv_clopv_clpv = 'PV' ";

                        $prove_tprov = '';
                        if ($oIfx->Query($sql)) {
                            if ($oIfx->NumFilas() > 0) {
                                $prove_tprov = $oIfx->f('clpv_cod_tprov');
                                $clv_con_clpv = $oIfx->f('clv_con_clpv');
                                $clpv_cod_pais = $oIfx->f('clpv_cod_paisp');
                            }
                        }
                        $oIfx->Free();


                        //OTROS PARAMETROS XML SRI
                        $codDoc = '07';
                        $fechaEmision = $fecha_pedido;

                        //OBLIGADO CONTABILIDAD
                        if ($conta_sn = 'S')
                            $obligadoContabilidad = 'SI';
                        else
                            $obligadoContabilidad = 'NO';

                        //TIPO DE IDENTIFICACION DEL PROVEEDOR
                        if ($clv_con_clpv == '01')
                            $tipoIdentificacionSujetoRetenido = '04';
                        else if ($clv_con_clpv == '02')
                            $tipoIdentificacionSujetoRetenido = '05';
                        else if ($clv_con_clpv == '03')
                            $tipoIdentificacionSujetoRetenido = '06';
                        else
                            $tipoIdentificacionSujetoRetenido = '07';

                        //PERIODO FISCAL
                        $mes = substr($fecha_pedido, 0, 2);
                        $a_o = substr($fecha_pedido, 6, 4);
                        $periodoFiscal = $mes . "/" . $a_o;

                        //FORMO EL XML PARA ENVIAR AL SRI
                        $xml .= '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
                        $xml .= '<comprobanteRetencion id="comprobante" version="1.0.0">';
                        $xml .= '<infoTributaria>';
                        $xml .= "<ambiente>$ambiente</ambiente>
                                        <tipoEmision>$tipoEmision</tipoEmision>
                                        <razonSocial>$razonSocial</razonSocial>
                                        <nombreComercial>$razonSocial.</nombreComercial>
                                        <ruc>$ruc_empr</ruc>
                                        <claveAcceso>$claveAcceso</claveAcceso>
                                        <codDoc>$codDoc</codDoc>
                                        <estab>$estab_rete_tmp</estab>
                                        <ptoEmi>$ptoEmi_rete_tmp</ptoEmi>
                                        <secuencial>$num_ret</secuencial>
                                        <dirMatriz>$dirMatriz</dirMatriz>";
                        $xml .= '</infoTributaria>';

                        $xml .= '<infoCompRetencion>';
                        $xml .= "<fechaEmision>$fechaEmision</fechaEmision>";
                        if ($empr_num_resu != '')
                            $xml .= '<contribuyenteEspecial>' . $empr_num_resu . '</contribuyenteEspecial>';

                        $xml .= "<obligadoContabilidad>$obligadoContabilidad</obligadoContabilidad>
                                        <tipoIdentificacionSujetoRetenido>$tipoIdentificacionSujetoRetenido</tipoIdentificacionSujetoRetenido>
                                        <razonSocialSujetoRetenido>" . htmlspecialchars($cliente_nom) . "</razonSocialSujetoRetenido>
                                        <identificacionSujetoRetenido>$ruc</identificacionSujetoRetenido>
                                        <periodoFiscal>$periodoFiscal</periodoFiscal>";
                        $xml .= '</infoCompRetencion>';

                        $xml .= '<impuestos>';

                        $xml .= $xmlImpu;

                        $xml .= '</impuestos>';

                        $aDataInfoAdic['Direccion'] = $dir_prove;
                        $aDataInfoAdic['Telefono'] = $tel_prove;
                        $aDataInfoAdic['Email'] = $minv_email_clpv;

                        $etiqueta = array_keys($aDataInfoAdic);
                        if (count($etiqueta) > 0) {
                            $xml .= '<infoAdicional>';

                            foreach ($etiqueta as $nom) {
                                if ($aDataInfoAdic[$nom] != '')
                                    $xml .= "<campoAdicional nombre=\"$nom\">$aDataInfoAdic[$nom]</campoAdicional>";
                            }
                            $xml .= '</infoAdicional>';
                        }

                        $xml .= '</comprobanteRetencion>';

                        // CREAR CARPETA ANEXO
                        $serv = "C:/Jireh/";
                        $ruta = $serv . "Comprobantes Electronicos";
                        // CARPETA EMPRESA
                        $ruta_gene = $ruta . "/generados";
                        if (!file_exists($ruta)) {
                            mkdir($ruta);
                        }

                        if (!file_exists($ruta_gene)) {
                            mkdir($ruta_gene);
                        }

                        eliminaArchivos(path(DIR_INCLUDE) . '/archivos/');
                        eliminaArchivos("C:/Jireh/comprobantes electronicos/generados/");
                        eliminaArchivos("C:/Jireh/Comprobantes Electronicos/firmados/");

                        // ruta del xml
                        $nombre = $claveAcceso . ".xml";
                        $archivo_xml = fopen($ruta_gene . '/' . $nombre, "w+");
                        //fwrite($archivo_xml, $xml);
                        fwrite($archivo_xml, utf8_encode($xml));
                        fclose($archivo_xml);
                    } //fin control facturacion

                    $_SESSION['sqlUpdate'] = " where minv_cod_empr = $idempresa and minv_cod_sucu = $sucursal
                            and minv_cod_clpv = $cliente and minv_fac_prov = '$factura' and minv_num_comp = $serial_minv";

                    $_SESSION['sqlRete'] = " where asto_cod_empr = $idempresa and asto_cod_sucu = $sucursal
                            and ret_cod_clpv = $cliente and ret_num_fact = '$factura' and rete_cod_asto = $secu_asto and
                            asto_cod_ejer = $idejer and asto_num_prdo = $idprdo";

                    $oIfx->QueryT('COMMIT WORK;');
                    $oReturn->alert('Compra Ingresado Correctamente');
                    $oReturn->assign("nota_compra", "value",     $secu_minv);
                    $oReturn->assign("codMinv", "value",         $serial_minv);
                    $oReturn->assign("ejercicio", "value",         $idejer);
                    $oReturn->assign("periodo", "value",         $idprdo);
                    $oReturn->assign("asiento", "value",         $secu_asto);
                    //codMinv

                    $oReturn->script("vista_previa('.$serial_minv.', '.$idempresa.', '.$sucursal.');");

                    if ($sucu_fac_elec == 'S') {
                        //$oReturn->script("firmar('$nombre','$claveAcceso','$ruc_empr', '', '$minv_email_clpv', $cliente, '$factura', $idejer, '$secu_asto', '$fechaEmision')");
                    }

                    $array_print[] = array($claveAcceso, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
                } else {
                    $oReturn->alert('::.ERROR.:: la factura numero ' . $factura . ' debe estar dentro del intervalo ' . $factura_inicio . ' - ' . $factura_fin . ' ');
                    $oReturn->assign("ctrl", "value", 1);
                }
            }
        } catch (Exception $e) {
            // rollback
            $oIfx->QueryT('ROLLBACK WORK;');
            $oReturn->alert($e->getMessage());
            $oReturn->assign("ctrl", "value", 1);
        }
    } else {

        if ($pais_retencion_sn == 'S') {
            $oReturn->alert('!!!!....Por favor Seleccionar Productos - Forma de Pago - Reteciones....!!!!!');
            $oReturn->assign("ctrl", "value", 1);
        } else {
            $oReturn->alert('!!!!....Por favor Seleccionar Productos - Forma de Pago');
            $oReturn->assign("ctrl", "value", 1);
        }
    }

    $_SESSION['Print'] = $array_print;

    return $oReturn;
}

function firmar($nombre_archivo = '', $clave_acceso = '', $ruc = '', $id_docu = '', $correo = '', $cliente = '', $factura = '', $idejer = '', $secu_asto = '', $fechaEmision = '')
{
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    $sqlUpdate = $_SESSION['sqlUpdate'];
    $sqlRete = $_SESSION['sqlRete'];

    $idEmpresa = $_SESSION['U_EMPRESA'];

    $pathpdf = "C:/Jireh/comprobantes electronicos/generados/";

    //SETEAMOS EL WEB SERVICE PARA FIRMAR LOS COMPROBANTES
    $clientOptions = array(
        "useMTOM" => FALSE,
        'trace' => 1,
        'stream_context' => stream_context_create(array('http' => array('protocol_version' => 1.0)))
    );

    try {
        $wsdlFirma = new SoapClient("http://localhost:8080/WebServFirma/firmaComprobante?WSDL", $clientOptions);

        //CONSULTAMOS LOS DATOS DEL TOKEN
        $sqlConf = "select sucu_tip_ambi, sucu_tip_toke from saesucu where sucu_cod_empr = $idEmpresa";

        if ($oIfx->Query($sqlConf)) {
            $tipoAmbiente = $oIfx->f("sucu_tip_ambi");
            $tiempoEspera = 3;
            $token = $oIfx->f("sucu_tip_toke");
        }

        $serv = "C:/Jireh/";
        $ruta = $serv . "Comprobantes Electronicos";

        // CARPETA EMPRESA
        $pathFirmados = $ruta . "/firmados";

        if (!file_exists($ruta)) {
            mkdir($ruta);
        }

        if (!file_exists($pathFirmados)) {
            mkdir($pathFirmados);
        }

        $pathArchivo = "C:/Jireh/comprobantes electronicos/generados/" . $nombre_archivo;

        $password = null;

        $aFirma = array(
            "ruc" => $ruc,
            "tipoAmbiente" => $tipoAmbiente,
            "tiempoEspera" => $tiempoEspera,
            "token" => $token,
            "pathArchivo" => $pathArchivo,
            "pathFirmados" => $pathFirmados,
            "password" => $password
        );

        $respFirm = $wsdlFirma->FirmarDocumento($aFirma);

        $respFirm = strtoupper($respFirm->return);

        if ($respFirm == null) {
            $oReturn->alert("FIRMA");
            $oReturn->script("validaAutoriza('$nombre_archivo','$clave_acceso','$id_docu', '$correo', $cliente, '$factura', $idejer, '$secu_asto', '$fechaEmision')");
        } else {
            $oReturn->alert("El archivo fue guardado pero no fue firmado : " . $respFirm);

            $sqlError = "update saeminv set minv_erro_sri = '$respFirm' " . $sqlUpdate;
            $oIfx->QueryT($sqlError);

            $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
            //$_SESSION['pdf'] = reporte_retencionInve($sqlRete,'docu');
            $oReturn->script('generar_pdf()');
        }
    } catch (SoapFault $e) {
        $oReturn->alert("NO HAY CONECCION CON LA FIRMA");

        $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
        //$_SESSION['pdf'] = reporte_retencionInve($sqlRete,'docu');
        $oReturn->script('generar_pdf()');

        $sqlError = "update saeminv set minv_erro_sri = 'NO HUBO CONECCION CON LA FIRMA' " . $sqlUpdate;
        $oIfx->QueryT($sqlError);
    }
    return $oReturn;
}

function validaAutoriza($nombre_archivo = '', $clave_acceso = '', $id_docu = '', $correo = '', $cliente = '', $factura = '', $idejer = '', $secu_asto = '', $fechaEmision = '')
{
    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $sqlUpdate = $_SESSION['sqlUpdate'];
    $idEmpresa = $_SESSION['U_EMPRESA'];
    $idSucursal = $_SESSION['U_SUCURSAL'];

    $oReturn = new xajaxResponse();

    $pathpdf = "C:/Jireh/comprobantes electronicos/generados/";

    $clientOptions = array(
        "useMTOM" => FALSE,
        'trace' => 1,
        'stream_context' => stream_context_create(array('http' => array('protocol_version' => 1.0)))
    );

    //HACEMOS LA VALIDACION DEL COMPROBANTE SUBIENDO EL ARCHIVO XML YA FIRMADO
    try {

        $sql = "select sucu_tip_ambi from saesucu where sucu_cod_sucu = $idSucursal and sucu_cod_empr = $idEmpresa";
        $sucu_tip_ambi = consulta_string($sql, 'sucu_tip_ambi', $oIfx, 1);

        if ($sucu_tip_ambi == 1) {
            $wsdlValiComp = new SoapClient("https://celcer.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantes?wsdl", $clientOptions);
        } else {
            $wsdlValiComp = new SoapClient("https://cel.sri.gob.ec/comprobantes-electronicos-ws/RecepcionComprobantes?wsdl", $clientOptions);
        }

        $rutaFirm = "C:/Jireh/Comprobantes Electronicos/firmados/" . $nombre_archivo;
        $xml = file_get_contents($rutaFirm);

        $aArchivo = array("xml" => $xml);

        //fclose($xml);

        $valiComp = new stdClass();
        $valiComp = $wsdlValiComp->validarComprobante($aArchivo);

        $RespuestaRecepcionComprobante = $valiComp->RespuestaRecepcionComprobante;
        $estado = $RespuestaRecepcionComprobante->estado;

        //$oReturn->alert($estado);
        if ($estado == 'RECIBIDA') {
            $oReturn->alert("RECIBIDA");
            $oReturn->script("autorizaComprobante('$clave_acceso', '$id_docu' , '$correo', $cliente, '$factura', $idejer, '$secu_asto', '$fechaEmision')");
        } else {
            $comprobantes = $RespuestaRecepcionComprobante->comprobantes;
            $comprobante = $comprobantes->comprobante;
            $mensajes = $comprobante->mensajes;
            $mensaje = $mensajes->mensaje;
            // $mensaje2 = $mensaje->mensaje;
            $informacionAdicional = strtoupper($mensaje->informacionAdicional);

            $informacionAdicional = substr($informacionAdicional, 0, 30);

            $error = "El archivo fue guardado, pero no fue enviado ni autorizado :" . " \n" . " * " . $informacionAdicional;
            $oReturn->alert($error);

            $sqlError = "update saeminv set minv_erro_sri = '$informacionAdicional' " . $sqlUpdate;

            $oIfx->QueryT($sqlError);

            $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
            //$_SESSION['pdf'] = reporte_retencionInve($sqlRete,'docu');
            $oReturn->script('generar_pdf()');
        }
    } catch (SoapFault $e) {
        $oReturn->alert("NO HAY CONECCION AL SRI (VALIDAR) " . $e);

        $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
        //$_SESSION['pdf'] = reporte_retencionInve($sqlRete,'docu');
        $oReturn->script('generar_pdf()');

        $sqlError = "update saeminv set minv_erro_sri  = 'NO HUBO CONECCION AL SRI (VALIDAR)' " . $sqlUpdate;
        $oIfx->QueryT($sqlError);
    }

    return $oReturn;
}

function autorizaComprobante($clave_acceso = '', $id_docu = '', $correo = '', $cliente = '', $factura = '', $idejer = '', $secu_asto = '', $fechaEmision = '')
{
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    $sqlUpdate = $_SESSION['sqlUpdate'];
    $idEmpresa = $_SESSION['U_EMPRESA'];
    $idSucursal = $_SESSION['U_SUCURSAL'];

    $pathpdf = "C:/Jireh/Comprobantes Electronicos/generados/";

    try {
        $clientOptions = array(
            "useMTOM" => FALSE,
            'trace' => 1,
            'stream_context' => stream_context_create(array('http' => array('protocol_version' => 1.0)))
        );

        $sql = "select sucu_tip_ambi from saesucu where sucu_cod_sucu = $idSucursal and sucu_cod_empr = $idEmpresa";
        $sucu_tip_ambi = consulta_string($sql, 'sucu_tip_ambi', $oIfx, 1);

        if ($sucu_tip_ambi == 1) {
            $wsdlAutoComp = new SoapClient("https://celcer.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantes?wsdl", $clientOptions);
        } else {
            $wsdlAutoComp = new SoapClient("https://cel.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantes?wsdl", $clientOptions);
        }

        //RECUPERA LA AUTORIZACION DEL COMPROBANTE
        $aClave = array("claveAccesoComprobante" => $clave_acceso);

        $autoComp = new stdClass();
        $autoComp = $wsdlAutoComp->autorizacionComprobante($aClave);

        $RespuestaAutorizacionComprobante = $autoComp->RespuestaAutorizacionComprobante;
        $claveAccesoConsultada = $RespuestaAutorizacionComprobante->claveAccesoConsultada;
        $autorizaciones = $RespuestaAutorizacionComprobante->autorizaciones;
        $autorizacion = $autorizaciones->autorizacion;

        if (count($autorizacion) > 1) {
            $estado = $autorizacion[0]->estado;
            $numeroAutorizacion = $autorizacion[0]->numeroAutorizacion;
            $fechaAutorizacion = $autorizacion[0]->fechaAutorizacion;
            $ambiente = $autorizacion[0]->ambiente;
            $comprobante = $autorizacion[0]->comprobante;
            $mensajes = $autorizacion[0]->mensajes;
            $mensaje = $mensajes->mensaje;
        } else {
            $estado = $autorizacion->estado;
            $numeroAutorizacion = $autorizacion->numeroAutorizacion;
            $fechaAutorizacion = $autorizacion->fechaAutorizacion;
            $ambiente = $autorizacion->ambiente;
            $comprobante = $autorizacion->comprobante;
            $mensajes = $autorizacion->mensajes;
            $mensaje = $mensajes->mensaje;
        }

        if ($estado == 'AUTORIZADO') {
            $oReturn->alert("El comprobante fue autorizado ");
            // $oReturn->script("update_comprobante('$numeroAutorizacion','$fechaAutorizacion','$id_docu')");
            update_comprobante($clave_acceso, $numeroAutorizacion, $fechaAutorizacion, $id_docu);

            $dia = substr($claveAccesoConsultada, 0, 2);
            $mes = substr($claveAccesoConsultada, 2, 2);
            $an = substr($claveAccesoConsultada, 4, 4);

            //CREO LOS DIRECTORIOS DE LOS RIDES
            $serv = "C:/Jireh";
            $rutaRide = $serv . "/RIDE";
            $rutaComp = $rutaRide . 'RETENCIONES INVENTARIO';
            $rutaAo = $rutaComp . "/" . $an;
            $rutaMes = $rutaAo . "/" . $mes;
            $rutaDia = $rutaMes . "/" . $dia;

            if (!file_exists($rutaRide)) {
                mkdir($rutaRide);
            }

            if (!file_exists($rutaComp)) {
                mkdir($rutaComp);
            }

            if (!file_exists($rutaAo)) {
                mkdir($rutaAo);
            }

            if (!file_exists($rutaMes)) {
                mkdir($rutaMes);
            }

            if (!file_exists($rutaDia)) {
                mkdir($rutaDia);
            }

            $numero = substr($claveAccesoConsultada, 24, 15);
            $nombre = "ReteI_" . $numero . "_" . "$dia-$mes-$an" . ".xml";

            //FORMO EL RIDE
            $ride .= '<?xml version="1.0" encoding="UTF-8"?>';
            $ride .= '<autorizacion>';
            $ride .= "<estado>$estado</estado>";
            $ride .= "<numeroAutorizacion>$numeroAutorizacion</numeroAutorizacion>";
            $ride .= "<fechaAutorizacion>$fechaAutorizacion</fechaAutorizacion>";
            $ride .= "<ambiente>$ambiente</ambiente>";
            $ride .= "<comprobante><![CDATA[$comprobante]]></comprobante>";
            $ride .= '</autorizacion>';

            // ruta del xml
            $archivo_xml = fopen($rutaDia . '/' . $nombre, "w+");
            fwrite($archivo_xml, $ride);
            fclose($archivo_xml);

            $ride = '' . $rutaDia . '/' . $nombre;

            $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
            $oReturn->script('generar_pdf()');

            envio_correo_adj($correo, $ride, $rutaPdf);
        } else {
            $mensFina = "COMPROBANTE GUARDADO, FIRMADO, ENVIADO, PERO NO AUTORIZADO:";

            $informacionAdicional = strtoupper($mensaje[0]->informacionAdicional);
            if ($informacionAdicional != '') {
                $posi = strpos($informacionAdicional, ':');
                $mensBDD = substr($informacionAdicional, $posi, -1);
                $mensFina .= " \n " . substr($informacionAdicional, $posi, strlen($informacionAdicional));
            } elseif (is_array($mensaje)) {
                foreach ($mensaje as $fila) {
                    $val = " \n ";
                    $mensFina .= $val . ' * ' . $fila->mensaje;
                    $mensBDD .= preg_quote(strtoupper($fila->mensaje)) . " | ";
                }
            }

            $oReturn->alert($mensFina);

            $sqlError = "update saeminv set minv_erro_sri = '$mensBDD' " . $sqlUpdate;
            $oIfx->QueryT($sqlError);

            $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
            //$_SESSION['pdf'] = reporte_retencionInve($sqlUpdate,'docu');
            $oReturn->script('generar_pdf()');
        }
    } catch (SoapFault $e) {
        $oReturn->alert("'NO HAY CONECCION AL SRI (AUTORIZAR) '");

        $_SESSION['pdf'] = reporte_retencionInve($rutaDia, $nombre, $rutaPdf, $cliente, $factura, $idejer, $secu_asto, $fechaEmision);
        //$_SESSION['pdf'] = reporte_retencionInve($sqlUpdate,'docu');
        $oReturn->script('generar_pdf()');

        $sqlError = "update saeminv set minv_erro_sri = 'NO HUBO CONECCION AL SRI (AUTORIZAR)' " . $sqlUpdate;
        $oIfx->QueryT($sqlError);
    }

    return $oReturn;
}

function update_comprobante($claveAcceso = '', $numeroAutorizacion, $fechaAutorizacion, $id_docu)
{
    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $user_sri = $_SESSION['U_ID'];
    $sqlUpdate = $_SESSION['sqlUpdate'];

    $oReturn = new xajaxResponse();

    $sqlUpdaComp = "update saeminv set 
                    minv_aprob_sri = 'S',
                    minv_auto_sri = '$numeroAutorizacion',
                    minv_user_sri = $user_sri,
                    minv_fech_sri = '$fechaAutorizacion',
                    minv_user_web  = $user_sri,
                    minv_erro_sri = '',
                    minv_clav_sri  = '$claveAcceso' " . $sqlUpdate;

    $oReturn->alert($sqlUpdaComp);

    if (!($oIfx->QueryT($sqlUpdaComp)))
        $oReturn->alert("Error al actualizar el comprobante");

    return $oReturn;
}

/* * ************************************************************************* */
/* DF01 :: G E N E R A    EL   S E C U E N C I A L   D E L    P E D I D O   */
/* * ************************************************************************* */

function secuencial_pedido($op, $serie, $as_codigo_pedido, $ceros_sql)
{
    //string 
    $ls_codigo;
    $ceros;
    $ls_codigos;

    //integer 
    $li_codigo;
    $ceros1;
    $ll_numeros;
    $ll_codigo;

    if (isset($as_codigo_pedido) or $as_codigo_pedido == '') {
        $li_codigo = ($as_codigo_pedido);

        $li_codigo = 0;
    } else {
        $li_codigo = $as_codigo_pedido;
    }

    $li_codigo = $as_codigo_pedido;

    $li_codigo = $li_codigo + 1;
    $ll_numeros = strlen(($li_codigo));
    $ceros = cero_mas('0', $ceros_sql);
    $ceros1 = strlen($ceros);
    $ll_codigo = $ceros1 - $ll_numeros;

    switch ($op) {
        case 1:
            // secuencial user
            $ls_codigos = $serie . '-' . (cero_mas('0', $ll_codigo)) . ($li_codigo);
            break;
        case 2:
            // secuencial normal					
            $ls_codigos = (cero_mas('0', $ll_codigo)) . ($li_codigo);
            break;
    }

    return $ls_codigos;
}

function cero_mas($caracter, $num)
{
    if ($num > 0) {
        for ($i = 1; $i <= $num; $i++) {
            $arreglo[$i] = $caracter;
        }

        while (list($i, $Valor) = each($arreglo)) {
            $cadena .= $Valor;
        }
    } else {
        $cadena = '';
    }

    return $cadena;
}

// ENVIO DE CORREO
function envio_correo($correo, $correo2, $correo3, $pedido, $vendedor, $cliente, $observaciones, $detalle, $usuario)
{
    include("class.phpmailer.php");
    include("class.smtp.php");

    $mail = new PHPMailer();
    $mail->IsSMTP();

    $mail->Host = "mail.sisconti.com.ec";
    //	$mail->From = "ruben.santacruz@sisconti.com.ec";
    //        $mail->Host = "mail.andinanet.net";
    $mail->From = "sistemasalitecno@alitecno.com.ec";
    $mail->FromName = "Sistema Web Alitecno Cliente: $cliente";
    $mail->Subject = "Bienvenidos al Sistema Web Alitecno";
    $mail->AltBody = "Bienvenidos.....";
    $mail->MsgHTML("Hola, Se realizo el siguiente Pedido Web:<br><br><br>
                            Pedido: $pedido <br>                            
                            Vendedor: $vendedor <br><br>
                            Usuario: $usuario <br><br>
                            Cliente: $cliente <br><br>
                            Observaciones: $observaciones <br><br>
                            Detalle: $detalle <br><br><br>
                            Recibe un cordial saludo,<br>
			    El equipo WebMaster Alitecno.<br>");
    $mail->AddAddress($correo, "Ventas");
    $mail->AddAddress($correo2, "Bodega");
    $mail->AddAddress($correo3, "Bodega2");
    //        $mail->AddAddress('ruben.santacruz@sisconti.com.ec',"Bodega2");
    $mail->IsHTML(true);
    $mail->Send();
}

/* * ****************************************** */
/*   M O S T R A R     D A T A    G R I D    */
/* * ***************************************** */

function agrega_modifica_grid($nTipo = 0, $descuento_general = 0, $codigo_prod = '', $aForm = '', $id = '', $cant_update = 0, $costo_update = 0, $iva_up = 0, $desc1_up = 0, $desc2_up = 0, $bode_up = 0, $cuen1 = '', $cuen2 = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $aDataGrid = $_SESSION['aDataGird'];

    $aLabelGrid = array(
        'Id',
        'Bodega',
        'Codigo Item',
        'Descripcion',
        'Unidad',
        'Cantidad',
        'Costo',
        'Iva',
        'Dscto 1',
        'Dscto 2',
        'Dscto Gral',
        'Total',
        'Total Con Iva',
        'Modificar',
        'Eliminar',
        'Cuenta',
        'Cuenta Iva',
        'Lote',
        'Fecha Ela',
        'Fecha Cad',
        'Detalle',
        'Orden Compra',
        'Serial'
    );

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $decimal = 6;

    // P R E C I O S     D E     C A DA      P R O D U C T O     D E     T A B LA
    // S A E P P R      C O N     L A     T A B L A      S A E P R O D
    $cantidad = $aForm['cantidad'];
    $codigo_barra = $aForm['codigo_barra'];
    $codigo_producto = $aForm['codigo_producto'];
    $costo = $aForm['costo'];
    $iva = $aForm['iva'];
    $idbodega = $aForm['bodega'];
    $descuento = $aForm['desc1'];
    $descuento_2 = $aForm['descuento_2'];
    $cuenta_inv = $aForm['cuenta_inv'];
    $cuenta_iva = $aForm['cuenta_iva'];
    $lote       = $aForm['lote'];
    $serie       = $aForm['serie'];
    $fecha_ela  = $aForm['fecha_ela'];
    $fecha_cad  = $aForm['fecha_cad'];

    if (empty($descuento)) {
        $descuento = 0;
    }
    if (empty($descuento_2)) {
        $descuento_2 = 0;
    }

    if ($nTipo == 1) {
        //actualiza
        $cantidad = $cant_update;
        $codigo_producto = $codigo_prod;
        $costo = $costo_update;
        $iva = $iva_up;
        $idbodega = $bode_up;
        $descuento = $desc1_up;
        $descuento_2 = $desc2_up;
        $cuenta_inv = $cuen1;
        $cuenta_iva = $cuen2;
    }
    // saeprod
    $sql = "select  p.prod_cod_prod,   pr.prbo_cod_unid,  COALESCE(pr.prbo_iva_porc,0) as prbo_iva_porc   ,
                    COALESCE(pr.prbo_ice_porc,0) as prbo_ice_porc,
                    COALESCE( pr.prbo_dis_prod,0 ) as stock, prod_cod_tpro
                    from saeprod p, saeprbo pr where
                    p.prod_cod_prod = pr.prbo_cod_prod and
                    p.prod_cod_empr = $idempresa and
                    p.prod_cod_sucu = $idsucursal and
                    pr.prbo_cod_empr = $idempresa and
                    pr.prbo_cod_bode = $idbodega and
                    p.prod_cod_prod = '$codigo_producto' ";
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            $idproducto = $oIfx->f('prod_cod_prod');
            $idunidad = $oIfx->f('prbo_cod_unid');
        } else {
            $idproducto = '';
            $idunidad = '';
        }
    }
    $oIfx->Free();

    // TOTAL
    $total_fac = 0;
    $dsc1 = ($costo * $cantidad * $descuento) / 100;
    $dsc2 = ((($costo * $cantidad) - $dsc1) * $descuento_2) / 100;
    if ($descuento_general > 0) {
        // descto general
        $dsc3 = ((($costo * $cantidad) - $dsc1 - $dsc2) * $descuento_general) / 100;
        $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2 + $dsc3)));
        $tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
    } else {
        // sin descuento general
        $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
        $tmp = $total_fact_tmp;
    }

    $total_fac = round($total_fact_tmp, 2);

    // total con iva
    if ($iva > 0) {
        $total_con_iva = round((($total_fac * $iva) / 100), 2) + $total_fac;
    } else {
        $total_con_iva = $total_fac;
    }

    if ($nTipo == 0) {

        //GUARDA LOS DATOS DEL DETALLE
        $cont = count($aDataGrid);
        // cantidad
        $fu->AgregarCampoNumerico($cont . '_cantidad', 'Cantidad|LEFT', false, $cantidad, 40, 40);
        $fu->AgregarComandoAlCambiarValor($cont . '_cantidad', 'cargar_update_cant(\'' . $cont . '\');');

        // costo
        $fu->AgregarCampoNumerico($cont . '_costo', 'Costo|LEFT', false, $costo, 40, 40);
        $fu->AgregarComandoAlCambiarValor($cont . '_costo', 'cargar_update_cant(\'' . $cont . '\');');

        // iva
        $fu->AgregarCampoNumerico($cont . '_iva', 'Iva|LEFT', false, $iva, 40, 40);
        $fu->AgregarComandoAlCambiarValor($cont . '_iva', 'cargar_update_cant(\'' . $cont . '\');');

        // descto1
        $fu->AgregarCampoNumerico($cont . '_desc1', 'Descto1|LEFT', false, $descuento, 40, 40);
        $fu->AgregarComandoAlCambiarValor($cont . '_desc1', 'cargar_update_cant(\'' . $cont . '\');');

        // descto2
        $fu->AgregarCampoNumerico($cont . '_desc2', 'Descto2|LEFT', false, 0, 40, 40);
        $fu->AgregarComandoAlCambiarValor($cont . '_desc2', 'cargar_update_cant(\'' . $cont . '\');');

        $aDataGrid[$cont][$aLabelGrid[0]] = floatval($cont);
        $aDataGrid[$cont][$aLabelGrid[1]] = $idbodega;
        $aDataGrid[$cont][$aLabelGrid[2]] = $idproducto;
        $aDataGrid[$cont][$aLabelGrid[3]] = $idproducto;
        $aDataGrid[$cont][$aLabelGrid[4]] = $idunidad;
        $aDataGrid[$cont][$aLabelGrid[5]] = $fu->ObjetoHtml($cont . '_cantidad');  //$cantidad;
        $aDataGrid[$cont][$aLabelGrid[6]] = $fu->ObjetoHtml($cont . '_costo'); //costo;
        $aDataGrid[$cont][$aLabelGrid[7]] = $fu->ObjetoHtml($cont . '_iva'); //iva                
        $aDataGrid[$cont][$aLabelGrid[8]] = $fu->ObjetoHtml($cont . '_desc1'); // desc1
        $aDataGrid[$cont][$aLabelGrid[9]] = $fu->ObjetoHtml($cont . '_desc2'); // dec2
        $aDataGrid[$cont][$aLabelGrid[10]] = $descuento_general;
        $aDataGrid[$cont][$aLabelGrid[11]] = $total_fac;
        $aDataGrid[$cont][$aLabelGrid[12]] = $total_con_iva;
        $aDataGrid[$cont][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                                        title = "Presione aqui para Modificar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="agregar_detalle();"
                                                                                        alt="Modificar"
                                                                                        align="bottom" />';
        $aDataGrid[$cont][$aLabelGrid[14]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                                        onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
                                                                                        onMouseOut="javascript:nd(); return true;"
                                                                                        title = "Presione aqui para Eliminar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="javascript:elimina_detalle(' . $cont . ');"
                                                                                        alt="Eliminar"
                                                                                        align="bottom" />';
        $aDataGrid[$cont][$aLabelGrid[15]] = $cuenta_inv;
        $aDataGrid[$cont][$aLabelGrid[16]] = $cuenta_iva;
        $aDataGrid[$cont][$aLabelGrid[17]] = $lote;
        $aDataGrid[$cont][$aLabelGrid[18]] = $fecha_ela;
        $aDataGrid[$cont][$aLabelGrid[19]] = $fecha_cad;
        $aDataGrid[$cont][$aLabelGrid[20]] = '';
        $aDataGrid[$cont][$aLabelGrid[21]] = '';
        $aDataGrid[$cont][$aLabelGrid[22]] = '';
        $aDataGrid[$cont][$aLabelGrid[23]] = $serie;
    } elseif ($nTipo == 1) {
        //MODIFICA Y EXTRAE LOS DATOS DEL DATAGRID A LA VENTANA  DETALLE
        // cantidad
        $fu->AgregarCampoNumerico($id . '_cantidad', 'Cantidad|LEFT', false, $cantidad, 40, 40);
        $fu->AgregarComandoAlCambiarValor($id . '_cantidad', 'cargar_update_cant(\'' . $id . '\');');

        // costo
        $fu->AgregarCampoNumerico($id . '_costo', 'Costo|LEFT', false, $costo, 40, 40);
        $fu->AgregarComandoAlCambiarValor($id . '_costo', 'cargar_update_cant(\'' . $id . '\');');

        // iva
        $fu->AgregarCampoNumerico($id . '_iva', 'Iva|LEFT', false, $iva, 40, 40);
        $fu->AgregarComandoAlCambiarValor($id . '_iva', 'cargar_update_cant(\'' . $id . '\');');

        // descto1
        $fu->AgregarCampoNumerico($id . '_desc1', 'Descto1|LEFT', false, 0, 40, 40);
        $fu->AgregarComandoAlCambiarValor($id . '_desc1', 'cargar_update_cant(\'' . $id . '\');');

        // descto2
        $fu->AgregarCampoNumerico($id . '_desc2', 'Descto2|LEFT', false, 0, 40, 40);
        $fu->AgregarComandoAlCambiarValor($id . '_desc2', 'cargar_update_cant(\'' . $id . '\');');

        $aDataGrid[$id][$aLabelGrid[0]] = floatval($id);
        $aDataGrid[$id][$aLabelGrid[1]] = $idbodega;
        $aDataGrid[$id][$aLabelGrid[2]] = $idproducto;
        $aDataGrid[$id][$aLabelGrid[3]] = $idproducto;
        $aDataGrid[$id][$aLabelGrid[4]] = $idunidad;
        $aDataGrid[$id][$aLabelGrid[5]] = $fu->ObjetoHtml($id . '_cantidad');  //$cantidad;
        $aDataGrid[$id][$aLabelGrid[6]] = $fu->ObjetoHtml($id . '_costo'); //costo;
        $aDataGrid[$id][$aLabelGrid[7]] = $fu->ObjetoHtml($id . '_iva'); //iva
        $aDataGrid[$id][$aLabelGrid[8]] = $fu->ObjetoHtml($id . '_desc1'); // desc1
        $aDataGrid[$id][$aLabelGrid[9]] = $fu->ObjetoHtml($id . '_desc2'); // dec2
        $aDataGrid[$id][$aLabelGrid[10]] = $descuento_general;
        $aDataGrid[$id][$aLabelGrid[11]] = $total_fac;
        $aDataGrid[$id][$aLabelGrid[12]] = $total_con_iva;
        $aDataGrid[$id][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                                        title = "Presione aqui para Modificar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="agregar_detalle(1);"
                                                                                        alt="Modificar"
                                                                                        align="bottom" />';
        $aDataGrid[$id][$aLabelGrid[14]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                                        title = "Presione aqui para Eliminar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="javascript:xajax_elimina_detalle(' . $id . ');"
                                                                                        alt="Eliminar"
                                                                                        align="bottom" />';
        $aDataGrid[$id][$aLabelGrid[15]] = $cuenta_inv;
        $aDataGrid[$id][$aLabelGrid[16]] = $cuenta_iva;
        $aDataGrid[$id][$aLabelGrid[17]] = $lote;
        $aDataGrid[$id][$aLabelGrid[18]] = $fecha_ela;
        $aDataGrid[$id][$aLabelGrid[19]] = $fecha_cad;
        $aDataGrid[$id][$aLabelGrid[23]] = $serie;
    }
    $_SESSION['aDataGird'] = $aDataGrid;

    $sHtml = mostrar_grid();

    $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
    $oReturn->script('totales();');
    $oReturn->script('limpiar()');
    $oReturn->script('cerrar_ventana();');

    return $oReturn;
}

/// actualiza grid producto
function actualiza_grid($id, $aForm)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $aDataGrid = $_SESSION['aDataGird'];
    $oReturn = new xajaxResponse();

    // variables
    $cantidad = $aForm[$id . '_cantidad'];
    $costo = $aForm[$id . '_costo'];
    $iva = $aForm[$id . '_iva'];
    $desc1 = $aForm[$id . '_desc1'];
    $desc2 = $aForm[$id . '_desc2'];
    $producto = $aDataGrid[$id]['Codigo Item'];
    $bodega = $aDataGrid[$id]['Bodega'];
    $cuenta_prod = $aDataGrid[$id]['Cuenta'];
    $cuenta_iva = $aDataGrid[$id]['Cuenta Iva'];
    $oReturn->script('cargar_update_grid(\'' . $id . '\', \'' . $producto . '\', \'' . $cantidad . '\' , \'' . $costo . '\', \'' . $iva . '\', \'' . $desc1 . '\', \'' . $desc2 . '\', \'' . $bodega . '\', \'' . $cuenta_prod . '\', \'' . $cuenta_iva . '\'  )');
    return $oReturn;
}

function agrega_modifica_grid_update($descuento_general, $aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $aDataGrid = $_SESSION['aDataGird'];
    $oReturn = new xajaxResponse();
    $empresa = $_SESSION['U_EMPRESA'];

    $cont = count($aDataGrid);
    $matriz = array();
    unset($matriz);
    if ($cont > 0) {
        $j = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            $total_fact = 0;
            $i = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 0) {                    //id
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 1) {              //bodega
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 2) {              //codigo
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 3) {              //codigo
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 4) {              //unidad
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 5) {              //cantidad
                    $cant = $aForm[$j . '_cantidad'];
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 6) {              //costo
                    $costo = $aForm[$j . '_costo'];
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 7) {              //iva
                    $iva = $aForm[$j . '_iva'];
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 8) {              //desc1
                    $desc1 = $aForm[$j . '_desc1'];
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 9) {              //dsc2
                    $desc2 = $aForm[$j . '_desc2'];
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 10) {             // desc general
                    $desc3 = $descuento_general;
                    $matriz[$j][$i] = $desc3;
                    $i++;
                } elseif ($aux == 11) {             // total
                    $descuento1 = ($costo * $cant * $desc1) / 100;
                    $descuento2 = ((($costo * $cant) - $descuento1) * $desc2) / 100;
                    $descuento3 = ((($costo * $cant) - $descuento1 - $descuento2) * $desc3) / 100;
                    $total_fact = round((($costo * $cant) - ($descuento1 + $descuento2 + $descuento3)), 2);
                    $matriz[$j][$i] = $total_fact;
                    $i++;
                } elseif ($aux == 12) {             // total iva
                    // total con iva
                    if ($iva > 0) {
                        $total_con_iva = round((($total_fact * $iva) / 100), 2) + $total_fact;
                    } else {
                        $total_con_iva = $total_fact;
                    }
                    $matriz[$j][$i] = $total_con_iva;
                    $i++;
                } elseif ($aux == 13) {             // actualizar
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 14) {             // eliminar
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 15) {             // cuenta prod
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 16) {             // cuenta iva
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 17) {             // lote
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 18) {             // fech ela
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 19) {             // fecha cad
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 20) {             // detalle
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 21) {             // orden compra
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 22) {             // serial
                    $matriz[$j][$i] = $aVal;
                    $i++;
                } elseif ($aux == 23) {             // serie
                    $matriz[$j][$i] = $aVal;
                    $i++;
                }

                $aux++;
            }
            $j++;
        }

        unset($_SESSION['aDataGird']);
        // generacion del grid actualizado
        $aDataGrid = $_SESSION['aDataGird'];

        $aLabelGrid = array(
            'Id',
            'Bodega',
            'Codigo Item',
            'Descripcion',
            'Unidad',
            'Cantidad',
            'Costo',
            'Iva',
            'Dscto 1',
            'Dscto 2',
            'Dscto Gral',
            'Total',
            'Total Con Iva',
            'Modificar',
            'Eliminar',
            'Cuenta',
            'Cuenta Iva',
            'Lote',
            'Fecha Ela',
            'Fecha Cad',
            'Detalle',
            'Orden Compra',
            'Serial'
        );

        for ($x = 0; $x <= ($j - 1); $x++) {
            for ($y = 0; $y <= $i; $y++) {
                $aDataGrid[$x][$aLabelGrid[$y]] = $matriz[$x][$y];
            }
        }

        $_SESSION['aDataGird'] = $aDataGrid;
        $sHtml = mostrar_grid();
        $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
        $oReturn->script('totales();');
    }

    return $oReturn;
}

function mostrar_grid()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa = $_SESSION['U_EMPRESA'];
    $aDataGrid = $_SESSION['aDataGird'];


    $array_imp = $_SESSION['U_EMPRESA_IMPUESTO'];

    $aLabelGrid = array(
        'Id',
        'Bodega',
        'Codigo Item',
        'Descripcion',
        'Unidad',
        'Cantidad',
        'Costo',
        '' . $array_imp['IVA'] . '',
        'Dscto 1',
        'Dscto 2',
        'Dscto Gral',
        'Total',
        'Total Con ' . $array_imp['IVA'] . '',
        'Modificar',
        'Eliminar',
        'Cuenta',
        'Cuenta ' . $array_imp['IVA'] . '',
        'Lote',
        'Fecha Ela',
        'Fecha Cad',
        'Detalle',
        'Orden Compra',
        'Serial'
    );

    $cont = 0;
    foreach ($aDataGrid as $aValues) {
        $aux = 0;
        foreach ($aValues as $aVal) {
            if ($aux == 0)
                $aDatos[$cont][$aLabelGrid[$aux]] = $cont + 1;
            elseif ($aux == 1) {
                //bodega
                $sql = 'select bode_nom_bode from saebode where bode_cod_bode = ? and bode_cod_empr = ?';
                $data = array($aVal, $idempresa);
                if ($oIfx->Query($sql, $data))
                    $bodega = $oIfx->f('bode_nom_bode');
                $oIfx->Free();
                $aDatos[$cont][$aLabelGrid[$aux]] = $bodega;
            } elseif ($aux == 2) {
                $cod_prod = $aVal;
                $aDatos[$cont][$aLabelGrid[$aux]] = $cod_prod;
            } elseif ($aux == 3) {
                $sql = "select prod_nom_prod from saeprod where prod_cod_empr = $idempresa AND  prod_cod_prod = '$cod_prod' ";
                $data = array($cod_prod);
                if ($oIfx->Query($sql))
                    $producto = $oIfx->f('prod_nom_prod');
                $oIfx->Free();

                $aDatos[$cont][$aLabelGrid[$aux]] = $producto;
            } elseif ($aux == 4) {
                $sql = 'select unid_sigl_unid from saeunid where unid_cod_empr = ' . $idempresa . ' and unid_cod_unid = ? ';
                $data = array($aVal);
                if ($oIfx->Query($sql, $data))
                    $unidad = $oIfx->f('unid_sigl_unid');
                $oIfx->Free();
                $aDatos[$cont][$aLabelGrid[$aux]] = $unidad;
            } elseif ($aux == 5) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 6) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 7) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 8) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 9) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 10) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 11) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">
                                                                    <span class="fecha_letra">' . $aVal . '</span>
                                                                   </div>';
            } elseif ($aux == 12) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">
                                                                    <span class="fecha_letra">' . $aVal . '</span>
                                                                   </div>';
            } elseif ($aux == 13)
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="center">
                                                                        <img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                        title = "Presione aqui para Modificar"
                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                        onclick="agregar_detalle(1,' . $cont . ');"
                                                                        alt="Modificar"
                                                                        align="bottom" />
                                                                  </div>';
            elseif ($aux == 14)
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="center">
                                                                        <img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                        title = "Presione aqui para Eliminar"
                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                        onclick="javascript:elimina_detalle(' . $cont . ');"
                                                                        alt="Eliminar"
                                                                        align="bottom" />
                                                                    </div>';
            else
                $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
            $aux++;
        }
        $cont++;
    }
    return genera_grid($aDatos, $aLabelGrid, 'Lista de Productos', 98);
}

function cancelar_pedido()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $aDataGrid = $_SESSION['aDataGird'];
    $aDataPrueba = $_SESSION['aDataPrueba'];
    unset($_SESSION['aDataGird']);
    unset($_SESSION['aDataPrueba']);
    $sScript = "xajax_genera_formulario_pedido();";
    $oReturn = new xajaxResponse();
    $oReturn->clear("divFormularioDetalle", "innerHTML");
    $oReturn->script($sScript);
    return $oReturn;
}

function elimina_detalle($id = null, $aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $aLabelGrid = array(
        'Id',
        'Bodega',
        'Codigo Item',
        'Descripcion',
        'Unidad',
        'Cantidad',
        'Costo',
        'Iva',
        'Dscto 1',
        'Dscto 2',
        'Dscto Gral',
        'Total',
        'Total Con Iva',
        'Modificar',
        'Eliminar',
        'Cuenta',
        'Cuenta Iva',
        'Lote',
        'Fecha Ela',
        'Fecha Cad',
        'Detalle',
        'Orden Compra',
        'Serial'
    );
    $aDataGrid = $_SESSION['aDataGird'];

    $contador = count($aDataGrid);

    if ($contador > 1) {

        unset($aDataGrid[$id]);
        $aDataGrid = array_values($aDataGrid);
        $cont = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 0)
                    $aDatos[$cont][$aLabelGrid[$aux]] = $cont;
                elseif ($aux == 5) {
                    if ($cont < $id) {
                        $ifu->AgregarCampoNumerico($cont . '_cantidad', 'Cantidad|LEFT', false, $aForm[$cont . '_cantidad'], 50, 40);
                        $ifu->AgregarComandoAlCambiarValor($cont . '_cantidad', 'cargar_update_cant(\'' . $cont . '\');');
                    } else {
                        $aux_ = $cont + 1;
                        $ifu->AgregarCampoNumerico($cont . '_cantidad', 'Cantidad|LEFT', false, $aForm[$aux_ . '_cantidad'], 50, 40);
                        $ifu->AgregarComandoAlCambiarValor($cont . '_cantidad', 'cargar_update_cant(\'' . $cont . '\');');
                    }
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $ifu->ObjetoHtml($cont . '_cantidad') . '</div>';
                } elseif ($aux == 6) {
                    if ($cont < $id) {
                        $ifu->AgregarCampoNumerico($cont . '_costo', '_costo', false, $aForm[$cont . '_costo'], 50, 60);
                        $ifu->AgregarComandoAlCambiarValor($cont . '_costo', 'cargar_update_cant(\'' . $cont . '\');');
                    } else {
                        $aux_ = $cont + 1;
                        $ifu->AgregarCampoNumerico($cont . '_costo', '_costo', false, $aForm[$aux_ . '_costo'], 50, 60);
                        if ($usua_cam_pcio == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_costo', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_costo', 'this.blur()');
                        }
                    }
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $ifu->ObjetoHtml($cont . '_costo') . '</div>';
                } elseif ($aux == 7) {
                    if ($cont < $id) {
                        $ifu->AgregarCampoNumerico($cont . '_iva', 'iva', false, $aForm[$cont . '_iva'], 50, 40);
                        if ($usua_cam_ivaf == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_iva', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_iva', 'this.blur()');
                        }
                    } else {
                        $aux_ = $cont + 1;
                        $ifu->AgregarCampoNumerico($cont . '_iva', 'Iva', false, $aForm[$aux_ . '_iva'], 50, 40);
                        if ($usua_cam_ivaf == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_iva', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_iva', 'this.blur()');
                        }
                    }
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $ifu->ObjetoHtml($cont . '_iva') . '</div>';
                } elseif ($aux == 8) {
                    if ($cont < $id) {
                        $ifu->AgregarCampoNumerico($cont . '_desc1', 'descuento', false, $aForm[$cont . '_desc1'], 50, 40);
                        if ($usua_cam_dscde == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_desc1', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_desc1', 'this.blur()');
                        }
                    } else {
                        $aux_ = $cont + 1;
                        $ifu->AgregarCampoNumerico($cont . '_desc1', 'descuento', false, $aForm[$aux_ . '_desc1'], 50, 40);
                        if ($usua_cam_dscde == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_desc1', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_desc1', 'this.blur()');
                        }
                    }
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $ifu->ObjetoHtml($cont . '_desc1') . '</div>';
                } elseif ($aux == 9) {
                    if ($cont < $id) {
                        $ifu->AgregarCampoNumerico($cont . '_desc2', 'descuento', false, $aForm[$cont . '_desc2'], 50, 40);
                        if ($usua_cam_dscde == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_desc2', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_desc2', 'this.blur()');
                        }
                    } else {
                        $aux_ = $cont + 1;
                        $ifu->AgregarCampoNumerico($cont . '_desc2', 'descuento', false, $aForm[$aux_ . '_desc2'], 50, 40);
                        if ($usua_cam_dscde == 'S') {
                            $ifu->AgregarComandoAlCambiarValor($cont . '_desc2', 'cargar_update_cant(\'' . $cont . '\');');
                        } else {
                            $ifu->AgregarComandoAlPonerEnfoque($cont . '_desc2', 'this.blur()');
                        }
                    }
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $ifu->ObjetoHtml($cont . '_desc2') . '</div>';
                } elseif ($aux == 14)
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
														title = "Presione aqui para Eliminar"
														style="cursor: hand !important; cursor: pointer !important;"
														onclick="javascript:elimina_detalle(' . $cont . ' );"
														alt="Eliminar"
														align="bottom"/>';
                else
                    $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
                $aux++;
            }
            $cont++;
        }


        $_SESSION['aDataGird'] = $aDatos;


        $sHtml = mostrar_grid();
    } else {
        unset($aDataGrid[0]);
        $_SESSION['aDataGird'] = $aDatos;
        $sHtml = "";
        $sHtml = $mostrar_prueba_grid;
    }


    $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
    $oReturn->script('totales();');
    return $oReturn;
}

/* * ********************************************************************* */
/* T O T A L       D E L      P A G O       D E L       P E D I D O     */
/* * ********************************************************************* */

function total_grid($descuento_general_tmp, $flete_tmp, $otro_tmp, $anticipo_tmp, $aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oCon = new Dbo;
    $oCon->DSN = $DSN;
    $oCon->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $usuario_informix = $_SESSION['U_USER_INFORMIX'];
    $aDataGrid = $_SESSION['aDataGird'];
    $contdata = count($aDataGrid);
    $sucursal = $aForm['sucursal'];
    $cod_prove = $aForm['cliente'];
    $cod_tran = $aForm['tran'];
    $contri = $aForm['contri_prove'];
    $array_otros = $_SESSION['U_OTROS'];

    ///echo "aaaa";exit;

    if ($contdata > 0) {

        $total_iva = 0;
        $total_sin_iva = 0;
        $pedf_iva = 0;
        $total = 0;
        $con_iva = 0;
        $sin_iva = 0;
        $x = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 5) {      //CANTIDAD
                    $var_cant = $x . '_cantidad';
                    $cant = $aForm[$var_cant];
                } elseif ($aux == 6) {     //COSTO
                    $var_cos = $x . '_costo';
                    $costo = $aForm[$var_cos];
                } elseif ($aux == 7) {     //IVA
                    $var_iva = $x . '_iva';
                    $iva = $aForm[$var_iva];
                } elseif ($aux == 8) {     //DESCUENTO 1
                    $var_desc1 = $x . '_desc1';
                    $descuento_1 = $aForm[$var_desc1];
                } elseif ($aux == 9) {     //DESCUENTO 2
                    $var_desc2 = $x . '_desc2';
                    $descuento_2 = $aForm[$var_desc2];
                } elseif ($aux == 10) {                                     //DESCUENTO GENERAL
                    $descuento_3 = $aVal;
                    $dsc1 = ($costo * $cant * $descuento_1) / 100;
                    $dsc2 = ((($costo * $cant) - $dsc1) * $descuento_2) / 100;
                    if ($descuento_3 > 0) {
                        // descto general
                        $dsc3 = ((($costo * $cant) - $dsc1 - $dsc2) * $descuento_3) / 100;
                        $total_fact_tmp = ((($costo * $cant) - ($dsc1 + $dsc2 + $dsc3)));
                        $tmp = ((($costo * $cant) - ($dsc1 + $dsc2)));
                    } else {
                        // sin descuento general
                        $total_fact_tmp = ((($costo * $cant) - ($dsc1 + $dsc2)));
                        $tmp = $total_fact_tmp;
                    }

                    $subtotal += round($tmp, 2);
                    $total_fac += round($total_fact_tmp, 2);
                    if ($iva > 0) {
                        //                                        $total_iva += round(((($total_fact_tmp*$iva)/100)),2);
                        $total_iva += (($total_fact_tmp * $iva) / 100);
                        $con_iva += round($total_fact_tmp, 2);
                    } else {
                        $sin_iva += round($total_fact_tmp, 2);
                    }
                }
                $aux++;
            }
            $x++;
        }

        //descuento general por usuario
        $sql_desc = "select usua_por_boni
                                from saeusua where
                                usua_cod_usua = $usuario_informix ";
        $desc_general = consulta_string($sql_desc, 'usua_por_boni', $oIfx, 0);

        // form total
        $fu->AgregarCampoNumerico('descuento_general', 'Descuento General|left', false, 0, 70, 2);
        $fu->AgregarComandoAlCambiarValor('descuento_general', 'cargar_descuento(' . $desc_general . ', ' . $total_fac . ', ' . $total_iva . ' )');
        $fu->AgregarCampoNumerico('descuento_valor', 'Descuento General Valor|left', false, 0, 70, 10);
        $fu->AgregarComandoAlPonerEnfoque('descuento_valor', 'this.blur()');

        $fu->AgregarCampoNumerico('anticipo', 'Anticipo|left', false, 0, 70, 10);
        $fu->AgregarCampoNumerico('iva_total', 'Iva|left', false, 0, 70, 10);
        $fu->AgregarComandoAlPonerEnfoque('iva', 'this.blur()');
        $fu->AgregarCampoNumerico('total_fac', 'Total|left', false, 0, 70, 10);
        $fu->AgregarComandoAlPonerEnfoque('total_fac', 'this.blur()');
        $fu->AgregarCampoNumerico('total_fac', 'Total|left', false, 0, 70, 10);
        $fu->AgregarComandoAlPonerEnfoque('total_fac', 'this.blur()');
        $fu->AgregarCampoNumerico('con_iva', 'Monto con Iva|left', false, 0, 70, 10);
        $fu->AgregarComandoAlPonerEnfoque('con_iva', 'this.blur()');
        $fu->AgregarCampoNumerico('sin_iva', 'Monto sin Iva|left', false, 0, 70, 10);
        $fu->AgregarComandoAlPonerEnfoque('sin_iva', 'this.blur()');

        // OTROS
        if (count($array_otros) > 0) {
            $html_txt = '';
            $txt = '';
            $total_otros = 0;
            foreach ($array_otros as $val) {
                $id_otro = $val[0];
                $det_otro = $val[1];
                $txt = $id_otro . '_OTRO';
                $val_txt = $aForm[$txt];
                if (empty($val_txt)) {
                    $val_txt = 0;
                }
                $fu->AgregarCampoNumerico($txt, $det_otro . '|left', false, $val_txt, 70, 10);
                $fu->AgregarComandoAlCambiarValor($txt, 'totales( )');
                $html_txt .= '<table cellspacing="2" width="100%" border="0">
                                            <tr>
                                                <td  bgcolor="#EBEBEB" class="fecha_grande">' . $fu->ObjetoHtmlLBL($txt) . '</td>
                                                <td  bgcolor="#EBEBEB" class="fecha_grande" align="right">' . $fu->ObjetoHtml($txt) . '</td>
                                            </tr>
                                     </table>';
                $total_otros += $val_txt;
            } // fin foreach
        } // fin otros

        $fu->cCampos["descuento_general"]->xValor = $descuento_general_tmp;
        $fu->cCampos["descuento_valor"]->xValor = round(($subtotal * $descuento_general_tmp / 100), 2);
        $fu->cCampos["anticipo"]->xValor = $anticipo_tmp;
        $fu->cCampos["total_fac"]->xValor = round($subtotal, 2);
        $fu->cCampos["con_iva"]->xValor = round($con_iva, 2);
        $fu->cCampos["sin_iva"]->xValor = round($sin_iva, 2);
        $total_fac_total = round((round($subtotal, 2) - round(($subtotal * $descuento_general_tmp / 100), 2)), 2);
        $fu->cCampos["iva_total"]->xValor = round($total_iva, 2);


        $empr_cod_pais = $_SESSION['U_PAIS_COD'];

        // IMPUESTOS POR PAIS
        $sql = "select p.impuesto, p.etiqueta, p.porcentaje from comercial.pais_etiq_imp p where
					p.pais_cod_pais = $empr_cod_pais ";
        unset($array_imp);
        if ($oCon->Query($sql)) {
            if ($oCon->NumFilas() > 0) {
                do {
                    $impuesto      = $oCon->f('impuesto');
                    $etiqueta     = $oCon->f('etiqueta');
                    $porcentaje = $oCon->f('porcentaje');
                    $array_imp[$impuesto] = $etiqueta;
                } while ($oCon->SiguienteRegistro());
            }
        }
        $oCon->Free();


        $sql_cod_mone = "select mone_cod_mone from 
            saemone, saepara
            where para_mon_def = mone_cod_mone
            and mone_cod_empr = $idempresa
            and para_cod_empr = $idempresa
            and para_cod_sucu = $sucursal
            ";
        $cod_mone_princ = consulta_string_func($sql_cod_mone, 'mone_cod_mone', $oIfx, '');



        $sql_mone_principal = "select * from saemone
            where mone_cod_empr = $idempresa
            and mone_cod_mone = $cod_mone_princ";

        if ($oIfx->Query($sql_mone_principal)) {
            if ($oIfx->NumFilas() > 0) {
                do {
                    $moneda_principal = $oIfx->f('mone_sgl_mone') . '' . $oIfx->f('mone_smb_mene');
                    $moneda_principal_ad = $oIfx->f('mone_sgl_mone') . '' . $oIfx->f('mone_smb_mene');
                } while ($oIfx->SiguienteRegistro());
            }
        }


        $sql_mone_secundaria = "select * from saemone
            where mone_cod_empr = $idempresa
            and mone_cod_mone <> $cod_mone_princ";

        if ($oIfx->Query($sql_mone_secundaria)) {
            if ($oIfx->NumFilas() > 0) {
                do {
                    $moneda_secundaria = $oIfx->f('mone_sgl_mone') . '' . $oIfx->f('mone_smb_mene');
                    $moneda_secundaria_ad = $oIfx->f('mone_sgl_mone') . '' . $oIfx->f('mone_smb_mene');
                } while ($oIfx->SiguienteRegistro());
            }
        }

        $moneda    = $aForm['moneda'];
        $sql       = "select pcon_mon_base from saepcon where pcon_cod_empr = $idempresa ";
        $mone_base = consulta_string_func($sql, 'pcon_mon_base', $oIfx, '');

        // -------------------------------------------------------------------------------------------------------------------------------------
        // Cambiamos la moneda principal y secundaria dependiendo de la moneda seleccionada
        // -------------------------------------------------------------------------------------------------------------------------------------
        if ($moneda == $mone_base) {
            $moneda_principal = $moneda_principal_ad;
            $moneda_secundaria = $moneda_secundaria_ad;
        } else {
            $moneda_principal = $moneda_secundaria_ad;
            $moneda_secundaria = $moneda_principal_ad;
        }
        // -------------------------------------------------------------------------------------------------------------------------------------
        // FIN Cambiamos la moneda principal y secundaria dependiendo de la moneda seleccionada
        // -------------------------------------------------------------------------------------------------------------------------------------



        $sHtml .= '<fieldset style="border:#FFFFFF 1px solid; padding:2px; text-align:center; width:98%;">';
        $sHtml .= '<table align="right" border="0"  class="table table-striped table-condensed" style="width: 80%; margin-bottom: 0px;">
                            <tr>
                                            <td  class="iniciativa"  height="25">MONTO CON ' . $array_imp['IVA'] . ':</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . $fu->ObjetoHtml('con_iva') . '</td>
                                            <td  class="fecha_grande" width="1%" ></td>
                                            <td  class="iniciativa"   height="25">DESCUENTO GRAL:</td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" align="right">' . $fu->ObjetoHtml('descuento_general') . '</td>
                                            <td  class="fecha_grande" align="right">%</td>
                                            <td  class="fecha_grande" width="5%" ></td>
                                            <td  class="iniciativa" height="25">SUMAN:</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . $fu->ObjetoHtml('total_fac') . '</td>
                                            <td  class="fecha_grande" align="right"></td>
                            </tr>
                            <tr>
                                            <td  class="iniciativa"  height="25">MONTO SIN ' . $array_imp['IVA'] . ':</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . $fu->ObjetoHtml('sin_iva') . '</td>
                                            <td  class="fecha_grande" width="1%" ></td>

                                            <td  class="iniciativa"  height="25">DSCTO GRAL (VALOR):</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . $fu->ObjetoHtml('descuento_valor') . '</td>
                                            <td  class="fecha_grande" align="right"></td>

                                            <td  class="fecha_grande" width="5%"></td>

                                            <td  class="iniciativa" height="25">DSCTO GRAL (VALOR):</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . round(($subtotal * $descuento_general_tmp / 100), 2) . '</td>
                                            <td  class="fecha_grande" align="right"></td>
                            </tr>
                            <tr>
                                            <td  class="iniciativa"  height="25"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" width="1%" ></td>

                                            <td  class="iniciativa"  colspan="3" rowspan="4" valign="top" >' . $html_txt . '</td>

                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" width="5%"></td>
                                            <td  class="iniciativa"   height="25">SUBTOTAL:</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . $total_fac_total . '</td>
                                            <td  class="fecha_grande" align="right"></td>
                            </tr>
                            <tr>
                                            <td  class="iniciativa"  height="25"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" width="1%" ></td>
                                            <td  class="fecha_grande"></td>
                                            <td  class="fecha_grande"></td>

                                            <td  class="iniciativa"  height="25">' . $array_imp['IVA'] . ':</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . $fu->ObjetoHtml('iva_total') . '</td>
                                            <td  class="fecha_grande" align="right"></td>
                            </tr>
                            <tr>
                                            <td  class="iniciativa"  height="25"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" width="1%"></td>
                                            <td  class="fecha_grande"></td>
                                            <td  class="fecha_grande"></td>
                                            <td  class="iniciativa"  height="25">OTROS VALORES:</td>
                                            <td  class="fecha_grande" align="right">' . $moneda_principal . '</td>
                                            <td  class="fecha_grande" align="right">' . round($total_otros, 2) . '</td>
                                            <td  class="fecha_grande" align="right"></td>
                            </tr>
                            <tr>
                                            <td  class="fecha_grande"></td>
                                            <td  class="iniciativa" height="25"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande" align="right" width="1%"></td>
                                            <td  class="fecha_grande" align="right"></td>
                                            <td  class="fecha_grande"></td>
                                            <td  class="total_fact"  height="25">TOTAL:</td>
                                            <td  class="total_fact" align="right">' . $moneda_principal . '</td>
                                            <td  class="total_fact" align="right">' . round(($total_fac_total + $total_iva + $total_otros), 2) . '</td>
                                            <td  class="total_fact" align="right"></td>
                            </tr>';
        $sHtml .= '</table></fieldset>';

        // RETENCION FORM
        // TIDU
        $sql = "select  defi_cod_tidu  from saedefi where
                            defi_cod_empr = $idempresa and
                            defi_cod_sucu = $sucursal and
                            defi_cod_tran = '$cod_tran' ";
        $tidu = consulta_string($sql, 'defi_cod_tidu', $oIfx, '');

        $anio = substr($aForm['fecha_pedido'], 0, 4);
        $idprdo = (substr($aForm['fecha_pedido'], 5, 2)) * 1;
        $fecha_ejer = $anio . '/12/31';
        $sql = "select ejer_cod_ejer from saeejer where ejer_fec_finl = '$fecha_ejer' and ejer_cod_empr = $idempresa ";
        $idejer = consulta_string($sql, 'ejer_cod_ejer', $oIfx, 1);

        $sql = "select  d.defi_cod_trtc, d.defi_cod_retiva,
                            ( select  tret_porct from saetret where
                                    tret_cod_empr = $idempresa and
                                    tret_cod = d.defi_cod_trtc  ) as por_ret,
                            ( select  tret_porct from saetret where
                                    tret_cod_empr = $idempresa and
                                    tret_cod = d.defi_cod_retiva  ) as por_iva,
                            ( select  tret_cta_cre from saetret where
                                    tret_cod_empr = $idempresa and
                                    tret_cod = d.defi_cod_trtc  ) as cuen_ret,
                            ( select  tret_cta_cre  from saetret where
                                    tret_cod_empr = $idempresa and
                                    tret_cod = d.defi_cod_retiva  ) as cuen_iva,
                            ( select   secu_ret_fuen  from saesecu where
                                    secu_cod_ejer = $idejer and
                                    secu_num_prdo = $idprdo and
                                    secu_cod_modu = 10 and
                                    secu_cod_tidu = '$tidu' and
                                    secu_cod_empr = $idempresa and
                                    secu_cod_sucu = $sucursal ) as secu_ret
                            from saetran t, saedefi d  where
                            t.tran_cod_tran = d.defi_cod_tran and
                            t.tran_cod_empr = $idempresa and
                            t.tran_cod_sucu = $sucursal and
                            t.tran_cod_modu = 10 and
                            d.defi_cod_empr = $idempresa  and
                            d.defi_tip_defi = '0' and
                            t.tran_cod_tran = '$cod_tran' and
                            d.defi_cod_modu = 10 order by 2 ";
        //$oReturn->alert($sql);
        if ($oIfx->Query($sql)) {
            if ($oIfx->NumFilas() > 0) {
                do {
                    $cod_ret       = $oIfx->f('defi_cod_trtc');
                    $cod_ret_porc = $oIfx->f('por_ret');
                    $cuen_ret = $oIfx->f('cuen_ret');
                    $cod_ret_iva = $oIfx->f('defi_cod_retiva');
                    $cod_ret_iva_porc = $oIfx->f('por_iva');
                    $cuen_iva = $oIfx->f('cuen_iva');
                    $secu_ret = $oIfx->f('secu_ret');
                } while ($oIfx->SiguienteRegistro());
            }
        }

        $ret_form = $aForm['ret_num'];

        $sql = "select retp_sec_retp from saeretp where
					retp_cod_empr =  $idempresa and
					retp_cod_sucu =  $sucursal and
					retp_act_retp = '1' 
					-- and retp_elec_sn  = 'S' ";
        $secu_ret = consulta_string($sql, 'retp_sec_retp', $oIfx, 0);
        $secu_ret = secuencial(2, '', $secu_ret, 9);



        unset($_SESSION['aDataGirdRete']);
        $aDataGrid_ret = $_SESSION['aDataGirdRete'];
        $aLabelGrid_ret = array('Id', 'Codigo Sri', 'Porcentaje', 'Base Imponible', 'Retencion', 'No Retencion', 'Cta Contable', 'Eliminar');
        unset($array_rete);
        if ($contri == 'N') {
            //$oReturn->alert('1');
            $cont = 0;
            if (!empty($cod_ret)) {
                $contri = 'NO';
                $ret_val = round(((($flete_tmp + round($con_iva, 2) + round($sin_iva, 2) + $otro_tmp) * $cod_ret_porc) / 100), 2);
                $fu->AgregarCampoNumerico($cont . '_retencion', 'Retencion|left', true, $ret_form, 70, 10);
                $aDataGrid_ret[$cont][$aLabelGrid_ret[0]] = floatval($cont);
                $aDataGrid_ret[$cont][$aLabelGrid_ret[1]] = $cod_ret;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[2]] = $cod_ret_porc;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[3]] = ($flete_tmp + round($con_iva, 2) + round($sin_iva, 2) + $otro_tmp);
                //$aDataGrid_ret[$cont][$aLabelGrid_ret[4]] = round((($flete_tmp + round($con_iva, 2) + round($sin_iva, 2) + $otro_tmp - round(($subtotal * $descuento_general_tmp / 100), 2)) * ($cod_ret_porc / 100)), 2);  // valor retencion;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[4]] = $ret_val; // valor retencion;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[5]] = $fu->ObjetoHtml($cont . '_retencion'); //retencion;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[6]] = $cuen_ret;            // cuenta;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[7]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																								onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
																								onMouseOut="javascript:nd(); return true;"
																								title = "Presione aqui para Eliminar"
																								style="cursor: hand !important; cursor: pointer !important;"
																								onclick="javascript:xajax_elimina_detalle_ret(' . $cont . ');"
																								alt="Eliminar"
																								align="bottom" />';
            }


            if (!empty($cod_ret_iva)) {
                $fu->AgregarCampoNumerico(($cont + 1) . '_retencion', 'Retencion|left', true, $ret_form, 70, 10);
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[0]] = floatval($cont);
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[1]] = $cod_ret_iva;
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[2]] = $cod_ret_iva_porc;
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[3]] = round($total_iva, 2);
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[4]] = round((round($total_iva, 2) * ($cod_ret_iva_porc / 100)), 2);  // valor retencion;
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[5]] = $fu->ObjetoHtml(($cont + 1) . '_retencion'); //retencion;
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[6]] = $cuen_iva;            // cuenta;
                $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[7]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																								onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
																								onMouseOut="javascript:nd(); return true;"
																								title = "Presione aqui para Eliminar"
																								style="cursor: hand !important; cursor: pointer !important;"
																								onclick="javascript:xajax_elimina_detalle_ret(' . ($cont + 1) . ');"
																								alt="Eliminar"
																								align="bottom" />';
            }
        } elseif ($contri == 'S') {
            //	$oReturn->alert('2');
            $cont = 0;

            if (!empty($cod_ret)) {
                $fu->AgregarCampoNumerico($cont . '_retencion', 'Retencion|left', true, $ret_form, 70, 10);
                $aDataGrid_ret[$cont][$aLabelGrid_ret[0]] = floatval($cont);
                $aDataGrid_ret[$cont][$aLabelGrid_ret[1]] = $cod_ret;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[2]] = $cod_ret_porc;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[3]] = ($flete_tmp + round($con_iva, 2) + round($sin_iva, 2) + $otro_tmp);
                $aDataGrid_ret[$cont][$aLabelGrid_ret[4]] = round((($flete_tmp + round($con_iva, 2) + round($sin_iva, 2) + $otro_tmp - round(($subtotal * $descuento_general_tmp / 100), 2)) * ($cod_ret_porc / 100)), 2);  // valor retencion;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[5]] = $fu->ObjetoHtml($cont . '_retencion'); //retencion;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[6]] = $cuen_ret;            // cuenta;
                $aDataGrid_ret[$cont][$aLabelGrid_ret[7]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																		onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
																		onMouseOut="javascript:nd(); return true;"
																		title = "Presione aqui para Eliminar"
																		style="cursor: hand !important; cursor: pointer !important;"
																		onclick="javascript:xajax_elimina_detalle_ret(' . $cont . ');"
																		alt="Eliminar"
																		align="bottom" />';
            }

            // EMPRESA ES CONTRI ESPECIAL
            $sql = "select  empr_tip_empr  from saeempr where empr_cod_empr = $idempresa ";
            $empr_contri = consulta_string($sql, 'empr_tip_empr', $oIfx, 'N');

            if ($empr_contri == 'S') {
                $sql = "select tret_porct,  tret_cta_cre, tret_cod 
								from saetret where 
								tret_cod_empr = $idempresa and 
								tret_contr_esp  = 'S'  ";
                if ($oIfx->Query($sql)) {
                    if ($oIfx->NumFilas() > 0) {
                        do {
                            $cod_ret_iva = $oIfx->f('tret_cod');
                            $cod_ret_iva_porc = $oIfx->f('tret_porct');
                            $cuen_iva = $oIfx->f('tret_cta_cre');
                        } while ($oIfx->SiguienteRegistro());
                    }
                }

                if (!empty($cod_ret_iva)) {
                    $fu->AgregarCampoNumerico(($cont + 1) . '_retencion', 'Retencion|left', true, $ret_form, 70, 10);
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[0]] = floatval($cont);
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[1]] = $cod_ret_iva;
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[2]] = $cod_ret_iva_porc;
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[3]] = round($total_iva, 2);
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[4]] = round((round($total_iva, 2) * ($cod_ret_iva_porc / 100)), 2);  // valor retencion;
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[5]] = $fu->ObjetoHtml(($cont + 1) . '_retencion'); //retencion;
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[6]] = $cuen_iva;            // cuenta;
                    $aDataGrid_ret[$cont + 1][$aLabelGrid_ret[7]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																				onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
																				onMouseOut="javascript:nd(); return true;"
																				title = "Presione aqui para Eliminar"
																				style="cursor: hand !important; cursor: pointer !important;"
																				onclick="javascript:xajax_elimina_detalle_ret(' . ($cont + 1) . ');"
																				alt="Eliminar"
																				align="bottom" />';
                } // fin if
            } // fin s

        }
        $html_rete = '<span class="total_fact" >EL PROVEEDOR ' . $contri . ' ES CONTRIBUYENTE ESPECIAL</span>';
        if (count($aDataGrid_ret) > 0) {
            $_SESSION['aDataGirdRete'] = $aDataGrid_ret;
            $sHtmlRete = mostrar_grid_ret();
        }

        $oReturn->assign("divFormularioDetalleRET", "innerHTML", $sHtmlRete);
    } else {
        $sHtml = "";
    }

    $oReturn->assign("divTotal", "innerHTML", $sHtml);
    $oReturn->assign("total_fact_fp", "value", round(($total_fac + $total_iva + $total_otros + $ice_total), 2));
    $oReturn->assign("valor", "value", round(($total_fac + $total_iva + $total_otros + $ice_total), 2));
    $oReturn->assign("divFormularioCabeceraRET", "innerHTML", $html_rete);
    return $oReturn;
}



function agrega_modifica_grid_ret($nTipo = 0, $aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $aDataGrid_ret = $_SESSION['aDataGirdRete'];
    $aLabelGrid_ret = array('Id', 'Codigo Sri', 'Porcentaje', 'Base Imponible', 'Retencion', 'No Retencion', 'Cta Contable', 'Eliminar');
    $oReturn = new xajaxResponse();

    $idempresa  = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $decimal = 6;

    $cod_ret      = $aForm['cod_ret'];
    $cod_ret_porc = $aForm['ret_porc'];
    $base_ret     = $aForm['ret_base'];
    $secu_ret     = $aForm['ret_num'];

    $sql = "select  tret_cta_cre from saetret where
				tret_cod_empr = $idempresa and
				tret_cod      = '$cod_ret' ";
    $cuen_ret = consulta_string($sql, 'tret_cta_cre', $oIfx, 0);

    if ($nTipo == 0) {

        //GUARDA LOS DATOS DEL DETALLE
        $cont = count($aDataGrid_ret);
        $fu->AgregarCampoNumerico($cont . '_retencion', 'Retencion|left', true, $secu_ret, 70, 10);
        $aDataGrid_ret[$cont][$aLabelGrid_ret[0]] = floatval($cont);
        $aDataGrid_ret[$cont][$aLabelGrid_ret[1]] = $cod_ret;
        $aDataGrid_ret[$cont][$aLabelGrid_ret[2]] = $cod_ret_porc;
        $aDataGrid_ret[$cont][$aLabelGrid_ret[3]] = $base_ret;
        $aDataGrid_ret[$cont][$aLabelGrid_ret[4]] = round(($base_ret * $cod_ret_porc / 100), 2);
        $aDataGrid_ret[$cont][$aLabelGrid_ret[5]] = $fu->ObjetoHtml($cont . '_retencion'); //retencion;
        $aDataGrid_ret[$cont][$aLabelGrid_ret[6]] = $cuen_ret;            // cuenta;
        $aDataGrid_ret[$cont][$aLabelGrid_ret[7]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																						onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
																						onMouseOut="javascript:nd(); return true;"
																						title = "Presione aqui para Eliminar"
																						style="cursor: hand !important; cursor: pointer !important;"
																						onclick="javascript:xajax_elimina_detalle_ret(' . $cont . ');"
																						alt="Eliminar"
																						align="bottom" />';
    }

    $_SESSION['aDataGirdRete'] = $aDataGrid_ret;
    $sHtml = mostrar_grid_ret();
    $oReturn->assign("divFormularioDetalleRET", "innerHTML", $sHtml);

    return $oReturn;
}




function mostrar_grid_ret()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa = $_SESSION['U_EMPRESA'];
    $aDataGrid = $_SESSION['aDataGirdRete'];
    $aLabelGrid = array('Id', 'Codigo Sri', 'Porcentaje', 'Base Imponible', 'Retencion', 'No Retencion', 'Cta Contable', 'Eliminar');

    $cont = 0;
    foreach ($aDataGrid as $aValues) {
        $aux = 0;
        foreach ($aValues as $aVal) {
            if ($aux == 0)
                $aDatos[$cont][$aLabelGrid[$aux]] = $cont + 1;
            elseif ($aux == 1) {
                // NOMBRE RETENCION
                $sql = "select tret_det_ret from saetret where
                                            tret_cod_empr = $idempresa and
                                            tret_cod =  '$aVal' ";
                $ret = consulta_string($sql, 'tret_det_ret', $oIfx, '');
                $aDatos[$cont][$aLabelGrid[$aux]] = $ret;
            } elseif ($aux == 2) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 3) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 4) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 5) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 6) {
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 7)
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="center">
                                                                        <img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                        title = "Presione aqui para Eliminar"
                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                        onclick="javascript:xajax_elimina_detalle_ret(' . $cont . ');"
                                                                        alt="Eliminar"
                                                                        align="bottom" />
                                                                    </div>';
            else
                $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
            $aux++;
        }
        $cont++;
    }
    return genera_grid_ret($aDatos, $aLabelGrid, 'Retencion', 68);
}

function elimina_detalle_ret($id = null)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oReturn = new xajaxResponse();

    $aLabelGrid = array('Id', 'Codigo Sri', 'Porcentaje', 'Base Imponible', 'Retencion', 'No Retencion', 'Cta Contable', 'Eliminar');

    $aDataGrid = $_SESSION['aDataGirdRete'];
    $contador = count($aDataGrid);

    if ($contador > 1) {

        unset($aDataGrid[$id]);
        $aDataGrid = array_values($aDataGrid);
        $cont = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 0)
                    $aDatos[$cont][$aLabelGrid[$aux]] = $cont;
                elseif ($aux == 7)
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                                        title = "Presione aqui para Eliminar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="javascript:xajax_elimina_detalle_ret(' . $cont . ');"
                                                                                        alt="Eliminar"
                                                                                        align="bottom" />';
                else
                    $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
                $aux++;
            }
            $cont++;
        }
        $_SESSION['aDataGirdRete'] = $aDatos;


        $sHtml = mostrar_grid_ret();
    } else {
        unset($aDataGrid[0]);
        $_SESSION['aDataGirdRete'] = $aDatos;
        $sHtml = "";
        $sHtml = $mostrar_prueba_grid;
    }


    $oReturn->assign("divFormularioDetalleRET", "innerHTML", $sHtml);
    return $oReturn;
}

// detalle de la forma de pago
function formulario_detalle_fp($sAccion = 'nuevo', $sucursal = '', $aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    // echo('dentro de ');
    // exit;

    $usuario_informix = $_SESSION['U_USER_INFORMIX'];
    $idempresa = $_SESSION['U_EMPRESA'];
    $tipo = $aForm['tipo_fp_tmp'];
    $id_fp = $aForm['forma_pago_prove'];


    //tipo forma de pago
    $sql = "select count(*) as contador from saefpag where
                    fpag_cod_empr = $idempresa and
                    fpag_cod_sucu = $sucursal and
                    fpag_cod_fpag = '$id_fp' and
                    fpag_det_fpag = 'SI' ";

    // echo($sql);
    // exit;
    $contador = consulta_string($sql, 'contador', $oIfx, 0);

    //        $oReturn->alert($contador);
    if ($contador > 0) {    // cheque al dia o remesa
        switch ($sAccion) {
            case 'nuevo':
                // Cabecera de Forma de Pago
                if ($tipo == 'CHE' || $tipo == 'S') {
                    $fu->AgregarCampoTexto('cuenta', 'No- Cuenta|left', true, '', 140, 180);
                    $fu->AgregarCampoTexto('numero_cheque', 'Numero Cheque|left', true, '', 140, 30);
                    $ifu->AgregarCampoTexto('banco', 'Banco|left', true, '', 140, 180);
                    $fu->AgregarCampoTexto('girador', 'Girador|left', true, '', 140, 180);
                } elseif ($tipo == 'TAR') {
                    $fu->AgregarCampoTexto('cuenta', 'No- Tarjeta|left', true, '', 140, 180);
                    $fu->AgregarCampoTexto('numero_cheque', 'Numero Voucher|left', true, '', 140, 30);
                    $ifu->AgregarCampoTexto('banco', 'Tarjeta Cliente|left', true, '', 140, 180);
                    $fu->AgregarCampoTexto('girador', 'Autorizacion|left', true, '', 140, 180);
                }
                break;
        }


        $sHtml .= '<fieldset style="border:#999999 1px solid; padding:2px; text-align:center; width:95%;">';
        $sHtml .= '<table align="center" cellpadding="0" cellspacing="2" width="100%" border="0">
                           <tr><th colspan="4" align="center" class="diagrama">DETALLE FORMAS DE PAGO ONLINE</th></tr>';
        $sHtml .= '<tr>
                                    <td class="labelFrm">' . $fu->ObjetoHtmlLBL('cuenta') . '</td>
                                    <td>' . $fu->ObjetoHtml('cuenta') . '</td>
                                     <td class="labelFrm">' . $fu->ObjetoHtmlLBL('numero_cheque') . '</td>
                                    <td>' . $fu->ObjetoHtml('numero_cheque') . '</td>
                           </tr>';
        $sHtml .= '<tr>
                                    <td class="labelFrm">' . $ifu->ObjetoHtmlLBL('banco') . '</td>
                                    <td>' . $ifu->ObjetoHtml('banco') . '</td>
                                    <td class="labelFrm">' . $fu->ObjetoHtmlLBL('girador') . '</td>
                                    <td>' . $fu->ObjetoHtml('girador') . '</td>
                           </tr>';
        $sHtml .= '<tr>
                                    <td colspan="4" align="center">
                                            <input type="button" value="A&ntilde;adir Detalle"
                                                    onClick="javascript:anadir_forma_pago()"
                                                    id="forma_pago" class="BotonFormulario"
                                                    onMouseOver="javascript:this.className=\'' . BotonFormularioActivo . '\';"
                                                    onMouseOut="javascript:this.className=\'' . BotonFormulario . '\';"
                                                    style="width:100px;  height:25px"/>
                                    </td>
                            </tr';


        $sHtml .= '</table></fieldset>';
        $oReturn->assign("divFormularioDetalleFP_DET", "innerHTML", $sHtml);
    } else {
        $oReturn->script('anadir_forma_pago();');
    }
    return $oReturn;
}

// ocultar detalle forma pago
function ocultar_detalle_fp()
{
    //Definicione
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oReturn = new xajaxResponse();
    $html = "";
    $oReturn->assign("divFormularioDetalleFP_DET", "innerHTML", $html);

    return $oReturn;
}

// grid de la forma de pago
function agrega_modifica_grid_fp($nTipo = 0, $secuencial = '', $aForm = '', $id = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $aDataGrid_FP = $_SESSION['aDataGird_Pago'];



    $aLabelGrid = array('Id', 'Fecha', 'No. Dias', 'Fecha Final', 'Forma Pago', 'Porcentaje', 'Valor', 'Cuenta', 'Cheque', 'Banco', 'Girador', 'Eliminar');
    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $sucursal = $aForm['sucursal'];

    // total de la pedido
    $total = $aForm['total_fact_fp'];
    $porcentaje = $aForm['porcentaje'];
    if (empty($porcentaje) || $porcentaje == 0) {
        $valor = $aForm['valor'];
        $porcentaje = round((($valor * 100) / $total), 2);
    } else {
        $valor = round((($total * $porcentaje) / 100), 2);
    }

    if ($nTipo == 0) {

        //GUARDA LOS DATOS DEL DETALLE
        $cont = count($aDataGrid_FP);

        $aDataGrid_FP[$cont][$aLabelGrid[0]] = floatval($cont);
        $aDataGrid_FP[$cont][$aLabelGrid[1]] = $aForm['fecha_inicio'];
        $aDataGrid_FP[$cont][$aLabelGrid[2]] = $aForm['dias_fp'];
        $aDataGrid_FP[$cont][$aLabelGrid[3]] = $aForm['fecha_final'];
        $aDataGrid_FP[$cont][$aLabelGrid[4]] = $aForm['forma_pago_prove'];
        $aDataGrid_FP[$cont][$aLabelGrid[5]] = $porcentaje;
        $aDataGrid_FP[$cont][$aLabelGrid[6]] = $valor;
        $aDataGrid_FP[$cont][$aLabelGrid[7]] = $aForm['cuenta'];
        $aDataGrid_FP[$cont][$aLabelGrid[8]] = $aForm['numero_cheque'];
        $aDataGrid_FP[$cont][$aLabelGrid[9]] = $aForm['banco'];
        $aDataGrid_FP[$cont][$aLabelGrid[10]] = $aForm['girador'];
        $aDataGrid_FP[$cont][$aLabelGrid[11]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                            onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
                                                            onMouseOut="javascript:nd(); return true;"
                                                            title = "Presione aqui para Eliminar"
                                                            style="cursor: hand !important; cursor: pointer !important;"
                                                            onclick="javascript:xajax_elimina_detalle_fp(' . $cont . ');"
                                                            alt="Eliminar"
                                                            align="bottom" />';
    }
    $_SESSION['aDataGird_Pago'] = $aDataGrid_FP;
    $sHtml = mostrar_grid_fp();
    $oReturn->assign("divFormularioDetalle_FP", "innerHTML", $sHtml);

    $oReturn->script('totales_fp();');
    $oReturn->script('limpiar_fp();');
    return $oReturn;
}

function mostrar_grid_fp()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa = $_SESSION['U_EMPRESA'];
    $aDataGrid = $_SESSION['aDataGird_Pago'];
    $aLabelGrid = array('Id', 'Fecha', 'No. Dias', 'Fecha Final', 'Forma Pago', 'Porcentaje', 'Valor', 'Cuenta', 'Cheque', 'Banco', 'Girador', 'Eliminar');

    $cont = 0;
    foreach ($aDataGrid as $aValues) {
        $aux = 0;
        foreach ($aValues as $aVal) {
            if ($aux == 0)
                $aDatos[$cont][$aLabelGrid[$aux]] = $cont + 1;
            elseif ($aux == 2) {
                // dias
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 4) {
                //forma de pago
                $sql = "select fpag_des_fpag from saefpag where
                                            fpag_cod_empr =  $idempresa and
                                            fpag_cod_fpag = '$aVal' ";
                $forma_pago = consulta_string($sql, 'fpag_des_fpag', $oIfx, '');
                $aDatos[$cont][$aLabelGrid[$aux]] = $forma_pago;
            } elseif ($aux == 5) {
                //porcentaje
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . ' %</div>';
            } elseif ($aux == 6) {
                // valor
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
            } elseif ($aux == 11)
                $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="center">
                                                                        <img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                        title = "Presione aqui para Eliminar"
                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                        onclick="javascript:xajax_elimina_detalle_fp(' . $cont . ');"
                                                                        alt="Eliminar"
                                                                        align="bottom" />
                                                                    </div>';
            else
                $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
            $aux++;
        }
        $cont++;
    }
    return genera_grid_detalle_fp($aDatos, $aLabelGrid, '', 50);
}

function elimina_detalle_fp($id = null)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oReturn = new xajaxResponse();

    $aLabelGrid = array('Id', 'Fecha', 'No. Dias', 'Fecha Final', 'Forma Pago', 'Porcentaje', 'Valor', 'Cuenta', 'Cheque', 'Banco', 'Girador', 'Eliminar');
    $aDataGrid = $_SESSION['aDataGird_Pago'];

    $contador = count($aDataGrid);

    if ($contador > 1) {

        unset($aDataGrid[$id]);
        $aDataGrid = array_values($aDataGrid);
        $cont = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 0)
                    $aDatos[$cont][$aLabelGrid[$aux]] = $cont;
                elseif ($aux == 11)
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                                                title = "Presione aqui para Modificar"
                                                                                                style="cursor: hand !important; cursor: pointer !important;"
                                                                                                alt="Modificar"
                                                                                                align="bottom" />';
                else
                    $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
                $aux++;
            }
            $cont++;
        }
        $_SESSION['aDataGird_Pago'] = $aDatos;

        $sHtml = mostrar_grid_fp();
    } else {
        unset($aDataGrid[0]);
        $_SESSION['aDataGird_Pago'] = $aDatos;
        $sHtml = "";
        $sHtml = $mostrar_prueba_grid;
    }


    $oReturn->assign("divFormularioDetalle_FP", "innerHTML", $sHtml);
    $oReturn->script('totales_fp();');
    return $oReturn;
}

// guardar formas de pago
function guardar_forma_pago($sucursal = '', $cliente = '', $secuencial = '', $aForm = '')
{
    //Definiciones
    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oReturn = new xajaxResponse();

    /*     * ****************************************** */
    /* E M P R E S A     I N F O R M I X         */
    /*     * ****************************************** */
    $empresa = $_SESSION['U_EMPRESA'];
    //Cambia de minusculas a mayusculas
    $nombre_empresa = strtr(strtoupper($empresa), "���������������������������", "���������������������������");
    //Obtener el id de la empresa desde Informix
    $sql = 'SELECT * FROM SAEEMPR WHERE EMPR_COD_EMPR = ?';
    $data = array($empresa);
    if ($oIfx->Query($sql, $data)) {
        do {
            $idempresa = $oIfx->f('empr_cod_empr');
        } while ($oIfx->SiguienteRegistro());
    }
    $oIfx->Free();

    $aDataGrid = $_SESSION['aDataGird_Pago'];
    $contdata = count($aDataGrid);
    // total de la pedido
    $sql = "select sum(COALESCE(pedf_tot_fact,0) + COALESCE(pedf_iva,0) + COALESCE( pedf_fle_fact,0) +
                                    COALESCE( pedf_otr_fact,0) -  COALESCE( pedf_dsg_valo,0) + COALESCE(pedf_ice,0) ) as total from saepedf  where
                                    pedf_num_preimp = '$secuencial' and
                                    pedf_cod_empr = $idempresa and
                                    pedf_cod_sucu = $sucursal ";
    $total = consulta_string($sql, 'total', $oIfx, 0);
    $fp_total = $aForm['total_fp'];

    if ($contdata > 0) {
        if ($total == $fp_total) {

            // TRANSACCIONALIDAD
            try {
                // commit
                $oIfx->QueryT('BEGIN WORK;');

                // transaccion de informix
                // fecha ifx
                $fecha_servidor = date("Y-m-d");
                // A N I O
                $anio = date("Y");
                $fecha_ejer = $anio . '/12/31';
                // E J E R C I C I O     D E     I N F O R M I X
                $sql = "select ejer_cod_ejer from saeejer where ejer_fec_finl = '$fecha_ejer' and ejer_cod_empr = $idempresa ";
                $idejer = consulta($sql, 'ejer_cod_ejer', $oIfx);

                // M E S
                $idprdo = date("m");

                // U S U A R I O       I N F O  R M I X
                $usuario_informix = $_SESSION['U_USER_INFORMIX'];

                // O B T E N E R     M O N E D A      D E S D E      I N F O R M I X
                $sql_moneda = "select pcon_mon_base from saepcon where pcon_cod_empr = $idempresa ";
                $moneda = consulta($sql_moneda, 'pcon_mon_base', $oIfx);

                // O B T E N E R     T C A M B I O      D E S D E      I N F O R M I X
                $sql_tcambio = "select tcam_fec_tcam, tcam_cod_tcam, tcam_val_tcam from saetcam where
                                                    tcam_cod_mone = $moneda and
                                                    mone_cod_empr = $idempresa and
                                                    tcam_fec_tcam = (select max(tcam_fec_tcam) from saetcam where
                                                                            tcam_cod_mone = $moneda and
                                                                            tcam_fec_tcam <= '$fecha_servidor' and
                                                                            mone_cod_empr = $idempresa) ";
                if ($oIfx->Query($sql_tcambio)) {
                    if ($oIfx->NumFilas() > 0) {
                        $tcambio = $oIfx->f('tcam_cod_tcam');
                        $val_tcambio = $oIfx->f('tcam_val_tcam');
                    } else {
                        $tcambio = 0;
                        $val_tcambio = 0;
                    }
                }
                $oIfx->Free();

                // codigo d pedido
                $sql = "select pedf_cod_pedf from saepedf where
                                        pedf_num_preimp = '$secuencial' and
                                        pedf_cod_empr = $idempresa and
                                        pedf_cod_sucu = $sucursal";
                $pedf_cod_pedf = consulta_string($sql, 'pedf_cod_pedf', $oIfx, 0);

                // transaccion
                $sql = "SELECT saepara.para_mail_cupo,saepara.para_act_impr,saepara.para_nom_impr,
                                        saepara.para_for_desp,saepara.para_fact_preimp,  para_fac_cxc FROM saepara
                                        WHERE ( saepara.para_cod_empr = $idempresa ) AND
                                        ( saepara.para_cod_sucu = $sucursal ) ";
                $tran = consulta($sql, 'para_fac_cxc', $oIfx);

                // ESTAB
                $sql_estab = "SELECT aufa_nse_fact,aufa_nau_fact,aufa_ffi_fact FROM saeaufa
                                            WHERE aufa_cod_empr = $idempresa and
                                            aufa_cod_sucu = $sucursal and
                                            aufa_est_fact = 'A' and
                                            aufa_ffi_fact >= '$fecha_servidor' and
                                            aufa_fin_fact <= '$fecha_servidor' ";
                $estab = consulta($sql_estab, 'aufa_nse_fact', $oIfx);

                // ingreso a la saefxpx

                foreach ($aDataGrid as $aValues) {
                    $aux = 0;
                    foreach ($aValues as $aVal) {
                        if ($aux == 0) {
                            $id = $aVal;
                        } elseif ($aux == 1) {
                            $fecha_inicio = $aVal;      //fecha inicio
                        } elseif ($aux == 2) {
                            $dias = $aVal;                              //no.- dias
                        } elseif ($aux == 3) {
                            $fecha_fin = ($aVal);         // fecha final
                        } elseif ($aux == 4) {
                            $forma_pago = $aVal;                        // forma d pago
                        } elseif ($aux == 5) {
                            $porcentaje = $aVal;                        // porcentaje
                        } elseif ($aux == 6) {
                            $valor = $aVal;                             // valor
                        } elseif ($aux == 7) {
                            $cuenta = $aVal;                            // cuenta banco
                        } elseif ($aux == 8) {
                            $cheque = $aVal;                            // numero de cheue
                        } elseif ($aux == 9) {
                            $banco = $aVal;                             // banco
                        } elseif ($aux == 10) {
                            $girador = $aVal;                           // girador
                            // cuenta de la fp
                            $sql = "select fpag_cod_cuen, fpag_cod_clpv, fpag_cot_fpag from saefpag where
                                                                fpag_cod_empr = $idempresa and
                                                                fpag_cod_sucu = $sucursal and
                                                                fpag_cod_fpag = $forma_pago ";
                            $cuen_cod_cuen = consulta_string($sql, 'fpag_cod_cuen', $oIfx, '');
                            $clpv_tar = consulta_string($sql, 'fpag_cod_clpv', $oIfx, '');

                            // fpag cot
                            $fpag_cot = consulta_string($sql, 'fpag_cot_fpag', $oIfx, '');

                            // saefxpf
                            $sql_fxfp = "insert into saepxfp(pxfp_cod_pxfp,    pxfp_cod_sucu,     pxfp_cod_empr,
                                                                                     pxfp_cod_ejer,    pxfp_num_prdo,     pxfp_cod_fact,
                                                                                     pxfp_cod_fpag,    pxfp_cod_cuen,     pxfp_num_dias,
                                                                                     pxfp_poc_pxfp,    pxfp_val_pxfp,     pxfp_fec_pxfp,
                                                                                     pxfp_fec_fin,     pxfp_cot_fpag,     pxfp_num_cuen ,
                                                                                     pxfp_num_cheq ,   pxfp_nom_banc ,    pxfp_nom_gira )
                                                                             values( ($id+1),          $sucursal,         $empresa,
                                                                                      $idejer,         $idprdo,           $pedf_cod_pedf,
                                                                                      $forma_pago,     '$cuen_cod_cuen',  $dias,
                                                                                      $porcentaje,     $valor,            '$fecha_inicio',
                                                                                      '$fecha_fin',    '$fpag_cot',       '$cuenta',
                                                                                      '$cheque',       '$banco',          '$girador'  ) ";

                            $oIfx->QueryT($sql_fxfp);
                            //                                                    $oReturn->alert($sql_fxfp);
                        }
                        $aux++;
                    }
                }




                $oIfx->QueryT('COMMIT WORK;');
                $oReturn->alert('Forma de Pago Ingresado Correctamente');
                $oReturn->script('parent.cerrar_ventana();');
                $oReturn->script('parent.vista_previa();');
            } catch (Exception $e) {
                // rollback
                $oIfx->QueryT('ROLLBACK WORK;');
                $oReturn->alert($e->getMessage());
            }
        } else {
            $oReturn->alert('El valor de la Forma de Pago no coincide con el Total de la Factura....');
        }
    } else {
        $oReturn->alert('!!!!....Por favor ingrese la Forma de Pago....!!!!!');
    }

    return $oReturn;
}

function total_grid_fp()
{
    //Definiciones
    global $DSN_Ifx, $DSN;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $oReturn = new xajaxResponse();

    $aDataGrid = $_SESSION['aDataGird_Pago'];
    $contdata = count($aDataGrid);

    if ($contdata > 0) {

        $total_iva = 0;
        $total_sin_iva = 0;
        $pedf_iva = 0;
        $total = 0;
        $con_iva = 0;
        $sin_iva = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 6) {      //VALOR
                    $total_fp += $aVal;
                }
                $aux++;
            }
        }


        // form total
        $fu->AgregarCampoTextoRojo('total_fp', 'Total|left', false, 0, 70, 2);
        $fu->AgregarComandoAlPonerEnfoque('total_fp', 'this.blur()');
        $fu->cCampos["total_fp"]->xValor = $total_fp;

        $sHtml .= '<fieldset style="border:#FFFFFF 1px solid; padding:2px; text-align:center; width:65%;">';
        $sHtml .= '<table align="center" cellpadding="0" cellspacing="2" width="50%" border="0">
                            <tr>
                                            <td  class="total_fact"  bgcolor="#EBF0FA" height="25">TOTAL FP: $</td>
                                            <td  bgcolor="#EBEBEB" class="total_fact" align="right">' . $fu->ObjetoHtml('total_fp') . '</td>
                            </tr>';
        $sHtml .= '</table></fieldset>';
    } else {
        $sHtml = "";
    }

    $oReturn->assign("divTotalFP", "innerHTML", $sHtml);
    return $oReturn;
}

function num_digito($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    //Definiciones
    $oReturn = new xajaxResponse();
    $idempresa = $_SESSION['U_EMPRESA'];

    // VARIABLES
    $form = $aForm['factura'];
    $tran = $aForm['tran'];
    $cliente = $aForm['cliente'];
    $sql = "select  pccp_num_digi from saepccp where
                    pccp_cod_empr = $idempresa ";
    $num_digito = consulta_string($sql, 'pccp_num_digi', $oIfx, 9);
    $len = strlen($form);
    $ceros = cero_mas('0', abs($num_digito - $len));
    $valor = $ceros . $form;

    // CONTROL SI EXISTE ESA FACTURA
    $anio = substr($aForm['fecha_pedido'], 0, 4);
    $idprdo = (substr($aForm['fecha_pedido'], 5, 2)) * 1;
    $fecha_ejer = $anio . '/12/31';
    $sql = "select ejer_cod_ejer from saeejer where ejer_fec_finl = '$fecha_ejer' and ejer_cod_empr = $idempresa ";
    $idejer = consulta_string($sql, 'ejer_cod_ejer', $oIfx, 1);

    $sql = "select count(*) as cont from saeminv where
                    minv_cod_tran   = '$tran' and
                    minv_cod_clpv   = $cliente  and
                    minv_cod_empr   = $idempresa and
                    minv_fac_prov   = '$valor'  and
                    minv_cod_ejer   = $idejer and
                    minv_est_minv  <> '0' ";
    $cont = consulta_string($sql, 'cont', $oIfx, 0);
    if ($cont > 0) {
        $oReturn->alert('Ya ingres� esta factura en este Movimiento..');
        $valor = '';
    }
    $oReturn->assign('factura', "value", $valor);
    return $oReturn;
}

// U T I L I D A D E S
// tipo forma d pago
function tipo_fp($aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN_Ifx;

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();
    $idempresa = $_SESSION['U_EMPRESA'];
    $sucursal = $aForm['sucursal'];
    $forma_pago = $aForm['forma_pago_prove'];
    $aDataGrid = $_SESSION['aDataGird_Pago'];

    $total = $aForm['total_fact_fp'];
    if (count($aDataGrid) > 0) {
        $val_pago = 0;
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 6) {
                    $val_pago += $aVal;
                }
                $aux++;
            }
        }
        $valor = $total - $val_pago;
    } else {
        $valor = $total;
    }

    // tipo forma de pago
    $sql = "SELECT saefpag.fpag_cod_fpag, saefpag.fpag_des_fpag, FPAG_COT_FPAG, fpag_sig_fpag FROM saefpag  WHERE
                    saefpag.fpag_cod_empr = $idempresa and
                    saefpag.fpag_cod_fpag = $forma_pago ";
    $tipo = consulta_string($sql, 'fpag_sig_fpag', $oIfx, '');
    if ($tipo == 'CRE') {
        $dias  = $aForm['plazo'];
        $fecha = $aForm['fecha_pedido'];
        $fecha_ven = sumar_dias_func($fecha, $dias);

        // echo($fecha_ven);  1999-11-30
        // exit;

        // echo($fecha);  2021/09/13
        // exit;

        if ($fecha_ven > $fecha) {
            $oReturn->assign("dias_fp", "value", $dias);
            $oReturn->assign("fecha_final", "value", $fecha_ven);
            $oReturn->assign("fecha_inicio", "value", $fecha);
            $oReturn->assign("fecha_entrega", "value", $fecha_ven);
        }
    } else {
        $oReturn->assign("fecha_final", "value", '2014/02/20');
        $oReturn->assign("dias_fp", "value", 0);
    }
    $oReturn->assign("tipo_fp_tmp", "value", $tipo);
    $oReturn->assign("valor", "value", $valor);
    return $oReturn;
}

function calculo_fecha_fp($aForm = '')
{

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $oReturn = new xajaxResponse();
    $fecha = $aForm['fecha_inicio'];
    $dias = $aForm['dias_fp'];
    $fecha_ven = sumar_dias_func($fecha, $dias);
    $oReturn->assign("fecha_final", "value", $fecha_ven);
    return $oReturn;
}




function getDiasMes($mes, $anio)
{
    if (is_callable("cal_days_in_month")) {
        return cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
    } else {
        //Lo hacemos a mi manera. 
        return date("d", mktime(0, 0, 0, $mes + 1, 0, $anio));
    }
}

function fecha_sri($fecha)
{
    $fecha_array = explode('/', $fecha);
    $m = $fecha_array[0];
    $y = $fecha_array[2];
    $d = $fecha_array[1];

    return ($d . '' . $m . '' . $y);
}

function restaFechas($dFecIni, $dFecFin)
{
    $dFecIni = str_replace("-", "", $dFecIni);
    $dFecIni = str_replace("/", "", $dFecIni);
    $dFecFin = str_replace("-", "", $dFecFin);
    $dFecFin = str_replace("/", "", $dFecFin);

    ereg("([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecIni, $aFecIni);

    ereg("([0-9]{1,2})([0-9]{1,2})([0-9]{2,4})", $dFecFin, $aFecFin);

    $date1 = mktime(0, 0, 0, $aFecIni[2], $aFecIni[1], $aFecIni[3]);
    $date2 = mktime(0, 0, 0, $aFecFin[2], $aFecFin[1], $aFecFin[3]);

    return round(($date2 - $date1) / (60 * 60 * 24));
}

function consulta($sql, $campo, $Conexion)
{

    $total_mes_stock = 0;
    if ($Conexion->Query($sql)) {
        if ($Conexion->NumFilas() > 0) {
            $total_mes_stock = $Conexion->f($campo);
            if (empty($total_mes_stock)) {
                $total_mes_stock = 0;
            }
        } else {
            $total_mes_stock = 0;
        }
    }
    $Conexion->Free();
    //$Conexion->Desconectar();

    return $total_mes_stock;
}

// PROFORMAS
function proforma($id_cliente = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $usuario_informix = $_SESSION['U_USER_INFORMIX'];
    unset($_SESSION['U_PROF']);

    $Html_reporte .= '<fieldset style="border:#999999 1px solid; padding:2px; text-align:center; width:98%;">';
    $Html_reporte .= '<legend class="Titulo">Proformas</legend>';
    $Html_reporte .= '<table align="center" border="0" cellpadding="2" cellspacing="1" width="98%">';
    $Html_reporte .= '<tr>
                                <th class="diagrama">N.-</th>
                                <th class="diagrama">Proforma</th>
                                <th class="diagrama">Fecha</th>
                                <th class="diagrama">Comentario</th>
                                <th class="diagrama">Total</th>
                                <th class="diagrama">Seleccionar</th>
                        </tr>';

    $sql = "select  prff_cod_prff,    prff_fech_fact,  prff_num_preimp,  prff_cm1_prff,
                    round(( prff_tot_fact +  prff_iva - prff_dsg_valo +  prff_fle_fact + prff_otr_fact  ),2) as total,
                    prff_prc_fact,  prff_dsg_porc, prff_fle_fact,  prff_otr_fact
                    from saeprff where
                    prff_cod_empr = $idempresa and
                    prff_cod_clpv = $id_cliente and
                    prff_est_fact = 'PE' order by 3 ";
    $i = 1;
    unset($array);
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            do {
                $ifu->AgregarCampoCheck($oIfx->f('prff_cod_prff'), '', false, 1);
                if ($sClass == 'off')
                    $sClass = 'on';
                else
                    $sClass = 'off';
                $Html_reporte .= '<tr height="20" class="' . $sClass . '"
                                        onMouseOver="javascript:this.className=\'link\';"
                                        onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
                $Html_reporte .= '<td align="right">' . $i . '</td>';
                $Html_reporte .= '<td>' . $oIfx->f('prff_num_preimp') . '</td>';
                $Html_reporte .= '<td>' . $oIfx->f('prff_fech_fact') . '</td>';
                $Html_reporte .= '<td>' . $oIfx->f('prff_cm1_prff') . '</td>';
                $Html_reporte .= '<td align="right">' . $oIfx->f('total') . '</td>';
                $Html_reporte .= '<td align="right">' . $ifu->ObjetoHtml($oIfx->f('prff_cod_prff')) . '</td>';
                $Html_reporte .= '</tr>';
                $array[] = array(
                    $oIfx->f('prff_cod_prff'),
                    $oIfx->f('prff_prc_fact'),
                    $oIfx->f('prff_dsg_porc'),
                    $oIfx->f('prff_fle_fact'),
                    $oIfx->f('prff_otr_fact')
                );
                $i++;
            } while ($oIfx->SiguienteRegistro());
            $Html_reporte .= '<tr>
                                            <td align="center" colspan="6">
                                                <input type="button" value="Cargar"
                                                    onClick="javascript:cargar_proforma( )"
                                                    style="width:100px; background-color:#EBEBEB"
                                                    id="BuscaBtn" class="BotonFormulario" />
                                            </td>
                                     </tr>';
        } else {
            $Html_reporte = '';
        }
    }
    $oIfx->Free();
    $_SESSION['U_PROF'] = $array;

    $oReturn->assign("Utilidades", "innerHTML", $Html_reporte);
    return $oReturn;
}

// CARGAR PROFORMA
function cargar_proforma($id_cliente = '', $aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    unset($_SESSION['aDataGird']);
    $aDataGrid = $_SESSION['aDataGird'];

    $aLabelGrid = array('Id', 'Bodega', 'Codigo Item', 'Descripcion', 'Unidad', 'Cantidad', 'Precio', 'Iva', 'Dscto 1', 'Dscto 2', 'Dscto Gral', 'Total', 'Modificar', 'Eliminar');
    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $array = $_SESSION['U_PROF'];
    unset($_SESSION['U_PROF_APROB']);

    // TOTAL
    $total_fac = 0;
    $dsc1 = ($precio * $cantidad * $descuento) / 100;
    $dsc2 = ((($precio * $cantidad) - $dsc1) * $descuento_2) / 100;
    if ($descuento_general > 0) {
        // descto general
        $dsc3 = ((($precio * $cantidad) - $dsc1 - $dsc2) * $descuento_general) / 100;
        $total_fact_tmp = ((($precio * $cantidad) - ($dsc1 + $dsc2 + $dsc3)));
        $tmp = ((($precio * $cantidad) - ($dsc1 + $dsc2)));
    } else {
        // sin descuento general
        $total_fact_tmp = ((($precio * $cantidad) - ($dsc1 + $dsc2)));
        $tmp = $total_fact_tmp;
    }

    $total_fac += round($total_fact_tmp, 2);

    if (count($array) > 0) {
        //GUARDA LOS DATOS DEL DETALLE
        $id_prof = '';
        $precio = 0;
        $desc = 0;
        $flete = 0;
        $otro = 0;
        unset($array_aprob);
        foreach ($array as $val) {
            $id_prof = $val[0];
            $precio = $val[1];
            $desc = $val[2];
            $flete = $val[3];
            $otro = $val[4];
            $check = $aForm[$id_prof];
            if (!empty($check)) {
                $array_aprob[] = $id_prof;
                $sql = "select  dpff_cod_prod,  dpff_nom_prod,  dpff_cod_bode,  dpff_cod_unid,  dpff_cant_dfac,  dpff_precio_dfac,
                                dpff_mont_total, dpff_des1_dfac, dpff_des2_dfac, dpff_des3_dfac, dpff_por_iva, dpff_por_dsg
                                from saedpff where
                                dpff_cod_empr = $idempresa and
                                dpff_cod_prff = $id_prof order by dpff_cod_dpff ";
                if ($oIfx->Query($sql)) {
                    if ($oIfx->NumFilas() > 0) {
                        do {
                            $cont = count($aDataGrid);
                            $aDataGrid[$cont][$aLabelGrid[0]] = floatval($cont);
                            $aDataGrid[$cont][$aLabelGrid[1]] = $oIfx->f('dpff_cod_bode');
                            $aDataGrid[$cont][$aLabelGrid[2]] = $oIfx->f('dpff_cod_prod');
                            $aDataGrid[$cont][$aLabelGrid[3]] = $oIfx->f('dpff_nom_prod');
                            $aDataGrid[$cont][$aLabelGrid[4]] = $oIfx->f('dpff_cod_unid');
                            $aDataGrid[$cont][$aLabelGrid[5]] = $oIfx->f('dpff_cant_dfac');
                            $aDataGrid[$cont][$aLabelGrid[6]] = $oIfx->f('dpff_precio_dfac');
                            $aDataGrid[$cont][$aLabelGrid[7]] = $oIfx->f('dpff_por_iva');
                            $aDataGrid[$cont][$aLabelGrid[8]] = $oIfx->f('dpff_des1_dfac');
                            $aDataGrid[$cont][$aLabelGrid[9]] = $oIfx->f('dpff_des2_dfac');
                            $aDataGrid[$cont][$aLabelGrid[10]] = $oIfx->f('dpff_por_dsg');
                            $aDataGrid[$cont][$aLabelGrid[11]] = $oIfx->f('dpff_mont_total');
                            $aDataGrid[$cont][$aLabelGrid[12]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                        title = "Presione aqui para Modificar"
                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                        onclick="agregar_detalle();"
                                                                        alt="Modificar"
                                                                        align="bottom" />';
                            $aDataGrid[$cont][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                        onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
                                                                        onMouseOut="javascript:nd(); return true;"
                                                                        title = "Presione aqui para Eliminar"
                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                        onclick="javascript:xajax_elimina_detalle(' . $cont . ');"
                                                                        alt="Eliminar"
                                                                        align="bottom" />';
                            $_SESSION['aDataGird'] = $aDataGrid;
                            $sHtml = mostrar_grid();
                            $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
                        } while ($oIfx->SiguienteRegistro());
                    }
                }
                $oIfx->Free();
                $oReturn->script('totales_prof( ' . $desc . ', ' . $flete . ', ' . $otro . ' );');
                $_SESSION['U_PROF_APROB'] = $array_aprob;
            } // fin if
        } // fin foreach        

        $oReturn->script('cerrar_ventana();');
    } else {
        $oReturn->alert('Por favor seleccione una Proforma....');
    }

    return $oReturn;
}

function cargar_lista_correo($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];

    $oReturn = new xajaxResponse();

    $cliente = $aForm['cliente'];
    //validar campos
    $cliente = $cliente != '' ? "'" . $cliente . "'" : "NULL";

    $sql = "select emai_cod_emai, emai_ema_emai from saeemai where 
                                            emai_cod_empr=$idempresa and emai_cod_clpv = $cliente";

    // $oReturn->alert($sql);
    $i = 1;
    if ($oIfx->Query($sql)) {
        $oReturn->script('eliminar_lista_correo();');
        if ($oIfx->NumFilas() > 0) {
            $correo_id = $oIfx->f('emai_cod_emai');
            do {
                $oReturn->script(('anadir_elemento_correo(' . $i++ . ',\'' . $oIfx->f('emai_cod_emai') . '\', \'' . $oIfx->f('emai_ema_emai') . '\' )'));
            } while ($oIfx->SiguienteRegistro());
            $oReturn->assign("correo_prove", "value", $correo_id);
        }
    }

    // 



    return $oReturn;
}

function digitoVerificador($cadena)
{
    //$cadena = "040820140117914132530011001001000000063272775261";
    $pivote = 7;

    $longitudCadena = strlen($cadena);
    for ($i = 0; $i < $longitudCadena; $i++) {
        if ($pivote == 1)
            $pivote = 7;
        $caracter = substr($cadena, $i, 1);
        $temporal = $caracter * $pivote;
        $pivote--;
        $cantidadTotal += $temporal;
    }

    $div = $cantidadTotal % 11;
    $digitoVerificador = 11 - $div;

    if ($digitoVerificador == 10)
        $digitoVerificador = 1;
    if ($digitoVerificador == 11)
        $digitoVerificador = 0;

    return $digitoVerificador;
}

//TIPO DE FACTURA
function tipo_factura_boostr($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];

    $tipo_factura = $aForm['tipo_factura'];
    $fecha_emision = $aForm['fecha_emision'];
    $cliente = $aForm['cliente'];

    $id_pais = $_SESSION['U_PAIS_COD'];

    if ($cliente != '') {

        if ($tipo_factura == 1) {
            //FACTURA ELECTRONICA

            $sql = "SELECT pais_dig_sere, pais_dig_autoe, pais_dig_face from saepais where pais_cod_pais = $id_pais";
            $num_digitos_serie = consulta_string($sql, 'pais_dig_sere', $oIfx, 0);
            $num_digitos_auto = consulta_string($sql, 'pais_dig_autoe', $oIfx, 0);
            $num_digitos_fact = consulta_string($sql, 'pais_dig_face', $oIfx, 0);

            $valida_clave = true;
            if ($num_digitos_auto == 0) {
                $valida_clave = false;
            }

            $anio = date("Y");

            $ifu->AgregarCampoNumerico('serie_prove', 'Serie|left', true, $serie_prove, 50, $num_digitos_serie, true);
            $ifu->AgregarComandoAlEscribir('serie_prove', "validaSerie('escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('serie_prove', "validaSerie('enfoque');");

            $ifu->AgregarCampoNumerico('auto_prove', 'Auto.|left', true, '', 240, 100, true);
            $ifu->AgregarComandoAlEscribir('auto_prove', "validaAutorizacion('electronica','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('auto_prove', "validaAutorizacion('electronica','enfoque');");

            $ifu->AgregarCampoNumerico('factura', 'Factura|left', true, '', 80, $num_digitos_fact, true);
            //$ifu->AgregarComandoAlEscribir('factura', "validaFactura('electronica','escribir');");
            //$ifu->AgregarComandoAlQuitarEnfoque('factura', "validaFactura('electronica','enfoque');");

            $ifu->AgregarCampoNumerico('clave_acceso', 'Clave A.|left', $valida_clave, '', 300, $num_digitos_auto, true);

            //selecciona ambiente de sucursal
            $sql = "select sucu_tip_ambi from saesucu where sucu_cod_empr = $idempresa and sucu_cod_sucu = $idsucursal";
            $sucu_tip_ambi = consulta_string($sql, 'sucu_tip_ambi', $oIfx, 2);

            if ($sucu_tip_ambi == 1) {
                $op = 'N';
            } else {
                $op = 'S';
            }

            $ifu->AgregarCampoSi_No('ambiente_sri', 'Produccion|left', 'S');

            $sHtml .=    '<br><br>

                                        <div class="col-md-12">

                                            <div class ="col-md-3">
                                            <label for="lote">Produccion</label><br>
                                               ' . $ifu->ObjetoHtml('ambiente_sri') . '
                                            </div>

                                            <div class ="col-md-6">
                                            <label for="lote">' . $ifu->ObjetoHtmlLBL('clave_acceso') . '</label>
                                                ' . $ifu->ObjetoHtml('clave_acceso') . '
                                            </div>

                                            <div class ="col-md-3">
                                                <label>.</label><br>
                                                <div class="btn btn-primary btn-sm" onclick="clave_acceso_sri();">
                                                <span class="glyphicon glyphicon-check"></span>
                                                Generar
                                                </div>
                                            </div>
                                           
                                           
                                        </div>


                                        <div class="col-md-12">

                                         <div class ="col-md-3">
                                                <label>' . $ifu->ObjetoHtmlLBL('serie_prove') . '</label>
                                                ' . $ifu->ObjetoHtml('serie_prove') . '
                                            </div>

                                            <div class ="col-md-3">
                                                <label>' . $ifu->ObjetoHtmlLBL('factura') . '</label>
                                                ' . $ifu->ObjetoHtml('factura') . '
                                            </div>

                                            <div class ="col-md-3">
                                                <label>' . $ifu->ObjetoHtmlLBL('auto_prove') . '</label>
                                                ' . $ifu->ObjetoHtml('auto_prove') . '
                                            </div>
                                        </div> ';

            $oReturn->assign('divFactura', 'innerHTML', $sHtml);
            $oReturn->assign('clave_acceso', 'focus()', '');
        } elseif ($tipo_factura == 2) {

            $sql = "select  max(coa_fec_vali) as coa_fec_vali, coa_aut_usua, coa_seri_docu, coa_fact_ini, coa_fact_fin, coa_aut_impr
                                    from saecoa where
                                    clpv_cod_empr = $idempresa and
                                    clpv_cod_clpv = $cliente group by coa_fec_vali,2,3,4,5 ,6";


            if ($oIfx->Query($sql)) {
                if ($oIfx->NumFilas() > 0) {
                    do {
                        $fec_cadu_prove = $oIfx->f('coa_fec_vali');
                        $auto_prove = $oIfx->f('coa_aut_usua');
                        $serie_prove = $oIfx->f('coa_seri_docu');
                        $ini_prove = ($oIfx->f('coa_fact_ini'));
                        $fin_prove = ($oIfx->f('coa_fact_fin'));
                        $a_prove = $oIfx->f('coa_aut_impr');
                    } while ($oIfx->SiguienteRegistro());
                }
            }

            $ifu->AgregarCampoTexto('auto_prove', 'No Autorizacion|left', true, $auto_prove, 300, 100, true);
            $ifu->AgregarComandoAlEscribir('auto_prove', "validaAutorizacion('impresa','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('auto_prove', "validaAutorizacion('impresa','enfoque');");


            $ifu->AgregarCampoTexto('serie_prove', 'Serie|left', true, $serie_prove, 50, 100, true);
            $ifu->AgregarComandoAlEscribir('serie_prove', "validaSerie('escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('serie_prove', "validaSerie('enfoque');");

            $ifu->AgregarCampoFecha('fecha_validez', 'Fecha|left', true, $fec_cadu_prove, '', '', true);
            //$ifu->AgregarCampoTexto('fecha_validez', 'Fecha Validez|left', true, $fec_cadu_prove, 70, 100);
            $ifu->AgregarCampoTexto('factura_inicio', 'Factura Inicio|left', true, $ini_prove, 70, 100, true);
            $ifu->AgregarCampoTexto('factura_fin', 'Factura Fin|left', true, $fin_prove, 70, 100, true);

            $ifu->AgregarCampoTexto('factura', 'Fact/Guia|left', true, '', 180, 100, true);
            $ifu->AgregarComandoAlEscribir('factura', "validaFactura('impresa','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('factura', "validaFactura('impresa','enfoque');");

            $sHtml .= '<br><br>

                <div class="col-md-12">

                    <div class ="col-md-3">
                    <label for="lote">' . $ifu->ObjetoHtmlLBL('serie_prove') . '</label><br>
                    ' . $ifu->ObjetoHtml('serie_prove') . '
                    </div>

                    <div class ="col-md-3">
                    <label for="lote">' . $ifu->ObjetoHtmlLBL('auto_prove') . '</label><br>
                    ' . $ifu->ObjetoHtml('auto_prove') . '
                    </div>

                    <div class ="col-md-3">
                    <label for="lote">' . $ifu->ObjetoHtmlLBL('factura_inicio') . '</label><br>
                    ' . $ifu->ObjetoHtml('factura_inicio') . '
                    </div>

                    <div class ="col-md-3">
                    <label for="lote"> ' . $ifu->ObjetoHtmlLBL('factura_fin') . '</label><br>
                    ' . $ifu->ObjetoHtml('factura_fin') . '
                </div>
                </div>
                
                <div class="col-md-12">

                   

                   

                    <div class ="col-md-3">
                        <label for="lote">' . $ifu->ObjetoHtmlLBL('factura') . '</label><br>
                        ' . $ifu->ObjetoHtml('factura') . '
                    </div>
                </div> ';

            $oReturn->assign('divFactura', 'innerHTML', $sHtml);
        } elseif ($tipo_factura == '') {
            $oReturn->assign('divFactura', 'innerHTML', '');
        }
    }


    return $oReturn;
}
function tipo_factura($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];

    $idsucursal = $aForm['sucursal'];

    $tipo_factura = $aForm['tipo_factura'];
    $fecha_emision = $aForm['fecha_emision'];
    $cliente = $aForm['cliente'];

    if ($cliente != '') {

        if ($tipo_factura == 1) {
            //FACTURA ELECTRONICA
            $anio = date("Y");

            $ifu->AgregarCampoNumerico('serie_prove', 'Serie|left', true, $serie_prove, 50, 100);
            $ifu->AgregarComandoAlEscribir('serie_prove', "validaSerie('escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('serie_prove', "validaSerie('enfoque');");

            $ifu->AgregarCampoNumerico('auto_prove', 'Auto.|left', true, '', 240, 100);
            $ifu->AgregarComandoAlEscribir('auto_prove', "validaAutorizacion('electronica','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('auto_prove', "validaAutorizacion('electronica','enfoque');");

            $ifu->AgregarCampoNumerico('factura', 'Factura|left', true, '', 80, 100);
            $ifu->AgregarComandoAlEscribir('factura', "validaFactura('electronica','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('factura', "validaFactura('electronica','enfoque');");

            $ifu->AgregarCampoNumerico('clave_acceso', 'Clave A.|left', true, '', 300, 49);

            //selecciona ambiente de sucursal
            $sql = "select sucu_tip_ambi from saesucu where sucu_cod_empr = $idempresa and sucu_cod_sucu = $idsucursal";
            $sucu_tip_ambi = consulta_string($sql, 'sucu_tip_ambi', $oIfx, 2);

            if ($sucu_tip_ambi == 1) {
                $op = 'N';
            } else {
                $op = 'S';
            }

            $ifu->AgregarCampoSi_No('ambiente_sri', 'Produccion|left', 'S');

            $evento  = "validaFactura('electronica','escribir'); ";
            $evento0 = "validaFactura('electronica','enfoque'); ";


            $pais_cero_ele = $_SESSION['U_PAIS_CERO_ELE'];
            if ($pais_cero_ele == 'S') {
                $evento2 = "validaAutorizacion('electronica','escribir');";
                $evento22 = "validaAutorizacion('electronica','enfoque');";
                $evento1 = "validaSerie('escribir',1); ";
                $evento11 = "validaSerie('enfoque', 1); ";
            }

            $sHtml .=    '<tr>
							<td>Produccion' . $ifu->ObjetoHtml('ambiente_sri') . '</td>
							<td>' . $ifu->ObjetoHtmlLBL('clave_acceso') . '</td>
							<td>' . $ifu->ObjetoHtml('clave_acceso') . '
								<input type="button" value="Generar"
								onClick="javascript:clave_acceso_sri()"
								class="myButton_BT"
								style="width:80px; height: 20px;"/>
								&nbsp;&nbsp;
								<a href="#" onClick="javascript:redireccionar()" style="color: blue;">Entidad Fiscal</a>
							</td>
							<td>' . $ifu->ObjetoHtmlLBL('serie_prove') . '</td>
							<td>' . $ifu->ObjetoHtml('serie_prove') . '</td>
							<td>' . $ifu->ObjetoHtmlLBL('factura') . '</td>
							<td>' . $ifu->ObjetoHtml('factura') . '</td>
							<td>' . $ifu->ObjetoHtmlLBL('auto_prove') . '</td>
							<td>' . $ifu->ObjetoHtml('auto_prove') . '</td>
						</tr>';

            $sHtml =    '<div class="col-md-12">
                            <div class="form-row">
                                <div class="col-md-2" style="display:none">
                                    <label for="ambiente_sri">* Produccion:</label>
                                    <div>' . $ifu->ObjetoHtml('ambiente_sri') . '</div>
                                </div>
                                <div class="col-md-2" style="display:none">
                                    <label for="clave_acceso">* Clave Acceso:</label>							    
                                    <input type="text" class="form-control input-sm" id="clave_acceso" name="clave_acceso" style="text-align:right"/>
                                </div>
                                <div class="col-md-2" style="display:none">
                                    <div id ="imagen1" class="btn btn-primary btn-sm" onclick="clave_acceso_sri();">
                                            <span class="glyphicon glyphicon-cog"></span>
                                            Generar
                                    </div>				    
                                    <div><a href="#" onClick="javascript:redireccionar()" style="color: blue;">Entidad Fiscal</a></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="serie_prove">* Serie:</label>							    
                                    <input type="text" class="form-control input-sm" id="serie_prove" name="serie_prove" style="text-align:right;" 
                                    onkeyup="' . $evento1 . '" onchange="' . $evento11 . '" />
                                </div>
                                <div class="col-md-4">
                                    <label for="factura">* Factura:</label>		
                                    <input type="text" class="form-control input-sm" id="factura" name="factura" style="text-align:right;" 
                                    onkeyup="' . $evento . '" onchange="' . $evento0 . '" />
                                </div>';

            $pais_cod = $_SESSION['U_PAIS_COD'];
            $sql = "SELECT pais_dig_autoe from saepais where pais_cod_pais='$pais_cod'";
            $pais_auto_dig = consulta_string($sql, 'pais_dig_autoe', $oIfx, 0);

            if ($pais_auto_dig != 0) {

                $sHtml .= '<div class="col-md-4">
                                                    <label for="auto_prove">* Autorizacion:</label>							    
                                                    <input type="text" class="form-control input-sm" id="auto_prove" name="auto_prove" value="' . $auto_prove . '" 
                                                    style="text-align:right;" onkeyup="' . $evento2 . '" onchange="' . $evento22 . '" />
                                                </div>';
            }
            $sHtml .= '</div>
                         </div>';


            $oReturn->assign('divFactura', 'innerHTML', $sHtml);
            $oReturn->assign('clave_acceso', 'focus()', '');
        } elseif ($tipo_factura == 2) {

            $tran_cod = $aForm['tran'];

            $sql = "select defi_coa_sn  from saedefi where
					defi_cod_empr = $idempresa and
					defi_cod_sucu = $idsucursal and
					defi_cod_tran = '$tran_cod' ";
            $defi_coa_sn = consulta_string_func($sql, 'defi_coa_sn', $oIfx, 'N');

            if ($defi_coa_sn == 'S') {
                $sql = "select  max(coa_fec_vali) as coa_fec_vali, coa_aut_usua, coa_seri_docu, coa_fact_ini, coa_fact_fin, coa_aut_impr
											from saecoa where
											clpv_cod_empr = $idempresa and
											clpv_cod_clpv = $cliente group by coa_fec_vali,2,3,4,5 ,6";
                if ($oIfx->Query($sql)) {
                    if ($oIfx->NumFilas() > 0) {
                        do {
                            $fec_cadu_prove = fecha_mysql_func2($oIfx->f('coa_fec_vali'));
                            $auto_prove     = $oIfx->f('coa_aut_usua');
                            $serie_prove    = $oIfx->f('coa_seri_docu');
                            $ini_prove      = ($oIfx->f('coa_fact_ini'));
                            $fin_prove      = ($oIfx->f('coa_fact_fin'));
                            $a_prove        = $oIfx->f('coa_aut_impr');
                        } while ($oIfx->SiguienteRegistro());
                    }
                }
            } else {
                $auto_prove   = '000';
                $serie_prove  = '000000';
                $a_prove      = '9999999999';
                $fec_cadu_prove = '2029-12-31';
                $ini_prove  = '1';
                $fin_prove  = '99999999999';
            }


            $sql = "select empr_iva_empr, empr_cod_pais  from saeempr where empr_cod_empr = $idempresa ";
            $empr_cod_pais = round(consulta_string_func($sql, 'empr_cod_pais', $oIfx, 0));

            $sql = "select pais_fact_csn   from saepais where pais_cod_pais = $empr_cod_pais ";
            $pais_fact_csn = consulta_string_func($sql, 'pais_fact_csn', $oIfx, 'N');


            $ifu->AgregarCampoTexto('auto_prove', 'No Autorizacion|left', true, $auto_prove, 300, 100);
            $ifu->AgregarComandoAlEscribir('auto_prove', "validaAutorizacion('impresa','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('auto_prove', "validaAutorizacion('impresa','enfoque');");


            $ifu->AgregarCampoTexto('serie_prove', 'Serie|left', true, $serie_prove, 50, 100);
            $ifu->AgregarComandoAlEscribir('serie_prove', "validaSerie('escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('serie_prove', "validaSerie('enfoque');");

            $ifu->AgregarCampoFecha('fecha_validez', 'Fecha|left', true, $fec_cadu_prove);
            //$ifu->AgregarCampoTexto('fecha_validez', 'Fecha Validez|left', true, $fec_cadu_prove, 70, 100);
            $ifu->AgregarCampoTexto('factura_inicio', 'Factura Inicio|left', true, $ini_prove, 70, 100);
            $ifu->AgregarCampoTexto('factura_fin', 'Factura Fin|left', true, $fin_prove, 70, 100);

            $ifu->AgregarCampoTexto('factura', 'Factura|left', true, '', 180, 100);
            $ifu->AgregarComandoAlEscribir('factura', "validaFactura('impresa','escribir');");
            $ifu->AgregarComandoAlQuitarEnfoque('factura', "validaFactura('impresa','enfoque');");

            $ifu->AgregarCampoTexto('dgui', 'N.- NCF Documento|left', false, 'B01', 200, 30);

            $evento  = "validaFactura('impresa','escribir'); ";
            $evento0 = "validaFactura('impresa','enfoque'); ";

            $pais_cero_pre = $_SESSION['U_PAIS_CERO_PRE'];
            if ($pais_cero_pre == 'S') {
                $evento2 = "validaAutorizacion('impresa','escribir');";
                $evento22 = "validaAutorizacion('impresa','enfoque');";
                $evento1 = "validaSerie('escribir',2); ";
                $evento11 = "validaSerie('enfoque',2); ";
            }


            $sHtml .= '<tr>
                            <td>' . $ifu->ObjetoHtmlLBL('serie_prove') . '</td>
                            <td>
                                <input type="text" class="form-control input-sm" id="serie_prove" name="serie_prove" value="' . $serie_prove . '" style="width:70px; text-align:right ; height:25px"/>
                            </td>
                            <td>' . $ifu->ObjetoHtmlLBL('auto_prove') . '</td>
                            <td>
                                <input type="text" class="form-control input-sm" id="auto_prove" name="auto_prove" value="' . $auto_prove . '" style="width:120px; text-align:right; height:25px"/>
                            </td>                            
                            <td>' . $ifu->ObjetoHtmlLBL('fecha_validez') . '</td>
                            <td> <input type="date" name="fecha_validez" step="1" value="' . $fec_cadu_prove . '">   </td>
                            <td>' . $ifu->ObjetoHtmlLBL('factura_inicio') . '</td>
                            <td>
                                <input type="text" class="form-control input-sm" id="factura_inicio" name="factura_inicio" value="' . $ini_prove . '" style="width:60px; text-align:right; height:25px"/>
                            </td>
                            <td>' . $ifu->ObjetoHtmlLBL('factura_fin') . '</td>
                            <td>
                                <input type="text" class="form-control input-sm" id="factura_fin" name="factura_fin" value="' . $fin_prove . '" style="width:70px; text-align:right; height:25px"/>
                            </td>
                            <td>' . $ifu->ObjetoHtmlLBL('factura') . '</td>
                            <td>
                                <input type="text" class="form-control input-sm" id="factura" name="factura" 
                                        style="width:100px; text-align:right ; height:25px; "  onkeyup="' . $evento . '"/>
                            </td>';

            $sHtml =    '<div class="col-md-12">
                            <div class="form-row">
                                <div class="col-md-2">
                                    <label for="serie_prove">* Serie:</label>
                                    <input type="text" class="form-control input-sm" id="serie_prove" name="serie_prove" value="' . $serie_prove . '" 
                                        style="text-align:right;" onkeyup="' . $evento1 . '" onchange="' . $evento11 . '" />
                                </div>
                                
                                <div style="display:none">
                                    <label for="auto_prove">* Fecha:</label>							    
                                    <input type="date" name="fecha_validez" step="1" value="' . $fec_cadu_prove . '">
                                </div>
                                <div style="display:none">
                                    <label for="factura_inicio">F.Ini:</label>							    
                                    <input type="text" class="form-control input-sm" id="factura_inicio" name="factura_inicio" value="' . $ini_prove . '" style="text-align:right;"/>
                                </div>
                                <div style="display:none">
                                    <label for="factura_fin">F.Fin:</label>							    
                                    <input type="text" class="form-control input-sm" id="factura_fin" name="factura_fin" value="' . $fin_prove . '" style="text-align:right;"/>
                                </div>
                                <div class="col-md-2">
                                    <label for="factura">* Factura:</label>							    
                                    <input type="text" class="form-control input-sm" id="factura" name="factura" style="text-align:right ;"  
                                    onkeyup="' . $evento . '" onchange="' . $evento0 . '" />
                                </div>';

            $pais_cod = $_SESSION['U_PAIS_COD'];
            $sql = "SELECT pais_dig_autop from saepais where pais_cod_pais='$pais_cod'";
            $pais_auto_dig = consulta_string($sql, 'pais_dig_autop', $oIfx, 0);

            if ($pais_auto_dig != 0) {

                $sHtml .=    '  <div class="col-md-3">
                                    <label for="auto_prove">* Autorizacion:</label>							    
                                    <input type="text" class="form-control input-sm" id="auto_prove" name="auto_prove" value="' . $auto_prove . '" 
                                    style="text-align:right;"  onkeyup="' . $evento2 . '" onchange="' . $evento22 . '" />
                                </div>
                            ';
            }


            if ($pais_fact_csn == 'S') {
                $sHtml .= '     <div class="col-md-4">
                                    <label for="dgui">' . $ifu->ObjetoHtmlLBL('dgui') . '</label>		
                                    <input type="text" class="form-control input-sm" id="dgui" name="dgui" style="text-align:right ;" value="B01" />
                                </div>';
            }

            $sHtml .= '     
                                <div class="col-md-4">
                                    <label for="factura">Fecha Comprobante:</label>							    
                                    <input type="date" class="form-control input-sm" id="minv_fec_ncf" name="minv_fec_ncf" value="' . date("Y-m-d") . '"/>
                                </div>
                            </div>
                        </div>';

            $oReturn->assign('divFactura', 'innerHTML', $sHtml);
        } elseif ($tipo_factura == '') {
            $oReturn->assign('divFactura', 'innerHTML', '');
        }
    }


    return $oReturn;
}

function validar_factura($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];

    $tipo_factura = $aForm['tipo_factura'];
    $cliente = $aForm['cliente'];
    $factura_inicio = $aForm['factura_inicio'];
    $factura_fin = $aForm['factura_fin'];
    $factura = $aForm['factura'];

    if ($factura >= $factura_inicio && $factura <= $factura_fin) {
    } else {
        $oReturn->alert('::.ERROR.:: la factura numero ' . $factura . ' debe estar dentro del intervalo ' . $factura_inicio . ' - ' . $factura_fin . ' ');
        $oReturn->assign('factura', 'value', '0');
    }


    return $oReturn;
}



function reporte($aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $array = $_SESSION['Print'];

    $cont = count($array);

    $idsucursal = $aForm['sucursal'];

    if ($cont > 0) {
        foreach ($array as $val) {
            $clave_acceso = $val[0];
            $cod_prove = $val[1];
            $factura = $val[2];
            $idejer_fact = $val[3];
            $asto = $val[4];
            $fecha_emis = $val[5];
        }
    }

    // $id = '', $nombre_archivo = '', &$rutaPdf = '', $clpv = 0, $num_fact = '', $ejer = 0, $asto = '', $fec_emis = '', $idSucursal = 0
    $_SESSION['pdf'] = reporte_retencionInve($id, $clave_acceso, $rutapdf, $cod_prove, $factura, $idejer_fact, $asto, $fecha_emis, $idsucursal);
    $oReturn->script('generar_pdf()');

    return $oReturn;
}


// RECEPION DE COMPRA
function orden_compra($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa     = $_SESSION['U_EMPRESA'];
    $idsucursal    = $aForm['sucursal'];
    $id_cliente = $aForm['cliente'];
    $tran_cod   = $aForm['tran'];

    $sql = "SELECT  defi_cod_tidu, defi_ped_defi  from saedefi where
                    defi_cod_empr = $idempresa and
                    defi_cod_sucu = $idsucursal and
                    defi_cod_tran = '$tran_cod' ";

    $mayorizacion_linea = 'N';
    $sql_adicional_mayorizacion_linea = "AND minv_est_minv = '1'";
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            $mayorizacion_linea = $oIfx->f('defi_ped_defi');  // Mayorizacion linea S/N
        }
    }
    $oIfx->Free();
    if ($mayorizacion_linea == 'S') {
        $sql_adicional_mayorizacion_linea = "AND (minv_est_minv = 'M' OR minv_est_minv = '1') AND minv_cm4_minv = 'RCO'";
    }


    $usuario_informix = $_SESSION['U_USER_INFORMIX'];
    unset($_SESSION['U_PROF']);

    $Html_reporte .= '<div class="table-responsive">';
    $Html_reporte .= '<table class="table table-striped table-condensed" style="width: 90%; margin-bottom: 0px;" align="center">';
    $Html_reporte .= '<tr>
                                <td class="info" align="center">N.-</td>
                                <td class="info" align="center">N.- Recepcion Compra</td>
								<td class="info" align="center">N.- Factura</td>
                                <td class="info" align="center">Fecha</td>
                                <td class="info" align="center">Total</td>
								<td class="info" align="center">Detalle</td>
                                <td class="info" align="center">Seleccionar</td>
                         </tr>';
    $sql = " SELECT distinct( minv_num_comp),   minv_fmov,      clpv_nom_clpv,   minv_num_sec, minv_cod_clpv,  minv_dege_minv, minv_fac_prov,
                            (COALESCE(minv_tot_minv,0) - COALESCE(minv_dge_valo,0) + COALESCE(minv_iva_valo,0) + COALESCE(minv_otr_valo,0) - COALESCE(minv_fle_minv,0) + COALESCE(minv_val_ice,0) ) total
                            FROM saeminv,    saeclpv,    saedmov   WHERE 
                            minv_cod_clpv =  clpv_cod_clpv  AND  
                            minv_num_comp = dmov_num_comp AND
                            minv_cod_clpv = $id_cliente AND  
                            minv_cod_tran = '$tran_cod' AND  
                            minv_cod_empr = $idempresa AND  
                            minv_cod_sucu = $idsucursal AND  
                            clpv_cod_empr = $idempresa
                            $sql_adicional_mayorizacion_linea
                            ";

    $i = 1;
    unset($array);
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            do {
                $fec_pedi         = $oIfx->f('minv_fmov');
                $preimp         = $oIfx->f('minv_num_sec');
                $clpv_cod         = $oIfx->f('minv_cod_clpv');
                $clpv_nom         = $oIfx->f('clpv_nom_clpv');
                $serial         = $oIfx->f('minv_num_comp');
                $total             = round($oIfx->f('total'), 2);
                $descuento         = $oIfx->f('minv_dege_minv');
                $minv_fac_prov     = $oIfx->f('minv_fac_prov');

                $ifu->AgregarCampoCheck($serial, '', false, 1);
                if ($sClass == 'off')
                    $sClass = 'on';
                else
                    $sClass = 'off';
                $Html_reporte .= '<tr height="20" class="' . $sClass . '"
                                        onMouseOver="javascript:this.className=\'link\';"
                                        onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
                $Html_reporte .= '<td align="right">' . $i . '</td>';
                $Html_reporte .= '<td align="right">' . $preimp . '</td>';
                $Html_reporte .= '<td align="right">' . $minv_fac_prov . '</td>';
                $Html_reporte .= '<td align="right">' . $fec_pedi . '</td>';
                $Html_reporte .= '<td align="right">' . $total . '</td>';
                $Html_reporte .= '<td align="right">										
										<div class="btn btn-primary btn-sm" onClick="javascript:cargar_oc_det_gen(\'' . $serial . '\', \'' . $idempresa . '\', \'' . $idsucursal . '\')" >
											<span class="glyphicon glyphicon-cog"></span>
											Detalle
										</div>
								 </td>';
                $Html_reporte .= '<td align="right">' . $ifu->ObjetoHtml($serial) . '</td>';
                $Html_reporte .= '</tr>';
                $array[] = array($serial, $preimp, $clpv_cod, $descuento);
                $i++;
            } while ($oIfx->SiguienteRegistro());
            $Html_reporte .= '<tr>
									<td align="center" colspan="7">											
										<div class="btn btn-primary btn-sm" onClick="javascript:cargar_pedido( \'' . $idempresa . '\', \'' . $idsucursal . '\', \'' . $id_cliente . '\'  )" >
											<span class="glyphicon glyphicon-th"></span>
											Procesar
										</div>
									</td>
							 </tr>
							</table>
							</div>';
        } else {
            $Html_reporte = 'Sin Pedidos';
        }
    }
    $oIfx->Free();
    $_SESSION['U_PROF'] = $array;


    $modal  = '<div id="mostrarmodal3" class="modal fade" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">RECEPCION DE COMPRA</h4>
                        </div>
                        <div class="modal-body">';
    $modal .= $Html_reporte;
    $modal .= '          </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
             </div>';

    $oReturn->assign("extra3", "innerHTML", $modal);
    $oReturn->script("abre_modal3();");


    return $oReturn;
}

function cargar_orden_compra($id_empresa, $id_sucursal, $cliente, $aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    unset($_SESSION['aDataGird']);
    $aDataGrid = $_SESSION['aDataGird'];

    $aLabelGrid = array(
        'Id',
        'Bodega',
        'Codigo Item',
        'Descripcion',
        'Unidad',
        'Cantidad',
        'Costo',
        'Iva',
        'Dscto 1',
        'Dscto 2',
        'Dscto Gral',
        'Total',
        'Total Con Iva',
        'Modificar',
        'Eliminar',
        'Cuenta',
        'Cuenta Iva',
        'Lote',
        'Fecha Ela',
        'Fecha Cad',
        'Detalle',
        'Orden Compra',
        'Serial'
    );


    /*$aLabelGrid = array('Id', 'Bodega', 'Codigo Item', 'Descripcion', 'Unidad', 'Cantidad', 'Costo', 'Iva', 'Dscto 1', 'Dscto 2', 'Dscto Gral', 'Total', 'Total Con Iva', 
						'Modificar', 'Eliminar', 'Cuenta', 'Cuenta Iva', 'Orden Compra', 'Serial');
	*/
    $oReturn = new xajaxResponse();

    $array = $_SESSION['U_PROF'];
    unset($_SESSION['U_PROF_APROB']);

    if (count($array) > 0) {
        //GUARDA LOS DATOS DEL DETALLE
        $id_prof = '';
        $precio = 0;
        $desc = 0;
        $flete = 0;
        $otro = 0;
        unset($array_aprob);
        foreach ($array as $val) {
            $serial     = $val[0];
            $preimp     = $val[1];
            $clpv_cod     = $val[2];
            $desc_gen     = $val[3];

            $check = $aForm[$serial];
            if (!empty($check)) {
                $array_aprob[] = array($clpv_cod, $preimp, $serial);
                $sql = "select  d.dmov_cod_dmov, d.dmov_cod_prod, d.dmov_cod_bode, d.dmov_cod_unid,  
                               (d.dmov_can_dmov - d.dmov_can_entr) as cantidad, 
                                p.prbo_cta_inv, p.prbo_cta_ideb, p.prbo_iva_porc, d.dmov_cun_dmov, dmov_det1_dmov, dmov_iva_porc,
								dmov_cod_lote, dmov_ela_lote, dmov_cad_lote, dmov_cod_serie
                                from saedmov d , saeprbo p where
                                p.prbo_cod_prod = d.dmov_cod_prod and
                                d.dmov_cod_bode = p.prbo_cod_bode and
                                p.prbo_cod_empr = $id_empresa and
                                p.prbo_cod_sucu = $id_sucursal and
                                d.dmov_num_comp = $serial and
                                d.dmov_cod_empr = $id_empresa and
                                d.dmov_cod_sucu = $id_sucursal order by d.dmov_cod_dmov ";
                if ($oIfx->Query($sql)) {
                    if ($oIfx->NumFilas() > 0) {
                        do {
                            $cont         = count($aDataGrid);
                            $cod_dmov     = $oIfx->f('dmov_cod_dmov');
                            $prod_cod     = $oIfx->f('dmov_cod_prod');
                            $bode_cod     = $oIfx->f('dmov_cod_bode');
                            $unid_cod     = $oIfx->f('dmov_cod_unid');
                            $cantidad     = $oIfx->f('cantidad');
                            $costo         = $oIfx->f('dmov_cun_dmov');
                            $cta_inv     = $oIfx->f('prbo_cta_inv');
                            $cta_iva     = $oIfx->f('prbo_cta_ideb');
                            $iva         = $oIfx->f('dmov_iva_porc'); // $oIfx->f('prbo_iva_porc');
                            $detalle     = $oIfx->f('dmov_det1_dmov');

                            $dmov_cod_lote     = $oIfx->f('dmov_cod_lote');
                            $dmov_ela_lote     = $oIfx->f('dmov_ela_lote');
                            $dmov_cad_lote     = $oIfx->f('dmov_cad_lote');
                            $dmov_cod_serie     = $oIfx->f('dmov_cod_serie');

                            // ---------------------------------------------------------------------
                            // VERIFICAMOS SI EXISTEN DEVOLUCIONES AL PROVEEDOR EN LA CLASIFICACION DE LA MERMA
                            // ---------------------------------------------------------------------
                            $sql_merma_prove = "SELECT SUM(cantidad) as cantidad from comercial.devolucion_merma_proveedor where num_comp = $serial and cod_dmov = $cod_dmov and cod_prod = '$prod_cod'";
                            $cantidad_prove_merma = consulta_string($sql_merma_prove, 'cantidad', $oIfxA, 0);
                            if ($cantidad_prove_merma > 0) {
                                $cantidad = round($cantidad - $cantidad_prove_merma, 2);
                            }
                            // ---------------------------------------------------------------------
                            // FIN VERIFICAMOS SI EXISTEN DEVOLUCIONES AL PROVEEDOR EN LA CLASIFICACION DE LA MERMA
                            // ---------------------------------------------------------------------


                            if (!empty($dmov_ela_lote)) {
                                $dmov_ela_lote = $dmov_ela_lote;
                            }

                            if (!empty($dmov_cad_lote)) {
                                $dmov_cad_lote = $dmov_cad_lote;
                            }

                            // TOTAL
                            $total_fac = 0;
                            $descuento = 0;
                            $descuento_2 = 0;
                            $descuento_general = 0;
                            $dsc1 = ($costo * $cantidad * $descuento) / 100;
                            $dsc2 = ((($costo * $cantidad) - $dsc1) * $descuento_2) / 100;
                            if ($descuento_general > 0) {
                                // descto general
                                $dsc3 = ((($costo * $cantidad) - $dsc1 - $dsc2) * $descuento_general) / 100;
                                $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2 + $dsc3)));
                                $tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
                            } else {
                                // sin descuento general
                                $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
                                $tmp = $total_fact_tmp;
                            }

                            $total_fac = round($total_fact_tmp, 2);

                            // total con iva
                            if ($iva > 0) {
                                $total_con_iva = round((($total_fac * $iva) / 100), 2) + $total_fac;
                            } else {
                                $total_con_iva = $total_fac;
                            }

                            $cont = count($aDataGrid);
                            // cantidad
                            $fu->AgregarCampoNumerico($cont . '_cantidad', 'Cantidad|LEFT', false, $cantidad, 40, 40);
                            $fu->AgregarComandoAlCambiarValor($cont . '_cantidad', 'cargar_update_cant(\'' . $cont . '\');');

                            // costo
                            $fu->AgregarCampoNumerico($cont . '_costo', 'Costo|LEFT', false, $costo, 40, 40);
                            $fu->AgregarComandoAlCambiarValor($cont . '_costo', 'cargar_update_cant(\'' . $cont . '\');');

                            // iva
                            $fu->AgregarCampoNumerico($cont . '_iva', 'Iva|LEFT', false, $iva, 40, 40);
                            $fu->AgregarComandoAlCambiarValor($cont . '_iva', 'cargar_update_cant(\'' . $cont . '\');');

                            // descto1
                            $fu->AgregarCampoNumerico($cont . '_desc1', 'Descto1|LEFT', false, 0, 40, 40);
                            $fu->AgregarComandoAlCambiarValor($cont . '_desc1', 'cargar_update_cant(\'' . $cont . '\');');

                            // descto2
                            $fu->AgregarCampoNumerico($cont . '_desc2', 'Descto2|LEFT', false, 0, 40, 40);
                            $fu->AgregarComandoAlCambiarValor($cont . '_desc2', 'cargar_update_cant(\'' . $cont . '\');');

                            $aDataGrid[$cont][$aLabelGrid[0]] = floatval($cont);
                            $aDataGrid[$cont][$aLabelGrid[1]] = $bode_cod;
                            $aDataGrid[$cont][$aLabelGrid[2]] = $prod_cod;
                            $aDataGrid[$cont][$aLabelGrid[3]] = $prod_cod;
                            $aDataGrid[$cont][$aLabelGrid[4]] = $unid_cod;
                            $aDataGrid[$cont][$aLabelGrid[5]] = $fu->ObjetoHtml($cont . '_cantidad');  //$cantidad;
                            $aDataGrid[$cont][$aLabelGrid[6]] = $fu->ObjetoHtml($cont . '_costo'); //costo;
                            $aDataGrid[$cont][$aLabelGrid[7]] = $fu->ObjetoHtml($cont . '_iva'); //iva                
                            $aDataGrid[$cont][$aLabelGrid[8]] = $fu->ObjetoHtml($cont . '_desc1'); // desc1
                            $aDataGrid[$cont][$aLabelGrid[9]] = $fu->ObjetoHtml($cont . '_desc2'); // dec2
                            $aDataGrid[$cont][$aLabelGrid[10]] = $descuento_general;
                            $aDataGrid[$cont][$aLabelGrid[11]] = $total_fac;
                            $aDataGrid[$cont][$aLabelGrid[12]] = $total_con_iva;
                            $aDataGrid[$cont][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                                title = "Presione aqui para Modificar"
                                                                                style="cursor: hand !important; cursor: pointer !important;"
                                                                                onclick="agregar_detalle();"
                                                                                alt="Modificar"
                                                                                align="bottom" />';
                            $aDataGrid[$cont][$aLabelGrid[14]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                                onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
                                                                                onMouseOut="javascript:nd(); return true;"
                                                                                title = "Presione aqui para Eliminar"
                                                                                style="cursor: hand !important; cursor: pointer !important;"
                                                                                onclick="javascript:elimina_detalle(' . $cont . ');"
                                                                                alt="Eliminar"
                                                                                align="bottom" />';
                            $aDataGrid[$cont][$aLabelGrid[15]] = $cta_inv;
                            $aDataGrid[$cont][$aLabelGrid[16]] = $cta_iva;
                            $aDataGrid[$cont][$aLabelGrid[17]] = $dmov_cod_lote;
                            $aDataGrid[$cont][$aLabelGrid[18]] = $dmov_ela_lote;
                            $aDataGrid[$cont][$aLabelGrid[19]] = $dmov_cad_lote;
                            $aDataGrid[$cont][$aLabelGrid[20]] = $detalle;

                            $aDataGrid[$cont][$aLabelGrid[21]] = $preimp;
                            $aDataGrid[$cont][$aLabelGrid[22]] = $serial;
                            $aDataGrid[$cont][$aLabelGrid[23]] = $dmov_cod_serie;


                            $_SESSION['aDataGird'] = $aDataGrid;
                            $sHtml = mostrar_grid($id_empresa);
                            $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
                        } while ($oIfx->SiguienteRegistro());
                    }
                }
                $oIfx->Free();
                $oReturn->script('totales_oc(' . $desc_gen . ');');
                $oReturn->assign("descuento_general", "value", $desc_gen);

                $_SESSION['U_PROF_APROB'] = $array_aprob;
            } // fin if
        } // fin foreach        

        $oReturn->script('cerrar_ventana();');
    } else {
        $oReturn->alert('Por favor seleccione una Pedido...');
    }

    $oReturn->script('cargar_descuento_oc(' . $desc_gen . ');');

    return $oReturn;
}


function recalcular_fpago($aForm = '', $tipo = 0)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN_Ifx;

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oReturn = new xajaxResponse();

    if ($tipo == 1) {
        $fecha_compra = $aForm['fecha_pedido'];
        $clpv_pro_pago = $aForm['plazo'];
        if (empty($clpv_pro_pago)) {
            $clpv_pro_pago = 1;
        }
        $fecha_final = date("Y-m-d", strtotime($fecha_compra . "+ " . $clpv_pro_pago . " days"));
        $oReturn->assign('fecha_entrega', 'value', $fecha_final);


        // Asignamos las fechas a las demas opciones
        $oReturn->assign('fecha_inicio', 'value', $fecha_compra);
        $oReturn->assign('dias_fp', 'value', $clpv_pro_pago);
        $oReturn->assign('fecha_final', 'value', $fecha_final);
    } else {
        $fecha_compra = $aForm['fecha_inicio'];
        $clpv_pro_pago = $aForm['dias_fp'];
        if (empty($clpv_pro_pago)) {
            $clpv_pro_pago = 1;
        }
        $fecha_final = date("Y-m-d", strtotime($fecha_compra . "+ " . $clpv_pro_pago . " days"));
        $oReturn->assign('fecha_final', 'value', $fecha_final);


        // Asignamos las fechas a las demas opciones
        $oReturn->assign('fecha_pedido', 'value', $fecha_compra);
        $oReturn->assign('plazo', 'value', $clpv_pro_pago);
        $oReturn->assign('fecha_entrega', 'value', $fecha_final);
    }



    return $oReturn;
}



function genera_formulario_portafolio($aForm = '', $cliente = '', $op = '', $empresa = '', $sucursal = '')
{

    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oCon = new Dbo;
    $oCon->DSN = $DSN;
    $oCon->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();
    //$idempresa = $_SESSION['U_EMPRESA'];
    //$sucursal = $_SESSION['U_SUCURSAL'];
    $usuario_informix = $_SESSION['U_USER_INFORMIX'];

    unset($_SESSION['ARRAY_DESPACHO']);

    if ($op == 1) {
        $order = "order by prbo_cod_prod";
    } else if ($op == 2) {
        $order = "order by prod_nom_prod";
    }

    $sql = "select 	pp.ppvpr_cod_prod, 		pp.ppvpr_nom_prod, 		pp.ppvpr_cod_bode,
					pp.ppvpr_pre_ult, 		pp.ppvpr_pre_pac, 		pp.ppvpr_dia_entr, 
					pp.ppvpr_cod_alte,		pr.prbo_cco_prbo,		p.prod_cod_prod,
					p.prod_nom_prod,		pr.prbo_cod_unid,
					COALESCE(p.prod_uni_caja,0) as prod_uni_caja,
					COALESCE(pr.prbo_iva_porc,0) as prbo_iva_porc,		
					COALESCE(pr.prbo_ice_porc,0) as prbo_ice_porc,
					COALESCE( pr.prbo_dis_prod,0) as prbo_dis_prod
			from saeprod p, saeprbo pr, saeppvpr pp
			where pp.ppvpr_cod_prod =  p.prod_cod_prod and
			p.prod_cod_prod = pr.prbo_cod_prod and
			p.prod_cod_empr = pp.ppvpr_cod_empr and
			p.prod_cod_sucu = pp.ppvpr_cod_sucu and
			pr.prbo_cod_bode = pp.ppvpr_cod_bode and
			pp.ppvpr_cod_clpv = $cliente and
			p.prod_cod_empr = $empresa and
			p.prod_cod_sucu = $sucursal";

    $sHtml .= '<table align="center" border="0" cellpadding="2" cellspacing="1" width="98%" style="border:#999999 1px solid">
                        <tr><th colspan="7" align="center" class="titulopedido">LISTADO DE PRODUCTOS</th></tr>
                        <tr>
                            <td colspan="7">
                                <table id="productos" table align="center" border="0" cellpadding="2" cellspacing="1" width="100%">
                                    <tr>
                                        <th align="center" bgcolor="#EBF0FA" class="diagrama">NO.</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">BODEGA</th>
                                        <th align="center" bgcolor="#EBF0FA" class="diagrama">CODIGO ITEM
                                            <img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/1downarrow.png"
                                            title = "Ordenar por Codigo Producto";
                                            style="cursor: hand !important; cursor: pointer !important;"
                                            onclick="javascript:ordenar(1);"
                                            alt="Order"/>
                                        </th>
                                        <th align="center" bgcolor="#EBF0FA" class="diagrama">PRODUCTO
                                        <img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/1downarrow.png"
                                            title = "Ordenar por Nombre Producto";
                                            style="cursor: hand !important; cursor: pointer !important;"
                                            onclick="javascript:ordenar(2);"
                                            alt="Order"/>
                                        </th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">UNIDAD</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">PRECIO</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">EMPAQUE</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">CANTIDAD</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">TOTAL</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">PRECIO FINAL</th>
										<th align="center" bgcolor="#EBF0FA" class="diagrama">COSTO UNIT.</th>
										';
    $i = 1;
    $total = 0;
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            unset($array_despacho);
            do {
                $ppvpr_cod_prod = $oIfx->f('ppvpr_cod_prod');
                $ppvpr_nom_prod = $oIfx->f('ppvpr_nom_prod');
                $ppvpr_cod_bode = $oIfx->f('ppvpr_cod_bode');
                $ppvpr_pre_ult     = $oIfx->f('ppvpr_pre_ult');
                $ppvpr_pre_pac    = $oIfx->f('ppvpr_pre_pac');
                $ppvpr_dia_entr    = $oIfx->f('ppvpr_dia_entr');
                $ppvpr_cod_alte    = $oIfx->f('ppvpr_cod_alte');
                $prbo_cco_prbo    = $oIfx->f('prbo_cco_prbo');
                $prod_uni_caja    = $oIfx->f('prod_uni_caja');
                $prbo_cod_unid    = $oIfx->f('prbo_cod_unid');
                $prbo_iva_porc    = $oIfx->f('prbo_iva_porc');
                $prbo_ice_porc    = $oIfx->f('prbo_iva_porc');
                $prbo_dis_prod    = $oIfx->f('prbo_iva_porc');
                $prod_cod_prod    = $oIfx->f('prod_cod_prod');
                $prod_nom_prod    = $oIfx->f('prod_nom_prod');

                //selecciona bodega 
                $sql_bode = "select bode_nom_bode from saebode where bode_cod_empr = $empresa and bode_cod_bode = $ppvpr_cod_bode";
                $bode_nom_bode = consulta_string($sql_bode, 'bode_nom_bode', $oIfxA, '');

                //selecciona unidad
                $sql_unid = "select unid_nom_unid from saeunid where unid_cod_empr = $empresa and unid_cod_unid = $prbo_cod_unid";
                $unid_nom_unid = consulta_string($sql_unid, 'unid_nom_unid', $oIfxA, '');

                $ifu->AgregarCampoNumerico($i . '_ppvpr_pre_pac_' . $prod_cod_prod, 'Precio|left', true, $ppvpr_pre_pac, 50, 20);
                $ifu->AgregarComandoAlEscribir($i . '_ppvpr_pre_pac_' . $prod_cod_prod, 'genera_totales(\'' . $i . '\', \'' . $prod_cod_prod . '\', \'' . $ppvpr_pre_pac . '\', \'' . $prod_uni_caja . '\')');

                //cantidad
                $ifu->AgregarCampoNumerico($i . '_cant_' . $prod_cod_prod, 'Cantidad|left', true, '', 50, 20);
                $ifu->AgregarComandoAlEscribir($i . '_cant_' . $prod_cod_prod, 'genera_totales(\'' . $i . '\', \'' . $prod_cod_prod . '\', \'' . $ppvpr_pre_pac . '\', \'' . $prod_uni_caja . '\')');

                $ifu->AgregarCampoNumerico($i . '_total_' . $prod_cod_prod, 'Total|left', true, '', 50, 20);
                $ifu->AgregarComandoAlPonerEnfoque($i . '_total_' . $prod_cod_prod, 'this.blur()');

                $ifu->AgregarCampoNumerico($i . '_precio_' . $prod_cod_prod, 'Precio|left', true, '', 50, 20);
                $ifu->AgregarComandoAlPonerEnfoque($i . '_precio_' . $prod_cod_prod, 'this.blur()');

                $ifu->AgregarCampoNumerico($i . '_costo_' . $prod_cod_prod, 'Precio|left', true, '', 50, 20);
                $ifu->AgregarComandoAlPonerEnfoque($i . '_costo_' . $prod_cod_prod, 'this.blur()');

                $array_despacho[] = array($i, $prod_cod_prod, $ppvpr_cod_bode, $prbo_iva_porc);

                if ($sClass == 'off')
                    $sClass = 'on';
                else
                    $sClass = 'off';


                $sHtml .= ' <tr height="20" class="' . $sClass . '"
                            onMouseOver="javascript:this.className=\'link\';"
                            onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
                $sHtml .= '<td class="font_face_2" align="center">' . $i . '</td>';
                $sHtml .= '<td class="font_face_2" align="left">' . $bode_nom_bode . '</td>';
                $sHtml .= '<td class="font_face_2" align="left">' . $prod_cod_prod . '</td>';
                $sHtml .= '<td class="font_face_2" align="left">' . $prod_nom_prod . '</td>';
                $sHtml .= '<td class="font_face_2" align="left">' . $unid_nom_unid . '</td>';
                $sHtml .= '<td class="font_face_2" align="right">' . $ifu->ObjetoHtml($i . '_ppvpr_pre_pac_' . $prod_cod_prod) . '</td>';
                $sHtml .= '<td class="font_face_2" align="right">' . $prod_uni_caja . '</td>';
                $sHtml .= '<td class="font_face_2" align="right">' . $ifu->ObjetoHtml($i . '_cant_' . $prod_cod_prod) . '</td>';
                $sHtml .= '<td class="font_face_2" align="right">' . $ifu->ObjetoHtml($i . '_total_' . $prod_cod_prod) . '</td>';
                $sHtml .= '<td class="font_face_2" align="right">' . $ifu->ObjetoHtml($i . '_precio_' . $prod_cod_prod) . '</td>';
                $sHtml .= '<td class="font_face_2" align="right">' . $ifu->ObjetoHtml($i . '_costo_' . $prod_cod_prod) . '</td>';
                $sHtml .= '</tr>';
                $total = 0;
                $i++;
            } while ($oIfx->SiguienteRegistro());
            $sHtml .= '<tr>
                            <td colspan="10" align="right">
                                <input type="button" value="Agregar"
                                onClick="javascript:cargar_productos_portafolio(' . $bodega . ')"
                                class="myButton_GR"
                                style="width:80px; height:20px;"/>
                            </td>
                        </tr>';
        } else {
            $sHtml .= '<tr><td align="left"><span class="fecha_letra">Sin Datos....</span></td></tr>';
        }
    }
    $oIfx->Free();
    $sHtml .= '<tr class="info"><td colspan="10">Su consulta genero ' . ($i - 1) . ' registros de resultado</td>
                            </tr>
                        </table>
                    </td>
                    </tr>';
    $sHtml .= '</table>';

    $oReturn->assign("divFormularioDetallePortafolio", "innerHTML", $sHtml);

    $_SESSION['ARRAY_DESPACHO'] = $array_despacho;

    return $oReturn;
}

function cargar_productos($aForm = '', $idbodega = '', $empresa = '', $sucursal = '')
{
    //Definiciones
    global $DSN, $DSN_Ifx;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $oReturn = new xajaxResponse();

    $aDataGrid = $_SESSION['aDataGird'];
    $aLabelGrid = array('Id', 'Bodega', 'Codigo Item', 'Descripcion', 'Unidad', 'Cantidad', 'Costo', 'Iva', 'Dscto 1', 'Dscto 2', 'Dscto Gral', 'Total', 'Total Con Iva', 'Modificar', 'Eliminar', 'Cuenta', 'Cuenta Iva', 'Orden Compra', 'Serial');

    //$aLabelGrid = $_SESSION['aLabelGirdProd'];
    //$idEmpresa = $_SESSION['U_EMPRESA'];
    //$idSucursal = $_SESSION['U_SUCURSAL'];
    $cliente = $aForm['cliente'];

    $array_depacho = $_SESSION['ARRAY_DESPACHO'];
    $count = count($array_depacho);

    if ($count > 0) {
        foreach ($array_depacho as $val) {
            $i             = $val[0];
            $prod         = $val[1];
            $bode         = $val[2];
            $iva        = $val[3];
            //$cantidad	= $aForm[$i . '_cant_' . $prod];
            $cantidad    = $aForm[$i . '_total_' . $prod];
            $precio        = $aForm[$i . '_precio_' . $prod];
            $costo        = $aForm[$i . '_costo_' . $prod];

            if ($cantidad > 0) {
                $cont = count($aDataGrid);
                // saeprod
                $sql = "select  p.prod_cod_prod,   pr.prbo_cod_unid,  COALESCE(pr.prbo_iva_porc,0) as prbo_iva_porc   ,
							COALESCE(pr.prbo_ice_porc,0) as prbo_ice_porc,
							COALESCE( pr.prbo_dis_prod,0 ) as stock, prod_cod_tpro,
							pr.prbo_cta_inv, pr.prbo_cta_ideb
							from saeprod p, saeprbo pr where
							p.prod_cod_prod = pr.prbo_cod_prod and
							p.prod_cod_empr = $empresa and
							p.prod_cod_sucu = $sucursal and
							pr.prbo_cod_empr = $empresa and
							pr.prbo_cod_bode = $bode and
							p.prod_cod_prod = '$prod'";
                if ($oIfx->Query($sql)) {
                    if ($oIfx->NumFilas() > 0) {
                        $idproducto = $oIfx->f('prod_cod_prod');
                        $idunidad     = $oIfx->f('prbo_cod_unid');
                        $cuenta_inv = $oIfx->f('prbo_cta_inv');
                        $cuenta_iva = $oIfx->f('prbo_cta_ideb');
                    } else {
                        $idproducto    = '';
                        $idunidad    = '';
                        $cuenta_inv = '';
                        $cuenta_iva = '';
                    }
                }
                $oIfx->Free();

                $descuento = 0;
                $descuento_2 = 0;
                $descuento_general = 0;

                // TOTAL
                $total_fac = 0;
                $dsc1 = ($costo * $cantidad * $descuento) / 100;
                $dsc2 = ((($costo * $cantidad) - $dsc1) * $descuento_2) / 100;
                if ($descuento_general > 0) {
                    // descto general
                    $dsc3 = ((($costo * $cantidad) - $dsc1 - $dsc2) * $descuento_general) / 100;
                    $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2 + $dsc3)));
                    $tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
                } else {
                    // sin descuento general
                    $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
                    $tmp = $total_fact_tmp;
                }

                $total_fac = round($total_fact_tmp, 2);

                // total con iva
                if ($iva > 0) {
                    $total_con_iva = round((($total_fac * $iva)  / 100), 2) + $total_fac;
                } else {
                    $total_con_iva = $total_fac;
                }

                // cantidad
                $fu->AgregarCampoNumerico($cont . '_cantidad', 'Cantidad|LEFT', false, $cantidad, 40, 40);
                $fu->AgregarComandoAlCambiarValor($cont . '_cantidad', 'cargar_update_cant(\'' . $cont . '\');');

                // costo
                $fu->AgregarCampoNumerico($cont . '_costo', 'Costo|LEFT', false, $costo, 40, 40);
                $fu->AgregarComandoAlCambiarValor($cont . '_costo', 'cargar_update_cant(\'' . $cont . '\');');

                // iva
                $fu->AgregarCampoNumerico($cont . '_iva', 'Iva|LEFT', false, $iva, 40, 40);
                $fu->AgregarComandoAlCambiarValor($cont . '_iva', 'cargar_update_cant(\'' . $cont . '\');');

                // descto1
                $fu->AgregarCampoNumerico($cont . '_desc1', 'Descto1|LEFT', false, $descuento, 40, 40);
                $fu->AgregarComandoAlCambiarValor($cont . '_desc1', 'cargar_update_cant(\'' . $cont . '\');');

                // descto2
                $fu->AgregarCampoNumerico($cont . '_desc2', 'Descto2|LEFT', false, $descuento_2, 40, 40);
                $fu->AgregarComandoAlCambiarValor($cont . '_desc2', 'cargar_update_cant(\'' . $cont . '\');');

                $aDataGrid[$cont][$aLabelGrid[0]] = floatval($cont);
                $aDataGrid[$cont][$aLabelGrid[1]] = $bode;
                $aDataGrid[$cont][$aLabelGrid[2]] = $prod;
                $aDataGrid[$cont][$aLabelGrid[3]] = $prod;
                $aDataGrid[$cont][$aLabelGrid[4]] = $idunidad;
                $aDataGrid[$cont][$aLabelGrid[5]] = $fu->ObjetoHtml($cont . '_cantidad');  //$cantidad;
                $aDataGrid[$cont][$aLabelGrid[6]] = $fu->ObjetoHtml($cont . '_costo'); //costo;
                $aDataGrid[$cont][$aLabelGrid[7]] = $fu->ObjetoHtml($cont . '_iva'); //iva                
                $aDataGrid[$cont][$aLabelGrid[8]] = $fu->ObjetoHtml($cont . '_desc1'); // desc1
                $aDataGrid[$cont][$aLabelGrid[9]] = $fu->ObjetoHtml($cont . '_desc2'); // dec2
                $aDataGrid[$cont][$aLabelGrid[10]] = $descuento_general;
                $aDataGrid[$cont][$aLabelGrid[11]] = $total_fac;
                $aDataGrid[$cont][$aLabelGrid[12]] = $total_con_iva;
                $aDataGrid[$cont][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
                                                                                        title = "Presione aqui para Modificar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="agregar_detalle();"
                                                                                        alt="Modificar"
                                                                                        align="bottom" />';
                $aDataGrid[$cont][$aLabelGrid[14]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
                                                                                        onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
                                                                                        onMouseOut="javascript:nd(); return true;"
                                                                                        title = "Presione aqui para Eliminar"
                                                                                        style="cursor: hand !important; cursor: pointer !important;"
                                                                                        onclick="javascript:elimina_detalle(' . $cont . ');"
                                                                                        alt="Eliminar"
                                                                                        align="bottom" />';
                $aDataGrid[$cont][$aLabelGrid[15]] = $cuenta_inv;
                $aDataGrid[$cont][$aLabelGrid[16]] = $cuenta_iva;
                $aDataGrid[$cont][$aLabelGrid[17]] = '';
                $aDataGrid[$cont][$aLabelGrid[18]] = 0;

                $_SESSION['aDataGird'] = $aDataGrid;
                $sHtml = mostrar_grid($empresa);
                $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
            } //fin if cantidad
        }
        $oReturn->script('totales();');
        $oReturn->script('cerrar_ventana();');
    } else {
        $oReturn->alert('No existen datos para generar Grid...');
    }
    return $oReturn;
}

function clave_acceso($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo;
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    $idempresa     = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $aDataGrid = $_SESSION['aDataGird'];
    $aLabelGrid = array('Id', 'Bodega', 'Codigo Item', 'Descripcion', 'Unidad', 'Cantidad', 'Costo', 'Iva', 'Dscto 1', 'Dscto 2', 'Dscto Gral', 'Total', 'Total Con Iva', 'Modificar', 'Eliminar', 'Cuenta', 'Cuenta Iva', 'Orden Compra', 'Serial');


    //variables formulario
    $clave_acceso    = $aForm['clave_acceso'];
    $pos              = $aForm['clave_acceso'];
    $ambiente_sri     = $aForm['ambiente_sri'];
    //$ruc			= $aForm['ruc'];
    $cliente        = $aForm['cliente'];

    $sql = "select empr_ruc_empr from saeempr where empr_cod_empr = $idempresa ";
    $ruc = consulta_string($sql, 'empr_ruc_empr', $oIfx, 0);


    try {
        $clientOptions = array(
            "useMTOM" => FALSE,
            'trace' => 1,
            'stream_context' => stream_context_create(array('http' => array('protocol_version' => 1.0)))
        );

        if ($ambiente_sri == 'S') {
            $wsdlAutoComp[$pos] = new  SoapClient("https://cel.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantes?wsdl", $clientOptions);
        } else {
            $wsdlAutoComp[$pos] = new  SoapClient("https://celcer.sri.gob.ec/comprobantes-electronicos-ws/AutorizacionComprobantes?wsdl", $clientOptions);
        }

        //RECUPERA LA AUTORIZACION DEL COMPROBANTE
        $aClave = array("claveAccesoComprobante" => $clave_acceso);

        $autoComp[$pos] = new stdClass();
        $autoComp[$pos] = $wsdlAutoComp[$pos]->autorizacionComprobante($aClave);

        $RespuestaAutorizacionComprobante[$pos]    = $autoComp[$pos]->RespuestaAutorizacionComprobante;
        $claveAccesoConsultada[$pos]             = $RespuestaAutorizacionComprobante[$pos]->claveAccesoConsultada;
        $autorizaciones[$pos]                     = $RespuestaAutorizacionComprobante[$pos]->autorizaciones;
        $autorizacion[$pos]                        = $autorizaciones[$pos]->autorizacion;

        if (count($autorizacion[$pos]) > 1) {
            $estado[$pos]                 = $autorizacion[$pos][0]->estado;
            $numeroAutorizacion[$pos]     = $autorizacion[$pos][0]->numeroAutorizacion;
            $fechaAutorizacion[$pos]     = $autorizacion[$pos][0]->fechaAutorizacion;
            $ambiente[$pos]             = $autorizacion[$pos][0]->ambiente;
            $comprobante[$pos]             = $autorizacion[$pos][0]->comprobante;
            $mensajes[$pos]             = $autorizacion[$pos][0]->mensajes;
            $mensaje[$pos]                 = $mensajes[$pos]->mensaje;
        } else {
            $estado[$pos]                 = $autorizacion[$pos]->estado;
            $numeroAutorizacion[$pos]     = $autorizacion[$pos]->numeroAutorizacion;
            $fechaAutorizacion[$pos]     = $autorizacion[$pos]->fechaAutorizacion;
            $ambiente[$pos]             = $autorizacion[$pos]->ambiente;
            $comprobante[$pos]             = $autorizacion[$pos]->comprobante;
            $mensajes[$pos]             = $autorizacion[$pos]->mensajes;
            $mensaje[$pos]                 = $mensajes[$pos]->mensaje;
        }

        $xml    =    '';
        /*$xml 	.=	'<?xml version="1.0" encoding="UTF-8"?>';*/
        //$xml 	.=	'<autorizacion>';
        //$xml 	.=	"<estado>$estado[$pos]</estado>";
        //$xml	.=	"<numeroAutorizacion>$numeroAutorizacion[$pos]</numeroAutorizacion>";
        //$xml 	.=	"<fechaAutorizacion>$fechaAutorizacion[$pos]</fechaAutorizacion>";
        //$xml 	.=	"<ambiente>$ambiente[$pos]</ambiente>";
        //$xml 	.=	"<comprobante><![CDATA[$comprobante[$pos]]]></comprobante>";
        $xml     .=    "$comprobante[$pos]";
        //$xml 	.=	'</autorizacion>';


        if ($estado[$pos] == 'AUTORIZADO') {

            //$oReturn->alert("COMPROBANTE: $estado[$pos] $clave_acceso");

            // GUARDAR EN XML
            // CREAR CARPETA ANEXO
            $serv = "C:";
            $ruta = $serv . "/Doc Electronicos Web SRI";
            // CARPETA EMPRESA
            $ruta_empr = $ruta . "/" . $idempresa;
            if (!file_exists($ruta)) {
                mkdir($ruta);
            }

            if (!file_exists($ruta_empr)) {
                mkdir($ruta_empr);
            }

            // ruta del xml
            $nombre = $clave_acceso . ".xml";
            $archivo = fopen($nombre, "w+");
            fwrite($archivo, $xml);
            fclose($archivo);

            // ruta del xml
            $archivo_xml = fopen($ruta_empr . '/' . $nombre, "w+");
            $ruta_xml    = $ruta_empr . '/' . $nombre;
            fwrite($archivo_xml, $xml);
            fclose($archivo_xml);

            /*$dia = substr($claveAccesoConsultada[$pos], 0, 2); 
            $mes = substr($claveAccesoConsultada[$pos], 2, 2); 
            $an = substr($claveAccesoConsultada[$pos], 4, 4);*/

            $xmlParse             = simplexml_load_file($ruta_xml);
            /*$autorizacion 	= $xmlParse->autorizacion;
			$estado 			= $xmlParse->estado;
			$comprobante 		= $xmlParse->comprobante;
			$numeroAutorizacion = $xmlParse->numeroAutorizacion;*/

            //$ruc = $xmlParse->comprobante->factura->infoTributaria;

            //foreach ($xmlParse->comprobante as $comprobante) {
            //$factura 		= $comprobante->factura;
            //$infoTributaria = $factura->infoTributaria;
            //$razonSocial 	= $infoTributaria->razonSocial;

            //$oReturn->alert('b'.$razonSocial);
            //}

            $estab             = $xmlParse->infoTributaria->estab;
            $ptoEmi         = $xmlParse->infoTributaria->ptoEmi;
            $secuencial     = $xmlParse->infoTributaria->secuencial;
            $identificacionComprador = $xmlParse->infoFactura->identificacionComprador;
            $detalles         = $xmlParse->detalles->detalle;

            $descuento_2 = 0;
            $descuento_general = 0;
            $total_fac = 0;
            $total_fact_tmp = 0;
            foreach ($detalles as $detalle) {
                $codigoPrincipal    = $detalle->codigoPrincipal;
                $codigoAuxiliar     = $detalle->codigoAuxiliar;
                $descripcion         = $detalle->descripcion;
                $cantidad             = $detalle->cantidad;
                $costo                 = $detalle->precioUnitario;
                $descuento             = $detalle->descuento;
                $precioTotalSinImpuesto    = $detalle->precioTotalSinImpuesto;

                $codigoPrincipal    = $codigoPrincipal . '';
                $codigoAuxiliar     = $codigoAuxiliar . '';
                $descripcion         = $descripcion . '';
                $cantidad             = $cantidad . '';
                $costo                 = $costo . '';
                $descuento             = $descuento . '';
                $precioTotalSinImpuesto    = $precioTotalSinImpuesto . '';

                $cont = count($aDataGrid);
                // saeprod

                $sql = "select 	pp.ppvpr_cod_prod, 		pp.ppvpr_nom_prod, 		pp.ppvpr_cod_bode,
								pp.ppvpr_pre_ult, 		pp.ppvpr_pre_pac, 		pp.ppvpr_dia_entr, 
								pp.ppvpr_cod_alte,		pr.prbo_cco_prbo,		p.prod_cod_prod,
								p.prod_nom_prod,		pr.prbo_cod_unid,
								COALESCE(p.prod_uni_caja,0) as prod_uni_caja,
								COALESCE(pr.prbo_iva_porc,0) as prbo_iva_porc,		
								COALESCE(pr.prbo_ice_porc,0) as prbo_ice_porc,
								COALESCE( pr.prbo_dis_prod,0) as prbo_dis_prod,
								pr.prbo_cta_inv, pr.prbo_cta_ideb
					from saeprod p, saeprbo pr, saeppvpr pp
					where pp.ppvpr_cod_prod =  p.prod_cod_prod and
					p.prod_cod_prod = pr.prbo_cod_prod and
					p.prod_cod_empr = pp.ppvpr_cod_empr and
					p.prod_cod_sucu = pp.ppvpr_cod_sucu and
					pr.prbo_cod_bode = pp.ppvpr_cod_bode and
					pp.ppvpr_cod_clpv = $cliente and
					p.prod_cod_empr = $idempresa and
					p.prod_cod_sucu = $idsucursal and
					(pp.ppvpr_cod_prod = '$codigoPrincipal' or pp.ppvpr_cod_alte = '$codigoAuxiliar')";

                if ($oIfx->Query($sql)) {
                    if ($oIfx->NumFilas() > 0) {
                        $prod_cod_prod    = $oIfx->f('prod_cod_prod');
                        $ppvpr_cod_bode = $oIfx->f('ppvpr_cod_bode');
                        $prbo_cod_unid     = $oIfx->f('prbo_cod_unid');
                        $cuenta_inv     = $oIfx->f('prbo_cta_inv');
                        $cuenta_iva     = $oIfx->f('prbo_cta_ideb');
                        $prbo_iva_porc  = $oIfx->f('prbo_iva_porc');

                        $dsc1 = ($costo * $cantidad * $descuento) / 100;
                        $dsc2 = ((($costo * $cantidad) - $dsc1) * $descuento_2) / 100;
                        if ($descuento_general > 0) {
                            // descto general
                            $dsc3 = ((($costo * $cantidad) - $dsc1 - $dsc2) * $descuento_general) / 100;
                            $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2 + $dsc3)));
                            $tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
                        } else {
                            // sin descuento general
                            $total_fact_tmp = ((($costo * $cantidad) - ($dsc1 + $dsc2)));
                            $tmp = $total_fact_tmp;
                        }

                        $total_fac = round($total_fact_tmp, 2);

                        // total con iva
                        if ($prbo_iva_porc > 0) {
                            $total_con_iva = round((($total_fac * $prbo_iva_porc)  / 100), 2) + $total_fac;
                        } else {
                            $total_con_iva = $total_fac;
                        }

                        // cantidad
                        $fu->AgregarCampoNumerico($cont . '_cantidad', 'Cantidad|LEFT', false, $cantidad, 40, 40);
                        $fu->AgregarComandoAlCambiarValor($cont . '_cantidad', 'cargar_update_cant(\'' . $cont . '\');');

                        // costo
                        $fu->AgregarCampoNumerico($cont . '_costo', 'Costo|LEFT', false, $costo, 40, 40);
                        $fu->AgregarComandoAlCambiarValor($cont . '_costo', 'cargar_update_cant(\'' . $cont . '\');');

                        // iva
                        $fu->AgregarCampoNumerico($cont . '_iva', 'Iva|LEFT', false, $prbo_iva_porc, 40, 40);
                        $fu->AgregarComandoAlCambiarValor($cont . '_iva', 'cargar_update_cant(\'' . $cont . '\');');

                        // descto1
                        $fu->AgregarCampoNumerico($cont . '_desc1', 'Descto1|LEFT', false, $descuento, 40, 40);
                        $fu->AgregarComandoAlCambiarValor($cont . '_desc1', 'cargar_update_cant(\'' . $cont . '\');');

                        // descto2
                        $fu->AgregarCampoNumerico($cont . '_desc2', 'Descto2|LEFT', false, $descuento_2, 40, 40);
                        $fu->AgregarComandoAlCambiarValor($cont . '_desc2', 'cargar_update_cant(\'' . $cont . '\');');

                        $aDataGrid[$cont][$aLabelGrid[0]] = floatval($cont);
                        $aDataGrid[$cont][$aLabelGrid[1]] = $ppvpr_cod_bode;
                        $aDataGrid[$cont][$aLabelGrid[2]] = $prod_cod_prod;
                        $aDataGrid[$cont][$aLabelGrid[3]] = $prod_cod_prod;
                        $aDataGrid[$cont][$aLabelGrid[4]] = $prbo_cod_unid;
                        $aDataGrid[$cont][$aLabelGrid[5]] = $fu->ObjetoHtml($cont . '_cantidad');  //$cantidad;
                        $aDataGrid[$cont][$aLabelGrid[6]] = $fu->ObjetoHtml($cont . '_costo'); //costo;
                        $aDataGrid[$cont][$aLabelGrid[7]] = $fu->ObjetoHtml($cont . '_iva'); //iva                
                        $aDataGrid[$cont][$aLabelGrid[8]] = $fu->ObjetoHtml($cont . '_desc1'); // desc1
                        $aDataGrid[$cont][$aLabelGrid[9]] = $fu->ObjetoHtml($cont . '_desc2'); // dec2
                        $aDataGrid[$cont][$aLabelGrid[10]] = $descuento_general;
                        $aDataGrid[$cont][$aLabelGrid[11]] = $total_fac;
                        $aDataGrid[$cont][$aLabelGrid[12]] = $total_con_iva;
                        $aDataGrid[$cont][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
																								title = "Presione aqui para Modificar"
																								style="cursor: hand !important; cursor: pointer !important;"
																								onclick="agregar_detalle();"
																								alt="Modificar"
																								align="bottom" />';
                        $aDataGrid[$cont][$aLabelGrid[14]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																								onMouseOver="drc(\'Presione aqui para Eliminar\', \'Eliminar\'); return true;"
																								onMouseOut="javascript:nd(); return true;"
																								title = "Presione aqui para Eliminar"
																								style="cursor: hand !important; cursor: pointer !important;"
																								onclick="javascript:elimina_detalle(' . $cont . ');"
																								alt="Eliminar"
																								align="bottom" />';
                        $aDataGrid[$cont][$aLabelGrid[15]] = $cuenta_inv;
                        $aDataGrid[$cont][$aLabelGrid[16]] = $cuenta_iva;
                        $aDataGrid[$cont][$aLabelGrid[17]] = '';
                        $aDataGrid[$cont][$aLabelGrid[18]] = 0;

                        $_SESSION['aDataGird'] = $aDataGrid;
                        $sHtml = mostrar_grid($idempresa);
                        $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
                    }
                }
                $oIfx->Free();
                //$oReturn->alert($descripcion.'');
            }


            $serie = $estab . $ptoEmi;
            $secuencial = $secuencial . '';



            if ($ruc == $identificacionComprador . '') {
                $oReturn->alert('Validacion ejecutada correctamente...');
                $oReturn->assign('auto_prove', 'value', $numeroAutorizacion[$pos]);
                $oReturn->assign('serie_prove', 'value', $serie);
                $oReturn->assign('factura', 'value', $secuencial);
                $oReturn->script('totales();');
            } else {
                $oReturn->alert('El numero de identificacion del Proveedor: ' . $ruc . ' no coincide con la identificacion del archivo xml: ' . $identificacionComprador);
            }

            //$oReturn->alert($ruc);

            /*foreach ($xmlParse->comprobante as $val){
				$oReturn->alert($val);
			}*/
            //$oReturn->alert($ruta_xml);
            //$oReturn->alert($ruc);


        } else {
            $informacionAdicional = (strtoupper($mensaje[$clave_acceso]->informacionAdicional));
            $informacionAdicional = preg_replace('([^A-Za-z0-9 ])', '', strtoupper($mensaje[$clave_acceso][0]->informacionAdicional));
            $informacionAdicional = htmlspecialchars_decode($informacionAdicional);
            $oReturn->alert('Error...' . $informacionAdicional);
        }
    } catch (SoapFault $e) {
        $oReturn->alert($pos . ' NO HUBO CONECCION AL SRI (AUTORIZAR)');
    }

    return $oReturn;
}



function orden_compra_reporte($aForm = '')
{

    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo();
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa  = $_SESSION['U_EMPRESA'];
    $idsucursal = $aForm['sucursal'];

    $oReturn = new xajaxResponse();

    $sHtml .= ' <table class="table table-striped table-condensed" style="width: 90%; margin-bottom: 0px;" align="center">
                    <tr>
                        <td class="info">No</td>
						<td class="info" align="center">Orden Compra</td>
                        <td class="info" align="center">Proveedor</td>
                        <td class="info" align="center">Fecha</td>                        
                        <td class="info" align="center">Detalle</td>
						<td class="info" align="center">Total</td>
                    </tr>';

    $sql = "SELECT distinct( minv_num_comp),   minv_fmov,      clpv_nom_clpv,   minv_num_sec, minv_cod_clpv,  minv_dege_minv,
				(COALESCE(minv_tot_minv,0) - COALESCE(minv_dge_valo,0) + COALESCE(minv_iva_valo,0) + COALESCE(minv_otr_valo,0) - COALESCE(minv_fle_minv,0) + COALESCE(minv_val_ice,0) ) total
				FROM saeminv,    saeclpv,    saedmov   WHERE 
				minv_cod_clpv = clpv_cod_clpv  and  
				minv_num_comp = dmov_num_comp and  
				minv_est_minv = '1'  and 
				minv_cod_tran in  ( select defi_cod_tran from saedefi Where 
										defi_tip_defi  = '4' and 
										defi_cod_empr  = $idempresa and 
										defi_cod_modu  = 10)  AND  
				minv_cod_empr = $idempresa  AND  
				minv_cod_sucu = $idsucursal AND  
				clpv_cod_empr = $idempresa and
				dmov_can_dmov <> dmov_can_entr  and
				(( minv_cer_sn is null) or ( minv_cer_sn = 'N' ) )";
    //$oReturn->alert($sql);
    $i = 1;
    $total = 0;
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            do {
                $fec_oc     = $oIfx->f('minv_fmov');
                $minv_sec     = $oIfx->f('minv_num_sec');
                $clpv_cod     = $oIfx->f('minv_cod_clpv');
                $clpv_nom     = $oIfx->f('clpv_nom_clpv');
                $serial     = $oIfx->f('minv_num_comp');
                $monto         = round($oIfx->f('total'), 2);

                $sClass = ($sClass == 'off') ? $sClass = 'on' : $sClass = 'off';
                $sHtml .= '<tr height="20" class="' . $sClass . '"
										onMouseOver="javascript:this.className=\'link\';"
										style="cursor: hand !important; cursor: pointer !important;"
										onMouseOut="javascript:this.className=\'' . $sClass . '\';"
										onClick="javascript:guia_detalle(\'' . $id_cliente . '\',\'' . $guia_cod_guia . '\');">';

                $sHtml .= '<td>' . $i . '</td>';
                $sHtml .= '<td>' . $minv_sec . '</td>';
                $sHtml .= '<td>' . $clpv_nom . '</td>';
                $sHtml .= '<td align="right">' . $fec_oc . '</td>';
                $sHtml .= '<td align="right" >
								<div class="btn btn-primary btn-sm" onClick="javascript:cargar_oc_det_gen(\'' . $serial . '\', \'' . $idempresa . '\', \'' . $idsucursal . '\')" >
									<span class="glyphicon glyphicon-cog"></span>
									Detalle
								</div>
						   </td>';
                $sHtml .= '<td align="right">' . $monto . '</td>';
                $sHtml .= '</tr>';

                $i++;
                $total += $monto;
            } while ($oIfx->SiguienteRegistro());
            $sHtml .= '<tr height="25">';
            $sHtml .= '<td></td>';
            $sHtml .= '<td></td>';
            $sHtml .= '<td></td>';
            $sHtml .= '<td align="right"></td>';
            $sHtml .= '<td align="right" class="fecha_letra">TOTAL:</td>';
            $sHtml .= '<td align="right" class="fecha_letra">' . $total . '</td>';
            $sHtml .= '</tr>';
        }
    }
    $sHtml .= '</table>';

    $modal  = '<div id="mostrarmodal" class="modal fade" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">ORDEN DE COMPRA</h4>
                        </div>
                        <div class="modal-body">';
    $modal .= $sHtml;
    $modal .= '          </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
             </div>';

    $oReturn->assign("extra", "innerHTML", $modal);
    $oReturn->script("abre_modal();");

    return $oReturn;
}



function orden_compra_reporte_det($serial, $idempresa, $idsucursal, $aForm = '')
{

    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo();
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $oIfxA = new Dbo();
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oReturn = new xajaxResponse();

    $sHtml .= ' <table class="table table-striped table-condensed" style="width: 90%; margin-bottom: 0px;" align="center">
                    <tr>
                        <td class="info">No</td>
						<td class="info" align="center">Codigo</td>
                        <td class="info" align="center">Producto</td>
						<td class="info" align="center">Lote</td>             
                        <td class="info" align="center">Cantidad</td>                        
                        <td class="info" align="center">Costo</td>
						<td class="info" align="center">Total</td>
                    </tr>';

    $sql = "select dmov_cod_prod, dmov_cod_bode, dmov_cod_unid,
				dmov_can_dmov, dmov_cun_dmov, dmov_cto_dmov, dmov_cod_lote, dmov_cod_serie
				from saedmov where
				dmov_cod_empr = $idempresa and
				dmov_cod_sucu = $idsucursal and
				dmov_num_comp = $serial ";
    //$oReturn->alert($sql);
    $i = 1;
    $total = 0;
    if ($oIfx->Query($sql)) {
        if ($oIfx->NumFilas() > 0) {
            do {
                $codigo    = ($oIfx->f('dmov_cod_prod'));
                $sql = "select prod_nom_prod from saeprod where prod_cod_empr = $idempresa and prod_cod_prod = '$codigo' ";
                if ($oIfxA->Query($sql)) {
                    if ($oIfxA->NumFilas() > 0) {
                        $nom_prod  = htmlentities($oIfxA->f('prod_nom_prod'));
                    }
                }

                $cant      = $oIfx->f('dmov_can_dmov');
                $costo     = $oIfx->f('dmov_cun_dmov');
                $subt      = $oIfx->f('dmov_cto_dmov');
                $lote      = $oIfx->f('dmov_cod_lote');
                $serie      = $oIfx->f('dmov_cod_serie');

                $sClass = ($sClass == 'off') ? $sClass = 'on' : $sClass = 'off';
                $sHtml .= '<tr height="20" class="' . $sClass . '"
										onMouseOver="javascript:this.className=\'link\';"
										style="cursor: hand !important; cursor: pointer !important;"
										onMouseOut="javascript:this.className=\'' . $sClass . '\';"
										onClick="javascript:guia_detalle(\'' . $id_cliente . '\',\'' . $guia_cod_guia . '\');">';

                $sHtml .= '<td>' . $i . '</td>';
                $sHtml .= '<td>' . $codigo . '</td>';
                $sHtml .= '<td>' . $nom_prod . '</td>';
                $sHtml .= '<td>' . $lote . '</td>';
                $sHtml .= '<td align="right">' . $cant . '</td>';
                $sHtml .= '<td align="right">' . $costo . '</td>';
                $sHtml .= '<td align="right">' . $subt . '</td>';
                $sHtml .= '</tr>';

                $i++;
                $total += $subt;
            } while ($oIfx->SiguienteRegistro());
            $sHtml .= '<tr height="25">';
            $sHtml .= '<td></td>';
            $sHtml .= '<td></td>';
            $sHtml .= '<td align="right"></td>';
            $sHtml .= '<td align="right"></td>';
            $sHtml .= '<td align="right"></td>';
            $sHtml .= '<td align="right" class="fecha_letra">TOTAL:</td>';
            $sHtml .= '<td align="right" class="fecha_letra">' . $total . '</td>';
            $sHtml .= '</tr>';
        }
    }
    $sHtml .= '</table>';

    $modal  = '<div id="mostrarmodal2" class="modal fade" role="dialog" style="z-index: 99999999999;">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">ORDEN DE COMPRA DETALLE</h4>
                        </div>
                        <div class="modal-body">';
    $modal .= $sHtml;
    $modal .= '          </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
             </div>';

    $oReturn->assign("extra2", "innerHTML", $modal);
    $oReturn->script("abre_modal2();");

    return $oReturn;
}


function generaReporteCompras($aForm = '')
{
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    //variables de sesion
    unset($_SESSION['ARRAY_ADJUNTOS_FPRV']);
    $idempresa = $_SESSION['U_EMPRESA'];

    //varibales del formulario
    $cliente = $aForm['cliente'];
    $codigo = $aForm['codigo_producto'];
    $sucursal = $aForm['sucursal'];

    try {

        $sHtml .= '<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title" id="myModalLabel">REPORTE DE COMPRAS PROVEEDOR</h4>
						</div>
						<div class="modal-body">';

        $sHtml .= '<table class="table table-striped table-bordered table-hover table-condensed">';
        $sHtml .= '<tr class="info">
						<td>N°</td>
						<td>PROVEEDOR</td>
						<td>FECHA</td>
						<td>FACTURA</td>
						<td>CODIGO</td>
						<td>PRODUCTO</td>
						<td>CANITDAD</td>
						<td>COSTO</td>
						<td>TOTAL</td>
					</tr>';

        $sqlTmp = '';
        if (!empty($codigo)) {
            $sqlTmp = " ";
        }
        $sql = "select m.minv_num_comp, m.minv_fmov, d.dmov_cod_prod, p.prod_nom_prod, 
				round(d.dmov_can_dmov,2) as cantidad, 
				round(d.dmov_cun_dmov,2) as costo, 
				c.clpv_ruc_clpv, c.clpv_nom_clpv, m.minv_fac_prov
				from saeminv m, saedmov d, saeclpv c, saeprod p
				where
				m.minv_cod_empr = d.dmov_cod_empr and
				m.minv_cod_sucu = d.dmov_cod_sucu and
				m.minv_num_comp = d.dmov_num_comp and
				c.clpv_cod_empr = m.minv_cod_empr and
				c.clpv_cod_clpv = m.minv_cod_clpv and
				d.dmov_cod_prod = p.prod_cod_prod and
				d.dmov_cod_empr = p.prod_cod_empr and
				d.dmov_cod_sucu = p.prod_cod_sucu and
				m.minv_cod_empr = $idempresa and
				m.minv_cod_sucu = $sucursal and
				c.clpv_clopv_clpv = 'PV' and
				m.minv_cod_tran = '002' and
				c.clpv_cod_clpv = $cliente and
				m.minv_est_minv <> '0' and
				d.dmov_cod_prod = '$codigo'
				order by 2 desc";
        //$oReturn->alert($sql);		   
        if ($oIfx->Query($sql)) {
            if ($oIfx->NumFilas() > 0) {
                $i = 1;
                $totalCant = 0;
                $totalCosto = 0;
                $granTotal = 0;
                unset($arrayCtrl);
                do {
                    $minv_num_comp = $oIfx->f('minv_num_comp');
                    $minv_fmov = cambioFecha($oIfx->f('minv_fmov'), 'mm/dd/aaaa', 'dd/mm/aaaa');
                    $dmov_cod_prod = $oIfx->f('dmov_cod_prod');
                    $prod_nom_prod = $oIfx->f('prod_nom_prod');
                    $cantidad = $oIfx->f('cantidad');
                    $costo = $oIfx->f('costo');
                    $clpv_ruc_clpv = $oIfx->f('clpv_ruc_clpv');
                    $clpv_nom_clpv = $oIfx->f('clpv_nom_clpv');
                    $minv_fac_prov = $oIfx->f('minv_fac_prov');

                    $total = $cantidad * $costo;

                    $arrayCtrl[$i] = $minv_fac_prov;

                    if ($i > 0) {
                        if ($arrayCtrl[$i] == $arrayCtrl[$i - 1]) {
                            $minv_fac_prov = '';
                            $clpv_nom_clpv = '';
                        }
                    }

                    $sHtml .= '<tr>
								   <td align="center">' . $i . '</td>
								   <td align="left">' . $clpv_nom_clpv . '</td>
								   <td align="left">' . $minv_fmov . '</td>
								   <td align="left">' . $minv_fac_prov . '</td>
								   <td align="left">' . $dmov_cod_prod . '</td>
								   <td align="left">' . $prod_nom_prod . '</td>
								   <td align="right">' . $cantidad . '</td>
								   <td align="right">' . $costo . '</td>
								   <td align="right">' . $total . '</td>
							   </tr>';
                    $i++;
                    $totalCant += $cantidad;
                    $totalCosto += $costo;
                    $granTotal += $total;
                } while ($oIfx->SiguienteRegistro());
                $sHtml .= '<tr class="danger">
							   <td align="right" colspan="6">TOTAL:</td>
							   <td align="right">' . $totalCant . '</td>
							   <td align="right">' . $totalCosto . '</td>
							   <td align="right">' . $granTotal . '</td>
						   </tr>';
            }
        }
        $oIfx->Free();

        $sHtml .= '</table>';

        $sHtml .= '</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-primary" data-dismiss="modal">Procesar</button>
						</div>
					</div>
				</div>';

        $oReturn->assign("miModal", "innerHTML", $sHtml);
    } catch (Exception $e) {
        $oReturn->alert($e->getMessage());
    }

    return $oReturn;
}


function cargar_electronica($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa   = $_SESSION['U_EMPRESA'];
    $oReturn      = new xajaxResponse();

    $electronica = $aForm['electronica'];
    $idsucursal  = $aForm['sucursal'];

    if ($electronica == 'S') {
        $sql = "select retp_sec_retp, retp_num_seri, retp_fech_cadu , retp_num_auto
							from saeretp where 
							retp_cod_empr = $idempresa and
							retp_cod_sucu = $idsucursal and
							retp_act_retp = 1 and 
							retp_elec_sn  = 'S' ";
        $num_rete     = consulta_string($sql, 'retp_sec_retp', $oIfx, '');
        $num_rete     = secuencial(2, '', $num_rete, 9);
        $seri_rete       = consulta_string($sql, 'retp_num_seri', $oIfx, '');
        $ret_fec_auto = consulta_string($sql, 'retp_fech_cadu', $oIfx, date("Y-m-d"));
        $rete_auto    = consulta_string($sql, 'retp_num_auto', $oIfx, '');

        $oReturn->script("automatico();");
    } else {
        $sql = "select retp_sec_retp, retp_num_seri, retp_fech_cadu , retp_num_auto
							from saeretp where 
							retp_cod_empr = $idempresa and
							retp_cod_sucu = $idsucursal and
							retp_act_retp = 1 and 
							COALESCE(retp_elec_sn,'N')  = 'N' ";
        $num_rete     = consulta_string($sql, 'retp_sec_retp', $oIfx, '');
        $num_rete     = secuencial(2, '', $num_rete, 9);
        $seri_rete       = consulta_string($sql, 'retp_num_seri', $oIfx, '');
        $ret_fec_auto = consulta_string($sql, 'retp_fech_cadu', $oIfx, date("Y-m-d"));
        $rete_auto    = consulta_string($sql, 'retp_num_auto', $oIfx, '');
        $oReturn->script("manual();");
    }

    $oReturn->assign("ret_num",   "value", $num_rete);
    $oReturn->assign("serie_rete", "value", $seri_rete);
    $oReturn->assign("auto_rete",  "value", $rete_auto);
    $oReturn->assign("cad_rete",   "value", $ret_fec_auto);

    return $oReturn;
}


// LOTES
function form_lote($id, $aForm = '')
{

    global $DSN, $DSN_Ifx;
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo();
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $oReturn = new xajaxResponse();

    $idempresa     = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $aDataGrid  = $_SESSION['aDataGird'];

    $prod_cod     = $aDataGrid[$id]['Codigo Item'];
    $cant         = $aForm[$id . '_cantidad'];

    $sql         = "select prod_nom_prod, COALESCE(prod_lot_sino,'N') as prod_lot_sino, COALESCE(prod_ser_prod, 'N') as prod_ser_prod
						from saeprod where 
						prod_cod_empr = $idempresa and 
						prod_cod_sucu = $idsucursal and 
						prod_cod_prod = '$prod_cod' ";
    $prod_nom         = consulta_string_func($sql, 'prod_nom_prod', $oIfx, 0);
    $prod_lot_sino     = consulta_string_func($sql, 'prod_lot_sino', $oIfx, 'N');
    $prod_ser_prod     = consulta_string_func($sql, 'prod_ser_prod', $oIfx, 'N');

    $fu->AgregarCampoTexto('lote_tmp', 'Lote - Serie|left', false, '', 180, 100);
    $fu->AgregarCampoFecha('fecha_ela_tmp', 'Fecha Elaboracion|left', true, date('Y') . '/' . date('m') . '/' . date('d'));
    $fu->AgregarCampoFecha('fecha_cad_tmp', 'Fecha Caducidad|left', true, date('Y') . '/' . date('m') . '/' . date('d'));

    $sHtml .= ' <table class="table table-striped table-condensed" style="width: 98%; margin-bottom: 0px;" align="center">';

    $sHtml .= '<tr height="25">';
    $sHtml .= '<td>Codigo:</td>';
    $sHtml .= '<td class="fecha_letra">' . $prod_cod . '</td>';
    $sHtml .= '</tr>';

    $sHtml .= '<tr height="25">';
    $sHtml .= '<td>Producto:</td>';
    $sHtml .= '<td class="fecha_letra">' . $prod_nom . '</td>';
    $sHtml .= '</tr>';

    $sHtml .= '<tr height="25">';
    $sHtml .= '<td>Cantidad:</td>';
    $sHtml .= '<td class="fecha_letra">' . $cant . '</td>';
    $sHtml .= '</tr>';

    $sHtml .= '<tr height="25">';
    $sHtml .= '<td>' . $fu->ObjetoHtmlLBL('lote_tmp') . '</td>';
    $sHtml .= '<td>' . $fu->ObjetoHtml('lote_tmp') . '</td>';
    $sHtml .= '</tr>';

    if ($prod_lot_sino == 'S') {
        $sHtml .= '<tr height="25">';
        $sHtml .= '<td>' . $fu->ObjetoHtmlLBL('fecha_ela_tmp') . '</td>';
        $sHtml .= '<td><input type="date" name = "fecha_ela_tmp" id="fecha_ela_tmp" value="' . $fecha . '"></td>';
        $sHtml .= '</tr>';

        $sHtml .= '<tr height="25">';
        $sHtml .= '<td>' . $fu->ObjetoHtmlLBL('fecha_cad_tmp') . '</td>';
        $sHtml .= '<td><input type="date" name = "fecha_cad_tmp" id="fecha_cad_tmp" value="' . $fecha . '"></td>';
        $sHtml .= '</tr>';
    }

    $sHtml .= '</table>';

    $modal  = '<div id="mostrarmodal3" class="modal fade" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">LOTE DE PRODUCTO</h4>
                        </div>
                        <div class="modal-body">';
    $modal .= $sHtml;
    $modal .= '          </div>
                        <div class="modal-footer">
							<div class="btn btn-primary btn-sm" onclick="procesar_lote(' . $id . ');">
								<span class="glyphicon glyphicon-list"></span>
								Procesar
							</div>
									
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
             </div>';

    $oReturn->assign("extra3", "innerHTML", $modal);
    $oReturn->script("abre_modal3();");

    return $oReturn;
}

function procesar_lote($id = '', $aForm = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $aDataGrid = $_SESSION['aDataGird'];

    $aLabelGrid = array(
        'Id',
        'Bodega',
        'Codigo Item',
        'Descripcion',
        'Unidad',
        'Cantidad',
        'Costo',
        'Iva',
        'Dscto 1',
        'Dscto 2',
        'Dscto Gral',
        'Total',
        'Total Con Iva',
        'Modificar',
        'Eliminar',
        'Cuenta',
        'Cuenta Iva',
        'Lote',
        'Fecha Ela',
        'Fecha Cad',
        'Detalle'
    );

    $oReturn     = new xajaxResponse();

    $idempresa     = $_SESSION['U_EMPRESA'];
    $idsucursal = $_SESSION['U_SUCURSAL'];
    $decimal     = 6;

    $lote               = $aForm['lote_tmp'];
    $serie               = $aForm['serie'];
    $fecha_ela          = $aForm['fecha_ela_tmp'];
    $fecha_cad          = $aForm['fecha_cad_tmp'];

    //MODIFICA Y EXTRAE LOS DATOS DEL DATAGRID A LA VENTANA  DETALLE
    // cantidad
    $fu->AgregarCampoNumerico($id . '_cantidad', 'Cantidad|LEFT', false, $cantidad, 40, 40);
    $fu->AgregarComandoAlCambiarValor($id . '_cantidad', 'cargar_update_cant(\'' . $id . '\');');

    // costo
    $fu->AgregarCampoNumerico($id . '_costo', 'Costo|LEFT', false, $costo, 80, 40);
    $fu->AgregarComandoAlCambiarValor($id . '_costo', 'cargar_update_cant(\'' . $id . '\');');

    // iva
    $fu->AgregarCampoNumerico($id . '_iva', 'Iva|LEFT', false, $iva, 40, 40);
    $fu->AgregarComandoAlCambiarValor($id . '_iva', 'cargar_update_cant(\'' . $id . '\');');

    // descto1
    $fu->AgregarCampoNumerico($id . '_desc1', 'Descto1|LEFT', false, 0, 40, 40);
    $fu->AgregarComandoAlCambiarValor($id . '_desc1', 'cargar_update_cant(\'' . $id . '\');');

    // descto2
    $fu->AgregarCampoNumerico($id . '_desc2', 'Descto2|LEFT', false, 0, 40, 40);
    $fu->AgregarComandoAlCambiarValor($id . '_desc2', 'cargar_update_cant(\'' . $id . '\');');

    $aDataGrid[$id][$aLabelGrid[0]]  = floatval($id);
    $aDataGrid[$id][$aLabelGrid[1]]  = $aDataGrid[$id]['Bodega'];
    $aDataGrid[$id][$aLabelGrid[2]]  = $aDataGrid[$id]['Codigo Item'];
    $aDataGrid[$id][$aLabelGrid[3]]  = $aDataGrid[$id]['Descripcion'];
    $aDataGrid[$id][$aLabelGrid[4]]  = $aDataGrid[$id]['Unidad'];
    $aDataGrid[$id][$aLabelGrid[5]]  = $aDataGrid[$id]['Cantidad'];  //$cantidad;
    $aDataGrid[$id][$aLabelGrid[6]]  = $aDataGrid[$id]['Costo']; //costo;
    $aDataGrid[$id][$aLabelGrid[7]]  = $aDataGrid[$id]['Iva']; //iva
    $aDataGrid[$id][$aLabelGrid[8]]  = $aDataGrid[$id]['Dscto 1']; // desc1
    $aDataGrid[$id][$aLabelGrid[9]]  = $aDataGrid[$id]['Dscto 2']; // dec2
    $aDataGrid[$id][$aLabelGrid[10]] = $aDataGrid[$id]['Dscto Gral'];
    $aDataGrid[$id][$aLabelGrid[11]] = $aDataGrid[$id]['Total'];
    $aDataGrid[$id][$aLabelGrid[12]] = $aDataGrid[$id]['Total Con Iva'];
    $aDataGrid[$id][$aLabelGrid[13]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/pencil3.png"
																					title = "Presione aqui para Modificar"
																					style="cursor: hand !important; cursor: pointer !important;"
																					onclick="agregar_detalle(1);"
																					alt="Modificar"
																					align="bottom" />';
    $aDataGrid[$id][$aLabelGrid[14]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																					title = "Presione aqui para Eliminar"
																					style="cursor: hand !important; cursor: pointer !important;"
																					onclick="javascript:xajax_elimina_detalle(' . $id . ');"
																					alt="Eliminar"
																					align="bottom" />';
    $aDataGrid[$id][$aLabelGrid[15]] = $aDataGrid[$id]['Cuenta'];
    $aDataGrid[$id][$aLabelGrid[16]] = $aDataGrid[$id]['Cuenta Iva'];
    $aDataGrid[$id][$aLabelGrid[17]] = $lote;
    $aDataGrid[$id][$aLabelGrid[18]] = $fecha_ela;
    $aDataGrid[$id][$aLabelGrid[19]] = $fecha_cad;
    $aDataGrid[$id][$aLabelGrid[23]] = $serie;


    $_SESSION['aDataGird'] = $aDataGrid;
    $sHtml = mostrar_grid();
    $oReturn->assign("divFormularioDetalle", "innerHTML", $sHtml);
    $oReturn->script('limpiar()');
    $oReturn->script('totales();');
    $oReturn->script('cerrar_ventana();');

    return $oReturn;
}


function cargar_digito_ret($aForm = '')
{
    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    //Definiciones
    $oReturn = new xajaxResponse();
    $idempresa = $_SESSION['U_EMPRESA'];

    // VARIABLES
    $form = $aForm['ret_num'];

    $sql = "select  pccp_num_digi from saepccp where
                    pccp_cod_empr = $idempresa ";
    $num_digito = consulta_string($sql, 'pccp_num_digi', $oIfx, 9);
    $len = strlen($form);
    $ceros = cero_mas('0', abs($num_digito - $len));
    $valor = $ceros . $form;

    $oReturn->assign('ret_num', "value", $valor);
    return $oReturn;
}



// ADJUNTOS
function archivosAdjuntos($aForm = '')
{
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $ifu = new Formulario;
    $ifu->DSN = $DSN_Ifx;

    $oReturn = new xajaxResponse();

    //variables de sesion
    unset($_SESSION['ARRAY_ADJUNTOS_FPRV']);
    $idempresa = $_SESSION['U_EMPRESA'];

    //varibales del formulario
    $cliente = $aForm['cliente'];
    $sucursal = $aForm['sucursal'];

    try {

        $ifu->AgregarCampoTexto('titulo', 'Titulo|left', false, '', 200, 200);
        $ifu->AgregarComandoAlEscribir('titulo', 'form1.titulo.value=form1.titulo.value.toUpperCase();');

        $ifu->AgregarCampoArchivo('archivo', 'Archivo|left', false, '', 100, 100, '');

        $grid = '';
        $grid = mostrar_gridAdj();

        $sHtml .= '<div id="mostrarmodal5" class="modal fade" role="dialog">
					<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title" id="myModalLabel">SUBIR ARCHIVOS ADJUNTOS</h4>
						</div>
						<div class="modal-body">';

        $sHtml .= '<table class="table table-striped table-condensed" style="width: 99%; margin-bottom: 0px;" align="center">';
        $sHtml .= '<tr>';
        $sHtml .= '<td>' . $ifu->ObjetoHtmlLBL('titulo') . '</td>';
        $sHtml .= '<td>' . $ifu->ObjetoHtml('titulo') . '</td>';
        $sHtml .= '<td>' . $ifu->ObjetoHtmlLBL('archivo') . '</td>';
        $sHtml .= '<td>' . $ifu->ObjetoHtml('archivo') . '</td>';
        $sHtml .= '<td align="center">
						<div class="btn btn-success btn-sm" onclick="agregarArchivo();">
							<span class="glyphicon glyphicon-plus-sign"></span>
							Agregar
						</div>
					<td>';
        $sHtml .= '</tr>';
        $sHtml .= '</table>';

        $sHtml .= '<div id="gridArchivos" style="margin-top: 20px;">' . $grid . '</div>';

        $sHtml .= '</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
							<button type="button" class="btn btn-primary" data-dismiss="modal">Procesar</button>
						</div>
					</div>
				</div>
				</div>';

        $oReturn->assign("miAdjunto", "innerHTML", $sHtml);

        $oReturn->script("abre_modal5();");
    } catch (Exception $e) {
        $oReturn->alert($e->getMessage());
    }

    return $oReturn;
}

function agrega_modifica_gridAdj($nTipo = 0,  $aForm = '', $id = '', $total_fact = '')
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $fu = new Formulario;
    $fu->DSN = $DSN;

    $oReturn = new xajaxResponse();

    $aDataGrid = $_SESSION['aDataGirdAdj'];

    $aLabelGrid = array('Id', 'Titulo', 'Archivo', 'Eliminar');

    $archivo = substr($aForm['archivo'], 3);
    $titulo  = $aForm['titulo'];

    //GUARDA LOS DATOS DEL DETALLE
    $cont = count($aDataGrid);

    $aDataGrid[$cont][$aLabelGrid[0]] = floatval($cont);
    $aDataGrid[$cont][$aLabelGrid[1]] = $titulo;
    $aDataGrid[$cont][$aLabelGrid[2]] = $archivo;
    $aDataGrid[$cont][$aLabelGrid[3]] = '<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
												title = "Presione aqui para Eliminar"
												style="cursor: hand !important; cursor: pointer !important;"
												onclick="javascript:xajax_elimina_detalleAdj(' . $cont . ');"
												alt="Eliminar"
												align="bottom" />';
    $_SESSION['aDataGirdAdj'] = $aDataGrid;
    $sHtml = mostrar_gridAdj();
    $oReturn->assign("gridArchivos", "innerHTML", $sHtml);

    return $oReturn;
}

function mostrar_gridAdj()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN, $DSN_Ifx;

    $oCnx = new Dbo();
    $oCnx->DSN = $DSN;
    $oCnx->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();

    $idempresa =  $_SESSION['U_EMPRESA'];
    $aDataGrid = $_SESSION['aDataGirdAdj'];
    $aLabelGrid = array('Id', 'Titulo', 'Archivo', 'Eliminar');

    $cont = 0;
    $total     = 0;
    if (count($aDataGrid) > 0) {
        foreach ($aDataGrid as $aValues) {
            $aux = 0;
            foreach ($aValues as $aVal) {
                if ($aux == 0) {
                    $aDatos[$cont][$aLabelGrid[$aux]] = $cont + 1;
                } elseif ($aux == 1) {
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
                } elseif ($aux == 2) {
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
                } elseif ($aux == 3) {
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="right">' . $aVal . '</div>';
                } elseif ($aux == 4) {
                    $aDatos[$cont][$aLabelGrid[$aux]] = '<div align="center">
																<img src="' . $_COOKIE['JIREH_IMAGENES'] . 'iconos/delete_1.png"
																title = "Presione aqui para Eliminar"
																style="cursor: hand !important; cursor: pointer !important;"
																onclick="javascript:xajax_elimina_detalleAdj(' . $cont . ');"
																alt="Eliminar"
																align="bottom" />
															</div>';
                } else
                    $aDatos[$cont][$aLabelGrid[$aux]] = $aVal;
                $aux++;
            }
            $cont++;
        }
    }

    return genera_grid($aDatos, $aLabelGrid, 'Adjuntos', 98, null, $array_tot);
}

function elimina_detalleAdj($id = null)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oReturn = new xajaxResponse();

    $aLabelGrid = array('Id', 'Titulo', 'Archivo', 'Eliminar');
    $aDataGrid = $_SESSION['aDataGirdAdj'];
    $contador = count($aDataGrid);
    if ($contador > 1) {
        unset($aDataGrid[$id]);
        $_SESSION['aDataGirdAdj'] = $aDataGrid;
        $sHtml = mostrar_gridAdj();
        $oReturn->assign("gridArchivos", "innerHTML", $sHtml);
    } else {
        unset($aDataGrid[0]);
        $_SESSION['aDataGirdAdj'] = $aDatos;
        $sHtml = "";
        $oReturn->assign("gridArchivos", "innerHTML", $sHtml);
    }

    return $oReturn;
}


function genera_pdf_doc($idempresa, $idsucursal, $asto_cod, $ejer_cod, $prdo_cod)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    global $DSN_Ifx;

    $oIfxA = new Dbo();
    $oIfxA->DSN = $DSN_Ifx;
    $oIfxA->Conectar();

    $oIfx = new Dbo;
    $oIfx->DSN = $DSN_Ifx;
    $oIfx->Conectar();
    unset($_SESSION['pdf']);
    $oReturn = new xajaxResponse();

    $tipo     = $aForm['documento'];


    $diario = generar_diarios_ingresos_pdf($idempresa, $idsucursal, $asto_cod, $ejer_cod, $prdo_cod);
    $_SESSION['pdf'] = $diario;

    $oReturn->script('generar_pdf()');
    return $oReturn;
}



/* :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::: */
/* PROCESO DE REQUEST DE LAS FUNCIONES MEDIANTE AJAX NO MODIFICAR */
$xajax->processRequest();
/* :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::: */
