<?php

require("_Ajax.comun.php"); // No modificar esta linea
/* :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
  // S E R V I D O R   A J A X //
  :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::: */

function inventario_pdf_transformar_tabla($htmlTabla)
{
	// 12 columnas: N.-, FECHA CORTE, BODEGA, COD.PRODUCTO, PRODUCTO, CUENTA INV, UNIDAD, MIN, MAX, DISP.CORTE, COSTO, TOTAL
	$anchos = array('3%', '7%', '12%', '10%', '22%', '8%', '6%', '5%', '5%', '7%', '7%', '8%');

	$dom = new DOMDocument('1.0', 'UTF-8');
	libxml_use_internal_errors(true);
	$dom->loadHTML('<?xml encoding="UTF-8">' . $htmlTabla, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
	libxml_clear_errors();

	$xpath = new DOMXPath($dom);
	$tabla = $xpath->query('//table')->item(0);
	if ($tabla) {
		$tabla->setAttribute('style', 'width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 9px; line-height: 1.6; margin-top: 8px;');
	}

	$filas = $xpath->query('//tr');
	foreach ($filas as $fila) {
		$celdas = array();
		foreach ($fila->childNodes as $nodo) {
			if ($nodo->nodeType === XML_ELEMENT_NODE && in_array(strtolower($nodo->nodeName), array('td', 'th'))) {
				$celdas[] = $nodo;
			}
		}

		if (count($celdas) <= 1) {
			continue;
		}

		// Detectar fila de totales por texto
		$textoFilaOriginal = strtoupper(trim(preg_replace('/\s+/', ' ', $fila->textContent)));
		if (strpos($textoFilaOriginal, 'TOTAL:') !== false) {
			$valoresNoVacios = array();
			foreach ($celdas as $celda) {
				$v = trim(preg_replace('/\s+/', ' ', $celda->textContent));
				if ($v !== '' && $v !== 'TOTAL:') {
					$valoresNoVacios[] = $v;
				}
			}
			$totalCantidad = isset($valoresNoVacios[count($valoresNoVacios) - 3]) ? $valoresNoVacios[count($valoresNoVacios) - 3] : '';
			$totalCosto    = isset($valoresNoVacios[count($valoresNoVacios) - 2]) ? $valoresNoVacios[count($valoresNoVacios) - 2] : '';
			$totalGeneral  = isset($valoresNoVacios[count($valoresNoVacios) - 1]) ? $valoresNoVacios[count($valoresNoVacios) - 1] : '';

			while ($fila->firstChild) {
				$fila->removeChild($fila->firstChild);
			}

			// 12 celdas: 8 vacías, luego TOTAL:, cant, costo, total
			$nuevosValores = array('', '', '', '', '', '', '', '', 'TOTAL:', $totalCantidad, $totalCosto, $totalGeneral);
			foreach ($nuevosValores as $indice => $valor) {
				$nuevaCelda = $dom->createElement('td');
				$nuevaCelda->appendChild($dom->createTextNode($valor));
				$esTotal = $indice >= 8;
				$estilo = 'width: ' . ($anchos[$indice] ?? 'auto') . '; border: 0.4px solid #444; padding: 12px 3px; vertical-align: middle;';
				if ($esTotal) {
					$estilo .= ' color: red; font-weight: bold; text-align: right; white-space: nowrap;';
				}
				$nuevaCelda->setAttribute('style', $estilo);
				$fila->appendChild($nuevaCelda);
			}
			continue;
		}

		// Filas normales — aplicar anchos y estilos
		$esCabecera = false;
		$primerTexto = isset($celdas[0]) ? strtoupper(trim(preg_replace('/\s+/', ' ', $celdas[0]->textContent))) : '';
		if ($primerTexto === 'N.-') {
			$esCabecera = true;
		}

		foreach ($celdas as $indice => $celda) {
			$textoCelda = trim(preg_replace('/\s+/', ' ', $celda->textContent));
			$estilo = 'width: ' . ($anchos[$indice] ?? 'auto') . '; border: 0.4px solid #444; padding: 12px 3px; vertical-align: middle; overflow: hidden;';

			if ($indice === 0) {
				$estilo .= ' text-align: center;';
			} elseif (in_array($indice, array(7, 8, 9, 10, 11))) {
				$estilo .= ' text-align: right; white-space: nowrap;';
			}

			if ($esCabecera) {
				$estilo .= ' text-align: center; font-weight: bold; padding-top: 3px; padding-bottom: 3px; white-space: nowrap;';
				// CUENTA INVENTARIO en dos líneas para reducir ancho
				if ($textoCelda === 'CUENTA INVENTARIO') {
					while ($celda->firstChild) {
						$celda->removeChild($celda->firstChild);
					}
					$br = $dom->createElement('br');
					$celda->appendChild($dom->createTextNode('CUENTA'));
					$celda->appendChild($br);
					$celda->appendChild($dom->createTextNode('INVENTARIO'));
					$estilo = str_replace('white-space: nowrap;', '', $estilo);
				}
			}

			$celda->setAttribute('style', $estilo);
		}
	}

	return $dom->saveHTML();
}

/**
  Herramientas de apoyo
 */
/* * ************************************************************* */
/* DF01 :: G E N E R A    F O R M U L A R I O    P R O C E S O  */
/* * ************************************************************* */
function genera_formulario($sAccion = 'nuevo', $aForm = '')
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

	$idempresa    = $aForm['empresa'];
	$sucursal 	  = $aForm['sucursal'];
	$fecha_inicio = $aForm['fecha_inicio'];
	$fecha_fin    = $aForm['fecha_fin'];

	switch ($sAccion) {
		case 'nuevo':

			$idempresa   =  $_SESSION['U_EMPRESA'];
			$idsucursal  =  $_SESSION['U_SUCURSAL'];

			$ifu->AgregarCampoListaSQL('empresa', 'Empresa|left', "SELECT EMPR_COD_EMPR, EMPR_NOM_EMPR FROM SAEEMPR WHERE EMPR_COD_EMPR = $idempresa order by 2
                                                                                    ", true, 170, 150, true);
			$ifu->AgregarComandoAlCambiarValor('empresa', 'cargar_sucursal()');
			$ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where
                                                                        sucu_cod_empr = $idempresa order by 2", true, 170, 150, true);

			$ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', "select  b.bode_cod_bode, b.bode_nom_bode from saebode b, saesubo s where
                                                                                b.bode_cod_bode = s.subo_cod_bode and
                                                                                b.bode_cod_empr = $idempresa and
                                                                                s.subo_cod_empr = $idempresa and
                                                                                s.subo_cod_sucu = $idsucursal", false, 170, 150, true);

			$ifu->AgregarCampoFecha('fecha_ini', 'Fecha Corte|left', true, date('Y') . '/' . date('m') . '/' . date('d'), 70, 20, true);

			// ARBOL DE INVENTARIO
			$ifu->AgregarCampoListaSQL('linea', 'Linea|left', "SELECT linp_cod_linp, linp_des_linp  from saelinp where
																	linp_cod_empr = $idempresa order by 2", false, 'auto', '', true);
			$ifu->AgregarComandoAlCambiarValor('linea', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('grupo', 'Grupo|left', '', false, 'auto', '', true);
			$ifu->AgregarComandoAlCambiarValor('grupo', 'cargar_categoria();');
			$ifu->AgregarCampoListaSQL('cate',  'Categoria|left', '', false, 'auto', '', true);
			$ifu->AgregarComandoAlCambiarValor('cate', 'cargar_marca();');
			$ifu->AgregarCampoListaSQL('marca', 'Marca|left', '', false, 'auto', '', true);

			$ifu->AgregarCampoLista('condicion', 'Condicion Stock|left', false, 100, 100, ' ', true);
			$ifu->AgregarOpcionCampoLista('condicion', 'Mayor Igual', '>=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Mayor', '>');
			$ifu->AgregarOpcionCampoLista('condicion', 'Menor Igual', '<=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Menor', '<');
			$ifu->AgregarOpcionCampoLista('condicion', 'Igual', '=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Entre', 'between');
			$ifu->AgregarComandoAlCambiarValor('condicion', 'verificaCondicion(this);');

			$ifu->cCampos["empresa"]->xValor = $idempresa;
			$ifu->cCampos["sucursal"]->xValor = $idsucursal;


			// PRODUCTO
			$ifu->AgregarCampoTexto('producto', 'Producto|LEFT', false, '', 250, 200, true);
			$ifu->AgregarComandoAlEscribir('producto', 'autocompletar_producto(' . $idempresa . ', event, 1 )');

			$ifu->AgregarCampoTexto('codigo_producto', 'Cod. Prod|left', false, '', 120, 100, true);
			$ifu->AgregarComandoAlEscribir('codigo_producto', 'autocompletar_producto(' . $idempresa . ', event, 2)');

			$ifu->AgregarCampoNumerico('cantidad', 'Cant|left', false, '', 50, 9, true);
			break;
		case 'sucursal':

			$ifu->AgregarCampoListaSQL('empresa', 'Empresa|left', "SELECT EMPR_COD_EMPR, EMPR_NOM_EMPR FROM SAEEMPR
                                                                                    ORDER BY 2 ", true, 170, 150, true);
			$ifu->AgregarComandoAlCambiarValor('empresa', 'cargar_sucursal()');
			$ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where
                                                                                    sucu_cod_empr = $idempresa order by 2 ", true, 170, 150, true);
			$ifu->AgregarComandoAlCambiarValor('sucursal', 'cargar_bodega()');
			$ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', "", false, 170, 150, true);
			$ifu->AgregarCampoFecha('fecha_ini', 'Fecha Corte|left', true, date('Y') . '/' . date('m') . '/' . date('d'));

			$ifu->cCampos["empresa"]->xValor = $idempresa;

			// ARBOL DE INVENTARIO
			$ifu->AgregarCampoListaSQL('linea', 'Linea|left', "select linp_cod_linp, linp_des_linp  from saelinp where
																	linp_cod_empr = $idempresa order by 2", false, 'auto');
			$ifu->AgregarComandoAlCambiarValor('linea', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('grupo', 'Grupo|left', '', false, 'auto');
			$ifu->AgregarComandoAlCambiarValor('grupo', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('cate',  'Categoria|left', '', false, 'auto');
			$ifu->AgregarComandoAlCambiarValor('cate', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('marca', 'Marca|left', '', false, 'auto');


			// PRODUCTO
			$ifu->AgregarCampoTexto('producto', 'Producto|LEFT', false, '', 250, 200, true);
			$ifu->AgregarComandoAlEscribir('producto', 'autocompletar_producto(' . $idempresa . ', event, 1 )');

			$ifu->AgregarCampoTexto('codigo_producto', 'Cod. Prod|left', false, '', 120, 100, true);
			$ifu->AgregarComandoAlEscribir('codigo_producto', 'autocompletar_producto(' . $idempresa . ', event, 2)');

			$ifu->AgregarCampoLista('condicion', 'Condicion Stock|left', false, 100, 100, '', true);
			$ifu->AgregarOpcionCampoLista('condicion', 'Mayor Igual', '>=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Mayor', '>');
			$ifu->AgregarOpcionCampoLista('condicion', 'Menor Igual', '<=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Menor', '<');
			$ifu->AgregarOpcionCampoLista('condicion', 'Igual', '=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Entre', 'between');
			$ifu->AgregarComandoAlCambiarValor('condicion', 'verificaCondicion(this);');

			$ifu->AgregarCampoNumerico('cantidad', 'Cant|left', false, '', 50, 9, true);

			break;
		case 'bodega':

			$ifu->AgregarCampoListaSQL('empresa', 'Empresa|left', "SELECT EMPR_COD_EMPR, EMPR_NOM_EMPR FROM SAEEMPR
                                                                                    ORDER BY 2 ", true, 170, 150, true);
			$ifu->AgregarComandoAlCambiarValor('empresa', 'cargar_sucursal()');
			$ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where
                                                                     sucu_cod_empr = $idempresa order by 2 ", true, 170, 150, true);
			$ifu->AgregarComandoAlCambiarValor('sucursal', 'cargar_bodega()');
			$ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', "select  b.bode_cod_bode, b.bode_nom_bode from saebode b, saesubo s where
                                                                                b.bode_cod_bode = s.subo_cod_bode and
                                                                                b.bode_cod_empr = $idempresa and
                                                                                s.subo_cod_empr = $idempresa and
                                                                                s.subo_cod_sucu = $sucursal", false, 170, 150, true);
			$ifu->AgregarCampoFecha('fecha_ini', 'Fecha Corte|left', true, date('Y') . '/' . date('m') . '/' . date('d'), 70, 20, true);

			$ifu->cCampos["empresa"]->xValor = $idempresa;
			$ifu->cCampos["sucursal"]->xValor = $sucursal;


			// ARBOL DE INVENTARIO
			$ifu->AgregarCampoListaSQL('linea', 'Linea|left', "select linp_cod_linp, linp_des_linp  from saelinp where
																	linp_cod_empr = $idempresa order by 2", false, 'auto');
			$ifu->AgregarComandoAlCambiarValor('linea', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('grupo', 'Grupo|left', '', false, 'auto');
			$ifu->AgregarComandoAlCambiarValor('grupo', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('cate',  'Categoria|left', '', false, 'auto');
			$ifu->AgregarComandoAlCambiarValor('cate', 'cargar_arbol();');
			$ifu->AgregarCampoListaSQL('marca', 'Marca|left', '', false, 'auto');


			// PRODUCTO
			$ifu->AgregarCampoTexto('producto', 'Producto|LEFT', false, '', 250, 200, true);
			$ifu->AgregarComandoAlEscribir('producto', 'autocompletar_producto(' . $idempresa . ', event, 1 )');

			$ifu->AgregarCampoTexto('codigo_producto', 'Cod. Prod|left', false, '', 120, 100, true);
			$ifu->AgregarComandoAlEscribir('codigo_producto', 'autocompletar_producto(' . $idempresa . ', event, 2)');

			$ifu->AgregarCampoLista('condicion', 'Condicion Stock|left', false, 100, 100, true);
			$ifu->AgregarOpcionCampoLista('condicion', 'Mayor Igual', '>=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Mayor', '>');
			$ifu->AgregarOpcionCampoLista('condicion', 'Menor Igual', '<=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Menor', '<');
			$ifu->AgregarOpcionCampoLista('condicion', 'Igual', '=');
			$ifu->AgregarOpcionCampoLista('condicion', 'Entre', 'between');
			$ifu->AgregarComandoAlCambiarValor('condicion', 'verificaCondicion(this);');

			$ifu->AgregarCampoNumerico('cantidad', 'Cant|left', false, '', 50, 9, true);

			break;
	}


	$sHtml .= '<table class="table table-striped table-condensed" style="width: 60%; margin-bottom: 0px;" align="center">';
	$sHtml .= '<tr>
                <td align="left" colspan="4">
					<div class="btn-group">
						<div class="btn btn-primary btn-sm" onclick="genera_formulario();">
							<span class="glyphicon glyphicon-file"></span>
							Nuevo
						</div>
						<!--
						<div class="btn btn-primary btn-sm" onclick="document.location=\'excel_rapido.php?\'" >
						<div class="btn btn-primary btn-sm" onclick="genera_excel();" >
							<span class="glyphicon glyphicon-print"></span>
							Excel
						</div>
						-->
						<div class="btn btn-success btn-sm" onclick="buscar(2);">
							<span class="glyphicon glyphicon-print"></span>
							Excel Directo
						</div>
						<div class="btn btn-primary btn-sm" onclick="genera_pdf();" >
							<span class="glyphicon glyphicon-print"></span>
							PDF
						</div>
					</div>
                </td>
            </tr>';

	$sHtml .= '<tr>
                    <td colspan="4" height="20px" align="center" class="bg-primary" >REPORTE INVENTARIO</td>
               </tr>
               <tr>
                    <td colspan="4" align="center">Los campos con * son de ingreso obligatorio</td>
	       </tr>';
	$sHtml .= '<tr>
                <td >' . $ifu->ObjetoHtmlLBL('empresa') . '</td>
                <td>' . $ifu->ObjetoHtml('empresa') . '</td>
                <td >' . $ifu->ObjetoHtmlLBL('sucursal') . '</td>
                <td>' . $ifu->ObjetoHtml('sucursal') . '</td>
            </tr>';
	$sHtml .= '<tr>
                <td >' . $ifu->ObjetoHtmlLBL('bodega') . '</td>
                <td>' . $ifu->ObjetoHtml('bodega') . '</td>
                <td >' . $ifu->ObjetoHtmlLBL('fecha_ini') . '</td>
                <td>' . $ifu->ObjetoHtml('fecha_ini') . '</td>
              </tr>';

	$sHtml .= '<tr>
                <td >' . $ifu->ObjetoHtmlLBL('linea') . '</td>
                <td>' . $ifu->ObjetoHtml('linea') . '</td>
                <td >' . $ifu->ObjetoHtmlLBL('grupo') . '</td>
                <td>' . $ifu->ObjetoHtml('grupo') . '</td>
              </tr>';

	$sHtml .= '<tr>
                <td >' . $ifu->ObjetoHtmlLBL('cate') . '</td>
                <td>' . $ifu->ObjetoHtml('cate') . '</td>
                <td >' . $ifu->ObjetoHtmlLBL('marca') . '</td>
                <td>' . $ifu->ObjetoHtml('marca') . '</td>
              </tr>';

	$sHtml .= '<tr>
                        <td >' . $ifu->ObjetoHtmlLBL('producto') . '</td>
                        <td colspan="1">
                            <table> 
                                <tr>
                                    <td>' . $ifu->ObjetoHtml('producto') . '</td>
                                    <td >' . $ifu->ObjetoHtmlLBL('codigo_producto') . '</td>
                                    <td>' . $ifu->ObjetoHtml('codigo_producto') . '</td>
                                </tr>
                            </table>
                        </td>
						 <td class="fecha_letra" bgcolor="ebf0f0">' . $ifu->ObjetoHtmlLBL('condicion') . '</td>
						<td bgcolor="ebf0f0">' . $ifu->ObjetoHtml('condicion') . '
									<span id="campoCantidad">' . $ifu->ObjetoHtml('cantidad') . '</span>
									<span id="campoCantidad_"></span>
						</td>
                   </tr>';

	$sHtml .= '<tr>
                 <td colspan="4" align="center">					
					<div class="btn btn-primary btn-sm" onclick="buscar(1);">
						<span class="glyphicon glyphicon-search"></span>
						Consultar
					</div>
						
                 </td>
               </tr>';
	$sHtml .= '</table>';

	$oReturn->assign("divFormularioCabecera", "innerHTML", $sHtml);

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

	$oReturn   = new xajaxResponse();
	$idempresa = $aForm['empresa'];
	$linea     = $aForm['linea'];
	$grupo     = $aForm['grupo'];
	$cate      = $aForm['cate'];
	$marca     = $aForm['marca'];

	if (!empty($linea)) {
		// GRUPO        
		$sql = "SELECT grpr_cod_grpr, grpr_des_grpr from saegrpr where
                    grpr_cod_empr = $idempresa and
                    grpr_cod_linp = $linea order by 2 ";

		$grupo = lista_boostrap_func_selec_op($oIfx, $sql, '', 'grpr_cod_grpr', 'grpr_des_grpr');

		$oReturn->assign("grupo", "innerHTML", $grupo);

	} else {
		$oReturn->assign("linea", "value", '');
	}
	/*
		if (!empty($grupo)) {
			// CATEGORIA
			$sql = "SELECT  cate_cod_cate, cate_nom_cate from saecate where
						cate_cod_empr = $idempresa and
						cate_cod_grpr = $grupo order by 2 ";

			$cate = lista_boostrap_func_selec_op($oIfx, $sql, '', 'cate_cod_cate', 'cate_nom_cate');
			$oReturn->assign("cate", "innerHTML", $cate);

		
		} else {
			$oReturn->assign("grupo", "value", '');
		}
			
		*/
	/*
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
						$id   = $oIfx->f('marc_cod_marc');
						$nom  = $oIfx->f('marc_des_marc');
						$oReturn->script(('anadir_elemento(' . $i . '.' . $id . ', \'' . $nom . '\', \'' . $txt . '\' )'));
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
	*/

	return $oReturn;
}


function cargar_categoria($aForm = '')
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oReturn   = new xajaxResponse();
	$idempresa = $aForm['empresa'];
	$linea     = $aForm['linea'];
	$grupo     = $aForm['grupo'];
	$cate      = $aForm['cate'];
	$marca     = $aForm['marca'];


	
		if (!empty($grupo)) {
			// CATEGORIA
			$sql = "SELECT  cate_cod_cate, cate_nom_cate from saecate where
						cate_cod_empr = $idempresa and
						cate_cod_grpr = $grupo order by 2 ";

			$cate = lista_boostrap_func_selec_op($oIfx, $sql, '', 'cate_cod_cate', 'cate_nom_cate');
			$oReturn->assign("cate", "innerHTML", $cate);

		
		} else {
			$oReturn->assign("grupo", "value", '');
		}
			

	/*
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
						$id   = $oIfx->f('marc_cod_marc');
						$nom  = $oIfx->f('marc_des_marc');
						$oReturn->script(('anadir_elemento(' . $i . '.' . $id . ', \'' . $nom . '\', \'' . $txt . '\' )'));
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
	*/

	return $oReturn;
}


function cargar_marca($aForm = '')
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	global $DSN_Ifx;

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oReturn   = new xajaxResponse();
	$idempresa = $aForm['empresa'];
	$linea     = $aForm['linea'];
	$grupo     = $aForm['grupo'];
	$cate      = $aForm['cate'];
	$marca     = $aForm['marca'];


	


	
		if (!empty($cate)) {
			// MARCA
			$sql = "SELECT   marc_cod_marc, marc_des_marc from saemarc where
						marc_cod_empr = $idempresa and
						marc_cod_cate = $cate order by 2 ";

				
			$cate = lista_boostrap_func_selec_op($oIfx, $sql, '', 'marc_cod_marc', 'marc_des_marc');
			$oReturn->assign("marca", "innerHTML", $cate);		
			
		} else {
			$oReturn->assign("marca", "value", '');
		}
	

	return $oReturn;
}



// reporte general
function reporte($aForm = '', $page = 0, $op = 0)
{
	//Definiciones
	global $DSN_Ifx, $DSN;

	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}

	$oCon = new Dbo;
	$oCon->DSN = $DSN;
	$oCon->Conectar();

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

	$oIfxD = new Dbo;
	$oIfxD->DSN = $DSN_Ifx;
	$oIfxD->Conectar();

	$oReturn = new xajaxResponse();

	$NUM_ITEMS_BY_PAGE = 2000;

	if ($op == 2) {
		ini_set('memory_limit', '1G');
	}

	//VARIABLES
	$idempresa 	= $aForm['empresa'];
	$sucursal 	= $aForm['sucursal'];
	$bodega 	= $aForm['bodega'];
	$fecha_ini 	= $aForm['fecha_ini'];
	$linea      = $aForm['linea'];
	$grupo      = $aForm['grupo'];
	$cate       = $aForm['cate'];
	$marca      = $aForm['marca'];
	$cod_prod   = $aForm['codigo_producto'];
	$nom_prod   = $aForm['producto'];
	$condicion  = $aForm['condicion'];
	$cantidad   = $aForm['cantidad'];
	$idempresa_session = $_SESSION['U_EMPRESA'];
	$sql_empresa = "select empr_nom_empr from saeempr where empr_cod_empr = $idempresa_session ";
	$empr_nom_empr = consulta_string_func($sql_empresa, 'empr_nom_empr', $oIfxA, '');


	$sql_prod = '';
	if (!empty($cod_prod)) {
		$sql_prod = " and a.prod_cod_prod = '$cod_prod' ";
	}

	$sql_linp = '';
	if (!empty($linea)) {
		$sql_linp = " and a.prod_cod_linp = $linea ";
	}

	$sql_grpr = '';
	if (!empty($grupo)) {
		$sql_grpr = " and a.prod_cod_grpr = $grupo ";
	}

	$sql_cate = '';
	if (!empty($cate)) {
		$sql_cate = " and a.prod_cod_cate = $cate ";
	}

	$sql_marca = '';
	if (!empty($marca)) {
		$sql_marca = " and a.prod_cod_marc = $marca ";
	}


	// Linea
	$sql = "select  linp_cod_linp , linp_des_linp  from saelinp where
					linp_cod_empr = $idempresa  ";
	unset($array);
	if ($oIfx->Query($sql)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$array[$oIfx->f('linp_cod_linp')] = $oIfx->f('linp_des_linp');
			} while ($oIfx->SiguienteRegistro());
		}
	}

	//seleeciona bodega

	//NOMBRE DE CUENTA
	$sql = "select cuen_cod_cuen, cuen_nom_cuen from saecuen where cuen_cod_empr='$idempresa'";
	if ($oIfx->Query($sql)) {
		if ($oIfx->Numfilas() > 0) {
			unset($array_cuentas);
			do {
				$array_cuentas[$oIfx->f('cuen_cod_cuen')] = array($oIfx->f('cuen_nom_cuen'));
				//$array_cuentas[$oIfx->f('cuen_nom_cuen')]=array($oIfx->f('cuen_cod_cuen'));
				//var_dump($array_cuentas);
			} while ($oIfx->SiguienteRegistro());
		}
	}

	// UNIDAD
	$sql = "select unid_cod_unid, unid_nom_unid from saeunid where unid_cod_empr = $idempresa ";
	unset($array_unid);
	$array_unid = array_dato($oIfx, $sql, 'unid_cod_unid', 'unid_nom_unid');



	$table_op = '<table class="table table-striped table-condensed table-bordered table-hover" align="center" style="width: 100%; margin-top: 10px; border-collapse: collapse;" border="1">';
	$table_op .= '<tr>
										 <td colspan="13" class="bg-primary" align="center">REPORTE INVENTARIO</td>
									</tr>
									<tr>
										<td style="width: 5%;" align="center">N.-</td>
										<td style="width: 5%;" align="center">FECHA CORTE</td>
										<td style="width: 12%;" align="center">BODEGA</td>
										<td style="width: 8%;" align="center">COD. PRODUCTO</td>
										<td style="width: 24%;" align="center">PRODUCTO</td>
										<td style="width: 12%;" align="center">CUENTA INVENTARIO</td>
										<td style="width: 5%;" align="center">UNIDAD</td>    
										<td style="width: 5%;" align="center">MIN</td>    
										<td style="width: 5%;" align="center">MAX</td>    
										<td style="width: 5%;" align="center">DISP. CORTE</td>
										<td style="width: 7%;" align="center">COSTO</td>
										<td style="width: 7%;" align="center">TOTAL</td>
									</tr>';

	// ------------------------------------------------------------------------------------------------------------
	// Traemos la configuracion para los decimales del reporte
	// ------------------------------------------------------------------------------------------------------------

	$sql_id_inventario = "SELECT id_para_inv, digitos from comercial.parametro_inv where empr_cod_empr = $idempresa ";
	$digitos_decimales  = consulta_string_func($sql_id_inventario, 'digitos', $oIfx, 0);

	// ------------------------------------------------------------------------------------------------------------
	// FIN Traemos la configuracion para los decimales del reporte
	// ------------------------------------------------------------------------------------------------------------



	if ($bodega != '') {
		$sql_bode = "select bode_nom_bode from saebode where bode_cod_bode = $bodega";
		$bode_nom_bode = consulta_string($sql_bode, 'bode_nom_bode', $oIfxA, '');


		$sql = "SELECT COUNT(*) as total_products
                    FROM saeprbo,  saeprod a   WHERE
                    ( a.prod_cod_prod = saeprbo.prbo_cod_prod ) and
                    ( a.prod_cod_empr = saeprbo.prbo_cod_empr ) and
                    ( a.prod_cod_sucu = saeprbo.prbo_cod_sucu ) and
                    ( ( saeprbo.prbo_cod_empr = $idempresa ) AND
                    ( saeprbo.prbo_cod_sucu = $sucursal ) AND
                    ( saeprbo.prbo_cod_bode = $bodega )) AND
					( a.prod_cod_tpro != '1' )
					$sql_linp $sql_grpr $sql_cate $sql_marca  $sql_prod";
		$total_products = consulta_string($sql, 'total_products', $oIfx, '');

		if ($total_products > 0) {

			if (!$page) {
				$start = 0;
				$page = 1;
			} else {
				$start = ($page - 1) * $NUM_ITEMS_BY_PAGE;
			}
			//calculo el total de paginas
			$total_pages = ceil($total_products / $NUM_ITEMS_BY_PAGE);



			$table_op_cab = '<h5><b> Numero de articulos: ' . $total_products . '</b></h5>';
			$table_op_cab .= '<h6 style="color: #818181">En cada pagina se muestra ' . $NUM_ITEMS_BY_PAGE . ' articulos ordenados por producto en formato descendente.</h6>';
			$table_op_cab .= '<h6><b>Mostrando la pagina ' . $page . ' de ' . $total_pages . ' paginas.</b></h6>';





			$table_op_cab .=  '<nav>';
			$table_op_cab .=  '<ul class="pagination">';

			if ($total_pages > 1) {
				if ($page != 1) {
					$table_op_cab .=  '<li class="page-item"><a href="javascript:void(0);" class="page-link" onclick="paginador(' . ($page - 1) . ')"><span aria-hidden="true">&laquo;</span></a></li>';
				}

				for ($i = 1; $i <= $total_pages; $i++) {
					if ($page == $i) {
						$table_op_cab .=  '<li class="page-item active"><a href="javascript:void(0);" class="page-link" href="#">' . $page . '</a></li>';
					} else {
						$table_op_cab .=  '<li class="page-item"><a href="javascript:void(0);" class="page-link" onclick="paginador(' . $i . ')" href="index.php?page=' . $i . '">' . $i . '</a></li>';
					}
				}

				if ($page != $total_pages) {
					$table_op_cab .=  '<li class="page-item"><a href="javascript:void(0);" class="page-link" onclick="paginador(' . ($page + 1) . ')"><span aria-hidden="true">&raquo;</span></a></li>';
				}
			}
			$table_op_cab .=  '</ul>';
			$table_op_cab .=  '</nav>';




			$sql_limit = "OFFSET " . $start . " LIMIT " . $NUM_ITEMS_BY_PAGE;
			if ($op == 2) {
				$sql_limit = "";
			}

			$sql = "SELECT saeprbo.prbo_cod_prod,  saeprbo.prbo_cod_bode,  saeprbo.prbo_cod_unid,  saeprbo.prbo_cod_empr,  saeprbo.prbo_cod_sucu, prod_cod_barra,
			saeprbo.prbo_dis_prod,  a.prod_cod_prod,  a.prod_nom_prod, a.prod_apli_prod,   a.prod_cod_sucu,   a.prod_cod_empr, saeprbo.prbo_cta_inv, a.prod_cod_linp, prbo_sma_prod,
			prbo_smi_prod,
			COALESCE(( select sum(case d.defi_tip_defi when '5'
					then c.dmov_can_dmov when '0'
					then c.dmov_can_dmov when '1'
					then - c.dmov_can_dmov when '6'
					then -c.dmov_can_dmov end )
					from  saedmov c,saeminv b,saedefi d  where
					b.minv_cod_empr= c.dmov_cod_empr and
					b.minv_cod_sucu= c.dmov_cod_sucu and
					b.minv_num_comp= c.dmov_num_comp and
					c.dmov_cod_prod= saeprbo.prbo_cod_prod and
					d.defi_cod_empr = b.minv_cod_empr and
					d.defi_cod_tran = b.minv_cod_tran and
					b.minv_cod_empr = $idempresa and
					( c.dmov_cod_bode = $bodega ) and
					b.minv_fmov between '2000-01-01' and '$fecha_ini' ),0)    ingresos,
					COALESCE(( select sum(case d.defi_tip_defi when '5'
					then c.dmov_can_dmov when '0'
					then c.dmov_can_dmov when '1'
					then - c.dmov_can_dmov when '6'
					then c.dmov_can_dmov end)
					from  saedmov c,saeminv b,saedefi d   where
					b.minv_cod_empr = c.dmov_cod_empr and
					b.minv_cod_sucu = c.dmov_cod_sucu and
					b.minv_num_comp = c.dmov_num_comp and
					c.dmov_cod_prod = saeprbo.prbo_cod_prod and
					d.defi_cod_empr = b.minv_cod_empr and
					d.defi_cod_tran = b.minv_cod_tran and
					b.minv_cod_empr = $idempresa and
					( c.dmov_bod_envi = $bodega ) and
					b.minv_fmov between '2000-01-01' and '$fecha_ini' ),0)   egresos,
					prbo_uco_prod as costo
			FROM saeprbo,  saeprod a   WHERE
			( a.prod_cod_prod = saeprbo.prbo_cod_prod ) and
			( a.prod_cod_empr = saeprbo.prbo_cod_empr ) and
			( a.prod_cod_sucu = saeprbo.prbo_cod_sucu ) and
			( ( saeprbo.prbo_cod_empr = $idempresa ) AND
			( saeprbo.prbo_cod_sucu = $sucursal ) AND
			( saeprbo.prbo_cod_bode = $bodega )) AND
			a.prod_cod_tpro != '1'
			$sql_linp $sql_grpr $sql_cate $sql_marca  $sql_prod order by a.prod_cod_prod $sql_limit";

			//$oReturn->alert('Buscando...');
			//echo $sql;exit;
			$i = 1;
			$total = 0;
			$total_cant = 0;
			$total_costo = 0;
			unset($array_tmp);
			if ($oIfx->Query($sql)) {
				if ($oIfx->NumFilas() > 0) {
					do {
						$cod_prod 	= $oIfx->f('prbo_cod_prod');
						$prod_apli_prod = $oIfx->f('prod_apli_prod');
						$cant 		= round((($oIfx->f('ingresos') != null) ? round($oIfx->f('ingresos'), $digitos_decimales) : 0), $digitos_decimales) + round((($oIfx->f('egresos') != null) ? round($oIfx->f('egresos'), $digitos_decimales) : 0), $digitos_decimales);
						$producto 	= $oIfx->f('prod_nom_prod');
						$costo 		= round(($oIfx->f('costo') != null) ? $oIfx->f('costo') : 0, $digitos_decimales);
						$cta 		= $oIfx->f('prbo_cta_inv');

						if (empty($costo)) {
							$costo = 0;
						}

						// ------------------------------------------------------------------------------------------------------------
						// Ultimo costo a la fecha de corte de la dmov ADRIAN 47
						// ------------------------------------------------------------------------------------------------------------
						/*$sql_ultimo_costo_dmov = "SELECT dmov_pun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, dmov_cost_pro
												from saedmov, saeminv
												where 
												minv_num_comp = dmov_num_comp
												and dmov_cod_prod = '$cod_prod'
												and dmov_pun_dmov > 0
												and minv_fmov <= '$fecha_ini'
												and minv_cod_empr = $idempresa
												and minv_cod_sucu = $sucursal
												and minv_cod_tran in (
																		select t.tran_cod_tran from saetran t, saedefi d  where
																		t.tran_cod_tran = d.defi_cod_tran and
																		t.tran_cod_empr = $idempresa and
																		t.tran_cod_sucu = $sucursal and
																		t.tran_cod_modu = 10 and
																		d.defi_cod_empr = $idempresa and
																		d.defi_tip_defi in ('0', '6') and
																		d.defi_cod_modu = 10
																	)
												and (dmov_cod_bode = $bodega OR dmov_bod_envi = $bodega)
												order by minv_fmov desc
												limit 1;";

						$costo = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_cost_pro', $oIfxB, 0), $digitos_decimales);
						if (empty($costo)) {
							$costo = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_pun_dmov', $oIfxB, 0), $digitos_decimales);
						}
						*/
						// ---------------------------------------------------------------------
						// Costo Promedio a la fecha de corte de la dmov B@NCH
						// ---------------------------------------------------------------------
						$sql_promedio_costo_dmov = "SELECT SUM(dmov_can_dmov * dmov_cun_dmov) as sumacosto, SUM(dmov_can_dmov) as sumacant
												from saedmov, saeminv 
												join saedefi on minv_cod_tran = defi_cod_tran AND minv_cod_sucu = defi_cod_sucu and minv_cod_empr = defi_cod_empr 
												where minv_num_comp = dmov_num_comp 
												and dmov_cod_prod = '$cod_prod' 
												--and dmov_cun_dmov > 0 
												and minv_fmov <= '$fecha_ini' 
												and minv_cod_empr = $idempresa 
												and minv_cod_sucu = $sucursal 
												and (dmov_cod_bode = $bodega and defi_tip_defi not in ('6') OR dmov_bod_envi = $bodega and defi_tip_defi in ('6'))
												--and (dmov_cod_bode = $bodega OR dmov_bod_envi = $bodega) 
												and dmov_cod_sucu = $sucursal 
												and minv_cod_tran in (select t.tran_cod_tran from saetran t, saedefi d  where
																		t.tran_cod_tran = d.defi_cod_tran and
																		t.tran_cod_empr = $idempresa and
																		t.tran_cod_sucu = $sucursal and
																		t.tran_cod_modu = 10 and
																		d.defi_cod_empr = $idempresa and
																		d.defi_tip_defi in ('0', '5', '6') and 
																		d.defi_cod_modu = 10)";
						$sql_promedio_costo_dmov_resta = "SELECT SUM(dmov_can_dmov * dmov_cun_dmov) as sumacosto, SUM(dmov_can_dmov) as sumacant
												from saedmov, saeminv 
												where minv_num_comp = dmov_num_comp 
												and dmov_cod_prod = '$cod_prod' 
												--and dmov_cun_dmov > 0 
												and minv_fmov <= '$fecha_ini' 
												and minv_cod_empr = $idempresa 
												and minv_cod_sucu = $sucursal 
												and (dmov_cod_bode = $bodega) 
												and dmov_cod_sucu = $sucursal 
												and minv_cod_tran in (select t.tran_cod_tran from saetran t, saedefi d  where
																		t.tran_cod_tran = d.defi_cod_tran and
																		t.tran_cod_empr = $idempresa and
																		t.tran_cod_sucu = $sucursal and
																		t.tran_cod_modu = 10 and
																		d.defi_cod_empr = $idempresa and
																		d.defi_tip_defi in ('1','6') and 
																		d.defi_cod_modu = 10)";

						$Sumacosto = consulta_string($sql_promedio_costo_dmov, 'sumacosto', $oIfxB, 0) - consulta_string($sql_promedio_costo_dmov_resta, 'sumacosto', $oIfxB, 0);
						$Sumacant = consulta_string($sql_promedio_costo_dmov, 'sumacant', $oIfxB, 0) - consulta_string($sql_promedio_costo_dmov_resta, 'sumacant', $oIfxB, 0);
						if ($Sumacant > 0 )
							$costo = round(($Sumacosto / $Sumacant), $digitos_decimales);
						else
							$costo = 0;
		
						// ---------------------------------------------------------------------
						// FIN Ultimo costo a la fecha de corte de la dmov B@NCH
						// ---------------------------------------------------------------------



						$sql = "select cuen_cod_cuen, cuen_nom_cuen from saecuen where cuen_cod_empr=$idempresa and  cuen_cod_cuen ='$cta'";
						//$cuen_nom_cuen = consulta_string($sql, 'cuen_nom_cuen', $oIfxB, '');

						$linea 		= $array[$oIfx->f('prod_cod_linp')];
						$unidad     = $array_unid[$oIfx->f('prbo_cod_unid')];
						$cod_barra	= $oIfx->f('prod_cod_barra');
						$prod_sma_prod	= round(($oIfx->f('prbo_sma_prod') != null) ? round($oIfx->f('prbo_sma_prod'), $digitos_decimales) : 0, $digitos_decimales);
						$prod_smi_prod	= round(($oIfx->f('prbo_smi_prod') != null) ? round($oIfx->f('prbo_smi_prod'), $digitos_decimales) : 0, $digitos_decimales);



						$array_tmp[$i] = array($cod_prod, $cant, $producto, $costo, $unidad, $bode_nom_bode, $fecha_ini, $idempresa, $sucursal);
						if ($condicion == "=") {
							if ($cant == $cantidad) {

								//echo 	$cuen_nom_cuen ;	


								if ($sClass == 'off')
									$sClass = 'on';
								else
									$sClass = 'off';

								$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
								$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
								$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
								$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
								$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
								//$table_op .='<td>' . $cod_barra . '</td>';
								$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
								//$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
								$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
								//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
								//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
								$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
								$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
								$table_op .= '</tr>';
								$total_cant = $total_cant + $cant;
								$total_costo = $total_costo + $costo;
								$total += $costo * $cant;
								$i++;
							}
						}
						if ($condicion == ">=") {
							if ($cant >= $cantidad) {


								if ($sClass == 'off')
									$sClass = 'on';
								else
									$sClass = 'off';
								$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
								$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
								$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
								$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
								$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
								//$table_op .='<td>' . $cod_barra . '</td>';
								$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
								$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
								//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
								//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
								$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
								$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
								$table_op .= '</tr>';
								$total_cant = $total_cant + $cant;
								$total_costo = $total_costo + $costo;
								$total += $costo * $cant;
								$i++;
							}
						}
						if ($condicion == ">") {
							if ($cant > $cantidad) {
								if ($sClass == 'off')
									$sClass = 'on';
								else
									$sClass = 'off';
								$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
								$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
								$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
								$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
								$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
								//$table_op .='<td>' . $cod_barra . '</td>';
								$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
								$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
								//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
								//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
								$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
								$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
								$table_op .= '</tr>';
								$total_cant = $total_cant + $cant;
								$total_costo = $total_costo + $costo;
								$total += $costo * $cant;
								$i++;
							}
						}
						if ($condicion == "<=") {
							if ($cant <= $cantidad) {
								if ($sClass <= 'off')
									$sClass = 'on';
								else
									$sClass = 'off';
								$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
								$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
								$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
								$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
								$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
								//$table_op .='<td>' . $cod_barra . '</td>';
								$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
								$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
								//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
								//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
								$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
								$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
								$table_op .= '</tr>';
								$total_cant = $total_cant + $cant;
								$total_costo = $total_costo + $costo;
								$total += $costo * $cant;
								$i++;
							}
						}
						if ($condicion == "<") {
							if ($cant < $cantidad) {
								if ($sClass < 'off')
									$sClass = 'on';
								else
									$sClass = 'off';
								$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
								$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
								$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
								$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
								$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
								//$table_op .='<td>' . $cod_barra . '</td>';
								$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
								$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
								//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
								//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
								$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
								$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
								$table_op .= '</tr>';
								$total_cant = $total_cant + $cant;
								$total_costo = $total_costo + $costo;
								$total += $costo * $cant;
								$i++;
							}
						}
						if ($condicion == "between") {
							$cantidad2 = $aForm['cantidad_'];
							if (($cant >= $cantidad) && ($cant <= $cantidad2)) {
								if ($sClass < 'off')
									$sClass = 'on';
								else
									$sClass = 'offa';
								$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
								$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
								$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
								$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
								$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
								//$table_op .='<td>' . $cod_barra . '</td>';
								$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
								$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
								//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
								//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
								$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
								$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
								$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
								$table_op .= '</tr>';
								$total_cant = $total_cant + $cant;
								$total_costo = $total_costo + $costo;
								$total += $costo * $cant;
								$i++;
							}
						}
						if ($condicion == "") {

							if ($sClass < 'off')
								$sClass = 'on';
							else
								$sClass = 'offa';
							$table_op .= '<tr height="20" class="' . $sClass . '"
															onMouseOver="javascript:this.className=\'link\';"
															onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
							$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
							$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
							$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
							$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
							//$table_op .='<td>' . $cod_barra . '</td>';
							$table_op .= '<td style="width: 24%;">' . $producto . '</td>';
							$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
							//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
							//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
							$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
							$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
							$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
							$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
							$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
							$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
							$table_op .= '</tr>';
							$total_cant = $total_cant + $cant;
							$total_costo = $total_costo + $costo;
							$total += $costo * $cant;
							$i++;
						}
					} while ($oIfx->SiguienteRegistro());
					$table_op .= '<tr height="20" class="' . $sClass . '"
																onMouseOver="javascript:this.className=\'link\';"
																onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
					$table_op .= '<td align="right"></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td></td>';
					$table_op .= '<td align="right" class="fecha_letra" style="color: red;">TOTAL:</td>';
					$table_op .= '<td align="right" class="fecha_letra" style="color: red;">' .  number_format($total_cant, 2, '.', '')  . '</td>';
					$table_op .= '<td align="right" class="fecha_letra" style="color: red;">' . number_format($total_costo, $digitos_decimales, '.', '') . '</td>';
					$table_op .= '<td align="right" class="fecha_letra" style="color: red;">' . number_format($total, $digitos_decimales, '.', '') . '</td>';
					$table_op .= '</tr>';
					$table_op .= '</table>';
				} else {
					$table_op = '<span class="fecha_letra">Sin Datos...</span>';
				}
			}
		}
	} else {
		$sql = "select * from saebode where bode_cod_empr=' $idempresa'";
		$oReturn->alert('Buscando...');
		//echo $sql;exit;
		$i = 1;

		$total = 0;
		$total_cant = 0;
		$total_costo = 0;
		unset($array_tmp);

		$numero_bodegas = 0;
		if ($oIfxA->Query($sql)) {
			if ($oIfxA->Numfilas() > 0) {
				do {
					$numero_bodegas++;

					$bodega = $oIfxA->f('bode_cod_bode');
					$bode_nom_bode = $oIfxA->f('bode_nom_bode');


					$sql = "SELECT COUNT(tabla2.*) AS total_products FROM (


					SELECT saeprbo.prbo_cod_prod,  saeprbo.prbo_cod_bode,  saeprbo.prbo_cod_unid,  saeprbo.prbo_cod_empr,  saeprbo.prbo_cod_sucu, prod_cod_barra,
						saeprbo.prbo_dis_prod,  a.prod_cod_prod,  a.prod_nom_prod, a.prod_apli_prod, a.prod_cod_sucu,   a.prod_cod_empr, saeprbo.prbo_cta_inv, a.prod_cod_linp, prbo_sma_prod,
						prbo_smi_prod,
						(SELECT sum(case d.defi_tip_defi when '5'
								then c.dmov_can_dmov when '0'
								then c.dmov_can_dmov when '1'
								then - c.dmov_can_dmov when '6'
								then -c.dmov_can_dmov end )
								from  saedmov c,saeminv b,saedefi d  where
								b.minv_cod_empr= c.dmov_cod_empr and
								b.minv_cod_sucu= c.dmov_cod_sucu and
								b.minv_num_comp= c.dmov_num_comp and
								c.dmov_cod_prod= saeprbo.prbo_cod_prod and
								d.defi_cod_empr = b.minv_cod_empr and
								d.defi_cod_tran = b.minv_cod_tran and
								b.minv_cod_empr = $idempresa and
								( c.dmov_cod_bode = $bodega ) and
								b.minv_fmov <= '$fecha_ini' ) as  ingresos,
						(SELECT sum(case d.defi_tip_defi when '5'
								then c.dmov_can_dmov when '0'
								then c.dmov_can_dmov when '1'
								then - c.dmov_can_dmov when '6'
								then c.dmov_can_dmov end)
								from  saedmov c,saeminv b,saedefi d   where
								b.minv_cod_empr = c.dmov_cod_empr and
								b.minv_cod_sucu = c.dmov_cod_sucu and
								b.minv_num_comp = c.dmov_num_comp and
								c.dmov_cod_prod = saeprbo.prbo_cod_prod and
								d.defi_cod_empr = b.minv_cod_empr and
								d.defi_cod_tran = b.minv_cod_tran and
								b.minv_cod_empr = $idempresa and
								( c.dmov_bod_envi = $bodega ) and
								b.minv_fmov <= '$fecha_ini' ) as  egresos,
						(SELECT cost_val_unit  FROM saecost    WHERE
								cost_cod_bode = $bodega and
								cost_cod_prod = a.prod_cod_prod AND
								cost_cod_empr = $idempresa and
								cost_cod_sucu = $sucursal and
								cost_cod_cost = (SELECT max(cost_cod_cost)  FROM saecost  WHERE
													cost_cod_bode  = $bodega and
													cost_cod_prod  =  a.prod_cod_prod and
													cost_fec_cost <=  '$fecha_ini' AND
													cost_cod_empr  = $idempresa and
													cost_cod_sucu  = $sucursal and
													cost_val_unit  >  0 ) ) as costo
						FROM saeprbo,  saeprod a   WHERE
						( a.prod_cod_prod = saeprbo.prbo_cod_prod ) and
						( a.prod_cod_empr = saeprbo.prbo_cod_empr ) and
						( a.prod_cod_sucu = saeprbo.prbo_cod_sucu ) and
						( ( saeprbo.prbo_cod_empr = $idempresa ) AND
						( saeprbo.prbo_cod_sucu = $sucursal ) AND
						( saeprbo.prbo_cod_bode = $bodega )) and
						a.prod_cod_tpro!='1'
						$sql_linp $sql_grpr $sql_cate $sql_marca  $sql_prod order by a.prod_nom_prod


					) AS tabla2
					";

					//echo($sql);exit;

					$total_products = consulta_string($sql, 'total_products', $oIfx, '');
					//echo($total_products);exit;

					if ($total_products > 0) {


						if (!$page) {
							$start = 0;
							$page = 1;
						} else {
							$start = ($page - 1) * $NUM_ITEMS_BY_PAGE;
						}
						//calculo el total de paginas
						$total_pages = ceil($total_products / $NUM_ITEMS_BY_PAGE);

						//echo ($total_products);exit;


						$table_op_cab = '<h5><b> Numero de articulos: ' . $total_products . '</b></h5>';
						$table_op_cab .= '<h6 style="color: #818181">En cada pagina se muestra ' . $NUM_ITEMS_BY_PAGE . ' articulos ordenados por producto en formato descendente.</h6>';
						$table_op_cab .= '<h6><b>Mostrando la pagina ' . $page . ' de ' . $total_pages . ' paginas.</b></h6>';





						$table_op_cab .=  '<nav>';
						$table_op_cab .=  '<ul class="pagination">';

						if ($total_pages > 1) {
							if ($page != 1) {
								$table_op_cab .=  '<li class="page-item"><a href="javascript:void(0);" class="page-link" onclick="paginador(' . ($page - 1) . ')"><span aria-hidden="true">&laquo;</span></a></li>';
							}

							for ($j = 1; $j <= $total_pages; $j++) {
								if ($page == $j) {
									$table_op_cab .=  '<li class="page-item active"><a href="javascript:void(0);" class="page-link" href="#">' . $page . '</a></li>';
								} else {
									$table_op_cab .=  '<li class="page-item"><a href="javascript:void(0);" class="page-link" onclick="paginador(' . $j . ')" href="index.php?page=' . $j . '">' . $j . '</a></li>';
								}
							}

							if ($page != $total_pages) {
								$table_op_cab .=  '<li class="page-item"><a href="javascript:void(0);" class="page-link" onclick="paginador(' . ($page + 1) . ')"><span aria-hidden="true">&raquo;</span></a></li>';
							}
						}
						$table_op_cab .=  '</ul>';
						$table_op_cab .=  '</nav>';



						$sql_limit = "OFFSET " . $start . " LIMIT " . $NUM_ITEMS_BY_PAGE;
						if ($op == 2) {
							$sql_limit = "";
						}

						$sql = "SELECT saeprbo.prbo_cod_prod,  saeprbo.prbo_cod_bode,  saeprbo.prbo_cod_unid,  saeprbo.prbo_cod_empr,  saeprbo.prbo_cod_sucu, prod_cod_barra,
						saeprbo.prbo_dis_prod,  a.prod_cod_prod,  a.prod_nom_prod, a.prod_apli_prod, a.prod_cod_sucu,   a.prod_cod_empr, saeprbo.prbo_cta_inv, a.prod_cod_linp, prbo_sma_prod,
						prbo_smi_prod,
						(SELECT sum(case d.defi_tip_defi when '5'
								then c.dmov_can_dmov when '0'
								then c.dmov_can_dmov when '1'
								then - c.dmov_can_dmov when '6'
								then -c.dmov_can_dmov end )
								from  saedmov c,saeminv b,saedefi d  where
								b.minv_cod_empr= c.dmov_cod_empr and
								b.minv_cod_sucu= c.dmov_cod_sucu and
								b.minv_num_comp= c.dmov_num_comp and
								c.dmov_cod_prod= saeprbo.prbo_cod_prod and
								d.defi_cod_empr = b.minv_cod_empr and
								d.defi_cod_tran = b.minv_cod_tran and
								b.minv_cod_empr = $idempresa and
								( c.dmov_cod_bode = $bodega ) and
								b.minv_fmov <= '$fecha_ini' ) as  ingresos,
						(SELECT sum(case d.defi_tip_defi when '5'
								then c.dmov_can_dmov when '0'
								then c.dmov_can_dmov when '1'
								then - c.dmov_can_dmov when '6'
								then c.dmov_can_dmov end)
								from  saedmov c,saeminv b,saedefi d   where
								b.minv_cod_empr = c.dmov_cod_empr and
								b.minv_cod_sucu = c.dmov_cod_sucu and
								b.minv_num_comp = c.dmov_num_comp and
								c.dmov_cod_prod = saeprbo.prbo_cod_prod and
								d.defi_cod_empr = b.minv_cod_empr and
								d.defi_cod_tran = b.minv_cod_tran and
								b.minv_cod_empr = $idempresa and
								( c.dmov_bod_envi = $bodega ) and
								b.minv_fmov <= '$fecha_ini' ) as  egresos,
						(SELECT cost_val_unit  FROM saecost    WHERE
								cost_cod_bode = $bodega and
								cost_cod_prod = a.prod_cod_prod AND
								cost_cod_empr = $idempresa and
								cost_cod_sucu = $sucursal and
								cost_cod_cost = (SELECT max(cost_cod_cost)  FROM saecost  WHERE
													cost_cod_bode  = $bodega and
													cost_cod_prod  =  a.prod_cod_prod and
													cost_fec_cost <=  '$fecha_ini' AND
													cost_cod_empr  = $idempresa and
													cost_cod_sucu  = $sucursal and
													cost_val_unit  >  0 ) ) as costo
						FROM saeprbo,  saeprod a   WHERE
						( a.prod_cod_prod = saeprbo.prbo_cod_prod ) and
						( a.prod_cod_empr = saeprbo.prbo_cod_empr ) and
						( a.prod_cod_sucu = saeprbo.prbo_cod_sucu ) and
						( ( saeprbo.prbo_cod_empr = $idempresa ) AND
						( saeprbo.prbo_cod_sucu = $sucursal ) AND
						( saeprbo.prbo_cod_bode = $bodega )) and
						a.prod_cod_tpro!='1'
						$sql_linp $sql_grpr $sql_cate $sql_marca  $sql_prod order by a.prod_nom_prod $sql_limit";

						//echo $sql;exit;

						// $total = 0;
						// $total_cant = 0;
						// $total_costo = 0;
						// unset($array_tmp);
						if ($oIfx->Query($sql)) {
							if ($oIfx->NumFilas() > 0) {
								do {

									$cod_prod 	= $oIfx->f('prbo_cod_prod');
									// $cant 		= round((($oIfx->f('ingresos') != null) ? $oIfx->f('ingresos') : 0) + (($oIfx->f('egresos') != null) ? $oIfx->f('egresos') : 0), $digitos_decimales);
									$cant 		= round((($oIfx->f('ingresos') ? $oIfx->f('ingresos') : 0) + ($oIfx->f('egresos') ? $oIfx->f('egresos') : 0)), $digitos_decimales);
									$producto 	= $oIfx->f('prod_nom_prod');
									$prod_apli_prod = $oIfx->f('prod_apli_prod');
									// $costo 		= round(($oIfx->f('costo') != null) ? $oIfx->f('costo') : 0, $digitos_decimales);
									$costo 		= round($oIfx->f('costo') ? $oIfx->f('costo') : 0, $digitos_decimales);
									$cta 		= $oIfx->f('prbo_cta_inv');
									$linea 		= $array[$oIfx->f('prod_cod_linp')];
									$unidad     = $array_unid[$oIfx->f('prbo_cod_unid')];
									$cod_barra	= $oIfx->f('prod_cod_barra');
									$prod_sma_prod	= round(($oIfx->f('prbo_sma_prod') != null) ? $oIfx->f('prbo_sma_prod') : 0, $digitos_decimales);
									$prod_smi_prod	= round(($oIfx->f('prbo_smi_prod') != null) ? $oIfx->f('prbo_smi_prod') : 0, $digitos_decimales);


									$array_tmp[$i] = array($cod_prod, $cant, $producto, $costo, $unidad, $bode_nom_bode, $fecha_ini, $idempresa, $sucursal);

									// ---------------------------------------------------------------------
									// Ultimo Costo a la fecha de corte de la dmov ADRIAN
									// ---------------------------------------------------------------------
									/*$sql_ultimo_costo_dmov = "SELECT dmov_pun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, dmov_cost_pro
												from saedmov, saeminv
												where 
												minv_num_comp = dmov_num_comp
												and dmov_cod_prod = '$cod_prod'
												and dmov_pun_dmov > 0
												and minv_fmov <= '$fecha_ini'
												and minv_cod_empr = $idempresa
												--and minv_cod_sucu = $sucursal
												and minv_cod_tran in (
												
																		select t.tran_cod_tran from saetran t, saedefi d  where
																		t.tran_cod_tran = d.defi_cod_tran and
																		t.tran_cod_empr = $idempresa and
																		--t.tran_cod_sucu = $sucursal and
																		t.tran_cod_modu = 10 and
																		d.defi_cod_empr = $idempresa and
																		d.defi_tip_defi in ('0', '6') and
																		d.defi_cod_modu = 10

																	)
												and (dmov_cod_bode = $bodega OR dmov_bod_envi = $bodega)
												order by minv_fmov desc
												limit 1;
														";

									$costo = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_cost_pro', $oIfxB, 0), $digitos_decimales);
									if (empty($costo)) {
										$costo = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_pun_dmov', $oIfxB, 0), $digitos_decimales);
									}
									*/

									// ---------------------------------------------------------------------
									// Costo Promedio a la fecha de corte de la dmov B@NCH
									// ---------------------------------------------------------------------
									$sql_promedio_costo_dmov = "SELECT SUM(dmov_cto_dmov) as sumacosto, SUM(dmov_can_dmov) as sumacant
									from saedmov, saeminv 
									where minv_num_comp = dmov_num_comp 
									and dmov_cod_prod = '$cod_prod' 
									and dmov_pun_dmov > 0 
									and minv_fmov <= '$fecha_ini' 
									and minv_cod_empr = $idempresa 
									and minv_cod_sucu = $sucursal 
									and (dmov_cod_bode = $bodega OR dmov_bod_envi = $bodega) 
									and dmov_cod_sucu = $sucursal 
									and minv_cod_tran in (select t.tran_cod_tran from saetran t, saedefi d  where
															t.tran_cod_tran = d.defi_cod_tran and
															t.tran_cod_empr = $idempresa and
															t.tran_cod_sucu = $sucursal and
															t.tran_cod_modu = 10 and
															d.defi_cod_empr = $idempresa and
															d.defi_tip_defi in ('0', '6') and 
															d.defi_cod_modu = 10)";
									$Sumacosto = consulta_string($sql_promedio_costo_dmov, 'sumacosto', $oIfxB, 0);
									$Sumacant = consulta_string($sql_promedio_costo_dmov, 'sumacant', $oIfxB, 0);
									if ($Sumacant > 0 )
										$costo = round(($Sumacosto / $Sumacant), $digitos_decimales);
									else
										$costo = 0;

									if ($condicion == "=") {
										if ($cant == $cantidad) {
											if ($sClass == 'off')
												$sClass = 'on';
											else
												$sClass = 'off';
											$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
											$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
											$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
											$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
											$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
											//$table_op .='<td>' . $cod_barra . '</td>';
											$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
											$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
											$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
											//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
											//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
											$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
											$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
											$table_op .= '</tr>';
											$total_cant = $total_cant + $cant;
											$total_costo = $total_costo + $costo;
											$total += $costo * $cant;
											$i++;
										}
									}
									if ($condicion == ">=") {
										if ($cant >= $cantidad) {
											if ($sClass == 'off')
												$sClass = 'on';
											else
												$sClass = 'off';
											$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
											$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
											$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
											$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
											$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
											//$table_op .='<td>' . $cod_barra . '</td>';
											$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
											$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
											$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
											//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
											//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
											$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
											$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
											$table_op .= '</tr>';
											$total_cant = $total_cant + $cant;
											$total_costo = $total_costo + $costo;
											$total += $costo * $cant;
											$i++;
										}
									}
									if ($condicion == ">") {
										if ($cant > $cantidad) {
											if ($sClass == 'off')
												$sClass = 'on';
											else
												$sClass = 'off';
											$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
											$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
											$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
											$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
											$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
											//$table_op .='<td>' . $cod_barra . '</td>';
											$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
											$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
											$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
											//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
											//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
											$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
											$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
											$table_op .= '</tr>';
											$total_cant = $total_cant + $cant;
											$total_costo = $total_costo + $costo;
											$total += $costo * $cant;
											$i++;
										}
									}
									if ($condicion == "<=") {
										if ($cant <= $cantidad) {
											if ($sClass <= 'off')
												$sClass = 'on';
											else
												$sClass = 'off';
											$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
											$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
											$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
											$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
											$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
											//$table_op .='<td>' . $cod_barra . '</td>';
											$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
											$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
											$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
											//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
											//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
											$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
											$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
											$table_op .= '</tr>';
											$total_cant = $total_cant + $cant;
											$total_costo = $total_costo + $costo;
											$total += $costo * $cant;
											$i++;
										}
									}
									if ($condicion == "<") {
										if ($cant < $cantidad) {
											if ($sClass < 'off')
												$sClass = 'on';
											else
												$sClass = 'off';
											$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
											$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
											$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
											$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
											$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
											//$table_op .='<td>' . $cod_barra . '</td>';
											$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
											$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
											$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
											//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
											//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
											$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
											$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
											$table_op .= '</tr>';
											$total_cant = $total_cant + $cant;
											$total_costo = $total_costo + $costo;
											$total += $costo * $cant;
											$i++;
										}
									}
									if ($condicion == "between") {
										$cantidad2 = $aForm['cantidad_'];
										if (($cant >= $cantidad) && ($cant <= $cantidad2)) {
											if ($sClass < 'off')
												$sClass = 'on';
											else
												$sClass = 'off';
											$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
											$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
											$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
											$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
											$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
											//$table_op .='<td>' . $cod_barra . '</td>';
											$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
											$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
											$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
											//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
											//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
											$table_op .= '<td style="width: 5%;">' . $unidad . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 5%;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
											$table_op .= '<td style="width: 5%;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
											$table_op .= '<td style="width: 7%;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
											$table_op .= '</tr>';
											$total_cant = $total_cant + $cant;
											$total_costo = $total_costo + $costo;
											$total += $costo * $cant;
											$i++;
										}
									}
									if ($condicion == "") {

										if ($sClass < 'off')
											$sClass = 'on';
										else
											$sClass = 'offa';
										$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
										$table_op .= '<td style="width: 5%;" align="center">' . $i . '</td>';
										$table_op .= '<td style="width: 5%;">' . $fecha_ini . '</td>';
										$table_op .= '<td style="width: 12%;">' . $bodega . ' | ' . $bode_nom_bode . '</td>';
										$table_op .= '<td style="width: 8%;">' . $cod_prod . '</td>';
										//$table_op .='<td>' . $cod_barra . '</td>';
										$table_op .= '<td style="width: 12%;">' . $producto . '</td>';
										$table_op .= '<td style="width: 12%;">' . $prod_apli_prod . '</td>';
										$table_op .= '<td style="width: 12%;">' . $cta  . '</td>';
										//$table_op .='<td>' . $array_cuentas[$cta] . '</td>';                   
										//$table_op .='<td>' .  $cuen_nom_cuen . '</td>';                   
										$table_op .= '<td style="width: 5%; mso-number-format:\@;">' . $unidad . '</td>';
										$table_op .= '<td style="width: 5%; mso-number-format:\@;">' . number_format($prod_smi_prod, 2, '.', '') . '</td>';
										$table_op .= '<td style="width: 5%; mso-number-format:\@;">' . number_format($prod_sma_prod, 2, '.', '')	. '</td>';
										$table_op .= '<td style="width: 5%; mso-number-format:\@;" align="right">' .  number_format($cant, 2, '.', '') . '</td>';
										$table_op .= '<td style="width: 5%; mso-number-format:\@;" align="right">' .  number_format($costo, $digitos_decimales, '.', '') . '</td>';
										$table_op .= '<td style="width: 5%; mso-number-format:\@;" align="right">' .  number_format(($costo * $cant), $digitos_decimales, '.', '') . '</td>';
										$table_op .= '</tr>';
										$total_cant = $total_cant + $cant;
										$total_costo = $total_costo + $costo;
										$total += $costo * $cant;
										$i++;
									}
								} while ($oIfx->SiguienteRegistro());
							}
						}
					}
				} while ($oIfxA->SiguienteRegistro());
				$table_op .= '<tr height="20" class="' . $sClass . '"
													onMouseOver="javascript:this.className=\'link\';"
													onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
				$table_op .= '<td align="right"></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td></td>';
				$table_op .= '<td align="right" class="fecha_letra" style="color: red;">TOTAL:</td>';
				$table_op .= '<td align="right" class="fecha_letra" style="color: red;">' . number_format($total_cant, 2, '.', '') . '</td>';
				$table_op .= '<td align="right" class="fecha_letra" style="color: red;">' . number_format($total_costo, $digitos_decimales, '.', '') . '</td>';
				$table_op .= '<td align="right" class="fecha_letra" style="color: red;">' . number_format($total, $digitos_decimales, '.', '') . '</td>';
				$table_op .= '</tr>';
				$table_op .= '</table>';
			} else {
				$table_op = '<span class="fecha_letra">Sin Datos...</span>';
			}
		}
	}

	$oIfx->Free();

	if ($op == 2) {
		$cabecera = array(
			"N.-",
			"FECHA CORTE",
			"BODEGA",
			"COD. PRODUCTO",
			"PRODUCTO",
			"CUENTA INVENTARIO",
			"UNIDAD",
			"MIN",
			"MAX",
			"DISP. CORTE",
			"COSTO",
			"TOTAL"
		);

		$data = [];

		// Expresión regular para capturar el contenido de cada celda <td> dentro de las filas <tr>
		preg_match_all('/<tr.*?>(.*?)<\/tr>/is', $table_op, $matches);

		// Iterar sobre cada coincidencia de filas <tr>
		foreach ($matches[1] as $row) {
			$rowData = [];
			// Expresión regular para capturar el contenido de cada celda <td>
			preg_match_all('/<td.*?>(.*?)<\/td>/is', $row, $cellMatches);
			// Iterar sobre cada coincidencia de celdas <td>
			foreach ($cellMatches[1] as $cell) {
				// Eliminar posibles etiquetas HTML y agregar el texto al array de la fila
				$rowData[] = strip_tags($cell);
			}
			// Agregar la fila al array de datos
			$data[] = $rowData;
		}

		$contenido = array_slice($data, 2);

		
		foreach ($contenido as $elemento) {
			$elemento_sin_tabulaciones = str_replace("\t", "", $elemento);
			//$elemento_sin_tabulaciones = preg_replace('/[\x00-\x1F]/u', '', $elemento_sin_tabulaciones);
			$contenido_2[] = $elemento_sin_tabulaciones;
		}

		$nombre_archivo = 'Disponibles_costos';

		$datos_envio = array(
			"cabecera" => array($cabecera),
			"contenido" => $contenido_2,
			"nombre_archivo" => $nombre_archivo
		);

		$headers = array(
			"Content-Type:application/json"
		);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_URL, URL_JIREH_DOCUMENTOS . "/reporte/convertir/excel");
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos_envio));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$archivo_excel = curl_exec($ch);

		$nombre_archivo = $nombre_archivo . ".xlsx";

		$ruta_carpeta = "export/" . $nombre_archivo; // Reemplaza con la ruta deseada

		if (!file_exists("export")) {
			mkdir("export", 0777, true);
		}

		file_put_contents($ruta_carpeta, $archivo_excel);

		$oReturn->script('$("#enlace_descarga").attr("href", \'' . $ruta_carpeta . '\');');
		$oReturn->script('document.getElementById("enlace_descarga").click();');
		$oReturn->script("jsRemoveWindowLoad()");
	} else {


		unset($_SESSION['U_ARRAY']);
		$_SESSION['U_ARRAY'] = $array_tmp;

		//Armado Cabecera Excel
		unset($_SESSION['sHtml_cab']);
		unset($_SESSION['sHtml_det']);
		unset($_SESSION['pdf']);


		$oReturn->assign("divReporte", "innerHTML", $table_op_cab . $table_op);
		//$oReturn->script("reporte_excel()");
		$oReturn->script("jsRemoveWindowLoad()");


		$table_pdf = inventario_pdf_transformar_tabla($table_op);
		$sHtml_exe_p = '<table align="center" border="0" cellpadding="2" cellspacing="1" width="100%" style="margin-bottom: 10px;">
								<tr>
										<td colspan = "10" align="center"><b>REPORTE INVENTARIO</b></td>
								</tr>
								<tr><td colspan="10" height="6"></td></tr>
								<tr>
										<td colspan="10" align="left">
											<table border="0" cellpadding="2" cellspacing="0" width="42%">
												<tr>
													<td width="38%"><b>Fecha Reporte:</b></td>
													<td width="62%" align="left">' . date("d-m-Y") . '</td>
												</tr>
												<tr>
													<td width="38%"><b>Empresa:</b></td>
													<td width="62%" align="left">' . $empr_nom_empr . '</td>
												</tr>
												<tr>
													<td width="38%"><b>Bodega:</b></td>
													<td width="62%" align="left">' . $bodega . ' | ' . $bode_nom_bode . '</td>
												</tr>
											</table>
										</td>
								</tr>
						</table>';

		//$_SESSION['sHtml_cab'] = $sHtml_exe_p;
		//$_SESSION['sHtml_det'] = $table_op;
		$_SESSION['pdf'] = $sHtml_exe_p . $table_pdf;


		/*
		$sHtml_exe_p = '<table align="center" border="0" cellpadding="2" cellspacing="1" width="100%" style="margin-bottom: 10px;">
								<tr>
										<td colspan = "10" align="center"><b>REPORTE INVENTARIO</b></td>
								</tr>
								<tr><td colspan="10" height="6"></td></tr>
								<tr>
										<td colspan="10" align="left">
											<table border="0" cellpadding="2" cellspacing="0" width="42%">
												<tr>
													<td width="38%"><b>Fecha Reporte:</b></td>
													<td width="62%" align="left">' . date("d-m-Y") . '</td>
												</tr>
												<tr>
													<td width="38%"><b>Bodega:</b></td>
													<td width="62%" align="left">' . $bodega . ' | ' . $bode_nom_bode . '</td>
												</tr>
											</table>
										</td>
								</tr>
						</table>';

		$_SESSION['sHtml_cab'] = $sHtml_exe_p;
		$_SESSION['sHtml_det'] = $table_op;
		$_SESSION['pdf'] = $sHtml_exe_p . $table_pdf;
		*/
	}
	return $oReturn;
}

// reporte general
function reporte_excel($aForm = '')
{
	//Definiciones
	global $DSN_Ifx, $DSN;

	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}

	$oCon = new Dbo;
	$oCon->DSN = $DSN;
	$oCon->Conectar();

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

	//VARIABLES
	$idempresa 	= $aForm['empresa'];
	$sucursal 	= $aForm['sucursal'];
	$bodega 	= $aForm['bodega'];
	$fecha_ini 	= $aForm['fecha_ini'];
	$linea      = $aForm['linea'];
	$grupo      = $aForm['grupo'];
	$cate       = $aForm['cate'];
	$marca      = $aForm['marca'];
	$cod_prod   = $aForm['codigo_producto'];
	$nom_prod   = $aForm['producto'];
	$condicion  = $aForm['condicion'];
	$cantidad   = $aForm['cantidad'];


	$sql_prod = '';
	if (!empty($cod_prod)) {
		$sql_prod = " and a.prod_cod_prod = '$cod_prod' ";
	}

	$sql_linp = '';
	if (!empty($linea)) {
		$sql_linp = " and a.prod_cod_linp = $linea ";
	}

	$sql_grpr = '';
	if (!empty($grupo)) {
		$sql_grpr = " and a.prod_cod_grpr = $grupo ";
	}

	$sql_cate = '';
	if (!empty($cate)) {
		$sql_cate = " and a.prod_cod_cate = $cate ";
	}

	$sql_marca = '';
	if (!empty($marca)) {
		$sql_marca = " and a.prod_cod_marc = $marca ";
	}


	// Linea
	$sql = "select  linp_cod_linp , linp_des_linp  from saelinp where
					linp_cod_empr = $idempresa  ";
	unset($array);
	if ($oIfx->Query($sql)) {
		if ($oIfx->NumFilas() > 0) {
			do {
				$array[$oIfx->f('linp_cod_linp')] = $oIfx->f('linp_des_linp');
			} while ($oIfx->SiguienteRegistro());
		}
	}

	//seleeciona bodega

	//NOMBRE DE CUENTA
	$sql = "select cuen_cod_cuen, cuen_nom_cuen from saecuen where cuen_cod_empr='$idempresa'";
	if ($oIfx->Query($sql)) {
		if ($oIfx->Numfilas() > 0) {
			unset($array_cuentas);
			do {
				$array_cuentas[$oIfx->f('cuen_cod_cuen')] = array($oIfx->f('cuen_nom_cuen'));
				//$array_cuentas[$oIfx->f('cuen_nom_cuen')]=array($oIfx->f('cuen_cod_cuen'));
				//var_dump($array_cuentas);
			} while ($oIfx->SiguienteRegistro());
		}
	}

	// UNIDAD
	$sql = "select unid_cod_unid, unid_nom_unid from saeunid where unid_cod_empr = $idempresa ";
	unset($array_unid);
	$array_unid = array_dato($oIfx, $sql, 'unid_cod_unid', 'unid_nom_unid');

	$cabecera = array();
	$array_data_excel = array();



	$cabecera_2 = array(
		"N.",
		"FECHA CORTE",
		"BODEGA",
		"COD. PRODUCTO",
		"PRODUCTO",
		"CUENTA INVENTARIO",
		"UNIDAD",
		"MIN",
		"MAX",
		"DISP. CORTE",
		"COSTO",
		"TOTAL"
	);
	array_push($cabecera, $cabecera_2);

	// ------------------------------------------------------------------------------------------------------------
	// Traemos la configuracion para los decimales del reporte
	// ------------------------------------------------------------------------------------------------------------

	$sql_id_inventario = "SELECT id_para_inv, digitos from comercial.parametro_inv where empr_cod_empr = $idempresa ";
	$digitos_decimales  = consulta_string_func($sql_id_inventario, 'digitos', $oIfx, 0);

	// ------------------------------------------------------------------------------------------------------------
	// FIN Traemos la configuracion para los decimales del reporte
	// ------------------------------------------------------------------------------------------------------------





	if ($bodega != '') {

		$sql_bode = "select bode_nom_bode from saebode where bode_cod_bode = $bodega";
		$bode_nom_bode = consulta_string($sql_bode, 'bode_nom_bode', $oIfxA, '');

		$sql = "SELECT saeprbo.prbo_cod_prod,  saeprbo.prbo_cod_bode,  saeprbo.prbo_cod_unid,  saeprbo.prbo_cod_empr,  saeprbo.prbo_cod_sucu, prod_cod_barra,
			saeprbo.prbo_dis_prod,  a.prod_cod_prod,  a.prod_nom_prod, a.prod_apli_prod, a.prod_cod_sucu,   a.prod_cod_empr, saeprbo.prbo_cta_inv, a.prod_cod_linp, prbo_sma_prod,
			prbo_smi_prod,
			COALESCE(( select sum(case d.defi_tip_defi when '5'
					then c.dmov_can_dmov when '0'
					then c.dmov_can_dmov when '1'
					then - c.dmov_can_dmov when '6'
					then -c.dmov_can_dmov end )
					from  saedmov c,saeminv b,saedefi d  where
					b.minv_cod_empr= c.dmov_cod_empr and
					b.minv_cod_sucu= c.dmov_cod_sucu and
					b.minv_num_comp= c.dmov_num_comp and
					c.dmov_cod_prod= saeprbo.prbo_cod_prod and
					d.defi_cod_empr = b.minv_cod_empr and
					d.defi_cod_tran = b.minv_cod_tran and
					b.minv_cod_empr = $idempresa and
					( c.dmov_cod_bode = $bodega ) and
					b.minv_fmov between '2000-01-01' and '$fecha_ini' ),0)    ingresos,
					COALESCE(( select sum(case d.defi_tip_defi when '5'
					then c.dmov_can_dmov when '0'
					then c.dmov_can_dmov when '1'
					then - c.dmov_can_dmov when '6'
					then c.dmov_can_dmov end)
					from  saedmov c,saeminv b,saedefi d   where
					b.minv_cod_empr = c.dmov_cod_empr and
					b.minv_cod_sucu = c.dmov_cod_sucu and
					b.minv_num_comp = c.dmov_num_comp and
					c.dmov_cod_prod = saeprbo.prbo_cod_prod and
					d.defi_cod_empr = b.minv_cod_empr and
					d.defi_cod_tran = b.minv_cod_tran and
					b.minv_cod_empr = $idempresa and
					( c.dmov_bod_envi = $bodega ) and
					b.minv_fmov between '2000-01-01' and '$fecha_ini' ),0)   egresos,
					prbo_uco_prod as costo
			FROM saeprbo,  saeprod a   WHERE
			( a.prod_cod_prod = saeprbo.prbo_cod_prod ) and
			( a.prod_cod_empr = saeprbo.prbo_cod_empr ) and
			( a.prod_cod_sucu = saeprbo.prbo_cod_sucu ) and
			( ( saeprbo.prbo_cod_empr = $idempresa ) AND
			( saeprbo.prbo_cod_sucu = $sucursal ) AND
			( saeprbo.prbo_cod_bode = $bodega )) AND
			a.prod_cod_tpro != '1'
			$sql_linp $sql_grpr $sql_cate $sql_marca  $sql_prod order by a.prod_nom_prod 
			";




		//echo $sql;exit;
		$i = 1;
		$total = 0;
		$total_cant = 0;
		$total_costo = 0;
		unset($array_tmp);
		if ($oIfx->Query($sql)) {
			if ($oIfx->NumFilas() > 0) {
				do {
					$cod_prod 	    = $oIfx->f('prbo_cod_prod');
					$prod_apli_prod = $oIfx->f('prod_apli_prod');
					$cant 		= round((($oIfx->f('ingresos') != null) ? round($oIfx->f('ingresos'), $digitos_decimales) : 0), $digitos_decimales) + round((($oIfx->f('egresos') != null) ? round($oIfx->f('egresos'), $digitos_decimales) : 0), $digitos_decimales);
					$producto 	= $oIfx->f('prod_nom_prod');
					$costo 		= round(($oIfx->f('costo') != null) ? $oIfx->f('costo') : 0, $digitos_decimales);
					$cta 		= $oIfx->f('prbo_cta_inv');

					if (empty($costo)) {
						$costo = 0;
					}


					// ---------------------------------------------------------------------
					// Ultimo costo a la fecha de corte de la dmov ADRIAN 47
					// ---------------------------------------------------------------------
					/*$sql_ultimo_costo_dmov = "SELECT dmov_pun_dmov, dmov_cun_dmov, minv_fmov, dmov_num_comp, dmov_cod_tran, dmov_cost_pro
														from saedmov, saeminv
														where 
														minv_num_comp = dmov_num_comp
														and dmov_cod_prod = '$cod_prod'
														and dmov_pun_dmov > 0
														and minv_fmov <= '$fecha_ini'
														and minv_cod_empr = $idempresa
														and minv_cod_sucu = $sucursal
														and minv_cod_tran in (
												
																		select t.tran_cod_tran from saetran t, saedefi d  where
																		t.tran_cod_tran = d.defi_cod_tran and
																		t.tran_cod_empr = $idempresa and
																		--t.tran_cod_sucu = $sucursal and
																		t.tran_cod_modu = 10 and
																		d.defi_cod_empr = $idempresa and
																		d.defi_tip_defi in ('0', '6') and
																		d.defi_cod_modu = 10

																	)
														order by minv_num_comp desc
														limit 1;
														";
					$costo = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_cost_pro', $oIfxB, 0), $digitos_decimales);
					if (empty($costo)) {
						$costo = round(consulta_string($sql_ultimo_costo_dmov, 'dmov_pun_dmov', $oIfxB, 0), $digitos_decimales);
					}
					*/
					// ---------------------------------------------------------------------
					// Costo Promedio a la fecha de corte de la dmov B@NCH
					// ---------------------------------------------------------------------
					$sql_promedio_costo_dmov = "SELECT SUM(dmov_cto_dmov) as sumacosto, SUM(dmov_can_dmov) as sumacant
					from saedmov, saeminv 
					where minv_num_comp = dmov_num_comp 
					and dmov_cod_prod = '$cod_prod' 
					and dmov_pun_dmov > 0 
					and minv_fmov <= '$fecha_ini' 
					and minv_cod_empr = $idempresa 
					and minv_cod_sucu = $sucursal 
					and (dmov_cod_bode = $bodega OR dmov_bod_envi = $bodega) 
					and dmov_cod_sucu = $sucursal 
					and minv_cod_tran in (select t.tran_cod_tran from saetran t, saedefi d  where
											t.tran_cod_tran = d.defi_cod_tran and
											t.tran_cod_empr = $idempresa and
											t.tran_cod_sucu = $sucursal and
											t.tran_cod_modu = 10 and
											d.defi_cod_empr = $idempresa and
											d.defi_tip_defi in ('0', '6') and 
											d.defi_cod_modu = 10)";
					$Sumacosto = consulta_string($sql_promedio_costo_dmov, 'sumacosto', $oIfxB, 0);
					$Sumacant = consulta_string($sql_promedio_costo_dmov, 'sumacant', $oIfxB, 0);
					if ($Sumacant > 0 )
						$costo = round(($Sumacosto / $Sumacant), $digitos_decimales);
					else
						$costo = 0;


					$linea 		= $array[$oIfx->f('prod_cod_linp')];
					$unidad     = $array_unid[$oIfx->f('prbo_cod_unid')];
					$cod_barra	= $oIfx->f('prod_cod_barra');
					$prod_sma_prod	= round(($oIfx->f('prbo_sma_prod') != null) ? round($oIfx->f('prbo_sma_prod'), $digitos_decimales) : 0, $digitos_decimales);
					$prod_smi_prod	= round(($oIfx->f('prbo_smi_prod') != null) ? round($oIfx->f('prbo_smi_prod'), $digitos_decimales) : 0, $digitos_decimales);



					$array_tmp[$i] = array($cod_prod, $cant, $producto, $costo, $unidad, $bode_nom_bode, $fecha_ini, $idempresa, $sucursal);
					if ($condicion == "") {



						$data_excel_api = array(
							$i,
							$fecha_ini,
							$bode_nom_bode,
							$cod_prod,
							$producto,
							$prod_apli_prod,
							$cta,
							$unidad,
							$prod_smi_prod,
							$prod_sma_prod,
							$cant,
							$costo,
							$costo * $cant,

						);
						array_push($array_data_excel, $data_excel_api);

						$total_cant = $total_cant + $cant;
						$total_costo = $total_costo + $costo;
						$total += $costo * $cant;
						$i++;
					}
				} while ($oIfx->SiguienteRegistro());



				$data_excel_api = array(
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'',
					'TOTAL',
					$total_cant,
					$total_costo,
					$total
				);
				array_push($array_data_excel, $data_excel_api);
			}
		}
	}
	$oIfx->Free();



	$nombre_archivo = 'disponible_costo_' . date('Y_m_d_H_i_s');

	$datos_envio = array(
		"cabecera" => $cabecera,
		"contenido" => $array_data_excel,
		"nombre_archivo" => $nombre_archivo
	);

	$headers = array(
		"Content-Type:application/json"
	);

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	curl_setopt($ch, CURLOPT_URL, URL_JIREH_DOCUMENTOS . "/reporte/convertir/excel");
	curl_setopt($ch, CURLOPT_POST, true);
	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos_envio));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	$archivo_excel = curl_exec($ch);

	$nombre_archivo = $nombre_archivo . ".xlsx";

	$ruta_carpeta = "exported/" . $nombre_archivo; // Reemplaza con la ruta deseada

	if (!file_exists("exported")) {
		mkdir("exported", 0777, true);
	}

	file_put_contents($ruta_carpeta, $archivo_excel);

	$respuesta = array(
		"status" => 200,
		"ruta" => $ruta_carpeta,
		"op_resp" => 1
	);


	echo json_encode($respuesta);
}

function fecha_informix($fecha)
{
	$m = substr($fecha, 5, 2);
	$y = substr($fecha, 0, 4);
	$d = substr($fecha, 8, 2);

	return ($m . '/' . $d . '/' . $y);
}

function fecha_mysql($fecha)
{
	$fecha_array = explode('/', $fecha);
	$m = $fecha_array[0];
	$y = $fecha_array[2];
	$d = $fecha_array[1];

	return ($d . '/' . $m . '/' . $y);
}
function verificaCondicion($aForm = '')
{
	//Definiciones
	global $DSN_Ifx, $DSN;

	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}

	$ifu = new Formulario;
	$ifu->DSN = $DSN_Ifx;

	$oReturn = new xajaxResponse();

	$ifu->AgregarCampoNumerico('cantidad_', 'Cant|left', false, '', 50, 9);

	$campo = $ifu->ObjetoHtml('cantidad_');

	$oReturn->assign("campoCantidad_", "innerHTML", $campo);

	return $oReturn;
}

/* :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::: */
/* PROCESO DE REQUEST DE LAS FUNCIONES MEDIANTE AJAX NO MODIFICAR */
$xajax->processRequest();
/* :::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::: */
