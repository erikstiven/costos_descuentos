<?php

include_once('../../Include/config.inc.php');
include_once(path(DIR_INCLUDE) . 'conexiones/db_conexion.php');
include_once(path(DIR_INCLUDE) . 'comun.lib.php');

if (session_status() !== PHP_SESSION_ACTIVE) {
	session_start();
}
global $DSN_Ifx, $DSN;

$oIfx = new Dbo;
$oIfx->DSN = $DSN_Ifx;
$oIfx->Conectar();

//varibales de sesion
$idempresa = $_SESSION['U_EMPRESA'];
$idsucursal = $_SESSION['U_SUCURSAL'];
$idbodega = $_SESSION['U_BODE_COD_BODE_'];

//variables request
if (isset($_REQUEST['sucu']))
	$sucu = $_REQUEST['sucu'];
else
	$sucu = null;

if (isset($_REQUEST['bode']))
	$bode = $_REQUEST['bode'];
else
	$bode = null;

if (isset($_REQUEST['prod']))
	$prod = $_REQUEST['prod'];
else
	$prod = null;

if (isset($_REQUEST['prod2']))
	$prod2 = $_REQUEST['prod2'];
else
	$prod2 = null;

if (isset($_REQUEST['op']))
	$op = $_REQUEST['op'];
else
	$op = null;

//DECIMALES A MOSTRAR
$decimales_a_mostrar = 6;
$sql = "SELECT EXISTS (
			SELECT FROM information_schema.tables 
			WHERE  table_schema = 'comercial' 
			AND    table_name   = 'parametro_inv_modulos'
		) AS existe";
$existe_tabla_decimales = consulta_string($sql, 'existe', $oIfx, '');
if($existe_tabla_decimales){
	$sql_decimales = "SELECT cantidad FROM comercial.parametro_inv_modulos WHERE nombre_modulo = 'Reporte Ruta Lote' AND nombre_menu = 'kardex_inv_lote_ruta' AND estado = 'A' AND id_empresa = $idempresa";
	$decimales_a_mostrar = consulta_string($sql_decimales, 'cantidad', $oIfx, 6);
}

//query de unidades
$sql = "select unid_cod_unid, unid_nom_unid from saeunid where unid_cod_empr = $idempresa";
if ($oIfx->Query($sql)) {
	if ($oIfx->NumFilas() > 0) {
		unset($arrayUnidad);
		do {
			$arrayUnidad[$oIfx->f('unid_cod_unid')] = $oIfx->f('unid_nom_unid');
		} while ($oIfx->SiguienteRegistro());
	}
}
$oIfx->Free();

$tabla = '';

$tmpProd = "";
if ($op == 1) {
	if (!empty($prod)) {
		$tmpProd = " and ( p.prod_cod_prod like upper('%$prod%') or p.prod_nom_prod like upper('%$prod%'))";
	}
} elseif ($op == 2) {
	if (!empty($prod)) {
		$tmpProd = " and ( p.prod_cod_prod like upper('%$prod%') or p.prod_nom_prod like upper('%$prod%'))";
	}
}

$sql = "select p.prod_cod_sucu, pr.prbo_cod_prod, p.prod_nom_prod, pr.prbo_dis_prod,
			pr.prbo_cod_bode, pr.prbo_cod_unid, p.prod_cod_barra
			from saeprbo pr, saeprod p 
			where
			p.prod_cod_prod = pr.prbo_cod_prod and
			p.prod_cod_empr = pr.prbo_cod_empr and
			p.prod_cod_sucu = pr.prbo_cod_sucu and
			p.prod_cod_empr = $idempresa and
			p.prod_cod_sucu = $sucu and
			pr.prbo_cod_bode = $bode and
			pr.prbo_est_prod = '1' 
			$tmpProd 
			order by p.prod_nom_prod LIMIT 100";


// $sql = "select * from sp_obtener_todos_productos($idempresa, $sucu, $bode, 100, '$prod', '0');";
if ($oIfx->Query($sql)) {
	if ($oIfx->NumFilas() > 0) {
		do {
			$prbo_cod_prod = $oIfx->f('prbo_cod_prod');
			$prod_nom_prod = $oIfx->f('prod_nom_prod');
			$prod_cod_sucu = $oIfx->f('prod_cod_sucu');
			$prbo_cod_bode = $oIfx->f('prbo_cod_bode');

			$prod_nom_prod = str_replace('"', "'", $prod_nom_prod);

			$prbo_cod_unid = $oIfx->f('prbo_cod_unid');
			$prbo_dis_prod = utf8_decode(htmlentities($oIfx->f('prbo_dis_prod')));
			$prod_cod_barra = $oIfx->f('prod_cod_barra');
			$img = '<div class=\"btn btn-success btn-sm\" onclick=\"seleccionaItem(\'' . $prbo_cod_prod . '\', \'' . $prod_nom_prod . '\', ' . $op . ')\"><span class=\"glyphicon glyphicon-ok\"><span></div>';

			$tabla .= '{
							"prbo_cod_prod":"' . $prbo_cod_prod . '",
							"prod_nom_prod":"' . $prod_nom_prod . '",
							"prod_cod_barra":"' . $prod_cod_barra . '",
							"prbo_cod_unid":"' . $arrayUnidad[$prbo_cod_unid] . '",
							"prbo_dis_prod":"' . number_format($prbo_dis_prod, $decimales_a_mostrar, '.', '') . '",
							"selecciona":"' . $img . '"
						},';
		} while ($oIfx->SiguienteRegistro());
	}
}
$oIfx->Free();
$tabla = preg_replace('/[\x00-\x1F\x7F]/', '', $tabla);
//eliminamos la coma que sobra
$tabla = substr($tabla, 0, strlen($tabla) - 1);
echo '{"data":[' . $tabla . ']}';
