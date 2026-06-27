<?php

include_once('../../../Include/config.inc.php');
include_once(path(DIR_INCLUDE) . 'conexiones/db_conexion.php');
include_once(path(DIR_INCLUDE) . 'comun.lib.php');

session_start();
global $DSN_Ifx, $DSN;

$oIfx = new Dbo;
$oIfx->DSN = $DSN;
$oIfx->Conectar();

$oIfxA = new Dbo;
$oIfxA->DSN = $DSN_Ifx;
$oIfxA->Conectar();

$oCon = new Dbo;
$oCon->DSN = $DSN;
$oCon->Conectar();

//varibales de sesion
$empresa = $_SESSION['U_EMPRESA'];
$sucursal = $_SESSION['U_SUCURSAL'];


if (isset($_REQUEST['empresa'])) {
    $empresa = trim($_REQUEST['empresa']);
}

if (isset($_REQUEST['sucursal'])) {
    $sucursal = trim($_REQUEST['sucursal']);
}

if (isset($_REQUEST['bodega'])) {
    $bodega = trim($_REQUEST['bodega']);
}

if (isset($_REQUEST['producto'])) {
    $producto = trim($_REQUEST['producto']);
}

if (isset($_REQUEST['precio'])) {
    $precio = trim($_REQUEST['precio']);
}

if (isset($_REQUEST['num_des'])) {
    $num_des = trim($_REQUEST['num_des']);
}

//DECIMALES A MOSTRAR
$decimales_a_mostrar = 6;
$sql = "SELECT EXISTS (
            SELECT FROM information_schema.tables 
            WHERE  table_schema = 'comercial' 
            AND    table_name   = 'parametro_inv_modulos'
        ) AS existe";
$existe_tabla_decimales = consulta_string($sql, 'existe', $oIfxA, '');
if ($existe_tabla_decimales) {
    $sql_decimales = "SELECT cantidad FROM comercial.parametro_inv_modulos WHERE nombre_modulo = 'Reporte Kardex' AND nombre_menu = 'kardex_inv' AND estado = 'A' AND id_empresa = $empresa";
    $decimales_a_mostrar = consulta_string($sql_decimales, 'cantidad', $oIfxA, 6);
}

$sql_unidad_medida = "SELECT unid_cod_unid, unid_nom_unid from saeunid";
$array_nombre_unidad = array();
if ($oIfx->Query($sql_unidad_medida)) {
    if ($oIfx->NumFilas() > 0) {
        do {
            $unid_cod_unid = $oIfx->f('unid_cod_unid');
            $unid_nom_unid = $oIfx->f('unid_nom_unid');
            $array_nombre_unidad[$unid_cod_unid] = $unid_nom_unid;
        } while ($oIfx->SiguienteRegistro());
    }
}
$oIfx->Free();


$sql = "select * from sp_obtener_todos_productos($empresa , $sucursal,$bodega, 100,'$producto','$precio');";
$html_return = "";
if ($oIfx->Query($sql)) {
    if ($oIfx->NumFilas() > 0) {
        $sHtmlEstado = '';
        $count = 1;
        do {

            $codigo = $oIfx->f('prbo_cod_prod');
            $prbo_cod_bode = $oIfx->f('prbo_cod_bode');
            $nom_bodega = $oIfx->f('bode_nom_bode');
            $marca = $oIfx->f('marc_des_marc');
            $nombre = $oIfx->f('prod_nom_prod');
            $descipcion = $oIfx->f('prod_des_prod');
            $precio = $oIfx->f('ppr_pre_raun');
            $cuenta = $oIfx->f('prbo_cta_inv');
            $cuenta_iva = $oIfx->f('prbo_cta_ideb');
            $lote = ($oIfx->f('prod_lot_sino') ? $oIfx->f('prod_lot_sino') : 'N');
            $serie = ($oIfx->f('prod_ser_prod') ? $oIfx->f('prod_ser_prod') : 'N');
            $cod_barra = $oIfx->f('prod_cod_barra');
            $cod_tpro = $oIfx->f('prod_cod_tpro');
            $prod_stock_neg = ($oIfx->f('prod_stock_neg') ? $oIfx->f('prod_stock_neg') : 'N');
            $prbo_cco_prbo = $oIfx->f('prbo_cco_prbo');
            $aplicacion = $oIfx->f('aplicacion');
            $stock = $oIfx->f('stock');
            $prbo_cod_unid = $oIfx->f('prbo_cod_unid');
            $nombre_unidad = $array_nombre_unidad[$prbo_cod_unid];

            $nombre = limpiar_string($nombre);
            $cod_barra = limpiar_string($cod_barra);
            $descipcion = limpiar_string($descipcion);
            $aplicacion = limpiar_string($aplicacion);

            if ($lote == 1) {
                $lote = 'S';
            }

            if ($serie == 1) {
                $serie = 'S';
            }

            $stock = convert_number_format_jire($stock, $num_des, '.', '');
            $precio = convert_number_format_jire($precio, $num_des, '.', '');


            // stock pedido
            /*
            $sqlStockPedido = "select COALESCE(sum(dpef_cant_dfac),'0') as dpef_cant_dfac 
                                    from saepedf p, saedpef d 
                                    where
                                    p.pedf_cod_pedf = d.dpef_cod_pedf and
                                    p.pedf_cod_empr = $empresa and
                                    p.pedf_cod_sucu = $sucursal and
                                    p.pedf_est_fact = 'PE' and
                                    d.dpef_cod_bode = $bodega and
                                    d.dpef_cod_prod = '$codigo'";
            $reserva = consulta_string($sqlStockPedido, "dpef_cant_dfac", $oIfxA, 0);
            $reserva = number_format($reserva, $num_des,'.','');
            */
            $reserva = number_format(0, $num_des, '.', '');

            if ($cod_tpro == 2) {

                $disponible = number_format($stock, $num_des, '.', '');

                $onclik = "datos_producto_modal('$codigo','$nom_bodega','$precio','$disponible','$nombre','$cuenta','$cuenta_iva','$lote','$serie','$cod_tpro','$prod_stock_neg','$prbo_cco_prbo');";

                // onclick="' . $onclik . '"
                $html_return .= '<tr onclick="' . $onclik . '">';
                $html_return .= '<td>' . $codigo . '</td>';
                $html_return .= '<td>' . $nombre . '</td>';
                $html_return .= '<td style="display:none;">' . $cod_barra . '</td>';
                $html_return .= '<td style="display:none;">' . $descipcion . '</td>';
                $html_return .= '<td>' . $aplicacion . '</td>';
                $html_return .= '<td>' . $marca . '</td>';
                $html_return .= '<td align="right" style="display:none;">' . $stock . '</td>';
                $html_return .= '<td align="right" style="display:none;">' . $reserva . '</td>';
                $html_return .= '<td style="display:none;">' . $prod_stock_neg . '</td>';
                $html_return .= '<td style="display:;">' . $nombre_unidad . '</td>';
                $html_return .= '<td style="display:;">' . $lote . '</td>';
                $html_return .= '<td style="display:;">' . $serie . '</td>';
                $html_return .= '<td align="right">' . number_format($disponible, $decimales_a_mostrar, '.', '') . '</td>';
                $html_return .= '<td align="right" style="display:none;">' . $precio . '</td>';
                $html_return .= '</tr>';
            }

        } while ($oIfx->SiguienteRegistro());
    }
}
$oIfx->Free();

echo ($html_return);
