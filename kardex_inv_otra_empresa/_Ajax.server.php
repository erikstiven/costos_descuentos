<?php
require("_Ajax.comun.php"); // No modificar esta linea
/*:::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
// S E R V I D O R   A J A X //
::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
/**
Herramientas de apoyo 
 */
//REPORTE KARDEX PDF

function reporte_kardex_pdf($aForm = '')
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

	//      VARIABLES
	unset($_SESSION['pdf']);
	$idempresa = $_SESSION['U_EMPRESA'];
	$cinventario = $_SESSION['U_CINVENTARIO'];
	$array_precio = $_SESSION['ARRAY_PRECIO'];

	$tabla_det = '';

	$tabla_det .= '<div align="center"><h1>KARDEX DE INVENTARIOS</h1></div>';


	$idsucursal = $aForm['sucursal'];
	$user_web = $_SESSION['U_ID'];
	$fecha_ini = fecha_informix_func($aForm['fecha_ini']);
	$fecha_fin = fecha_informix_func($aForm['fecha_fin']);
	$linea = vacios($aForm['linea'], 0);
	$grupo = vacios($aForm['grupo'], 0);
	$cate = vacios($aForm['cate'], 0);
	$marca = vacios($aForm['marca'], 0);
	$bode_cod = $aForm['bodega'];
	$prod_cod = trim($aForm['codigo_producto']);
	$prod_cod2 = trim($aForm['codigo_producto2']);

	$nom_prod = trim($aForm['producto']);

	if (empty($nom_prod)) {
		$prod_cod = '';
		$prod_cod2 = '';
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
		$sql_decimales = "SELECT cantidad FROM comercial.parametro_inv_modulos WHERE nombre_modulo = 'Reporte Kardex' AND nombre_menu = 'kardex_inv' AND estado = 'A' AND id_empresa = $idempresa";
		$decimales_a_mostrar = consulta_string($sql_decimales, 'cantidad', $oIfxA, 6);
	}

	$sql = "select tran_cod_tran, tran_des_tran from saetran where tran_cod_empr = $idempresa ";
	unset($array_tran);
	$array_tran = array_dato($oIfx, $sql, 'tran_cod_tran', 'tran_des_tran');

	try {



		$sql = "delete from tmp_kardex_web ";
		$oIfx->QueryT($sql);
		if ($prod_cod == '') {
			$prod_cod = "";
		}
		if ($prod_cod2 == '') {
			$prod_cod2 = "";
		}

		$sql_sp = "select * from sp_kardex_inv_web( $idempresa, $idsucursal, $bode_cod, $linea, $grupo, $cate, $marca, '$fecha_ini', '$fecha_fin', '$prod_cod', '$prod_cod2', '2' )";
		$oIfx->Query($sql_sp);

		//$oReturn->alert($sql_sp);

		$cant_saldo = 0;
		unset($array);
		unset($array_prod);
		$i = 1;
		$total_cant_ingr = 0;
		$total_cant_egre = 0;
		$total_cost_ingr = 0;
		$total_cost_egre = 0;

		$sql_sp = "select * from tmp_kardex_web where
						empr_cod_empr = $idempresa and
						sucu_cod_sucu = $idsucursal and
						fecha_ini	  = '$fecha_ini' and
						fecha_fin     = '$fecha_fin' 	
                        and cantidad <> 0
                        order by 
						prod_cod_prod, minv_fmov, tipo, tran_cod, minv_num_comp";

		$x = 1;
		$ultimo_costo = 0;
		if ($oIfx->Query($sql_sp)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$prod_cod = $oIfx->f('prod_cod_prod');
					$fecha_mov = $oIfx->f('minv_fmov');
					$secu = $oIfx->f('factura');
					$tipo = $oIfx->f('tipo');
					$tran_nom = $array_tran[$oIfx->f('tran_cod')];
					$tran_cod = $oIfx->f('tran_cod');
					$cant = $oIfx->f('cantidad');
					$costo = $oIfx->f('costo');
					$prove = trim($oIfx->f('clpv_nom'));
					$deta = vacios($oIfx->f('detalle'), '_');
					$minv_num_comp = $oIfx->f('minv_num_comp');
					$array_prod[$x] = $prod_cod;

					$cant_ingr = 0;
					$costo_ingr = 0;
					$cant_egre = 0;
					$costo_egre = 0;



					if ($x > 1) {
						if ($array_prod[$x] != $array_prod[$x - 1]) {
							$cant_saldo = 0;
							$i = 1;
						}
					}


					$classColor = '';
					if ($tipo == 0) {
						// INGRESO
						$classColor = 'bg-success';
						$cant_ingr = $cant;
						$costo_ingr = $costo;
						$cant_saldo += $cant_ingr;

						if ($i > 1) {
							$array[$i] = $array[$i - 1] + abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						} else {
							$array[$i] = abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						}

						// COSTO PROMEDO
						$costo_prom = 0;
						if ($cant_saldo > 0) {
							$costo_prom = round(($array[$i] / $cant_saldo), 6);
						}


						$ultimo_costo = $costo_prom;
					} else {
						// EGRESO
						$cant_egre = $cant;
						$costo_egre = $ultimo_costo;
						$cant_saldo -= abs($cant_egre);
						$costo_prom = $ultimo_costo;


						if ($i > 1) {
							$array[$i] = $array[$i - 1] + abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						} else {
							$array[$i] = abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						}
					}



					if ($i > 1) {
						if ($array_prod[$x] == $array_prod[$x - 1]) {
						} elseif ($array_prod[$x] != $array_prod[$x - 1]) {


							$sql = "select bode_nom_bode, prod_cod_prod,prod_nom_prod, prod_des_prod,   medi_des_medi, 
											prbo_smi_prod, prbo_sma_prod, prbo_ped_prod, prbo_dis_prod,
											prbo_fec_ucom, prbo_pco_prod, prbo_fec_uven, prbo_pve_prod, unid_sigl_unid, prbo_uco_prod
											from saeprod, saeprbo, saebode, saemedi, saeunid
											where prod_cod_prod = prbo_cod_prod
											and prod_cod_empr = prbo_cod_empr
											and prod_cod_sucu = prbo_cod_sucu
											and prbo_cod_bode = bode_cod_bode
											and prbo_cod_empr = bode_cod_empr
											and prod_cod_medi = medi_cod_medi
											and prod_cod_empr = medi_cod_empr
											and prbo_cod_unid = unid_cod_unid
											and prbo_cod_empr = unid_cod_empr
											and prod_cod_empr = $idempresa
											and prod_cod_sucu = $idsucursal
											and prbo_cod_bode = $bode_cod
											and prod_cod_prod = '$prod_cod' ";
							if ($oIfxA->Query($sql)) {
								if ($oIfxA->NumFilas() > 0) {
									$bode_nom = trim($oIfxA->f('bode_nom_bode'));
									$prod_nom = trim($oIfxA->f('prod_nom_prod'));
									$min = $oIfxA->f('prbo_smi_prod');
									if (empty($min)) {
										$min = 0;
									}
									$max = $oIfxA->f('prbo_sma_prod');
									if (empty($max)) {
										$max = 0;
									}
									$pedido = $oIfxA->f('prbo_ped_prod');
									$stock = $oIfxA->f('prbo_dis_prod');
									$ult_comp = $oIfxA->f('prbo_fec_ucom');
									$cost_uco = $oIfxA->f('prbo_pco_prod');
									$unidad = $oIfxA->f('unid_sigl_unid');
									$ult_costo = $oIfxA->f('prbo_uco_prod');




									$tabla_det .= '<table border = "1" cellpadding="2">';
									$tabla_det .= '<tr>';
									$tabla_det .= '<td colspan="8" align="center" style="font-size:90%;"><strong>INFORMACION PRODUCTO</strong></td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>BODEGA:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="left">' . $bode_nom . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>CODIGO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $prod_cod . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>PRODUCTO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="left" colspan="3">' . $prod_nom . '</td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EX. MINIMO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($min, $decimales_a_mostrar, '.', ',') . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EX. MAXIMO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($max, $decimales_a_mostrar, '.', ',') . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>PEDIDO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $pedido . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EXISTENCIA:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($stock, $decimales_a_mostrar, '.', ',') . '</td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULT. COMPRA:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $ult_comp . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>COSTO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($cost_uco, $decimales_a_mostrar, '.', ',') . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>UNIDAD:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $unidad . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULTIMO COSTO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($ult_costo, $decimales_a_mostrar, '.', ',') . '</td>';
									$tabla_det .= '</tr>';


									$tabla_det .= '</table>';
								}
							}
						}
					} else {


						$sql = "select bode_nom_bode, prod_cod_prod,prod_nom_prod, prod_des_prod,   medi_des_medi, 
										prbo_smi_prod, prbo_sma_prod, prbo_ped_prod, prbo_dis_prod,
										prbo_fec_ucom, prbo_pco_prod, prbo_fec_uven, prbo_pve_prod, unid_sigl_unid, prbo_uco_prod
										from saeprod, saeprbo, saebode, saemedi, saeunid
										where prod_cod_prod = prbo_cod_prod
										and prod_cod_empr = prbo_cod_empr
										and prod_cod_sucu = prbo_cod_sucu
										and prbo_cod_bode = bode_cod_bode
										and prbo_cod_empr = bode_cod_empr
										and prod_cod_medi = medi_cod_medi
										and prod_cod_empr = medi_cod_empr
										and prbo_cod_unid = unid_cod_unid
										and prbo_cod_empr = unid_cod_empr
										and prod_cod_empr = $idempresa
										and prod_cod_sucu = $idsucursal
										and prbo_cod_bode = $bode_cod
										and prod_cod_prod = '$prod_cod' ";
						//$oReturn->alert($sql);
						if ($oIfxA->Query($sql)) {
							if ($oIfxA->NumFilas() > 0) {
								$bode_nom = trim($oIfxA->f('bode_nom_bode'));
								$prod_nom = trim($oIfxA->f('prod_nom_prod'));
								$min = $oIfxA->f('prbo_smi_prod');
								$max = $oIfxA->f('prbo_sma_prod');
								$min = $oIfxA->f('prbo_smi_prod');
								if (empty($min)) {
									$min = 0;
								}
								if (empty($max)) {
									$max = 0;
								}

								$pedido = $oIfxA->f('prbo_ped_prod');
								$stock = $oIfxA->f('prbo_dis_prod');
								$ult_comp = $oIfxA->f('prbo_fec_ucom');
								$cost_uco = $oIfxA->f('prbo_pco_prod');
								$unidad = $oIfxA->f('unid_sigl_unid');
								$ult_costo = $oIfxA->f('prbo_uco_prod');


								$tabla_det .= '<table border = "1" cellpadding="2">';
								$tabla_det .= '<tr>';
								$tabla_det .= '<td colspan="8" align="center" style="font-size:90%;"><strong>INFORMACION PRODUCTO</strong></td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>BODEGA:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="left">' . $bode_nom . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>CODIGO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $prod_cod . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>PRODUCTO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="left" colspan="3">' . $prod_nom . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EX. MINIMO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($min, $decimales_a_mostrar, '.', ',') . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EX. MAXIMO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($max, $decimales_a_mostrar, '.', ',') . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>PEDIDO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $pedido . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EXISTENCIA:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($stock, $decimales_a_mostrar, '.', ',') . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULT. COMPRA:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $ult_comp . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>COSTO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($cost_uco, $decimales_a_mostrar, '.', ',') . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>UNIDAD:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $unidad . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULTIMO COSTO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format($ult_costo, $decimales_a_mostrar, '.', ',') . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '</table>';
							}
						}

						$tabla_det .= '<br><br><table border = "1" cellpadding="1">';

						$tabla_det .= '<tr>
				                        <td style="font-size:80%;" width="46%"></td>
				                        <td style="font-size:80%;" width="18%" align="center"><strong>INGRESO</strong></td>
				                        <td style="font-size:80%;" width="18%" align="center"><strong>EGRESO</strong></td>
				                        <td style="font-size:80%;" width="18%" align="center"><strong>SALDOS</strong></td>                        
					                    </tr>';
						$tabla_det .= '<tr>
				                        <td style="font-size:80%;" width="5%" align="center"><strong>Fecha</strong></td>
				                        <td style="font-size:80%;" width="10%"align="center"><strong>Tipo</strong></td>
				                        <td style="font-size:80%;" width="10%" align="center"><strong>Documento</strong></td>  
				                        <td style="font-size:80%;" width="21%"align="center"><strong>Cliente/Proveedor</strong></td>                      
				                        <td style="font-size:80%;" width="6%" align="center"><strong>Cantidad</strong></td>
				                        <td style="font-size:80%;" width="5%" align="center"><strong>Costo</strong></td>
				                        <td style="font-size:80%;" width="7%" align="center"><strong>Total</strong></td>
				                        <td style="font-size:80%;" width="6%" align="center"><strong>Cantidad</strong></td>
				                        <td style="font-size:80%;" width="5%" align="center"><strong>Costo</strong></td>
				                        <td style="font-size:80%;" width="7%" align="center"><strong>Total</strong></td>
				                        <td style="font-size:80%;" width="6%" align="center"><strong>Cantidad</strong></td>
				                        <td style="font-size:80%;" width="5%" align="center"><strong>Costo</strong></td>
				                        <td style="font-size:80%;" width="7%"align="center"><strong>Total</strong></td>                        
				                    </tr></table>';
					}


					$tabla_det .= '<table border = "1" cellpadding="1">';
					$tabla_det .= '<tr>';
					$tabla_det .= '<td style="font-size:70%;" width="5%" align="center">' . $fecha_mov . '</td>               
                                            <td style="font-size:70%;" width="10%" align="left">' . $tran_cod . ' - ' . $tran_nom . '</td> 
                                            <td style="font-size:70%;" width="10%" align="center" >' . $secu . '</td>   
                                            <td style="font-size:70%;" width="21%" align="left">' . $prove . '</td>
                                            <td style="font-size:70%;" width="6%" align="center">' . number_format($cant_ingr, $decimales_a_mostrar, '.', ',') . '</td>   
                                            <td style="font-size:70%;" width="5%" align="right">' . number_format($costo_ingr, $decimales_a_mostrar, '.', ',') . '</td>   
                                            <td style="font-size:70%;" width="7%" align="right">' . number_format(abs($cant_ingr * $costo_ingr), $decimales_a_mostrar, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="6%"align="center">' . number_format($cant_egre, $decimales_a_mostrar, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="5%"a lign="right">' . number_format($costo_egre, $decimales_a_mostrar, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="7%" align="right">' . number_format(abs($cant_egre * $costo_egre), $decimales_a_mostrar, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="6%" align="center">' . number_format($cant_saldo, $decimales_a_mostrar, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="5%" align="right">' . number_format($costo_prom, $decimales_a_mostrar, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="7%" align="right">' . number_format($array[$i], $decimales_a_mostrar, '.', ',') . '</td>';
					$tabla_det .= '</tr>';

					$tabla_det .= '</table>';


					$i++;
					$x++;
					$total_cant_ingr += $cant_ingr;
					$total_cant_egre += $cant_egre;
					$total_cost_ingr += abs($cant_ingr * $costo_ingr);
					$total_cost_egre += abs($cant_egre * $costo_egre);
				} while ($oIfx->SiguienteRegistro());

				$tabla_det .= '<table border = "1" cellpadding="1">';

				$tabla_det .= '<tr >';
				$tabla_det .= '<td style="font-size:80%;" width="46%" ><strong>TOTAL:</strong></td> 
                                <td style="font-size:70%;" width="6%" align="right">' . number_format($total_cant_ingr, $decimales_a_mostrar, '.', ',') . '</td>   
                                <td style="font-size:70%;" width="5%" align="right"></td>   
                                <td style="font-size:70%;" width="7%" align="right">' . number_format($total_cost_ingr, $decimales_a_mostrar, '.', ',') . '</td>
                                <td style="font-size:70%;" width="6%" align="right">' . number_format($total_cant_egre, $decimales_a_mostrar, '.', ',') . '</td>
                                <td style="font-size:70%;" width="5%" align="right"></td>
                                <td style="font-size:70%;" width="7%" align="right">' . number_format($total_cost_egre, $decimales_a_mostrar, '.', ',') . '</td>
                                <td style="font-size:70%;" width="6%" align="right">' . number_format($cant_saldo, $decimales_a_mostrar, '.', ',') . '</td>
                                <td style="font-size:70%;" width="5%" align="right">' . number_format($costo_prom, $decimales_a_mostrar, '.', ',') . '</td>
                                <td style="font-size:70%;" width="7%" align="right">' . number_format($array[$i - 1], $decimales_a_mostrar, '.', ',') . '</td>';
				$tabla_det .= '</tr>';
			} else {
				$tabla_det .= 'Sin Datos...';
			} // fin if
		} // fin if      

		$tabla_det .= '</table>';

		$_SESSION['pdf'] = $tabla_det;

		$oReturn->script('generar_pdf_kardex()');
	} catch (Exception $e) {
		// rollback
		//$oIfx->QueryT('ROLLBACK WORK;');
		$oReturn->alert($e->getMessage());
	}

	return $oReturn;
}

