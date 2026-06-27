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
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($min), 2), 2, '.', ',') . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EX. MAXIMO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($max), 2), 2, '.', ',') . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>PEDIDO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $pedido . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EXISTENCIA:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($stock), 2), 2, '.', ',') . '</td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULT. COMPRA:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $ult_comp . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>COSTO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($cost_uco), 2), 2, '.', ',') . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>UNIDAD:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . $unidad . '</td>';
									$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULTIMO COSTO:</strong></td>';
									$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($ult_costo), 2), 2, '.', ',') . '</td>';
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
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($min), 2), 2, '.', ',') . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EX. MAXIMO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($max), 2), 2, '.', ',') . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>PEDIDO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $pedido . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>EXISTENCIA:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($stock), 2), 2, '.', ',') . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULT. COMPRA:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $ult_comp . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>COSTO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($cost_uco), 2), 2, '.', ',') . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>UNIDAD:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . $unidad . '</td>';
								$tabla_det .= '<td style="font-size:90%;" align="right"><strong>ULTIMO COSTO:</strong></td>';
								$tabla_det .= '<td style="font-size:90%;" align="center">' . number_format(round(($ult_costo), 2), 2, '.', ',') . '</td>';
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
                                            <td style="font-size:70%;" width="6%" align="center">' . number_format(round(($cant_ingr), 2), 2, '.', ',') . '</td>   
                                            <td style="font-size:70%;" width="5%" align="right">' . number_format(round(($costo_ingr), 2), 2, '.', ',') . '</td>   
                                            <td style="font-size:70%;" width="7%" align="right">' . number_format(round((abs($cant_ingr * $costo_ingr)), 2), 2, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="6%"align="center">' . number_format(round(($cant_egre), 2), 2, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="5%"a lign="right">' . number_format(round(($costo_egre), 2), 2, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="7%" align="right">' . number_format(round((abs($cant_egre * $costo_egre)), 2), 2, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="6%" align="center">' . number_format(round(($cant_saldo), 2), 2, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="5%" align="right">' . number_format(round(($costo_prom), 2), 2, '.', ',') . '</td>
                                            <td style="font-size:70%;" width="7%" align="right">' . number_format(round(($array[$i]), 2), 2, '.', ',') . '</td>';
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
                                <td style="font-size:70%;" width="6%" align="right">' . number_format(round(($total_cant_ingr), 2), 2, '.', ',') . '</td>   
                                <td style="font-size:70%;" width="5%" align="right"></td>   
                                <td style="font-size:70%;" width="7%" align="right">' . number_format(round(($total_cost_ingr), 2), 2, '.', ',') . '</td>
                                <td style="font-size:70%;" width="6%" align="right">' . number_format(round(($total_cant_egre), 2), 2, '.', ',') . '</td>
                                <td style="font-size:70%;" width="5%" align="right"></td>
                                <td style="font-size:70%;" width="7%" align="right">' . number_format(round(($total_cost_egre), 2), 2, '.', ',') . '</td>
                                <td style="font-size:70%;" width="6%" align="right">' . number_format(round(($cant_saldo), 2), 2, '.', ',') . '</td>
                                <td style="font-size:70%;" width="5%" align="right">' . number_format(round(($costo_prom), 2), 2, '.', ',') . '</td>
                                <td style="font-size:70%;" width="7%" align="right">' . number_format(round(($array[$i - 1]), 2), 2, '.', ',') . '</td>';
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
			$ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where sucu_cod_empr = $idempresa ", true, 170, 150,true);
			$ifu->AgregarComandoAlCambiarValor('sucursal', 'cargar_bode();');

			$ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', '', true, 170, 150,true);

			// ARBOL DE INVENTARIO
			$ifu->AgregarCampoListaSQL('linea', 'Linea|left', "select linp_cod_linp, linp_des_linp  from saelinp where
                                                                    linp_cod_empr = $idempresa order by 2", false, 170, 150,true);
			$ifu->AgregarComandoAlCambiarValor('linea', 'cargar_arbol();');

			$ifu->AgregarCampoListaSQL('grupo', 'Grupo|left', '', false, 170, 150,true);
			$ifu->AgregarComandoAlCambiarValor('grupo', 'cargar_arbol();');

			$ifu->AgregarCampoListaSQL('cate', 'Categoria|left', '', false, 170, 150,true);
			$ifu->AgregarComandoAlCambiarValor('cate', 'cargar_arbol();');

			$ifu->AgregarCampoListaSQL('marca', 'Marca|left', '', false, 170, 150,true);


			// KARDEX
			$ifu->AgregarCampoFecha('fecha_ini', 'Fecha Desde|left', true, $fechaInicioMes);

			$ifu->AgregarCampoFecha('fecha_fin', 'Fecha Hasta|left', true, date('Y') . '/' . date('m') . '/' . date('d'));

			// PRODUCTO
			$ifu->AgregarCampoTexto('producto', 'Producto|LEFT', false, '', 250, 200,true);
			$ifu->AgregarComandoAlEscribir('producto', 'autocompletar_producto(event, 1)');

			$ifu->AgregarCampoOculto('codigo_producto', '');

			$ifu->AgregarCampoTexto('producto2', 'Producto|LEFT', false, '', 250, 200,true);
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

							<div class="btn btn-primary btn-sm" onclick="sincronizar_costos_all();"  style="display: ' . $display_boton . '">
								<span class="glyphicon glyphicon-search"></span>
								Actualizar Costos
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
	// Solo productos tipo egresos
	$sql_productos_sn_costo = "SELECT minv_fmov, dmov_num_comp, dmov_cod_prod, dmov_cun_dmov, minv_cod_empr, minv_cod_sucu
									from saedmov, saeminv
									where 
									minv_num_comp = dmov_num_comp
									and (dmov_cun_dmov = 0 or dmov_cun_dmov is null)
									and minv_cod_tran not in (select tran_cod_tran from saetran, saedefi 
									where tran_cod_tran = defi_cod_tran and tran_cod_modu = defi_cod_modu
									and tran_cod_empr = defi_cod_empr and tran_cod_sucu = defi_cod_sucu
									and defi_tip_defi = '0' and defi_cod_modu = 10)";
	//echo $sql_productos_sn_costo; exit;			
	if ($oIfx->Query($sql_productos_sn_costo)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$minv_cod_empr = $oIfx->f('minv_cod_empr');
				$minv_cod_sucu = $oIfx->f('minv_cod_sucu');
				$minv_fmov = $oIfx->f('minv_fmov');
				$dmov_num_comp = $oIfx->f('dmov_num_comp');
				$dmov_cod_prod = $oIfx->f('dmov_cod_prod');
				$dmov_pun_dmov = $oIfx->f('dmov_cun_dmov');


				$sql_ultimo_costo_dmov = "SELECT dmov_cun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, minv_cod_sucu
														from saedmov, saeminv
														where 
														minv_num_comp = dmov_num_comp
														and dmov_cod_prod = '$dmov_cod_prod'
														and dmov_cun_dmov > 0
														and minv_fmov <= '$minv_fmov'
														and minv_cod_empr = $minv_cod_empr
														and minv_cod_sucu = $minv_cod_sucu
														order by minv_num_comp desc
														limit 1;
														";
				$costo_pun = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_cun_dmov', $oIfxA, 0), 4);


				if ($costo_pun == 0 || empty($costo_pun)) {

					// ------------------------------------------------------------------------
					// Leemos la ultima transferencia para sacar la bodega que envia
					// ------------------------------------------------------------------------
					$sql_ultimo_costo_dmov = "SELECT dmov_cun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, minv_cod_sucu
													from saedmov, saeminv
													where 
													minv_num_comp = dmov_num_comp
													and dmov_cod_prod = '$dmov_cod_prod'
													and dmov_cun_dmov > 0
													and minv_fmov <= '$minv_fmov'
													and minv_cod_empr = $minv_cod_empr
													and dmov_bod_envi in (SELECT subo_cod_bode from saesubo where subo_cod_sucu = $minv_cod_sucu)
													order by minv_num_comp desc
													limit 1;
													";
					$costo_pun = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_cun_dmov', $oIfxA, 0), 4);

					// ------------------------------------------------------------------------
					// Leemos la ultima transferencia para sacar la bodega que envia
					// ------------------------------------------------------------------------

				}

				$sql_update_pun = "UPDATE saedmov set dmov_cun_dmov = $costo_pun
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
											d.defi_tip_defi in ('0', '1', '5', '6') and
											d.defi_cod_modu = 10							

									)
									$sql_producto_add
									";

		if ($oIfxB->Query($sql_productos_dmov)) {
			if ($oIfxB->NumFilas() > 0) {
				do {
					$dmov_prod = $oIfxB->f('dmov_prod');

					// ========================================================================================================
					// CORRECCIÓN CRÍTICA: Cargar saldo inicial antes del rango de fechas
					// ========================================================================================================
					// PROBLEMA ORIGINAL:
					// - Las variables cantidad_saldo_ad, costo_saldo_ad, total_saldo_ad siempre iniciaban en CERO
					// - Cuando fecha_ini era desde el inicio del sistema (2000-01-01), funcionaba porque procesaba
					//   TODOS los movimientos históricos y acumulaba desde el primer ingreso
					// - Cuando fecha_ini era una fecha reciente (2026-01-01), NO funcionaba porque:
					//   * Si el primer movimiento en el rango era un EGRESO, no tenía costo previo
					//   * costo_prom quedaba en 0
					//   * Los campos dmov_cun_dmov, dmov_pun_dmov, dmov_cto_dmov, dmov_pto_dmov se llenaban con CERO
					//
					// SOLUCIÓN:
					// - ANTES de procesar los movimientos del rango, calcular el saldo acumulado ANTES de fecha_ini
					// - Inicializar las variables con ese saldo inicial
					// - Esto replica EXACTAMENTE lo que hace cuando se ejecuta desde 2000-01-01, pero de forma optimizada
					// ========================================================================================================

					// Consulta para obtener el saldo inicial ANTES del rango de fechas
					// Esta consulta suma TODOS los movimientos históricos del producto hasta fecha_ini (sin incluir fecha_ini)
					$sql_saldo_inicial = "SELECT 
											COALESCE(SUM(
												CASE 
													WHEN defi_tip_defi = '0' THEN dmov_can_dmov     -- INGRESOS: cantidad positiva
													WHEN defi_tip_defi = '1' THEN -dmov_can_dmov    -- EGRESOS: cantidad negativa
													WHEN defi_tip_defi = '5' THEN dmov_can_dmov     -- AJUSTES INGRESO: cantidad positiva
													WHEN defi_tip_defi = '6' THEN -dmov_can_dmov    -- TRANSFERENCIAS: cantidad negativa
													ELSE 0
												END
											), 0) as cantidad_inicial,
											COALESCE(SUM(
												CASE 
													WHEN defi_tip_defi = '0' THEN dmov_can_dmov * COALESCE(dmov_cun_dmov, 0)
													WHEN defi_tip_defi = '1' THEN -dmov_can_dmov * COALESCE(dmov_cun_dmov, 0)
													WHEN defi_tip_defi = '5' THEN dmov_can_dmov * COALESCE(dmov_cun_dmov, 0)
													WHEN defi_tip_defi = '6' THEN -dmov_can_dmov * COALESCE(dmov_cun_dmov, 0)
													ELSE 0
												END
											), 0) as total_inicial
										FROM 
											saedmov
										INNER JOIN saeminv ON minv_num_comp = dmov_num_comp AND minv_num_prdo = dmov_num_prdo AND minv_cod_empr = dmov_cod_empr AND minv_cod_ejer = dmov_cod_ejer
										INNER JOIN saetran ON minv_cod_tran = tran_cod_tran AND minv_cod_empr = tran_cod_empr AND minv_cod_modu = tran_cod_modu
										INNER JOIN saedefi ON tran_cod_tran = defi_cod_tran AND tran_cod_empr = defi_cod_empr AND tran_cod_modu = defi_cod_modu
										WHERE 
											dmov_cod_prod = '$dmov_prod'
											AND dmov_cod_empr = $empresa
											AND (dmov_cod_bode = $bodega OR dmov_bod_envi = $bodega)
											AND minv_fmov < '$fecha_ini'
											AND dmov_can_dmov <> 0
											AND defi_tip_defi IN ('0', '1', '5', '6')
											AND tran_cod_modu = 10";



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
													dmov_cun_dmov,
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
													dmov_cun_dmov,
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

					// ========================================================================================================
					// INICIALIZACIÓN DE VARIABLES CON SALDO INICIAL
					// ========================================================================================================
					// CAMBIO CRÍTICO: En lugar de iniciar en CERO, iniciamos con el saldo acumulado ANTES de fecha_ini
					// Esto replica el comportamiento cuando se ejecuta desde el inicio del sistema (2000-01-01)
					// ========================================================================================================
					
					// Primero intentamos obtener el saldo inicial desde la consulta que definimos arriba
					$cantidad_saldo_ad = 0;
					$costo_saldo_ad = 0;
					$total_saldo_ad = 0;
					
					// Ejecutar la consulta de saldo inicial
					if ($oIfxA->Query($sql_saldo_inicial)) {
						if ($oIfxA->NumFilas() > 0) {
							$cantidad_inicial = $oIfxA->f('cantidad_inicial');
							$total_inicial = $oIfxA->f('total_inicial');
							
							// Inicializar las variables con el saldo histórico
							$cantidad_saldo_ad = $cantidad_inicial;
							$total_saldo_ad = $total_inicial;
							
							// Calcular el costo promedio inicial
							if ($cantidad_inicial != 0) {
								$costo_saldo_ad = $total_inicial / $cantidad_inicial;
								$costo_prom = number_format($costo_saldo_ad, 6, '.', '');
								$ultimo_costo_compra = $costo_prom;
							} else {
								$costo_saldo_ad = 0;
								$costo_prom = 0;
							}
						}
					}
					// Si la consulta no devuelve nada, las variables quedan en 0 (caso: producto sin movimientos previos)
					// ========================================================================================================

					$cantidadentra = 0;
					if ($oIfx->Query($sql_movimientos_producto)) {
						if ($oIfx->NumFilas() > 0) {
							do {
								$prod_cod_prod = $oIfx->f('prod_cod_prod'); 		// Codigo del producto
								$minv_fmov = $oIfx->f('minv_fmov');					// Fecha movimiento
								$defi_tip_defi = $oIfx->f('defi_tip_defi');			// Tipo ingreso o egreso => 0 = ingreso; 1 = egreso
								$minv_cod_tran = $oIfx->f('minv_cod_tran');			// Transaccion 
								$dmov_can_dmov = $oIfx->f('dmov_can_dmov');			// Cantidad 
								$minv_num_comp = $oIfx->f('minv_num_comp');			// Enlace con tabla saedmov => dmov_num_comp 
								$dmov_pun_dmov = $oIfx->f('dmov_cun_dmov');			// Costo compra con el que ingreso una compra
								$dmov_cod_dmov = $oIfx->f('dmov_cod_dmov');			// Numero de orden  en el que ingresan los productos
								$minv_fac_prov = $oIfx->f('minv_fac_prov');			// Numero de orden  en el que ingresan los productos

								if ($defi_tip_defi == 0) {
									// INGRESOS DE INVENTARIO (COMPRAS QUE MODIFICAN EL COSTO PROMEDIO PONDERADO) 
									$cantidad_mov = $dmov_can_dmov;
									$costo_mov = $dmov_pun_dmov;
									$total_mov = number_format($cantidad_mov * $costo_mov, 6, '.', '');
									//if ($total_mov > 0 )
									//{
									//	$cantidad_saldo_ad += $cantidad_mov;
									//}
									$cantidad_saldo_ad += $cantidad_mov;
									$total_saldo_ad = ($total_saldo_ad + $total_mov);
									if (empty($cantidad_saldo_ad)) {
										$costo_saldo_ad = $total_saldo_ad;
									} else {
										$costo_saldo_ad = $total_saldo_ad / $cantidad_saldo_ad;
									}
									/*if ($minv_num_comp == 1116)
									{
										echo $total_saldo_ad;
										echo ' ';
										echo $cantidad_saldo_ad;
										echo ' ';
										echo $costo_saldo_ad;
										exit;
									}*/
									$costo_prom = number_format($costo_saldo_ad, 6, '.', '');
									$ultimo_costo_compra = $costo_prom;

									// ----------------------------------------------------------------------------------------------------------------------
									// Actualizamos los campos de la saeprbo: prbo_uco_prod => Costo promedio ponderado;   prbo_cto_prod => Ultimo costo de compra
									// ----------------------------------------------------------------------------------------------------------------------

									if ($costo_prom > 0) {
										$costo_prom = number_format($costo_prom, 6, '.', '');
										if (empty($costo_prom)) {
											$costo_prom = $ultimo_costo_compra;
										}
										$ultimo_costo_compra = number_format($ultimo_costo_compra, 6, '.', '');
										$sql_update_bode = "UPDATE saeprbo set prbo_uco_prod = $costo_prom, prbo_cto_prod = $ultimo_costo_compra where
																prbo_cod_empr = $empresa and
																prbo_cod_sucu = $sucursal and
																prbo_cod_bode = $bodega and
																prbo_cod_prod = '$dmov_prod' 
																";
										$oIfxA->QueryT($sql_update_bode);
									}


									$sql_update_dmov = "UPDATE 
															saedmov 
														set
															dmov_cost_pro = $costo_prom,
															dmov_nuev_sal = $total_saldo_ad
														where
															dmov_num_comp = $minv_num_comp and
															dmov_cod_dmov = $dmov_cod_dmov and
															dmov_cod_prod = '$prod_cod_prod'";
									$oIfxA->QueryT($sql_update_dmov);

									// ----------------------------------------------------------------------------------------------------------------------
									// FIN Actualizamos los campos de la saeprbo: prbo_uco_prod => Costo promedio ponderado;   prbo_cto_prod => Ultimo costo de compra
									// ----------------------------------------------------------------------------------------------------------------------




								} else {

									// EGRESOS DE INVENTARIO
									if ($costo_prom >= 0) {
										// La cantidad viene en negativo por esto no debemos restar sino sumar
										$cantidad_mov = $dmov_can_dmov;
										if ($minv_cod_tran == '012' || $minv_cod_tran == '01201' || $minv_cod_tran == '01202' || $minv_cod_tran == '01203' || $minv_cod_tran == '01204') {
											$costo_mov = $dmov_pun_dmov;
											//echo $costo_mov; exit;
										} else {
											$costo_mov = $costo_prom;
										}

										$total_mov = number_format($cantidad_mov * $costo_mov, 6, '.', '');

										//if ($total_mov > 0)
										//{
										//	$cantidad_saldo_ad += $cantidad_mov;
										//}
										$cantidad_saldo_ad += $cantidad_mov;
										$total_saldo_ad = ($total_saldo_ad + $total_mov);
										if ((empty($cantidad_saldo_ad)) || ($total_mov == 0)) {
											$costo_saldo_ad = $total_saldo_ad;
										} else {
											$costo_saldo_ad = $total_saldo_ad / $cantidad_saldo_ad;
										}

										// ----------------------------------------------------------------------------------------------------------------------
										// Actualizamos los campos de la saedmov: dmov_cun_dmov => Costo del producto al hacer el egreso; dmov_pun_dmov => Mismo de la dmov_cun_dmov; dmov_cto_dmov => Calculo de la cantidad por el costo
										// ----------------------------------------------------------------------------------------------------------------------

										$calculo_can_cost = number_format(abs($dmov_can_dmov) * $costo_prom, $para_num_dec, '.', '');
										if ($minv_cod_tran <> '012' && $minv_cod_tran <> '01201' && $minv_cod_tran <> '01202' && $minv_cod_tran <> '01203' && $minv_cod_tran <> '01204') {
											$sql_update_dmov = "UPDATE 
																saedmov 
															set 
																dmov_cun_dmov = $costo_prom, 
																dmov_pun_dmov = $costo_prom, 
																dmov_cto_dmov = $calculo_can_cost,
																dmov_pto_dmov = $calculo_can_cost,
																dmov_det1_dmov = 'S',
																dmov_cost_pro = $costo_prom,
																dmov_nuev_sal = $total_saldo_ad
															where
																dmov_num_comp = $minv_num_comp and
																dmov_cod_dmov = $dmov_cod_dmov and
																dmov_cod_prod = '$prod_cod_prod'";
											$oIfxA->QueryT($sql_update_dmov);
										} else {
											$costo_prom = $costo_saldo_ad;
											/*if ($minv_num_comp==1378)
											{
												echo $total_saldo_ad;
												echo '';
												echo $cantidad_mov;
												echo '';
												echo $dmov_pun_dmov;
												//$costo_prom = $total_saldo_ad + ($cantidad_mov * $dmov_pun_dmov);
												echo $costo_saldo_ad; 
												exit;
											}*/
										}
										// ----------------------------------------------------------------------------------------------------------------------
										// FIN Actualizamos los campos de la saeprbo: prbo_uco_prod => Costo promedio ponderado;   prbo_cto_prod => Ultimo costo de compra
										// ----------------------------------------------------------------------------------------------------------------------

										$recalculo_sn = 'S';
									} else {
										echo $costo_prom;
										exit;
									}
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


	// BODEGA        
	$sql = "select bode_cod_bode, bode_nom_bode from saebode, saesubo where
                bode_cod_bode = subo_cod_bode and
                bode_cod_empr = $idempresa and
                subo_cod_empr = $idempresa and
                subo_cod_sucu = $idsucursal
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


	$sql_decimales_stock = "SELECT digitos_kardex from comercial.parametro_inv where empr_cod_empr = $idempresa";
	$decimales_stock_kardex = consulta_string_func($sql_decimales_stock, 'digitos_kardex', $oIfx, 6);
	$decimales_cantidad = 4; // <-- SIEMPRE 4 para mostrar cantidades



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
		$total_cant_saldo = 0;
		$total_cost_saldo = 0;
		$total_tot_saldo = 0;
		$sql_sp = "select * from tmp_kardex_web where
						empr_cod_empr = $idempresa and
						sucu_cod_sucu = $idsucursal and
						fecha_ini	  = '$fecha_ini' and
						fecha_fin     = '$fecha_fin' 	
                        and cantidad <> 0
                        order by 
						prod_cod_prod, minv_fmov, id_kardex, tipo, minv_num_comp, tran_cod";

		//$oReturn->alert($sql_sp);

		$x = 1;
		$ultimo_costo = 0;
		$costo_prom = 0;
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
					if ($prove == '_') {
						$prove = $prove . ' ' . $deta;
						//$prove = $deta;
					}
					$cant_ingr = 0;
					$costo_ingr = 0;
					$cant_egre = 0;
					$costo_egre = 0;

					//echo $tran_nom;
					//echo '  ';
					//echo $tran_cod;
					//exit;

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
						//$costo_prom = 0;
						if ($cant_saldo > 0) {
							$costo_prom = round(($array[$i] / $cant_saldo), 6);
						}

						$ultimo_costo = $costo_prom;
					} else {
						// EGRESO
						$cant_egre = $cant;
						$cant_egre = round($cant_egre, $decimales_stock_kardex);

						if ($tran_cod == '012' || $tran_cod == '01201' || $tran_cod == '01202' || $tran_cod == '01203' || $tran_cod == '01204') {
							$ultimo_costo = $costo;
						}
						$costo_egre = $ultimo_costo;
						$cant_saldo -= abs($cant_egre);

						//$costo_prom = $ultimo_costo;

						if ($i > 1) {
							$array[$i] = $array[$i - 1] + abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						} else {
							$array[$i] = abs($cant_ingr * $costo_ingr) - abs($cant_egre * $costo_egre);
						}
						if ($cant_saldo > 0) {
							$costo_prom = round(($array[$i] / $cant_saldo), 6);
						}
						$ultimo_costo = $costo_prom;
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
									$tabla_det .= '<td class="alert alert-danger fecha_letra" align="center" colspan="8">INFORMACION PRODUCTO</td>';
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
									$tabla_det .= '<td class="fecha_letra" align="right">' . $min . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">EX. MAXIMO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $max . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">PEDIDO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $pedido . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">EXISTENCIA:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $stock . '</td>';
									$tabla_det .= '</tr>';

									$tabla_det .= '<tr>';
									$tabla_det .= '<td class="bg-info" align="right">ULT. COMPRA:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $ult_comp . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">COSTO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $cost_uco . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">UNIDAD:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $unidad . '</td>';
									$tabla_det .= '<td class="bg-info" align="right">ULTIMO COSTO:</td>';
									$tabla_det .= '<td class="fecha_letra" align="right">' . $ult_costo . '</td>';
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
						//echo $sql; exit;				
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
								}

								$tabla_det .= '<table class="table table-striped table-condensed table-bordered table-hover" style="margin: 0px;">';
								$tabla_det .= '<tr>';
								$tabla_det .= '<td class="alert alert-danger fecha_letra" align="center" colspan="8">*INFORMACION PRODUCTO*</td>';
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
								$tabla_det .= '<td class="fecha_letra" align="right">' . $min . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">EX. MAXIMO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $max . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">PEDIDO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $pedido . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">EXISTENCIA:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $stock . '</td>';
								$tabla_det .= '</tr>';

								$tabla_det .= '<tr>';
								$tabla_det .= '<td class="bg-info" align="right">ULT. COMPRA:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $ult_comp . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">COSTO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $cost_uco . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">UNIDAD:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $unidad . '</td>';
								$tabla_det .= '<td class="bg-info" align="right">ULTIMO COSTO:</td>';
								$tabla_det .= '<td class="fecha_letra" align="right">' . $ult_costo . '</td>';
								$tabla_det .= '</tr>';
								$tabla_det .= '</table>';
							}
						}

						$tabla_det .= '</td>';
						$tabla_det .= '</tr>';

						$tabla_det .= '<tr>
				                        <td colspan="4"></td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Ingreso</td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Egreso</td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Saldos</td>                        
					                    </tr>';
						$tabla_det .= '<tr>
				                        <td class="bg-info">Fecha</td>
				                        <td class="bg-info">Tipo</td>
				                        <td class="bg-info">Documento</td>  
				                        <td class="bg-info">Cliente/Proveedor</td>                      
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
					if ($tran_cod == '015') {
						$sql_centro_costo = "SELECT ccosn_nom_ccosn from saeccosn where ccosn_cod_ccosn= (SELECT min(dmov_cod_ccos) from saedmov where dmov_cod_prod='$prod_cod' and dmov_num_comp = $minv_num_comp and dmov_cod_empr=$idempresa and dmov_cod_sucu=$idsucursal)";
						$prove = consulta_string_func($sql_centro_costo, 'ccosn_nom_ccosn', $oIfxA, '');
					}
					// NORMALIZAR CANTIDAD PARA EVITAR NOTACIÓN CIENTÍFICA
					if (abs($cant_saldo) < pow(10, -$decimales_stock_kardex)) {
						$cant_saldo = 0;
					}
					$tabla_det .= '<tr style="cursor: pointer;" onclick="verDetalleMovimiento(' . $minv_num_comp . ', \'' . $tran_cod . '\')">';
					$tabla_det .= '<td class="' . $classColor . '" align="right">' . $fecha_mov . '</td>               
                                            <td class="' . $classColor . '">' . $tran_cod . ' - ' . $tran_nom . '</td> 
                                            <td class="' . $classColor . '">' . $secu . '</td>   
                                            <td class="' . $classColor . '" align="left">' . $prove . '</td>
                                            <td class="' . $classColor . '" align="right">' . $cant_ingr . '</td>   
                                            <td class="' . $classColor . '" align="right">' . $costo_ingr . '</td>   
                                            <td class="' . $classColor . '" align="right">' . abs($cant_ingr * $costo_ingr) . '</td>
                                            <td class="' . $classColor . '" align="right">' . $cant_egre . '</td>
                                            <td class="' . $classColor . '" align="right">' . $costo_egre . '</td>
                                            <td class="' . $classColor . '" align="right">' . abs($cant_egre * $costo_egre) . '</td>
                                           <td class="' . $classColor . '" align="right">' .
						number_format($cant_saldo, $decimales_cantidad, '.', ',') .
						'</td>
                                            <td class="' . $classColor . '" align="right">' . $costo_prom . '</td>';
					if ($array[$i] <= 0.0001) {
						$tabla_det .= '<td class="' . $classColor . '" align="right">' . 0 . '</td>';
					} else {
						$tabla_det .= '<td class="' . $classColor . '" align="right">' . $array[$i] . '</td>';
					}
					$tabla_det .= '</tr>';
					// }<td class="' . $classColor . '" align="right">' . $array[$i] . '</td>';


					$i++;
					$x++;
					$total_cant_ingr += $cant_ingr;
					$total_cant_egre += $cant_egre;
					$total_cost_ingr += abs($cant_ingr * $costo_ingr);
					$total_cost_egre += abs($cant_egre * $costo_egre);
					$total_cant_saldo += $cant_ingr - abs($cant_egre);
					$total_tot_saldo += (abs($cant_ingr * $costo_ingr)) - (abs($cant_egre * $costo_egre));
				} while ($oIfx->SiguienteRegistro());
				// --- NORMALIZAR TOTALES (evitar E-5) ---
				if (abs($total_cant_ingr) < pow(10, -$decimales_stock_kardex)) {
					$total_cant_ingr = 0;
				}

				if (abs($total_cant_egre) < pow(10, -$decimales_stock_kardex)) {
					$total_cant_egre = 0;
				}

				if (abs($total_cant_saldo) < pow(10, -$decimales_stock_kardex)) {
					$total_cant_saldo = 0;
				}
				$tabla_det .= '<tr >';
				$tabla_det .= '<td class="bg-danger fecha_letra" colspan="4">TOTAL:</td> 
                                <td class="bg-danger fecha_letra" align="right">' . $total_cant_ingr . '</td>   
                                <td class="bg-danger fecha_letra" align="right"></td>   
                                <td class="bg-danger fecha_letra" align="right">' . round($total_cost_ingr, 4) . '</td>
                                <td class="bg-danger fecha_letra" align="right">' . $total_cant_egre . '</td>
                                <td class="bg-danger fecha_letra" align="right"></td>
                                <td class="bg-danger fecha_letra" align="right">' . round($total_cost_egre, 4) . '</td>
                               <td class="bg-danger fecha_letra" align="right">' .
					number_format($total_cant_saldo, $decimales_cantidad, '.', ',') .
					'</td>
                                <td class="bg-danger fecha_letra" align="right">' . round($costo_prom, 4) . '</td>';
				$tabla_det .= '<td class="bg-danger fecha_letra" align="right">' . round($total_tot_saldo, 4) . '</td>';
				$tabla_det .= '</tr>';
			} else {
				$tabla_det .= 'Sin Datos...';
			} // fin if
		} // fin if      $array[$i - 1]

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
				minv_user_web, minv_usu_minv, minv_cod_clpv,
				minv_cod_sucu, minv_comp_cont, minv_cod_ejer,
				minv_cod_usua, minv_cm1_minv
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
				$minv_usua_web = $oIfx->f('minv_user_web');
				$minv_usu_minv = $oIfx->f('minv_usu_minv');
				$minv_cod_clpv = $oIfx->f('minv_cod_clpv');
				$minv_cod_sucu = $oIfx->f('minv_cod_sucu');
				$minv_comp_cont = $oIfx->f('minv_comp_cont');
				$minv_cod_ejer = $oIfx->f('minv_cod_ejer');
				$minv_cod_usua = $oIfx->f('minv_cod_usua');
				$minv_observacion = $oIfx->f('minv_cm1_minv');
			}
		}
		$oIfx->Free();

		if (empty($minv_cod_clpv)) {
			$minv_cod_clpv = 0;
		}

		$userWeb = '';
		if (!empty($minv_usua_web)) {
			$sql = "select concat(usuario_nombre, ' ', usuario_apellido) as user from comercial.usuario where usuario_id = $minv_usua_web";
			$userWeb = consulta_string_func($sql, 'user', $oCon, '');
		} else {
			$userWeb = $minv_usu_minv;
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
		$sHtml .= '<td>' . $minv_fmov . '</td>';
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
		$sHtml .= '<tr>';
		$sHtml .= '<td>Observacion:</td>';
		$sHtml .= '<td>' . $minv_observacion . '</td>';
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
				dmov_can_dmov, dmov_cun_dmov, dmov_cod_lote, dmov_cad_lote,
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
					$dmov_pun_dmov = $oIfx->f('dmov_cun_dmov');
					$dmov_cod_lote = $oIfx->f('dmov_cod_lote');
					$dmov_ela_lote = $oIfx->f('dmov_ela_lote');
					$dmov_cad_lote = $oIfx->f('dmov_cad_lote');
					$dmov_cto_dmov = $oIfx->f('dmov_cto_dmov');

					//producto
					$sql = "select prod_nom_prod from saeprod where prod_cod_empr = $idempresa and prod_cod_sucu = $minv_cod_sucu and prod_cod_prod = '$dmov_cod_prod'";
					$prod_nom_prod = consulta_string_func($sql, 'prod_nom_prod', $oIfxA, '');

					$sHtml .= '<tr>';
					$sHtml .= '<td>(' . $dmov_cod_bode . ') ' . $arrayBodega[$dmov_cod_bode] . '</td>';
					$sHtml .= '<td>(' . $dmov_bod_envi . ') ' . $arrayBodega[$dmov_bod_envi] . '</td>';

					$sHtml .= '<td>' . $dmov_cod_prod . '</td>';
					$sHtml .= '<td>' . $prod_nom_prod . '</td>';
					$sHtml .= '<td>' . $dmov_cod_lote . '</td>';

					$sHtml .= '<td>' . $arrayUnidad[$dmov_cod_unid] . '</td>';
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
				//				if ($granTotal <= 0.001) 
//				{
//					$granTotal = 0;
//				}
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

/*::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
/* PROCESO DE REQUEST DE LAS FUNCIONES MEDIANTE AJAX NO MODIFICAR */
$xajax->processRequest();
/*::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