// FORMULARIO ENVIO MUESTRAS
function genera_formulario_reporte($sAccion = 'nuevo', $aForm = '')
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

	$ifu = new Formulario;
	$ifu->DSN = $DSN_Ifx;

	$oReturn = new xajaxResponse();

	$sHtml = "";

	//variables de session
	unset($_SESSION['EXCEL_KARDEX_WEB']);
	$idempresa = $_SESSION['U_EMPRESA'];
	$idsucursal = $_SESSION['U_SUCURSAL'];

	//inicio de mes
	$month = date("m");
	$year = date("y");
	$fechaInicioMes = _data_first_month_day($month, $year);

	switch ($sAccion) {
		case 'nuevo':

			// FORM
			$ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where sucu_cod_empr = $idempresa ", true, 170, 150);
			$ifu->AgregarComandoAlCambiarValor('sucursal', 'cargar_bode();');

			$ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', '', true, 170, 150);

			// ARBOL DE INVENTARIO
			$ifu->AgregarCampoListaSQL('linea', 'Linea|left', "select linp_cod_linp, linp_des_linp  from saelinp where
                                                                    linp_cod_empr = $idempresa order by 2", false, 170, 150);
			$ifu->AgregarComandoAlCambiarValor('linea', 'cargar_arbol();');

			$ifu->AgregarCampoListaSQL('grupo', 'Grupo|left', '', false, 170, 150);
			$ifu->AgregarComandoAlCambiarValor('grupo', 'cargar_arbol();');

			$ifu->AgregarCampoListaSQL('cate', 'Categoria|left', '', false, 170, 150);
			$ifu->AgregarComandoAlCambiarValor('cate', 'cargar_arbol();');

			$ifu->AgregarCampoListaSQL('marca', 'Marca|left', '', false, 170, 150);


			// KARDEX
			$ifu->AgregarCampoFecha('fecha_ini', 'Fecha Desde|left', true, $fechaInicioMes);

			$ifu->AgregarCampoFecha('fecha_fin', 'Fecha Hasta|left', true, date('Y') . '/' . date('m') . '/' . date('d'));

			// PRODUCTO
			$ifu->AgregarCampoTexto('producto', 'Producto|LEFT', false, '', 250, 200);
			$ifu->AgregarComandoAlEscribir('producto', 'autocompletar_producto(event, 1)');

			$ifu->AgregarCampoOculto('codigo_producto', '');

			$ifu->AgregarCampoTexto('producto2', 'Producto|LEFT', false, '', 250, 200);
			$ifu->AgregarComandoAlEscribir('producto2', 'autocompletar_producto(event, 2)');

			$ifu->AgregarCampoOculto('codigo_producto2', '');

			$ifu->cCampos["sucursal"]->xValor = $idsucursal;

			break;
	}


	$usuario_web = $_SESSION['U_ID'];
	if ($usuario_web == 1) {
		$display_boton = '';
	} else {
		$display_boton = 'none';
	}

	//colspan="5"
	$sHtml .= '<div class="form-group text-left col-lg-12">
			<div class="form-group text-left col-md-6">
				<div class="btn-group" role="group" aria-label="..."> 
                    		<div class="btn btn-primary btn-sm" onclick="genera_formulario();">
								<span class="glyphicon glyphicon-file"></span>
								Nuevo
							</div>
							<div class="btn btn-primary btn-sm" onclick="abrir();">
								<span class="glyphicon glyphicon-print"></span>
								Excel
							</div>
							<div class="btn btn-primary btn-sm" onclick="reporte_kardex_pdf();">
								<span class="glyphicon glyphicon-print"></span>
								Imprimir
							</div>
							<div class="btn btn-primary btn-sm" onclick="reporte_kardex();">
								<span class="glyphicon glyphicon-search"></span>
								Consultar
							</div>
							


							<div class="btn btn-primary btn-sm" onclick="sincronizar_costos();" style="display: ' . $display_boton . '">
								<span class="glyphicon glyphicon-search"></span>
								Sincronizar Costos en 0
							</div>

							<div class="btn btn-primary btn-sm" onclick="sincronizar_costos_all();">
								<span class="glyphicon glyphicon-search"></span>
								Actualizar Costos
							</div>

							<!--
							<div class="btn btn-primary btn-sm" onclick="sincronizar_costos_empresa();">
								<span class="glyphicon glyphicon-search"></span>
								Actualizar Costos Empresa
							</div>
							-->

							<!--
							<div class="btn btn-primary btn-sm" onclick="sincronizar_costos_produccion();">
								<span class="glyphicon glyphicon-search"></span>
								Actualizar Costos Produccion
							</div>

							<div class="btn btn-primary btn-sm" onclick="sincronizar_costos_laboreo();">
								<span class="glyphicon glyphicon-search"></span>
								Actualizar Costos Laboreo
							</div>
							-->			
							
							
						</div>
			</div>

			<div class="form-group text-left col-md-6" style="float: right !important">
				<div class="btn-group" role="group" aria-label="..." style="float: right !important"> 
            	<div class="btn btn-warning btn-sm" onclick="generar_kardex_formulario();" style="float: right !important">
						<span class="glyphicon glyphicon-file"></span>
						Kardex Sucursal
					</div>
				</div>
			</div>

		</div>
		<div class="row"></div>
                   ';
	$sHtml .= '<table class="table table-striped table-condensed" align="center">
	<tr>
					<td colspan="6" class="bg-primary">KARDEX DE INVENTARIO WEB</td>
					
				</tr>
				<tr>
					<td colspan="6" align="center" class="bg-success">Los campos con * son de ingreso obligatorio</td>
					
				</tr>';

	$sHtml .= '<tr>
                    <td>' . $ifu->ObjetoHtmlLBL('sucursal') . '</td>
                    <td>' . $ifu->ObjetoHtml('sucursal') . '</td>
                    <td>' . $ifu->ObjetoHtmlLBL('bodega') . '</td>
                    <td>' . $ifu->ObjetoHtml('bodega') . '</td>
					<td>' . $ifu->ObjetoHtmlLBL('linea') . '</td>
                    <td>' . $ifu->ObjetoHtml('linea') . '</td>
               </tr>';
	$sHtml .= '<tr>
                   
                            	
                                <td>' . $ifu->ObjetoHtmlLBL('grupo') . '</td>
                                <td>' . $ifu->ObjetoHtml('grupo') . '</td>
                                <td>' . $ifu->ObjetoHtmlLBL('cate') . '</td>
                                <td>' . $ifu->ObjetoHtml('cate') . '</td>
                                <td>' . $ifu->ObjetoHtmlLBL('marca') . '</td>
                                <td>' . $ifu->ObjetoHtml('marca') . '</td>
                          
                    </td>
               </tr>';
	$sHtml .= '<tr>
                    <td>' . $ifu->ObjetoHtmlLBL('producto') . '</td>
                    <td>' . $ifu->ObjetoHtml('producto') . '' . $ifu->ObjetoHtml('codigo_producto') . '</td>
                    <td>' . $ifu->ObjetoHtmlLBL('producto2') . '</td>
                    <td>' . $ifu->ObjetoHtml('producto2') . '' . $ifu->ObjetoHtml('codigo_producto2') . '</td>
					<td>Codigo Producto</td>
                    <td>
                        <input type="text" id="codigo_producto_temp" name="codigo_producto_temp" class="form-control input-sm" readonly> 
					</td>
               </tr>';
	//inicio de mes
	$month = date("m");
	$year = date("y");
	$fechaInicioMes = _data_first_month_day($month, $year);

	$sHtml .= '<tr>
    				<td>' . $ifu->ObjetoHtmlLBL('fecha_ini') . '</td>
                    <td>
					<input type="date" id="fecha_ini" name="fecha_ini" step="1" value="' . $fechaInicioMes . '" class="form-control" style="width: 170px;">   
					</td>
                    <td>' . $ifu->ObjetoHtmlLBL('fecha_fin') . '</td>
                    <td>
					<input type="date" id="fecha_fin" name="fecha_fin" step="1" value="' . date("Y-m-d") . '" class="form-control" style="width: 170px;">   
					</td>
               </tr>';
	/*$sHtml .= '<tr>
					 <td colspan="4" align="center">	

					</td>
					 </tr>';*/
	$sHtml .= '</table>';

	$oReturn->assign("divFormularioCabecera", "innerHTML", $sHtml);
	$oReturn->assign("divFormularioDetalle", "innerHTML", '');
	$oReturn->assign("producto", "placeholder", 'DIGITE PRODUCTO Y PRESIONE ENTER');
	$oReturn->assign("producto2", "placeholder", 'DIGITE PRODUCTO Y PRESIONE ENTER');
	$oReturn->assign("producto", "focus()", '');
	$oReturn->script("cargar_bode();");

	return $oReturn;
}

function sincronizar_costos($aForm = '')
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oIfxA = new Dbo;
	$oIfxA->DSN = $DSN_Ifx;
	$oIfxA->Conectar();

	$oReturn = new xajaxResponse();

	$idempresa = $_SESSION['U_EMPRESA'];
	$sucursal = $aForm['sucursal'];

	// Lista de productos en la dmov sin costo
	$sql_productos_sn_costo = "SELECT minv_fmov, dmov_num_comp, dmov_cod_prod, dmov_pun_dmov, minv_cod_empr, minv_cod_sucu
									from saedmov, saeminv
									where 
									minv_num_comp = dmov_num_comp
									and (dmov_pun_dmov = 0 or dmov_pun_dmov is null)
								";
	if ($oIfx->Query($sql_productos_sn_costo)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$minv_cod_empr = $oIfx->f('minv_cod_empr');
				$minv_cod_sucu = $oIfx->f('minv_cod_sucu');
				$minv_fmov = $oIfx->f('minv_fmov');
				$dmov_num_comp = $oIfx->f('dmov_num_comp');
				$dmov_cod_prod = $oIfx->f('dmov_cod_prod');
				$dmov_pun_dmov = $oIfx->f('dmov_pun_dmov');


				$sql_ultimo_costo_dmov = "SELECT dmov_pun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, minv_cod_sucu
														from saedmov, saeminv
														where 
														minv_num_comp = dmov_num_comp
														and dmov_cod_prod = '$dmov_cod_prod'
														and dmov_pun_dmov > 0
														and minv_fmov <= '$minv_fmov'
														and minv_cod_empr = $minv_cod_empr
														and minv_cod_sucu = $minv_cod_sucu
														order by minv_num_comp desc
														limit 1;
														";
				$costo_pun = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_pun_dmov', $oIfxA, 0), 4);


				if ($costo_pun == 0 || empty($costo_pun)) {

					// ------------------------------------------------------------------------
					// Leemos la ultima transferencia para sacar la bodega que envia
					// ------------------------------------------------------------------------
					$sql_ultimo_costo_dmov = "SELECT dmov_pun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, minv_cod_sucu
													from saedmov, saeminv
													where 
													minv_num_comp = dmov_num_comp
													and dmov_cod_prod = '$dmov_cod_prod'
													and dmov_pun_dmov > 0
													and minv_fmov <= '$minv_fmov'
													and minv_cod_empr = $minv_cod_empr
													and dmov_bod_envi in (SELECT subo_cod_bode from saesubo where subo_cod_sucu = $minv_cod_sucu)
													order by minv_num_comp desc
													limit 1;
													";
					$costo_pun = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_pun_dmov', $oIfxA, 0), 4);

					// ------------------------------------------------------------------------
					// Leemos la ultima transferencia para sacar la bodega que envia
					// ------------------------------------------------------------------------

				}

				$sql_update_pun = "UPDATE saedmov set dmov_pun_dmov = $costo_pun
									where dmov_num_comp = $dmov_num_comp
									and dmov_cod_prod = '$dmov_cod_prod'";
				$oIfxA->Query($sql_update_pun);



				$oReturn->script("Swal.fire({
                                        type: 'success',                    
                                        title: 'Costos sincronizados correctamente ....'                    
                                        })");
			} while ($oIfx->SiguienteRegistro());
		}
	}
	$oIfx->Free();



	return $oReturn;
}

function sincronizar_costos_all($aForm = '')
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oIfxA = new Dbo;
	$oIfxA->DSN = $DSN_Ifx;
	$oIfxA->Conectar();

	$oIfxB = new Dbo;
	$oIfxB->DSN = $DSN_Ifx;
	$oIfxB->Conectar();

	$oReturn = new xajaxResponse();

	$empresa = $_SESSION['U_EMPRESA'];
	$sucursal = $aForm['sucursal'];
	$bodega = $aForm['bodega'];
	$codigo_producto = $aForm['codigo_producto'];
	$producto = $aForm['producto'];
	$fecha_ini = $aForm['fecha_ini'];
	$fecha_fin = $aForm['fecha_fin'];

	$sql_producto_add = '';
	if (!empty($codigo_producto) && !empty($producto)) {
		$sql_producto_add = "and dmov_cod_prod = '$codigo_producto'";
	}

	try {

		// commit
		//$oIfx->QueryT('BEGIN WORK;');
		//$oIfxA->QueryT('BEGIN WORK;');
		//$oIfxB->QueryT('BEGIN WORK;');

		if (empty($bodega)) {
			throw new Exception('DEBE SELECCIONAR UNA BODEGA PARA SINCRONIZAR LOS COSTOS');
		}

		//if (empty($sql_producto_add)) {
		//$sql_verificador_realiza_ajuste = "and dmov_det1_dmov != 'S'";
		//}



		$sql_productos_dmov = "SELECT distinct(dmov_cod_prod) as dmov_prod from saedmov
									inner join saeminv
										on minv_num_comp = dmov_num_comp
									where
									(dmov_cod_bode = $bodega or dmov_bod_envi = $bodega) 
									--and dmov_cod_sucu = $sucursal
									and dmov_cod_empr = $empresa 
									AND minv_fmov BETWEEN '$fecha_ini' AND '$fecha_fin' 
									--$sql_verificador_realiza_ajuste
									and minv_cod_tran in (

										select t.tran_cod_tran  from saetran t, saedefi d  where
											t.tran_cod_tran = d.defi_cod_tran and
											t.tran_cod_empr = $empresa and
											--t.tran_cod_sucu = $sucursal and
											t.tran_cod_modu = 10 and
											d.defi_cod_empr = $empresa and
											d.defi_tip_defi in ('0', '6') and
											d.defi_cod_modu = 10							

									)
									$sql_producto_add
									";

		if ($oIfxB->Query($sql_productos_dmov)) {
			if ($oIfxB->NumFilas() > 0) {
				do {
					$dmov_prod = $oIfxB->f('dmov_prod');




					// ----------------------------------------------------------------------------------------------
					// Leemos los movimientos de ese producto para actualizar costos
					// ----------------------------------------------------------------------------------------------






					// Lista de productos en la dmov sin costo
					$sql_movimientos_producto = "SELECT * FROM 
									
												(
												SELECT
													prod_cod_prod,
													minv_fmov,
													COALESCE ( minv_fac_prov, minv_num_sec ) minv_fac_prov,
													minv_cm1_minv,
												CASE
														defi_tip_defi 
														WHEN '0' THEN
														'0' 
														WHEN '1' THEN
														'1' 
														WHEN '5' THEN
														'0' 
														WHEN '6' THEN
														'1' 
													END defi_tip_defi,
													minv_cod_tran,
												CASE
													defi_tip_defi 
													WHEN '0' THEN
													dmov_can_dmov 
													WHEN '1' THEN
													- dmov_can_dmov 
													WHEN '5' THEN
													dmov_can_dmov 
													WHEN '6' THEN
													- dmov_can_dmov 
													END dmov_can_dmov,
													dmov_pun_dmov,
													minv_num_comp,
													dmov_cod_dmov,
													(
														COALESCE ( ( SELECT ccos_nom_ccos  FROM saeccos WHERE ccos_cod_ccos = saedmov.dmov_cod_ccos AND ccos_cod_empr = saedmov.dmov_cod_empr ), '' ) || COALESCE ( ( SELECT clpv_nom_clpv FROM saeclpv WHERE clpv_cod_empr = saedmov.dmov_cod_empr AND clpv_cod_clpv = saeminv.minv_cod_clpv ), '' ) 
													) costoprovee 
												FROM
													saeprbo,
													saeprod,
													saedmov,
													saeminv,
													saetran,
													saedefi 
												WHERE
													prbo_cod_prod = prod_cod_prod 
													AND prbo_cod_empr = prod_cod_empr 
													AND prbo_cod_sucu = prod_cod_sucu 
													AND prod_cod_prod = dmov_cod_prod 
													AND prod_cod_empr = dmov_cod_empr 
													AND dmov_num_comp = minv_num_comp 
													AND dmov_num_prdo = minv_num_prdo 
													AND dmov_cod_empr = minv_cod_empr 
													AND dmov_cod_ejer = minv_cod_ejer 
													AND minv_cod_tran = tran_cod_tran 
													AND minv_cod_empr = tran_cod_empr 
													AND minv_cod_modu = tran_cod_modu 
													AND tran_cod_tran = defi_cod_tran 
													AND tran_cod_empr = defi_cod_empr 
													AND tran_cod_modu = defi_cod_modu 
													AND prbo_cod_bode = $bodega 
													AND prbo_cod_empr = $empresa 
													AND prbo_cod_sucu = $sucursal 
													AND prbo_cos_prod =  '2' 
													AND dmov_can_dmov <> 0 
													AND prod_cod_prod BETWEEN '$dmov_prod' AND '$dmov_prod' 
													AND dmov_cod_bode = $bodega 
													AND minv_fmov BETWEEN '$fecha_ini' AND '$fecha_fin' 
													AND prod_cod_tpro = '2' 
													AND minv_cod_empr = $empresa 
													AND defi_tip_defi IN ( '0', '1', '5', '6' ) UNION
												SELECT
													prod_cod_prod,
													minv_fmov,
													COALESCE ( minv_fac_prov, minv_num_sec ) minv_fac_prov,
													minv_cm1_minv,
												CASE
														defi_tip_defi 
														WHEN '0' THEN
														'0' 
														WHEN '1' THEN
														'1' 
														WHEN '5' THEN
														'0' 
														WHEN '6' THEN
														'0' 
													END defi_tip_defi,
													minv_cod_tran,
												CASE
													defi_tip_defi 
													WHEN '0' THEN
													dmov_can_dmov 
													WHEN '1' THEN
													- dmov_can_dmov 
													WHEN '5' THEN
													dmov_can_dmov 
													WHEN '6' THEN
													dmov_can_dmov 
													END dmov_can_dmov,
													dmov_pun_dmov,
													minv_num_comp,
													dmov_cod_dmov,
													(
														COALESCE ( ( SELECT ccos_nom_ccos FROM saeccos WHERE ccos_cod_ccos = saedmov.dmov_cod_ccos AND ccos_cod_empr = saedmov.dmov_cod_empr ), '' ) || COALESCE ( ( SELECT clpv_nom_clpv FROM saeclpv WHERE clpv_cod_empr = saedmov.dmov_cod_empr AND clpv_cod_clpv = saeminv.minv_cod_clpv ), '' ) 
													) costoprovee 
												FROM
													saeprbo,
													saeprod,
													saedmov,
													saeminv,
													saetran,
													saedefi 
												WHERE
													prbo_cod_prod = prod_cod_prod 
													AND prbo_cod_empr = prod_cod_empr 
													AND prbo_cod_sucu = prod_cod_sucu 
													AND prod_cod_prod = dmov_cod_prod 
													AND prod_cod_empr = dmov_cod_empr 
													AND dmov_num_comp = minv_num_comp 
													AND dmov_num_prdo = minv_num_prdo 
													AND dmov_cod_empr = minv_cod_empr 
													AND dmov_cod_ejer = minv_cod_ejer 
													AND minv_cod_tran = tran_cod_tran 
													AND minv_cod_empr = tran_cod_empr 
													AND minv_cod_modu = tran_cod_modu 
													AND tran_cod_tran = defi_cod_tran 
													AND tran_cod_empr = defi_cod_empr 
													AND tran_cod_modu = defi_cod_modu 
													AND prbo_cod_bode = $bodega 
													AND prbo_cod_empr = $empresa 
													AND prbo_cod_sucu = $sucursal 
													AND prbo_cos_prod =  '2' 
													AND dmov_can_dmov <> 0 
													AND prod_cod_prod BETWEEN '$dmov_prod' AND '$dmov_prod' 
													AND dmov_bod_envi = $bodega 
													AND minv_fmov BETWEEN '$fecha_ini' AND '$fecha_fin' 
													AND minv_cod_empr = $empresa 
													AND defi_tip_defi IN ( '0', '1', '5', '6' ) 
													AND prod_cod_tpro = '2' 
												ORDER BY
													1,
													2,
													4,
													3
												) AS tabla1
												order by prod_cod_prod, minv_fmov, defi_tip_defi, minv_num_comp, minv_cod_tran
													
													
													";


					$para_num_dec = 6;
					$ultimo_costo_compra = 0;
					$costo_prom = 0;
					$recalculo_sn = 'N';

					$cantidad_saldo_ad = 0;
					$costo_saldo_ad = 0;
					$total_saldo_ad = 0;

					$cantidadentra = 0;

					$costo_anterior = 0;
					$contador_ingresos = 1;

					if ($oIfx->Query($sql_movimientos_producto)) {
						if ($oIfx->NumFilas() > 0) {
							do {
								$prod_cod_prod = $oIfx->f('prod_cod_prod'); 		// Codigo del producto
								$minv_fmov = $oIfx->f('minv_fmov');					// Fecha movimiento
								$defi_tip_defi = $oIfx->f('defi_tip_defi');			// Tipo ingreso o egreso => 0 = ingreso; 1 = egreso
								$minv_cod_tran = $oIfx->f('minv_cod_tran');			// Transaccion 
								$dmov_can_dmov = $oIfx->f('dmov_can_dmov');			// Cantidad 
								$minv_num_comp = $oIfx->f('minv_num_comp');			// Enlace con tabla saedmov => dmov_num_comp 
								$dmov_pun_dmov = $oIfx->f('dmov_pun_dmov');			// Costo compra con el que ingreso una compra
								$dmov_cod_dmov = $oIfx->f('dmov_cod_dmov');			// Numero de orden  en el que ingresan los productos
								$minv_fac_prov = $oIfx->f('minv_fac_prov');			// Numero de orden  en el que ingresan los productos
								$dmov_precio_dmov = $oIfx->f('dmov_pun_dmov');			// Costo compra con el que ingreso una compra


								if ($defi_tip_defi == 0) {
									// INGRESOS DE INVENTARIO (COMPRAS QUE MODIFICAN EL COSTO PROMEDIO PONDERADO) 

									/*
									if ($contador_ingresos > 1) {
										$porcentaje_superacion = ($dmov_pun_dmov * 100) / $costo_anterior;
										if ($porcentaje_superacion > 200 || $porcentaje_superacion < 0) {
											$dmov_pun_dmov = $costo_anterior;
										}
									}
									$costo_anterior = $dmov_pun_dmov;
									*/


									$cantidad_mov = $dmov_can_dmov;
									$costo_mov = $dmov_pun_dmov;
									$total_mov = number_format($cantidad_mov * $costo_mov, 6, '.', '');


									$cantidad_saldo_ad += $cantidad_mov;
									$total_saldo_ad = ($total_saldo_ad + $total_mov);


									if (empty($cantidad_saldo_ad)) {
										$costo_saldo_ad = $total_saldo_ad;
									} else {
										$costo_saldo_ad = $total_saldo_ad / $cantidad_saldo_ad;
									}

									$costo_prom = number_format($costo_saldo_ad, 6, '.', '');

									$ultimo_costo_compra = $costo_prom;



									// ----------------------------------------------------------------------------------------------------------------------
									// Actualizamos los campos de la saeprbo: prbo_uco_prod => Costo promedio ponderado;   prbo_cto_prod => Ultimo costo de compra
									// ----------------------------------------------------------------------------------------------------------------------

									$costo_prom = number_format($costo_prom, 6, '.', '');
									if (empty($costo_prom)) {
										$costo_prom = $ultimo_costo_compra;
									}
									$ultimo_costo_compra = number_format($ultimo_costo_compra, 6, '.', '');


									if ($costo_prom > 10000000000 || $costo_prom < 10000000000) {
										$costo_prom_truncado = substr($costo_prom, 0, 10);
									} else {
										$costo_prom_truncado = $costo_prom;
									}

									if ($ultimo_costo_compra > 10000000000 || $ultimo_costo_compra < 10000000000) {
										$ultimo_costo_compra_truncado = substr($ultimo_costo_compra, 0, 10);
									} else {
										$ultimo_costo_compra_truncado = $ultimo_costo_compra;
									}

									$sql_update_bode = "UPDATE saeprbo set prbo_uco_prod = $costo_prom_truncado, prbo_cto_prod = $ultimo_costo_compra_truncado where
																prbo_cod_empr = $empresa and
																prbo_cod_sucu = $sucursal and
																prbo_cod_bode = $bodega and
																prbo_cod_prod = '$dmov_prod' 
																";
									$oIfxA->QueryT($sql_update_bode);



									$sql_update_dmov = "UPDATE 
															saedmov 
														set
															dmov_cun_dmov = $dmov_pun_dmov, 
															dmov_pun_dmov = $dmov_pun_dmov, 
															dmov_pre_uni_aux = $dmov_precio_dmov,
															dmov_cost_pro = " . number_format($costo_prom_truncado, 6, '.', '') . ",
															dmov_nuev_sal = " . number_format($total_saldo_ad, 6, '.', '') . "
														where
															dmov_num_comp = $minv_num_comp and
															dmov_cod_dmov = $dmov_cod_dmov and
															dmov_cod_prod = '$prod_cod_prod'";
									$oIfxA->QueryT($sql_update_dmov);

									// ----------------------------------------------------------------------------------------------------------------------
									// FIN Actualizamos los campos de la saeprbo: prbo_uco_prod => Costo promedio ponderado;   prbo_cto_prod => Ultimo costo de compra
									// ----------------------------------------------------------------------------------------------------------------------

									if ($minv_num_comp == 79025) {
										//var_dump($costo_prom);
										//exit;
									}

									$contador_ingresos++;


								} else {

									// EGRESOS DE INVENTARIO


									// La cantidad viene en negativo por esto no debemos restar sino sumar
									$cantidad_mov = $dmov_can_dmov;
									$costo_mov = $costo_prom;

									if ($costo_prom < 0) {
										$costo_mov = abs($costo_prom);
									}

									$total_mov = number_format($cantidad_mov * $costo_mov, 6, '.', '');

									$cantidad_saldo_ad += $cantidad_mov;
									$total_saldo_ad = ($total_saldo_ad + $total_mov);
									if (empty($cantidad_saldo_ad)) {
										$costo_saldo_ad = $total_saldo_ad;
									} else {
										$costo_saldo_ad = $total_saldo_ad / $cantidad_saldo_ad;
									}




									// ----------------------------------------------------------------------------------------------------------------------
									// Actualizamos los campos de la saedmov: dmov_cun_dmov => Costo del producto al hacer el egreso; dmov_pun_dmov => Mismo de la dmov_cun_dmov; dmov_cto_dmov => Calculo de la cantidad por el costo
									// ----------------------------------------------------------------------------------------------------------------------

									$calculo_can_cost = number_format(abs($dmov_can_dmov) * $costo_prom, $para_num_dec, '.', '');


									if ($costo_prom > 10000000000 || $costo_prom < 10000000000) {
										$costo_prom_truncado = substr($costo_prom, 0, 10);
									} else {
										$costo_prom_truncado = $costo_prom;
									}




									$sql_update_dmov = "UPDATE 
																saedmov 
															set 
																dmov_cun_dmov = $costo_prom_truncado, 
																dmov_pun_dmov = $costo_prom_truncado, 
																dmov_cto_dmov = $calculo_can_cost, 
																dmov_det1_dmov = 'S',
																dmov_cost_pro = " . number_format($costo_prom_truncado, 6, '.', '') . ",
																dmov_nuev_sal = " . number_format($total_saldo_ad, 6, '.', '') . "
															where
																dmov_num_comp = $minv_num_comp and
																dmov_cod_dmov = $dmov_cod_dmov and
																dmov_cod_prod = '$prod_cod_prod'";
									$oIfxA->QueryT($sql_update_dmov);

									// ----------------------------------------------------------------------------------------------------------------------
									// FIN Actualizamos los campos de la saeprbo: prbo_uco_prod => Costo promedio ponderado;   prbo_cto_prod => Ultimo costo de compra
									// ----------------------------------------------------------------------------------------------------------------------

								}
								$cantidadentra++;
							} while ($oIfx->SiguienteRegistro());
						}
					}
					$oIfx->Free();

					// ----------------------------------------------------------------------------------------------
					// Leemos los movimientos de ese producto para actualizar costos
					// ----------------------------------------------------------------------------------------------







				} while ($oIfxB->SiguienteRegistro());
			}
		}
		$oIfxB->Free();




		//$oIfx->QueryT('COMMIT WORK;');
		//$oIfxA->QueryT('COMMIT WORK;');
		//$oIfxB->QueryT('COMMIT WORK;');

		$oReturn->script("Swal.fire({
						type: 'success',                    
						title: 'Calculos de Costos sincronizado correctamente ....'                    
					})");
	} catch (Exception $e) {
		// rollback
		//$oIfx->QueryT('ROLLBACK WORK;');
		//$oIfxA->QueryT('ROLLBACK WORK;');
		//$oIfxB->QueryT('ROLLBACK WORK;');
		$oReturn->alert($e->getMessage());
	}



	return $oReturn;
}

function sincronizar_costos_empresa($aForm = '')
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

	$sql_sincronizar_costos_empr = "SELECT * FROM sincronizar_costos_empresa($idempresa);";
	$oIfx->Query($sql_sincronizar_costos_empr);

	$oReturn->script("Swal.fire({
								type: 'warning',
								title: 'Sincronizacion de Costos Ejecutado Correctamente',
								text: 'Los costos de la empresa han sido sincronizados correctamente.',
								showConfirmButton: true,
								timer: 20000,
							})");

	return $oReturn;
}

function sincronizar_costos_produccion($aForm = '')
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oIfxA = new Dbo;
	$oIfxA->DSN = $DSN_Ifx;
	$oIfxA->Conectar();

	$oIfxB = new Dbo;
	$oIfxB->DSN = $DSN_Ifx;
	$oIfxB->Conectar();

	$oIfxC = new Dbo;
	$oIfxC->DSN = $DSN_Ifx;
	$oIfxC->Conectar();

	$oReturn = new xajaxResponse();

	$idempresa = $_SESSION['U_EMPRESA'];
	$sucursal = $aForm['sucursal'];

	try {
		$oIfx->QueryT('BEGIN WORK;');
		$oIfxA->QueryT('BEGIN WORK;');
		$oIfxB->QueryT('BEGIN WORK;');
		$oIfxC->QueryT('BEGIN WORK;');

		$origen_pedido = 'PRO';
		$transaccion_egreso = '015';
		$transaccion_ingreso = '005';

		$sql_pedidos_produccion = "SELECT * from saepedp where pedp_est_pedp = 'TR' and pedp_orig_pedp = '$origen_pedido' and pedp_cod_empr = $idempresa";
		if ($oIfx->Query($sql_pedidos_produccion)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$pedp_cod_pedp = $oIfx->f('pedp_cod_pedp');


					// ----------------------------------------------------------------------------------------------
					// LEEMOS LAS CABECERAS DE LOS REGISTROS DE PRODUCCION
					// ----------------------------------------------------------------------------------------------
					$total_consumo_materia_prima = 0;

					$sql_cabecera_registros = "SELECT * from saeqlbreg where lbreg_modu_lbreg = '$origen_pedido' and lbreg_cod_pedp = $pedp_cod_pedp order by lbreg_cod_proceso asc";
					if ($oIfxA->Query($sql_cabecera_registros)) {
						if ($oIfxA->NumFilas() > 0) {
							do {
								$lbreg_cod_lbreg = $oIfxA->f('lbreg_cod_lbreg');
								$lbreg_cod_tran = $oIfxA->f('lbreg_cod_tran');
								$lbreg_num_comp = $oIfxA->f('lbreg_num_comp');

								$total_por_saeqlbreg = 0;


								// TRANSACCIONES DE EGRESO
								if ($lbreg_cod_tran == $transaccion_egreso) {

									// ----------------------------------------------------------------------------------------------
									// LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------

									$sql_detalle_registros = "SELECT * from saelbdreg where lbdreg_cod_lbreg = $lbreg_cod_lbreg order by lbdreg_cod_prod asc";
									if ($oIfxB->Query($sql_detalle_registros)) {
										if ($oIfxB->NumFilas() > 0) {
											do {
												$lbdreg_cod_lbdreg = $oIfxB->f('lbdreg_cod_lbdreg');
												$lbdreg_cod_prod = $oIfxB->f('lbdreg_cod_prod');
												$lbdreg_cant_real = $oIfxB->f('lbdreg_cant_real');

												$sql_cta_prod = "SELECT dmov_cun_dmov from saedmov where dmov_num_comp = $lbreg_num_comp and dmov_cod_prod = '$lbdreg_cod_prod'";
												$costo_promedio_ponderado = consulta_string_func($sql_cta_prod, 'dmov_cun_dmov', $oIfxC, 0);
												$cantidad_costo = $costo_promedio_ponderado * $lbdreg_cant_real;
												$total_consumo_materia_prima += $cantidad_costo;

												if (!is_infinite($costo_promedio_ponderado) && !is_nan($costo_promedio_ponderado)) {
													$sql_update_costo = "UPDATE saelbdreg set lbdreg_cost_lbdreg = $costo_promedio_ponderado, lbdreg_cost_tot = $cantidad_costo where lbdreg_cod_lbdreg = $lbdreg_cod_lbdreg";
													$oIfxC->QueryT($sql_update_costo);
												}

												$total_por_saeqlbreg += $cantidad_costo;


												//
											} while ($oIfxB->SiguienteRegistro());
										}
									}
									$oIfxB->Free();

									// ----------------------------------------------------------------------------------------------
									// FIN LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------


								}

								// TRANSACCIONES DE INGRESO
								if ($lbreg_cod_tran == $transaccion_ingreso) {

									// ----------------------------------------------------------------------------------------------
									// LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------

									$sql_detalle_registros = "SELECT * from saelbdreg where lbdreg_cod_lbreg = $lbreg_cod_lbreg order by lbdreg_cod_prod asc";
									if ($oIfxB->Query($sql_detalle_registros)) {
										if ($oIfxB->NumFilas() > 0) {
											do {
												$lbdreg_cod_lbdreg = $oIfxB->f('lbdreg_cod_lbdreg');
												$lbdreg_cod_prod = $oIfxB->f('lbdreg_cod_prod');
												$lbdreg_cant_real = $oIfxB->f('lbdreg_cant_real');
												$costo_por_unidad = $total_consumo_materia_prima / $lbdreg_cant_real;
												$total_costo_cant = $costo_por_unidad * $lbdreg_cant_real;

												if (!is_infinite($costo_por_unidad) && !is_nan($costo_por_unidad)) {
													$sql_update_costo = "UPDATE saelbdreg set lbdreg_cost_lbdreg = $costo_por_unidad, lbdreg_cost_tot = $total_consumo_materia_prima where lbdreg_cod_lbdreg = $lbdreg_cod_lbdreg";
													$oIfxC->QueryT($sql_update_costo);

													$sql_update_dmov_costo = "UPDATE saedmov set dmov_cun_dmov = $costo_por_unidad, dmov_pun_dmov = $costo_por_unidad, dmov_cto_dmov = $total_consumo_materia_prima where dmov_num_comp = $lbreg_num_comp and dmov_cod_prod = '$lbdreg_cod_prod'";
													$oIfxC->QueryT($sql_update_dmov_costo);

													$total_por_saeqlbreg += $total_costo_cant;
												}


												//
											} while ($oIfxB->SiguienteRegistro());
										}
									}
									$oIfxB->Free();

									// ----------------------------------------------------------------------------------------------
									// FIN LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------


								}


								$sql_update_saeqlbreg = "UPDATE saeqlbreg set lbreg_tot_fact = $total_por_saeqlbreg where lbreg_cod_lbreg = $lbreg_cod_lbreg";
								$oIfxB->QueryT($sql_update_saeqlbreg);

								$sql_update_saeminv = "UPDATE saeminv SET minv_tot_minv = consulta.cto_dmov
														FROM (
																select 
																	sum(dmov_cun_dmov * dmov_can_dmov) as cto_dmov,
																	dmov_num_comp as num_comp
																from 
																	saedmov
																where 
																	dmov_num_comp = $lbreg_num_comp
																group by dmov_num_comp
														) as consulta
														WHERE 
															minv_num_comp = consulta.num_comp
															;";
								$oIfxB->QueryT($sql_update_saeqlbreg);

								//

							} while ($oIfxA->SiguienteRegistro());
						}
					}
					$oIfxA->Free();
					// ----------------------------------------------------------------------------------------------
					// FIN LEEMOS LAS CABECERAS DE LOS REGISTROS DE PRODUCCION
					// ----------------------------------------------------------------------------------------------


					//
				} while ($oIfx->SiguienteRegistro());
			}
		}
		$oIfx->Free();





		$oIfx->QueryT('COMMIT WORK');
		$oIfxA->QueryT('COMMIT WORK');
		$oIfxB->QueryT('COMMIT WORK');
		$oIfxC->QueryT('COMMIT WORK');


		$oReturn->script("Swal.fire({
								type: 'warning',
								title: 'Sincronizacion de Costos Produccion Ejecutado Correctamente',
								text: 'Los costos de la empresa han sido sincronizados correctamente.',
								showConfirmButton: true,
								timer: 20000,
							})");
	} catch (Exception $e) {
		$oIfx->QueryT('ROLLBACK WORK;');
		$oIfxA->QueryT('ROLLBACK WORK;');
		$oIfxB->QueryT('ROLLBACK WORK;');
		$oIfxC->QueryT('ROLLBACK WORK;');
		$oReturn->alert($e->getMessage());
	}

	return $oReturn;
}

function sincronizar_costos_laboreo($aForm = '')
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oIfxA = new Dbo;
	$oIfxA->DSN = $DSN_Ifx;
	$oIfxA->Conectar();

	$oIfxB = new Dbo;
	$oIfxB->DSN = $DSN_Ifx;
	$oIfxB->Conectar();

	$oIfxC = new Dbo;
	$oIfxC->DSN = $DSN_Ifx;
	$oIfxC->Conectar();

	$oReturn = new xajaxResponse();

	$idempresa = $_SESSION['U_EMPRESA'];
	$sucursal = $aForm['sucursal'];

	try {
		$oIfx->QueryT('BEGIN WORK;');
		$oIfxA->QueryT('BEGIN WORK;');
		$oIfxB->QueryT('BEGIN WORK;');
		$oIfxC->QueryT('BEGIN WORK;');

		$origen_pedido = 'LAB';
		$transaccion_egreso = '015';
		$transaccion_ingreso = '005';

		$sql_pedidos_produccion = "SELECT * from saepedp where pedp_est_pedp = 'TR' and pedp_orig_pedp = '$origen_pedido' and pedp_cod_empr = $idempresa";
		if ($oIfx->Query($sql_pedidos_produccion)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$pedp_cod_pedp = $oIfx->f('pedp_cod_pedp');


					// ----------------------------------------------------------------------------------------------
					// LEEMOS LAS CABECERAS DE LOS REGISTROS DE PRODUCCION
					// ----------------------------------------------------------------------------------------------
					$total_consumo_materia_prima = 0;

					$sql_cabecera_registros = "SELECT * from saeqlbreg where lbreg_modu_lbreg = '$origen_pedido' and lbreg_cod_pedp = $pedp_cod_pedp order by lbreg_cod_proceso desc";
					if ($oIfxA->Query($sql_cabecera_registros)) {
						if ($oIfxA->NumFilas() > 0) {
							do {
								$lbreg_cod_lbreg = $oIfxA->f('lbreg_cod_lbreg');
								$lbreg_cod_tran = $oIfxA->f('lbreg_cod_tran');
								$lbreg_num_comp = $oIfxA->f('lbreg_num_comp');
								$lbreg_tot_fact = $oIfxA->f('lbreg_tot_fact');

								$total_por_saeqlbreg = 0;

								// TRANSACCIONES DE EGRESO
								if ($lbreg_cod_tran == $transaccion_egreso) {

									// ----------------------------------------------------------------------------------------------
									// LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------

									$sql_detalle_registros = "SELECT * from saelbdreg where lbdreg_cod_lbreg = $lbreg_cod_lbreg order by lbdreg_cod_prod asc";
									if ($oIfxB->Query($sql_detalle_registros)) {
										if ($oIfxB->NumFilas() > 0) {
											do {
												$lbdreg_cod_lbdreg = $oIfxB->f('lbdreg_cod_lbdreg');
												$lbdreg_cod_prod = $oIfxB->f('lbdreg_cod_prod');
												$lbdreg_cant_real = $oIfxB->f('lbdreg_cant_real');

												$sql_cta_prod = "SELECT dmov_cun_dmov from saedmov where dmov_num_comp = $lbreg_num_comp and dmov_cod_prod = '$lbdreg_cod_prod'";
												$costo_promedio_ponderado = consulta_string_func($sql_cta_prod, 'dmov_cun_dmov', $oIfxC, 0);
												$cantidad_costo = $costo_promedio_ponderado * $lbdreg_cant_real;
												$total_consumo_materia_prima += $cantidad_costo;

												if (!is_infinite($costo_promedio_ponderado) && !is_nan($costo_promedio_ponderado)) {
													$sql_update_costo = "UPDATE saelbdreg set lbdreg_cost_lbdreg = $costo_promedio_ponderado, lbdreg_cost_tot = $cantidad_costo where lbdreg_cod_lbdreg = $lbdreg_cod_lbdreg";
													$oIfxC->QueryT($sql_update_costo);
													$total_por_saeqlbreg += $cantidad_costo;
												}

												//
											} while ($oIfxB->SiguienteRegistro());
										}
									}
									$oIfxB->Free();


									// ----------------------------------------------------------------------------------------------
									// FIN LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------


								}

								// TRANSACCIONES DE INGRESO
								if ($lbreg_cod_tran == $transaccion_ingreso) {

									// ----------------------------------------------------------------------------------------------
									// LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------

									$sql_detalle_registros = "SELECT * from saelbdreg where lbdreg_cod_lbreg = $lbreg_cod_lbreg order by lbdreg_cod_prod asc";
									if ($oIfxB->Query($sql_detalle_registros)) {
										if ($oIfxB->NumFilas() > 0) {
											do {
												$lbdreg_cod_lbdreg = $oIfxB->f('lbdreg_cod_lbdreg');
												$lbdreg_cod_prod = $oIfxB->f('lbdreg_cod_prod');
												$lbdreg_cant_real = $oIfxB->f('lbdreg_cant_real');


												$sql_dmov_costos = "SELECT dmov_cun_dmov, dmov_can_dmov from saedmov where dmov_num_comp = $lbreg_num_comp and dmov_cod_prod = '$lbdreg_cod_prod'";
												$dmov_cun_dmov = 0;
												if ($oIfxC->Query($sql_dmov_costos)) {
													if ($oIfxC->NumFilas() > 0) {
														do {
															$dmov_cun_dmov = $oIfxC->f('dmov_cun_dmov');
														} while ($oIfxC->SiguienteRegistro());
													}
												}
												$oIfxC->Free();

												// ----------------------------------------------------------------
												// CALCULO PARA OBTENER EL NUEVO PRECIO DEL PRODUCTO
												// ----------------------------------------------------------------
												$costo_por_unidad = ($total_consumo_materia_prima * $dmov_cun_dmov) / $lbreg_tot_fact;
												$cantidad_por_costo = $costo_por_unidad * $lbdreg_cant_real;
												//var_dump('COD_PROD: ' . $lbdreg_cod_prod . ' - ' . $total_consumo_materia_prima . ' - ' . $dmov_cun_dmov . ' - ' . $lbreg_tot_fact . ' => ' . $costo_por_unidad);
												//exit;
												// ----------------------------------------------------------------
												// FIN CALCULO PARA OBTENER EL NUEVO PRECIO DEL PRODUCTO
												// ----------------------------------------------------------------

												if (!is_infinite($costo_por_unidad) && !is_nan($costo_por_unidad)) {
													$sql_update_costo = "UPDATE saelbdreg set lbdreg_cost_lbdreg = $costo_por_unidad, lbdreg_cost_tot = $cantidad_por_costo where lbdreg_cod_lbdreg = $lbdreg_cod_lbdreg";
													$oIfxC->QueryT($sql_update_costo);

													$sql_update_dmov_costo = "UPDATE saedmov set dmov_cun_dmov = $costo_por_unidad, dmov_pun_dmov = $costo_por_unidad, dmov_cto_dmov = $cantidad_por_costo where dmov_num_comp = $lbreg_num_comp and dmov_cod_prod = '$lbdreg_cod_prod'";
													$oIfxC->QueryT($sql_update_dmov_costo);

													$total_por_saeqlbreg += $cantidad_por_costo;
												}

												//
											} while ($oIfxB->SiguienteRegistro());
										}
									}
									$oIfxB->Free();

									// ----------------------------------------------------------------------------------------------
									// FIN LEEMOS LOS DETALLES DE LOS REGISTROS DE PRODUCCION
									// ----------------------------------------------------------------------------------------------


								}

								$sql_update_saeqlbreg = "UPDATE saeqlbreg set lbreg_tot_fact = $total_por_saeqlbreg where lbreg_cod_lbreg = $lbreg_cod_lbreg";
								$oIfxB->QueryT($sql_update_saeqlbreg);

								$sql_update_saeminv = "UPDATE saeminv SET minv_tot_minv = consulta.cto_dmov
														FROM (
																select 
																	sum(dmov_cun_dmov * dmov_can_dmov) as cto_dmov,
																	dmov_num_comp as num_comp
																from 
																	saedmov
																where 
																	dmov_num_comp = $lbreg_num_comp
																group by dmov_num_comp
														) as consulta
														WHERE 
															minv_num_comp = consulta.num_comp
															;";
								$oIfxB->QueryT($sql_update_saeqlbreg);



								//
							} while ($oIfxA->SiguienteRegistro());
						}
					}
					$oIfxA->Free();
					// ----------------------------------------------------------------------------------------------
					// FIN LEEMOS LAS CABECERAS DE LOS REGISTROS DE PRODUCCION
					// ----------------------------------------------------------------------------------------------


					//
				} while ($oIfx->SiguienteRegistro());
			}
		}
		$oIfx->Free();



		$oIfx->QueryT('COMMIT WORK');
		$oIfxA->QueryT('COMMIT WORK');
		$oIfxB->QueryT('COMMIT WORK');
		$oIfxC->QueryT('COMMIT WORK');


		$oReturn->script("Swal.fire({
								type: 'warning',
								title: 'Sincronizacion de Costos Laboreo Ejecutado Correctamente',
								text: 'Los costos de la empresa han sido sincronizados correctamente.',
								showConfirmButton: true,
								timer: 20000,
							})");
	} catch (Exception $e) {
		$oIfx->QueryT('ROLLBACK WORK;');
		$oIfxA->QueryT('ROLLBACK WORK;');
		$oIfxB->QueryT('ROLLBACK WORK;');
		$oIfxC->QueryT('ROLLBACK WORK;');
		$oReturn->alert($e->getMessage());
	}

	return $oReturn;
}

function cargar_arbol($aForm = '')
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
	$linea = $aForm['linea'];
	$grupo = $aForm['grupo'];
	$cate = $aForm['cate'];
	$marca = $aForm['marca'];



	if (!empty($linea)) {
		// GRUPO        
		$sql = "select grpr_cod_grpr, grpr_des_grpr from saegrpr where
                    grpr_cod_empr = $idempresa and
                    grpr_cod_linp = $linea order by 2 ";
		$i = 0;
		$msn = "...Seleccione una Opcion...";
		$txt = 'grupo';
		$oReturn->script('borrar_lista( \'' . $txt . '\' )');
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$id = $oIfx->f('grpr_cod_grpr');
					$nom = $oIfx->f('grpr_des_grpr');
					$oReturn->script(('anadir_elemento(' . $i . ',' . $id . ', \'' . $nom . '\', \'' . $txt . '\' )'));
					$i++;
				} while ($oIfx->SiguienteRegistro());
				$oReturn->script(('anadir_elemento(' . $i . ',"", \'' . $msn . '\', \'' . $txt . '\' )'));
			}
		}
		$oIfx->Free();
		$oReturn->assign("linea", "value", $linea);
		$oReturn->assign("grupo", "value", '');
		$oReturn->assign("cate", "value", '');
		$oReturn->assign("marca", "value", '');
	} else {
		$oReturn->assign("linea", "value", '');
	}

	if (!empty($grupo)) {
		// CATEGORIA
		$sql = "select  cate_cod_cate, cate_nom_cate from saecate where
                    cate_cod_empr = $idempresa and
                    cate_cod_grpr = $grupo order by 2 ";
		$i = 0;
		$msn = "...Seleccione una Opcion...";
		$txt = 'cate';
		$oReturn->script('borrar_lista( \'' . $txt . '\' )');
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$id = $oIfx->f('cate_cod_cate');
					$nom = $oIfx->f('cate_nom_cate');
					$oReturn->script(('anadir_elemento(' . $i . ',' . $id . ', \'' . $nom . '\', \'' . $txt . '\' )'));
					$i++;
				} while ($oIfx->SiguienteRegistro());
				$oReturn->script(('anadir_elemento(' . $i . ',"", \'' . $msn . '\', \'' . $txt . '\' )'));
			}
		}
		$oIfx->Free();

		$oReturn->assign("grupo", "value", $grupo);
		$oReturn->assign("cate", "value", '');
		$oReturn->assign("marca", "value", '');
	} else {
		$oReturn->assign("grupo", "value", '');
	}

	if (!empty($cate)) {
		// MARCA
		$sql = "select   marc_cod_marc, marc_des_marc from saemarc where
                    marc_cod_empr = $idempresa and
                    marc_cod_cate = $cate order by 2 ";
		$i = 0;
		$msn = "...Seleccione una Opcion...";
		$txt = 'marca';
		$oReturn->script('borrar_lista( \'' . $txt . '\' )');
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$id = $oIfx->f('marc_cod_marc');
					$nom = $oIfx->f('marc_des_marc');
					$oReturn->script(('anadir_elemento(' . $i . ',' . $id . ', \'' . $nom . '\', \'' . $txt . '\' )'));
					$i++;
				} while ($oIfx->SiguienteRegistro());
				$oReturn->script(('anadir_elemento(' . $i . ',"", \'' . $msn . '\', \'' . $txt . '\' )'));
			}
		}
		$oIfx->Free();
		$oReturn->assign("cate", "value", $cate);
		$oReturn->assign("marca", "value", '');
	} else {
		$oReturn->assign("cate", "value", '');
	}


	return $oReturn;
}

function cargar_bode($aForm = '')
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
	$idbodega = $_SESSION['U_BODE_COD_BODE_'];
	$idsucursal = $aForm['sucursal'];

	// -------------------------------------------------------------------------------------------
	// TRAER BODEGAS DEL USUARIO EN CASO DE QUE EL PARAMETRO BLOQUEO BODEGAS = 'S'
	// -------------------------------------------------------------------------------------------
	$id_usuario_bodegas = $_SESSION['U_ID'];
	$sql_usuario_bodegas = "SELECT bloqueo_bode_sn, bodegas_usuario from comercial.usuario where usuario_id = $id_usuario_bodegas";
	$bloqueo_bode_sn = 'N';
	$bodegas_usuario = '9999999999999';
	if ($oIfx->Query($sql_usuario_bodegas)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$bloqueo_bode_sn = $oIfx->f('bloqueo_bode_sn');
				$bodegas_usuario = $oIfx->f('bodegas_usuario');
			} while ($oIfx->SiguienteRegistro());
		}
	}
	$oIfx->Free();
	$sql_adicional_bodegas = '';
	if ($bloqueo_bode_sn == 'S') {
		$sql_adicional_bodegas = "and bode_cod_bode in ($bodegas_usuario)";
	}
	// -------------------------------------------------------------------------------------------
	// FIN TRAER BODEGAS DEL USUARIO EN CASO DE QUE EL PARAMETRO BLOQUEO BODEGAS = 'S'
	// -------------------------------------------------------------------------------------------


	// BODEGA        
	$sql = "select bode_cod_bode, bode_nom_bode from saebode, saesubo where
                bode_cod_bode = subo_cod_bode and
                bode_cod_empr = $idempresa and
                subo_cod_empr = $idempresa and
                subo_cod_sucu = $idsucursal
				$sql_adicional_bodegas
                order by 2 ";
	$i = 0;
	$msn = "...Seleccione una Opcion...";
	$txt = 'bodega';
	$oReturn->script('borrar_lista( \'' . $txt . '\' )');
	if ($oIfx->Query($sql)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$id = $oIfx->f('bode_cod_bode');
				$nom = $oIfx->f('bode_nom_bode');
				$oReturn->script(('anadir_elemento(' . $i . ',' . $id . ', \'' . $nom . '\', \'' . $txt . '\' )'));
				$i++;
			} while ($oIfx->SiguienteRegistro());
			$oReturn->script(('anadir_elemento(' . $i . ',"", \'' . $msn . '\', \'' . $txt . '\' )'));
		}
	}
	$oIfx->Free();

	$oReturn->assign("sucursal", "value", $idsucursal);
	$oReturn->assign("bodega", "value", $idbodega);

	return $oReturn;
}

// GUARDAR
function reporte_kardex($aForm = '')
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

	//      VARIABLES
	unset($_SESSION['EXCEL_KARDEX_WEB']);
	$idempresa = $_SESSION['U_EMPRESA'];
	$cinventario = $_SESSION['U_CINVENTARIO'];
	$array_precio = $_SESSION['ARRAY_PRECIO'];




	$idsucursal = $aForm['sucursal'];
	$user_web = $_SESSION['U_ID'];
	$fecha_ini = fecha_informix_func($aForm['fecha_ini']);
	$fecha_fin = fecha_informix_func($aForm['fecha_fin']);
	$linea = vacios($aForm['linea'], 0);
	$grupo = vacios($aForm['grupo'], 0);
	$cate = vacios($aForm['cate'], 0);
	$marca = vacios($aForm['marca'], 0);
	$bode_cod = $aForm['bodega'];
	$prod_cod = trim($aForm['codigo_producto']);
	$prod_cod2 = trim($aForm['codigo_producto2']);

	$nom_prod = trim($aForm['producto']);

	if (empty($nom_prod)) {
		$prod_cod = '';
		$prod_cod2 = '';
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
		$sql_decimales = "SELECT cantidad FROM comercial.parametro_inv_modulos WHERE nombre_modulo = 'Reporte Kardex' AND nombre_menu = 'kardex_inv' AND estado = 'A' AND id_empresa = $idempresa";
		$decimales_a_mostrar = consulta_string($sql_decimales, 'cantidad', $oIfxA, 6);
	}

	$sql_decimales_stock = "SELECT digitos_kardex from comercial.parametro_inv where empr_cod_empr = $idempresa";
	$decimales_stock_kardex = consulta_string_func($sql_decimales_stock, 'digitos_kardex', $oIfx, 6);



	$sql = "select tran_cod_tran, tran_des_tran from saetran where tran_cod_empr = $idempresa ";
	unset($array_tran);
	$array_tran = array_dato($oIfx, $sql, 'tran_cod_tran', 'tran_des_tran');

	try {

		$tabla_det = '';
		$tabla_det .= '<table class="table table-bordered table-hover table-striped table-condensed" style="width: 100%;">';

		$sql = "delete from tmp_kardex_web ";
		$oIfx->QueryT($sql);
		if ($prod_cod == '') {
			$prod_cod = "";
		}
		if ($prod_cod2 == '') {
			$prod_cod2 = "";
		}

		$sql_sp = "select * from sp_kardex_inv_web( $idempresa, $idsucursal, $bode_cod, $linea, $grupo, $cate, $marca, '$fecha_ini', '$fecha_fin', '$prod_cod', '$prod_cod2', '2' )";
		$oIfx->Query($sql_sp);



		// $sql_sp_saldo_ini = "SELECT * FROM sp_obtener_kardex_saldo_inicial_v2($idempresa, $idsucursal, $bode_cod, '2000-01-01', '$fecha_ini', '$prod_cod' )";

		/*
		$sql_sp_saldo_ini = "SELECT * FROM sp_obtener_kardex_saldo_inicial_v2($idempresa, $idsucursal, $bode_cod, '$fecha_ini','$fecha_ini', '$prod_cod')";
		if ($oIfx->Query($sql_sp_saldo_ini)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$cod_prod_sald = $oIfx->f('cod_prod');
					$nombre_sald = $oIfx->f('nombre');
					$fecha_sald = $oIfx->f('fecha');
					$sucursal_sald = $oIfx->f('sucursal');
					$bodega_sald = $oIfx->f('bodega');
					$tipo_movimiento_sald = $oIfx->f('tipo_movimiento');
					$documento_sald = $oIfx->f('documento');
					$nombre_cliente_sald = $oIfx->f('nombre_cliente');
					$costo_sald = $oIfx->f('costo');
					$cantidad_sald = $oIfx->f('cantidad');



					$sql_sp_insert_kardex = "INSERT INTO tmp_kardex_web ( empr_cod_empr, sucu_cod_sucu, fecha_ini, fecha_fin, prod_cod_prod, minv_fmov, factura, tipo, tran_cod, cantidad, costo, clpv_nom, detalle )
												VALUES
													( $idempresa, $idsucursal, '$fecha_ini', '$fecha_fin', '$prod_cod', '$fecha_ini', '000000000', '$tipo_movimiento_sald', '$tipo_movimiento_sald', $cantidad_sald, $costo_sald, '', '' );";
					$oIfxA->Query($sql_sp_insert_kardex);

					//
				} while ($oIfx->SiguienteRegistro());
			}
		}
		*/


		// $oReturn->alert($sql_sp);

		$cant_saldo = 0;
		unset($array);
		unset($array_prod);
		$i = 1;
		$total_cant_ingr = 0;
		$total_cant_egre = 0;
		$total_cost_ingr = 0;
		$total_cost_egre = 0;

		$sql_sp = "	SELECT 
							* 
						from 
							tmp_kardex_web 
						where
							empr_cod_empr = $idempresa and
							sucu_cod_sucu = $idsucursal and
							fecha_ini	  = '$fecha_ini' and
							fecha_fin     = '$fecha_fin' 	
                     and cantidad <> 0
                  order by 
							CASE 
								WHEN tipo = 'SALDO INI' THEN 0
										ELSE 1
									END,
									prod_cod_prod,
									minv_fmov,
									tipo,
									minv_num_comp,
									tran_cod;";

		//$oReturn->alert($sql_sp);

		$x = 1;
		$ultimo_costo = 0;
		if ($oIfx->Query($sql_sp)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$prod_cod = $oIfx->f('prod_cod_prod');
					$fecha_mov = $oIfx->f('minv_fmov');
					$secu = $oIfx->f('factura');
					$tipo = $oIfx->f('tipo');
					$tran_nom = $array_tran[$oIfx->f('tran_cod')];
					$tran_cod = $oIfx->f('tran_cod');
					$cant = $oIfx->f('cantidad');
					$costo = $oIfx->f('costo');
					$prove = vacios($oIfx->f('clpv_nom'), '_');
					$deta = vacios($oIfx->f('detalle'), '_');
					$minv_num_comp = $oIfx->f('minv_num_comp');
					$array_prod[$x] = $prod_cod;

					$cant_ingr = 0;
					$costo_ingr = 0;
					$cant_egre = 0;
					$costo_egre = 0;



					if ($x > 1) {
						if ($array_prod[$x] != $array_prod[$x - 1]) {
							$cant_saldo = 0;
							$i = 1;
						}
					}


					$classColor = '';
					if ($tipo == 0) {
						// INGRESO
						$classColor = 'bg-success';
						$cant_ingr = $cant;
						$cant_ingr = round($cant_ingr, $decimales_stock_kardex);

						$costo_ingr = $costo;
						$cant_saldo += $cant_ingr;

						if ($i > 1) {
							$array[$i] = $array[$i - 1] + abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						} else {
							$array[$i] = abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						}

						// COSTO PROMEDO
						$costo_prom = 0;
						if ($cant_saldo > 0) {
							$costo_prom = round(($array[$i] / $cant_saldo), 6);
						}


						$ultimo_costo = $costo_prom;
					} else {
						// EGRESO
						$cant_egre = $cant;
						$cant_egre = round($cant_egre, $decimales_stock_kardex);

						$costo_egre = $ultimo_costo;
						$cant_saldo -= abs($cant_egre);
						$costo_prom = $ultimo_costo;


						if ($i > 1) {
							$array[$i] = $array[$i - 1] + abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						} else {
							$array[$i] = abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						}
					}






					if ($i > 1) {
						if ($array_prod[$x] == $array_prod[$x - 1]) {
						} elseif ($array_prod[$x] != $array_prod[$x - 1]) {
							$tabla_det .= '<tr>';
							$tabla_det .= '<td colspan="13">';

							$sql = "select bode_nom_bode, prod_cod_prod,prod_nom_prod, prod_des_prod,   medi_des_medi, 
											prbo_smi_prod, prbo_sma_prod, prbo_ped_prod, prbo_dis_prod,
											prbo_fec_ucom, prbo_pco_prod, prbo_fec_uven, prbo_pve_prod, unid_sigl_unid, prbo_uco_prod
											from saeprod, saeprbo, saebode, saemedi, saeunid
											where prod_cod_prod = prbo_cod_prod
											and prod_cod_empr = prbo_cod_empr
											and prod_cod_sucu = prbo_cod_sucu
											and prbo_cod_bode = bode_cod_bode
											and prbo_cod_empr = bode_cod_empr
											and prod_cod_medi = medi_cod_medi
											and prod_cod_empr = medi_cod_empr
											and prbo_cod_unid = unid_cod_unid
											and prbo_cod_empr = unid_cod_empr
											and prod_cod_empr = $idempresa
											and prod_cod_sucu = $idsucursal
											and prbo_cod_bode = $bode_cod
											and prod_cod_prod = '$prod_cod' ";
							if ($oIfxA->Query($sql)) {
								if ($oIfxA->NumFilas() > 0) {
									$bode_nom = $oIfxA->f('bode_nom_bode');
									$prod_nom = $oIfxA->f('prod_nom_prod');
									$min = round($oIfxA->f('prbo_smi_prod'), $decimales_stock_kardex);
									$max = round($oIfxA->f('prbo_sma_prod'), $decimales_stock_kardex);
									$pedido = $oIfxA->f('prbo_ped_prod');
									$stock = round($oIfxA->f('prbo_dis_prod'), $decimales_stock_kardex);
									$ult_comp = $oIfxA->f('prbo_fec_ucom');
									$cost_uco = $oIfxA->f('prbo_pco_prod');
									$unidad = $oIfxA->f('unid_sigl_unid');
									$ult_costo = $oIfxA->f('prbo_uco_prod');

									if ($cinventario == 'S') {

										if ($stock < $min) {
											//$oReturn->alert('Te estas quedando sin estock !!. PRODUCTO: ' . $prod_nom);
										}
										// $oReturn->alert($sql);
										// echo('Tiene permiso de ver el kardex');
										// exit;
									}



									// if( $cant_ingr > 0 || $cant_egre < 0  ){
									$tabla_det .= '<table class="table table-bordered table-striped table-condensed" style="margin: 0px;">';
									$tabla_det .= '<tr>';
									$tabla_det .= '<td class="alert alert-danger fecha_letra" align="center" colspan="9">INFORMACION PRODUCTO</td>';
									$tabla_det .= '</tr>';
									$tabla_det .= '<tr>';
									$tabla_det .= '<td class="bg-info" align="right">BODEGA:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $bode_nom . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">CODIGO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $prod_cod . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">PRODUCTO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right" colspan="2">' . $prod_nom . '</td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td class="bg-info" align="right">EX. MINIMO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($min, $decimales_a_mostrar, '.', '') . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">EX. MAXIMO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($max, $decimales_a_mostrar, '.', '') . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">PEDIDO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($pedido, $decimales_a_mostrar, '.', '') . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">EXISTENCIA:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($stock, $decimales_a_mostrar, '.', '') . '</td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td class="bg-info" align="right">ULT. COMPRA:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $ult_comp . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">COSTO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($cost_uco, $decimales_a_mostrar, '.', '') . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">UNIDAD:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $unidad . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">ULTIMO COSTO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($ult_costo, $decimales_a_mostrar, '.', '') . '</td>';
									$tabla_det .= '</tr>';
									$tabla_det .= '</table>';
									// }
								}
							}

							$tabla_det .= '</td>';
							$tabla_det .= '</tr>';
						}
					} else {
						$tabla_det .= '<tr>';
						$tabla_det .= '<td colspan="13">';

						$sql = "select bode_nom_bode, prod_cod_prod,prod_nom_prod, prod_des_prod,   medi_des_medi, 
										prbo_smi_prod, prbo_sma_prod, prbo_ped_prod, prbo_dis_prod,
										prbo_fec_ucom, prbo_pco_prod, prbo_fec_uven, prbo_pve_prod, unid_sigl_unid, prbo_uco_prod
										from saeprod, saeprbo, saebode, saemedi, saeunid
										where prod_cod_prod = prbo_cod_prod
										and prod_cod_empr = prbo_cod_empr
										and prod_cod_sucu = prbo_cod_sucu
										and prbo_cod_bode = bode_cod_bode
										and prbo_cod_empr = bode_cod_empr
										and prod_cod_medi = medi_cod_medi
										and prod_cod_empr = medi_cod_empr
										and prbo_cod_unid = unid_cod_unid
										and prbo_cod_empr = unid_cod_empr
										and prod_cod_empr = $idempresa
										and prod_cod_sucu = $idsucursal
										and prbo_cod_bode = $bode_cod
										and prod_cod_prod = '$prod_cod' ";
						//$oReturn->alert($sql);
						if ($oIfxA->Query($sql)) {
							if ($oIfxA->NumFilas() > 0) {
								$bode_nom = $oIfxA->f('bode_nom_bode');
								$prod_nom = $oIfxA->f('prod_nom_prod');
								$min = round($oIfxA->f('prbo_smi_prod'), $decimales_stock_kardex);
								$max = round($oIfxA->f('prbo_sma_prod'), $decimales_stock_kardex);
								$pedido = $oIfxA->f('prbo_ped_prod');
								$stock = round($oIfxA->f('prbo_dis_prod'), $decimales_stock_kardex);
								$ult_comp = $oIfxA->f('prbo_fec_ucom');
								$cost_uco = $oIfxA->f('prbo_pco_prod');
								$unidad = $oIfxA->f('unid_sigl_unid');
								$ult_costo = $oIfxA->f('prbo_uco_prod');

								if ($cinventario == 'S') {
									if ($stock < $min) {
										$oReturn->alert('Te estas quedando sin estock !!. PRODUCTO: ' . $prod_nom);
									}
									// $oReturn->alert($sql);
									// echo('Tiene permiso de ver el kardex');
									// exit;
								}


								//   if( $cant_ingr > 0 || $cant_egre < 0  ){
								$tabla_det .= '<table class="table table-striped table-condensed table-bordered table-hover" style="margin: 0px;">';
								$tabla_det .= '<tr>';
								$tabla_det .= '<td class="alert alert-danger fecha_letra" align="center" colspan="9">INFORMACION PRODUCTO</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td class="bg-info" align="right">BODEGA:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $bode_nom . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">CODIGO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $prod_cod . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">PRODUCTO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right" colspan="2">' . $prod_nom . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td class="bg-info" align="right">EX. MINIMO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($min, $decimales_a_mostrar, '.', '') . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">EX. MAXIMO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($max, $decimales_a_mostrar, '.', '') . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">PEDIDO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($pedido, $decimales_a_mostrar, '.', '') . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">EXISTENCIA:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($stock, $decimales_a_mostrar, '.', '') . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td class="bg-info" align="right">ULT. COMPRA:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $ult_comp . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">COSTO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($cost_uco, $decimales_a_mostrar, '.', '') . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">UNIDAD:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $unidad . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">ULTIMO COSTO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . number_format($ult_costo, $decimales_a_mostrar, '.', '') . '</td>';
								$tabla_det .= '</tr>';
								//  }

								$tabla_det .= '</table>';
							}
						}

						$tabla_det .= '</td>';
						$tabla_det .= '</tr>';

						$tabla_det .= '<tr>
				                        <td colspan="5"></td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Ingreso</td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Egreso</td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Saldos</td>                        
					                    </tr>';
						$tabla_det .= '<tr>
				                        <td class="bg-info">Fecha</td>
				                        <td class="bg-info">Tipo</td>
				                        <td class="bg-info">Documento</td>  
				                        <td class="bg-info">Cliente/Proveedor</td>                      
				                        <td class="bg-info" style="width: 20% !important">Observacion</td>                      
				                        <td class="bg-info">Cantidad</td>
				                        <td class="bg-info">Costo</td>
				                        <td class="bg-info">Total</td>
				                        <td class="bg-info">Cantidad</td>
				                        <td class="bg-info">Costo</td>
				                        <td class="bg-info">Total</td>
				                        <td class="bg-info">Cantidad</td>
				                        <td class="bg-info">Costo</td>
				                        <td class="bg-info">Total</td>                        
				                    </tr>';
					}


					// if( $tran_cod == 'SALDO INICIAL' && $cant_ingr == 0 ){


					/*


						$cant_egre 
						$costo_egre
						$cant_saldo
						*/

					// }else{

					if (empty($secu)) {
						//$minv_num_comp
						$sql_secuencial_minv = "SELECT minv_num_sec from saeminv where minv_num_comp = $minv_num_comp";
						$secu = consulta_string_func($sql_secuencial_minv, 'minv_num_sec', $oIfxA, '');
					}

					if (!empty($minv_num_comp)) {
						$sql_comentario_minv = "SELECT minv_cm1_minv from saeminv where minv_num_comp = $minv_num_comp";
						$minv_cm1_minv = consulta_string_func($sql_comentario_minv, 'minv_cm1_minv', $oIfxA, '');
					}

					$tabla_det .= '<tr style="cursor: pointer;" onclick="verDetalleMovimiento(' . $minv_num_comp . ', \'' . $tran_cod . '\')">';
					$tabla_det .= '<td class="' . $classColor . '" align="right">' . $fecha_mov . '</td>               
                                            <td class="' . $classColor . '">' . $tran_cod . ' - ' . $tran_nom . '</td> 
                                            <td class="' . $classColor . '">' . $minv_num_comp . ' - ' . $secu . '</td>   
                                            <td class="' . $classColor . '" align="left">' . $prove . '</td>
                                            <td class="' . $classColor . '" align="left">' . $minv_cm1_minv . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format($cant_ingr, $decimales_a_mostrar, '.', '') . '</td>   
                                            <td class="' . $classColor . '" align="right">' . number_format($costo_ingr, $decimales_a_mostrar, '.', '') . '</td>   
                                            <td class="' . $classColor . '" align="right">' . number_format(abs($cant_ingr * $costo_ingr), $decimales_a_mostrar, '.', '') . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format($cant_egre, $decimales_a_mostrar, '.', '') . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format($costo_egre, $decimales_a_mostrar, '.', '') . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format(abs($cant_egre * $costo_egre), $decimales_a_mostrar, '.', '') . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format($cant_saldo, $decimales_a_mostrar, '.', '') . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format($costo_prom, $decimales_a_mostrar, '.', '') . '</td>
                                            <td class="' . $classColor . '" align="right">' . number_format($array[$i], $decimales_a_mostrar, '.', '') . '</td>';
					$tabla_det .= '</tr>';
					// }


					$i++;
					$x++;
					$total_cant_ingr += $cant_ingr;
					$total_cant_egre += $cant_egre;
					$total_cost_ingr += abs($cant_ingr * $costo_ingr);
					$total_cost_egre += abs($cant_egre * $costo_egre);
				} while ($oIfx->SiguienteRegistro());

				$tabla_det .= '<tr >';
				$tabla_det .= '<td class="bg-danger fecha_letra" colspan="5">TOTAL:</td> 
                                <td class="bg-danger fecha_letra" align="right">' . number_format($total_cant_ingr, $decimales_a_mostrar, '.', '') . '</td>   
                                <td class="bg-danger fecha_letra" align="right"></td>   
                                <td class="bg-danger fecha_letra" align="right">' . number_format($total_cost_ingr, $decimales_a_mostrar, '.', '') . '</td>
                                <td class="bg-danger fecha_letra" align="right">' . number_format($total_cant_egre, $decimales_a_mostrar, '.', '') . '</td>
                                <td class="bg-danger fecha_letra" align="right"></td>
                                <td class="bg-danger fecha_letra" align="right">' . number_format($total_cost_egre, $decimales_a_mostrar, '.', '') . '</td>
                                <td class="bg-danger fecha_letra" align="right">' . number_format($cant_saldo, $decimales_a_mostrar, '.', '') . '</td>
                                <td class="bg-danger fecha_letra" align="right">' . number_format($costo_prom, $decimales_a_mostrar, '.', '') . '</td>
                                <td class="bg-danger fecha_letra" align="right">' . number_format($array[$i - 1], $decimales_a_mostrar, '.', '') . '</td>';
				$tabla_det .= '</tr>';
			} else {
				$tabla_det .= 'Sin Datos...';
			} // fin if
		} // fin if      

		$tabla_det .= '</table>';

		$_SESSION['EXCEL_KARDEX_WEB'] = $tabla_det;

		//$oIfx->QueryT('COMMIT WORK;');

	} catch (Exception $e) {
		// rollback
		//$oIfx->QueryT('ROLLBACK WORK;');
		$oReturn->alert($e->getMessage());
	}

	$oReturn->script("jsRemoveWindowLoad();");
	$oReturn->assign("divFormularioDetalle", "innerHTML", $tabla_det);

	return $oReturn;
}


function verDetalleMovimiento($aForm = '', $id = 0, $tran = '')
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

	$oCon = new Dbo;
	$oCon->DSN = $DSN;
	$oCon->Conectar();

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
	$campo = 0;

	try {

		$sql = "select minv_fmov, minv_fac_prov, minv_tot_minv,
				minv_usua_web, minv_usu_minv, minv_cod_clpv,
				minv_cod_sucu, minv_comp_cont, minv_cod_ejer,
				minv_cod_usua, minv_user_web
				from saeminv 
				where
				minv_cod_empr = $idempresa and 
				minv_num_comp = $id";
		//$oReturn->alert($sql);
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				$minv_fmov = $oIfx->f('minv_fmov');
				$minv_fac_prov = $oIfx->f('minv_fac_prov');
				$minv_tot_minv = $oIfx->f('minv_tot_minv');
				$minv_usua_web = $oIfx->f('minv_usua_web');
				$minv_usu_minv = $oIfx->f('minv_usu_minv');
				$minv_cod_clpv = $oIfx->f('minv_cod_clpv');
				$minv_cod_sucu = $oIfx->f('minv_cod_sucu');
				$minv_comp_cont = $oIfx->f('minv_comp_cont');
				$minv_cod_ejer = $oIfx->f('minv_cod_ejer');
				$minv_cod_usua = $oIfx->f('minv_cod_usua');
				$minv_user_web = $oIfx->f('minv_user_web');
			}
		}
		$oIfx->Free();

		if (empty($minv_cod_clpv)) {
			$minv_cod_clpv = 0;
		}

		$userWeb = '';
		if (!empty($minv_user_web)) {
			$sql = "SELECT (usuario_nombre || ' ' || usuario_apellido) AS nombres from comercial.usuario where usuario_id= " . $minv_user_web;
			$userWeb = consulta_string($sql, 'nombres', $oCon, '');
		}
		//  comentario


		if (!empty($minv_usua_web) && empty($userWeb)) {
			$sql = "select concat(usuario_nombre, ' ', usuario_apellido) as user from comercial.usuario where usuario_id = $minv_usua_web";
			$userWeb = consulta_string_func($sql, 'user', $oCon, '');
		} else {
			if (empty($userWeb)) {
				$userWeb = $minv_usu_minv;
			}

		}

		if (empty($userWeb)) {
			$sql_usuario = "SELECT (usuario_nombre || ' ' || usuario_apellido) AS nombres from comercial.usuario where usua_cod_usua = " . $minv_cod_usua;
			$userWeb = consulta_string($sql_usuario, 'nombres', $oCon, '');
		}




		//clpv
		$sql = "select clpv_nom_clpv, clpv_ruc_clpv 
				from saeclpv
				where clpv_cod_empr = $idempresa and
				clpv_cod_clpv = $minv_cod_clpv";
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				$clpv_nom_clpv = $oIfx->f('clpv_nom_clpv');
				$clpv_ruc_clpv = $oIfx->f('clpv_ruc_clpv');
			}
		}
		$oIfx->Free();

		//defi
		$sql = "select defi_tip_defi from saedefi where defi_cod_empr = $idempresa and defi_cod_tran = '$tran'";
		$defi_tip_defi = consulta_string_func($sql, 'defi_tip_defi', $oIfx, '');

		$img = '';
		if ($defi_tip_defi == 1 && !empty($minv_fac_prov)) {
			$sql = "select fact_cod_fact 
					from saefact 
					where fact_cod_empr = $idempresa and 
					fact_cod_clpv = $minv_cod_clpv and 
					fact_cod_sucu = $minv_cod_sucu and 
					fact_num_preimp = '$minv_fac_prov'";
			$fact_cod_fact = consulta_string_func($sql, 'fact_cod_fact', $oIfx, '');
			$fact_clav_sri = '';

			$img = '<div class="btn btn-primary btn-sm" onclick="genera_documento(1, ' . $fact_cod_fact . ', \'' . $fact_clav_sri . '\', ' . $campo . ', ' . $campo . ', ' . $campo . ', ' . $campo . ', ' . $campo . ', ' . $minv_cod_sucu . ');">
						<span class="glyphicon glyphicon-print"></span>
					</div>';
		} elseif ($defi_tip_defi == 0 && !empty($minv_fac_prov)) {
			$minv_clav_sri = '';
			$img = '<div class="btn btn-primary btn-sm" onclick="genera_documento(6, \'' . $id . '\', \'' . $minv_clav_sri . '\',
												\'' . $minv_cod_clpv . '\' , \'' . $minv_fac_prov . '\', \'' . $minv_cod_ejer . '\',
												\'' . $minv_comp_cont . '\',  \'' . $minv_fmov . '\', ' . $minv_cod_sucu . ');">
						<span class="glyphicon glyphicon-print"></span>
					</div>';
		}

		//transaccion
		$sql = "select tran_des_tran from saetran where tran_cod_tran = '$tran' and tran_cod_empr = $idempresa";
		$tran_des_tran = consulta_string_func($sql, 'tran_des_tran', $oIfx, '');

		// MODIFICAR CANTIDAD KARDEX POR SAEDEFI
		$sql_defi = "SELECT defi_mod_can from saedefi where defi_cod_tran = '$tran' and defi_cod_empr = $idempresa limit 1";
		$defi_mod_can = consulta_string_func($sql_defi, 'defi_mod_can', $oIfx, 'N');

		// HORA MOVIMIENTO
		$sql_hora_dmov = "SELECT MAX(dmov_hor_crea) as hora_creacion from saedmov where dmov_num_comp = $id";
		$hora_creacion = consulta_string_func($sql_hora_dmov, 'hora_creacion', $oIfx, '');

		$sHtml .= '<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title" id="myModalLabel">DETALLE MOVIMIENTO DE INVENTARIO</h4>
						</div>
						<div class="modal-body">';

		$sHtml .= '<table class="table table-striped table-condensed" style="width: 99%; margin-bottom: 0px;" align="center">';
		$sHtml .= '</tr>';
		$sHtml .= '<td colspan="4" class="bg-primary">MOVIMIENTO DE INVENTARIO ' . $tran . ' - ' . $tran_des_tran . '</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>Codigo:</td>';
		$sHtml .= '<td>' . $id . '</td>';
		$sHtml .= '<td>Fecha:</td>';
		$sHtml .= '<td>' . $minv_fmov . ' ' . $hora_creacion . '</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>Cliente/Proveedor:</td>';
		$sHtml .= '<td>' . $clpv_ruc_clpv . ' - ' . $clpv_nom_clpv . '</td>';
		$sHtml .= '<td>Factura:</td>';
		$sHtml .= '<td>' . $minv_fac_prov . ' ' . $img . '</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>Usuario:</td>';
		$sHtml .= '<td>' . $userWeb . '</td>';
		$sHtml .= '<td class="bg-danger fecha_letra">Total:</td>';
		$sHtml .= '<td class="bg-danger fecha_letra" align="right">' . number_format($minv_tot_minv, 6, '.', ',') . '</td>';
		$sHtml .= '</tr>';
		$sHtml .= '</table>';

		//array bodega
		$sql = "select b.bode_cod_bode, b.bode_nom_bode 
				from saebode b, saesubo s where
                b.bode_cod_bode = s.subo_cod_bode and
                b.bode_cod_empr = $idempresa and
                s.subo_cod_empr = $idempresa";
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				unset($arrayBodega);
				do {
					$arrayBodega[$oIfx->f('bode_cod_bode')] = $oIfx->f('bode_nom_bode');
				} while ($oIfx->SiguienteRegistro());
			}
		}
		$oIfx->Free();

		//array unidad
		$sql = "select unid_cod_unid, unid_nom_unid
				from saeunid";
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				unset($arrayUnidad);
				do {
					$arrayUnidad[$oIfx->f('unid_cod_unid')] = $oIfx->f('unid_nom_unid');
				} while ($oIfx->SiguienteRegistro());
			}
		}
		$oIfx->Free();


		$sHtml .= '<table class="table table-striped table-condensed table-bordered table-hover" style="width: 99%; margin-top: 10px;" align="center">';
		$sHtml .= '<tr>';
		$sHtml .= '<td colspan="10" class="bg-primary">DETALLE MOVIMIENTO DE INVENTARIO</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>BODEGA</td>';
		$sHtml .= '<td>BODEGA DESTINO</td>';
		$sHtml .= '<td>CODIGO</td>';
		$sHtml .= '<td>PRODUCTO</td>';
		$sHtml .= '<td>OP</td>';
		$sHtml .= '<td>UNIDAD</td>';
		$sHtml .= '<td>CANTIDAD</td>';
		if ($defi_mod_can == 'S') {
			$sHtml .= '<td>CANTIDAD MODIFICADA</td>';
		}
		$sHtml .= '<td>COSTO</td>';
		$sHtml .= '<td>DESCUENTO</td>';
		$sHtml .= '<td>TOTAL</td>';
		$sHtml .= '</tr>';


		//detalle del movimiento
		$sql = "select dmov_cod_dmov, dmov_cod_bode, dmov_bod_envi, 
				dmov_cod_unid, dmov_cod_prod, dmov_ds1_dmov, dmov_cto_dmov,
				dmov_can_dmov, dmov_pun_dmov, dmov_cod_lote, dmov_cad_lote,
				dmov_ela_lote
				from saedmov
				where dmov_cod_empr = $idempresa and
				dmov_num_comp = $id and
				dmov_cod_sucu = $minv_cod_sucu";
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				$totalCan = 0;
				$granTotal = 0;
				do {
					$dmov_cod_dmov = $oIfx->f('dmov_cod_dmov');
					$dmov_cod_bode = $oIfx->f('dmov_cod_bode');
					$dmov_bod_envi = $oIfx->f('dmov_bod_envi');
					$dmov_cod_prod = $oIfx->f('dmov_cod_prod');
					$dmov_cod_unid = $oIfx->f('dmov_cod_unid');
					$dmov_ds1_dmov = $oIfx->f('dmov_ds1_dmov');
					$dmov_can_dmov = $oIfx->f('dmov_can_dmov');
					$dmov_pun_dmov = $oIfx->f('dmov_pun_dmov');
					$dmov_cod_lote = $oIfx->f('dmov_cod_lote');
					$dmov_ela_lote = $oIfx->f('dmov_ela_lote');
					$dmov_cad_lote = $oIfx->f('dmov_cad_lote');
					$dmov_cto_dmov = $oIfx->f('dmov_cto_dmov');

					//producto
					$sql = "SELECT prod_nom_prod from saeprod 
					where prod_cod_empr = $idempresa and prod_cod_sucu = $minv_cod_sucu and prod_cod_prod = '$dmov_cod_prod'";
					$prod_nom_prod = consulta_string_func($sql, 'prod_nom_prod', $oIfxA, '');

					$sql = "SELECT prbo_cod_unid from saeprbo where prbo_cod_prod = '$dmov_cod_prod' and prbo_cod_sucu = $minv_cod_sucu and prbo_cod_bode=$dmov_cod_bode";
					$unidad = consulta_string_func($sql, 'prbo_cod_unid', $oIfxA, '');

					$sHtml .= '<tr>';
					$sHtml .= '<td>(' . $dmov_cod_bode . ') ' . $arrayBodega[$dmov_cod_bode] . '</td>';
					$sHtml .= '<td>(' . $dmov_bod_envi . ') ' . $arrayBodega[$dmov_bod_envi] . '</td>';

					$sHtml .= '<td>' . $dmov_cod_prod . '</td>';
					$sHtml .= '<td>' . $prod_nom_prod . '</td>';
					$sHtml .= '<td>' . $dmov_cod_lote . '</td>';

					$sHtml .= '<td>' . $arrayUnidad[$unidad] . '</td>';
					$sHtml .= '<td align="right">' . number_format($dmov_can_dmov, 6, '.', ',') . '</td>';

					if ($defi_mod_can == 'S') {
						$sHtml .= '<td>
										<input type="number" class="form-control input-sm" id="cantidad_real_' . $id . '_' . $dmov_cod_dmov . '_' . $dmov_cod_prod . '" name="cantidad_real_' . $id . '_' . $dmov_cod_dmov . '_' . $dmov_cod_prod . '" value="' . round($dmov_can_dmov, 6) . '" />
									</td>';
					}

					$sHtml .= '<td align="right">' . number_format($dmov_pun_dmov, 6, '.', ',') . '</td>';
					$sHtml .= '<td align="right">' . number_format($dmov_ds1_dmov, 6, '.', ',') . '</td>';
					$sHtml .= '<td align="right">' . number_format($dmov_cto_dmov, 6, '.', ',') . '</td>';
					$sHtml .= '</tr>';

					$totalCan += $dmov_can_dmov;
					$granTotal += $dmov_cto_dmov;
				} while ($oIfx->SiguienteRegistro());
				$sHtml .= '<tr>';
				$sHtml .= '<td colspan="6" align="right" class="bg-danger fecha_letra">TOTAL:</td>';
				$sHtml .= '<td class="bg-danger fecha_letra" align="right">' . number_format($totalCan, 6, '.', ',') . '</td>';
				$sHtml .= '<td colspan="2" class="bg-danger"></td>';
				if ($defi_mod_can == 'S') {
					$sHtml .= '<td class="bg-danger"></td>';
				}
				$sHtml .= '<td class="bg-danger fecha_letra" align="right">' . number_format($granTotal, 6, '.', ',') . '</td>';
				$sHtml .= '</tr>';
			}
		}
		$oIfx->Free();

		$sHtml .= '</table>';

		if ($defi_mod_can == 'S') {
			$sHtml .= '
						<div id ="imagen1" class="btn btn-primary btn-sm" onclick="abrir_modulo_actualziacion();">
                        	<span class="glyphicon glyphicon-floppy-disk"></span>
                            Actualizar Existencias
                        </div>

						<div id ="imagen1" class="btn btn-success btn-sm" onclick="guardar_cantidades_actualizadas(\'' . $id . '\');" style="float: right">
                        	<span class="glyphicon glyphicon-floppy-disk"></span>
                            Guardar Cantidades Modificadas
                        </div>
						';
		}


		$sHtml .= '</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
						</div>
					</div>
				</div>';

		$oReturn->assign("miModal", "innerHTML", $sHtml);
	} catch (Exception $e) {
		$oReturn->alert($e->getMessage());
	}

	return $oReturn;
}


function genera_documento($tipo_documento = 0, $id = '', $clavAcce = 'no_autorizado', $clpv = 0, $num_fact = '', $ejer = 0, $asto = '', $fec_emis = '', $sucu = 0)
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oReturn = new xajaxResponse();

	switch ($tipo_documento) {
		case 1:
			$_SESSION['pdf'] = reporte_factura($id, $clavAcce, $sucu);
			break;
		case 2:
			$_SESSION['pdf'] = reporte_notaDebito($id, $clavAcce);
			break;
		case 3:
			$_SESSION['pdf'] = reporte_notaCredito($id, $clavAcce, $sucu);
			break;
		case 4:
			$_SESSION['pdf'] = reporte_guiaRemision($id, $clavAcce);
			break;
		case 5:
			$id = $_SESSION['sqlId'][$id];
			$_SESSION['pdf'] = reporte_retencionGasto($id, $clavAcce, $rutapdf, $clpv, $num_fact, $ejer, $asto, $fec_emis, $sucu);
			break;
		case 6:
			$id = $_SESSION['sqlId'][$id];
			$_SESSION['pdf'] = reporte_retencionInve($id, $clavAcce, $rutapdf, $clpv, $num_fact, $ejer, $asto, $fec_emis, $sucu);
			break;
		case 7:
			$_SESSION['pdf'] = reporte_factura_export($id, $clavAcce);
			break;
		case 8:
			$_SESSION['pdf'] = reporte_factura_flor($id, $clavAcce);
			break;
		case 9:
			$_SESSION['pdf'] = reporte_factura_flor_export($id, $clavAcce);
			break;
		case 10:
			$_SESSION['pdf'] = reporte_guiaRemisionFlor($id, $clavAcce);
			break;
	}

	$oReturn->script('generar_pdf()');

	return $oReturn;
}

// UTILIDADES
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


function guardar_cantidades_actualizadas($minv_num_comp, $aForm = '')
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

	$oReturn = new xajaxResponse();


	$sql_data_minv = "SELECT dmov_cod_dmov, dmov_cod_prod, dmov_can_dmov FROM saedmov where dmov_num_comp = $minv_num_comp";
	if ($oIfx->Query($sql_data_minv)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$dmov_cod_dmov = $oIfx->f('dmov_cod_dmov');
				$dmov_cod_prod = $oIfx->f('dmov_cod_prod');
				$dmov_can_dmov = $oIfx->f('dmov_can_dmov');
				$cantidad = $aForm['cantidad_real_' . $minv_num_comp . '_' . $dmov_cod_dmov . '_' . $dmov_cod_prod];
				$comentario = 'CANTIDAD ORIGINAL' . $dmov_can_dmov . ' MODIFICADA POR ' . $cantidad . ' POR EL USUARIO ' . $_SESSION['U_ID'] . ' EL DIA ' . date('Y-m-d H:i:s') . '';

				if ($dmov_can_dmov != $cantidad) {
					$sql_update = "UPDATE saedmov SET
											dmov_can_dmov = $cantidad,
											dmov_det1_dmov = '$comentario'
										WHERE 
											dmov_num_comp = $minv_num_comp and
											dmov_cod_dmov = $dmov_cod_dmov and
											dmov_cod_prod = '$dmov_cod_prod'
										";
					$oIfxA->QueryT($sql_update);
				}
			} while ($oIfx->SiguienteRegistro());
		}
	}
	$oIfx->Free();






	$oReturn->script("Swal.fire({
         position: 'center',
         type: 'success',
         title: 'Cantidades Actualizadas Correctamente. Procede a actualizar existencias!',
         showConfirmButton: true,
         confirmButtonText: 'Aceptar',
         timer: 100000
         })");


	return $oReturn;
}

function generar_kardex_formulario($aForm = '')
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

	try {
		$oIfx->QueryT('BEGIN WORK;');

		$empresa = $_SESSION['U_EMPRESA'];
		$sucursal = $aForm['sucursal'];
		$fecha_ini = $aForm['fecha_ini'];
		$fecha_fin = $aForm['fecha_fin'];

		// EMPRESAS
		$sql_empr = "SELECT empr_cod_empr, empr_nom_empr from saeempr WHERE empr_cod_empr = $empresa";
		unset($array_empr);
		$array_empr = array_dato($oIfx, $sql_empr, 'empr_cod_empr', 'empr_nom_empr');

		// SUCURSALES
		$sql_sucu = "SELECT sucu_cod_sucu, sucu_nom_sucu from saesucu WHERE sucu_cod_sucu = $sucursal";
		unset($array_sucu);
		$array_sucu = array_dato($oIfx, $sql_sucu, 'sucu_cod_sucu', 'sucu_nom_sucu');

		// BODEGAS
		$sql = "SELECT bode_cod_bode, bode_nom_bode from saebode WHERE bode_cod_bode in (select subo_cod_bode from saesubo where subo_cod_sucu = $sucursal)";
		unset($array_bode);
		$array_bode = array_dato($oIfx, $sql, 'bode_cod_bode', 'bode_nom_bode');

		// PRODUCTOS
		$sql_prod = "SELECT prod_cod_prod, prod_nom_prod from saeprod WHERE prod_cod_empr = $empresa and prod_cod_sucu = $sucursal";
		unset($array_prod);
		$array_prod = array_dato($oIfx, $sql_prod, 'prod_cod_prod', 'prod_nom_prod');

		// TRANSACCIONES
		$sql_tran = "SELECT tran_cod_tran, tran_des_tran from saetran WHERE tran_cod_empr = $empresa and tran_cod_sucu = $sucursal";
		unset($array_tran);
		$array_tran = array_dato($oIfx, $sql_tran, 'tran_cod_tran', 'tran_des_tran');

		// CLIENTES
		$sql_clpv = "SELECT clpv_cod_clpv, clpv_nom_clpv from saeclpv WHERE clpv_cod_empr = $empresa and clpv_cod_sucu = $sucursal";
		unset($array_clpv);
		$array_clpv = array_dato($oIfx, $sql_clpv, 'clpv_cod_clpv', 'clpv_nom_clpv');

		// SP DELETE DATA KARDEX SUCU
		$sql_delete = "DELETE from comercial.kardex_empresa2";
		$oIfx->QueryT($sql_delete);

		// SP EJECUCION DATA KARDEX SUCU
		$sql_sp_kardex = "SELECT * from kardex_empresa_tabla2($empresa, $sucursal, '$fecha_ini', '$fecha_fin')";
		$oIfx->QueryT($sql_sp_kardex);


		$cabecera = array();
		$array_data_excel = array();

		$data_cabecera = array(
			"EMPRESA",
			"SUCURSAL",
			"BODEGA",
			"FECHA_MOV",
			"CODIGO_PRODUCTO",
			"PRODUCTO",
			"SECUENCIAL",
			"TRANSACCION",
			"CANT. INGRESO",
			"COSTO INGRESO",
			"TOTAL INGRESO",
			"CANT. EGRESO",
			"COSTO EGRESO",
			"TOTAL EGRESO",
			"CANT. SALDO",
			"COSTO SALDO",
			"TOTAL SALDO",
		);
		array_push($cabecera, $data_cabecera);

		$sql_kardex_empresa = "SELECT * FROM comercial.kardex_empresa2";
		if ($oIfx->Query($sql_kardex_empresa)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$fecha = $oIfx->f('fecha');
					$minv_num_comp = $oIfx->f('minv_num_comp');
					$cod_empr = $oIfx->f('cod_empr');
					$cod_sucu = $oIfx->f('cod_sucu');
					$cod_bode = $oIfx->f('cod_bode');
					$cod_prod = $oIfx->f('cod_prod');
					$transaccion = $oIfx->f('transaccion');
					$documento = $oIfx->f('documento');
					$cliente_proveedor = $oIfx->f('cliente_proveedor');
					$observacion = $oIfx->f('observacion');


					$cantidad_ingreso = number_format($oIfx->f('cantidad_ingreso'), 2, '.', '');
					$costo_ingreso = number_format($oIfx->f('costo_ingreso'), 2, '.', '');
					$total_ingreso = number_format($oIfx->f('total_ingreso'), 2, '.', '');

					$cantidad_egreso = number_format($oIfx->f('cantidad_egreso'), 2, '.', '');
					$costo_egreso = number_format($oIfx->f('costo_egreso'), 2, '.', '');
					$total_egreso = number_format($oIfx->f('total_egreso'), 2, '.', '');

					$cantidad_saldo = number_format($oIfx->f('cantidad_saldo'), 2, '.', '');
					$costo_saldo = number_format($oIfx->f('costo_saldo'), 2, '.', '');
					$total_saldo = number_format($oIfx->f('total_saldo'), 2, '.', '');

					$empresa_nombre = $array_empr[$cod_empr];
					$sucursal_nombre = $array_sucu[$cod_sucu];
					$bodega_nombre = $array_bode[$cod_bode];
					$producto_nombre = $array_prod[$cod_prod];
					$transaccion_nombre = $array_tran[$transaccion];
					$cliente_nombre = $array_clpv[$cliente_proveedor];
					$secuencia_completo = $minv_num_comp . '-' . $documento;
					$transaccion_completo = $transaccion . '-' . $transaccion_nombre;
					$cliente_completo = $cliente_proveedor . '-' . $cliente_nombre;

					$data_contenido = array(
						$empresa_nombre,
						$sucursal_nombre,
						$bodega_nombre,
						$fecha,
						$cod_prod,
						$producto_nombre,
						$secuencia_completo,
						$transaccion_completo,
						$cantidad_ingreso,
						$costo_ingreso,
						$total_ingreso,
						$cantidad_egreso,
						$costo_egreso,
						$total_egreso,
						$cantidad_saldo,
						$costo_saldo,
						$total_saldo,
					);
					array_push($array_data_excel, $data_contenido);


				} while ($oIfx->SiguienteRegistro());
			}
		}
		$oIfx->Free();

		$nombre_archivo = 'kardex_sucursal_' . date('Y_m_d_H_i_s');
		$nombre_archivo = $nombre_archivo . ".csv";
		$ruta_carpeta = "exported/" . $nombre_archivo; // Reemplaza con la ruta deseada
		if (!file_exists("exported")) {
			mkdir("exported", 0777, true);
		}

		$fp = fopen($ruta_carpeta, 'w');

		// BOM para que Excel lea UTF-8 correctamente
		fprintf($fp, chr(0xEF) . chr(0xBB) . chr(0xBF));

		/* ===== ENCABEZADOS ===== */
		fputcsv($fp, [
			'EMPRESA',
			'SUCURSAL',
			'BODEGA',
			'FECHA_MOV',
			'CODIGO_PRODUCTO',
			'PRODUCTO',
			'SECUENCIAL',
			'TRANSACCION',
			'CANT. INGRESO',
			'COSTO INGRESO',
			'TOTAL INGRESO',
			'CANT. EGRESO',
			'COSTO EGRESO',
			'TOTAL EGRESO',
			'CANT. SALDO',
			'COSTO SALDO',
			'TOTAL SALDO',
		]);

		/* ===== DATA ===== */
		foreach ($array_data_excel as $fila) {
			fputcsv($fp, $fila);
		}

		fclose($fp);



		$oReturn->script('$("#enlace_descarga").attr("href", \'' . $ruta_carpeta . '\');');
		$oReturn->script('document.getElementById("enlace_descarga").click();');
		$oReturn->script("jsRemoveWindowLoad()");

		$oReturn->script("Swal.fire({
												position: 'center',
												type: 'success',
												title: 'Archivo Excel Exportado Correctamente',
												showConfirmButton: true,
												confirmButtonText: 'Aceptar',
												timer: 100000
											})");
		$oIfx->QueryT('COMMIT WORK;');
	} catch (Exception $e) {
		$oReturn->script("jsRemoveWindowLoad()");
		$oIfx->QueryT('ROLLBACK WORK;');
		$oReturn->alert($e->getMessage());
	}
	return $oReturn;
}



/*::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
/* PROCESO DE REQUEST DE LAS FUNCIONES MEDIANTE AJAX NO MODIFICAR */
$xajax->processRequest();
/*::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
