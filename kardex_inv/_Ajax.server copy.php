<?php
require("_Ajax.comun.php"); // No modificar esta linea
/*:::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::
// S E R V I D O R   A J A X //
::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
/**
Herramientas de apoyo 
 */

// FORMULARIO ENVIO MUESTRAS
function genera_formulario_reporte($sAccion='nuevo', $aForm=''){
	//Definiciones
	global $DSN_Ifx, $DSN;
	
	if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}	
	
	$oIfx = new Dbo;
	$oIfx -> DSN = $DSN_Ifx;
	$oIfx -> Conectar();
	
        $oCon = new Dbo;
	$oCon -> DSN = $DSN;
	$oCon -> Conectar();        
        
	$fu = new Formulario;
	$fu->DSN=$DSN;
        
    $ifu = new Formulario;
	$ifu->DSN=$DSN_Ifx;
	
	$oReturn = new xajaxResponse();
	
	//variables de session
	unset($_SESSION['EXCEL_KARDEX_WEB']);
	$idempresa   =  $_SESSION['U_EMPRESA'];
    $idsucursal  =  $_SESSION['U_SUCURSAL'];

    //inicio de mes
	$month = date("m");
	$year = date("y");
    $fechaInicioMes = _data_first_month_day($month, $year);
        
	switch ($sAccion){
		case 'nuevo':			
			
			// FORM
            $ifu->AgregarCampoListaSQL('sucursal', 'Sucursal|left', "select sucu_cod_sucu, sucu_nom_sucu from saesucu where sucu_cod_empr = $idempresa ",true,170,150);
            $ifu->AgregarComandoAlCambiarValor('sucursal', 'cargar_bode();');

            $ifu->AgregarCampoListaSQL('bodega', 'Bodega|left', '',true,170,150);
            
            // ARBOL DE INVENTARIO
            $ifu->AgregarCampoListaSQL('linea', 'Linea|left', "select linp_cod_linp, linp_des_linp  from saelinp where
                                                                    linp_cod_empr = $idempresa order by 2", false, 170,150);
            $ifu->AgregarComandoAlCambiarValor('linea', 'cargar_arbol();');

            $ifu->AgregarCampoListaSQL('grupo', 'Grupo|left', '', false, 170,150);
            $ifu->AgregarComandoAlCambiarValor('grupo', 'cargar_arbol();');

            $ifu->AgregarCampoListaSQL('cate',  'Categoria|left', '', false, 170,150);
            $ifu->AgregarComandoAlCambiarValor('cate', 'cargar_arbol();');

            $ifu->AgregarCampoListaSQL('marca', 'Marca|left', '', false, 170,150);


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
	 //colspan="5"
    $sHtml .='<div class="form-group text-left col-lg-12">
			<div class="form-group text-left col-md-4">
				<div class="btn-group" role="group" aria-label="..."> 
                    		<div class="btn btn-primary btn-sm" onclick="genera_formulario();">
								<span class="glyphicon glyphicon-file"></span>
								Nuevo
							</div>
							<div class="btn btn-primary btn-sm" onclick="abrir();">
								<span class="glyphicon glyphicon-print"></span>
								Excel
							</div>
							<div class="btn btn-primary btn-sm" onclick="vista_previa();">
								<span class="glyphicon glyphicon-print"></span>
								Imprimir
							</div>
							<div class="btn btn-primary btn-sm" onclick="reporte_kardex();">
							<span class="glyphicon glyphicon-search"></span>
							Consultar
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
                    <td>'.$ifu->ObjetoHtmlLBL('sucursal').'</td>
                    <td>'.$ifu->ObjetoHtml('sucursal').'</td>
                    <td>'.$ifu->ObjetoHtmlLBL('bodega').'</td>
                    <td>'.$ifu->ObjetoHtml('bodega').'</td>
					<td>'.$ifu->ObjetoHtmlLBL('linea').'</td>
                    <td>'.$ifu->ObjetoHtml('linea').'</td>
               </tr>';   
    $sHtml .= '<tr>
                   
                            	
                                <td>'.$ifu->ObjetoHtmlLBL('grupo').'</td>
                                <td>'.$ifu->ObjetoHtml('grupo').'</td>
                                <td>'.$ifu->ObjetoHtmlLBL('cate').'</td>
                                <td>'.$ifu->ObjetoHtml('cate').'</td>
                                <td>'.$ifu->ObjetoHtmlLBL('marca').'</td>
                                <td>'.$ifu->ObjetoHtml('marca').'</td>
                          
                    </td>
               </tr>';  
	$sHtml .= '<tr>
                    <td>'.$ifu->ObjetoHtmlLBL('producto').'</td>
                    <td>'.$ifu->ObjetoHtml('producto').''.$ifu->ObjetoHtml('codigo_producto').'</td>
                    <td>'.$ifu->ObjetoHtmlLBL('producto2').'</td>
                    <td>'.$ifu->ObjetoHtml('producto2').''.$ifu->ObjetoHtml('codigo_producto2').'</td>
               </tr>'; 
    //inicio de mes
    $month = date("m");
    $year = date("y");
    $fechaInicioMes = _data_first_month_day($month, $year);

    $sHtml .= '<tr>
    				<td>'.$ifu->ObjetoHtmlLBL('fecha_ini').'</td>
                    <td>
					<input type="date" id="fecha_ini" name="fecha_ini" step="1" value="'.$fechaInicioMes.'" class="form-control" style="width: 170px;">   
					</td>
                    <td>'.$ifu->ObjetoHtmlLBL('fecha_fin').'</td>
                    <td>
					<input type="date" id="fecha_fin" name="fecha_fin" step="1" value="'.date("Y-m-d").'" class="form-control" style="width: 170px;">   
					</td>
               </tr>';
	/*$sHtml .= '<tr>
	 				<td colspan="4" align="center">	
	 					
					</td>
                </tr>';*/
	$sHtml .='</table>';								
        
	$oReturn->assign("divFormularioCabecera","innerHTML",$sHtml);	
    $oReturn->assign("divFormularioDetalle","innerHTML",'');
    $oReturn->assign("producto","placeholder",'DIGITE PRODUCTO Y PRESIONE ENTER');
    $oReturn->assign("producto2","placeholder",'DIGITE PRODUCTO Y PRESIONE ENTER');
    $oReturn->assign("producto","focus()",'');
    $oReturn->script("cargar_bode();");
    
	return $oReturn;
}

function cargar_arbol( $aForm='' ){
    if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
    global $DSN_Ifx;

    $oIfx = new Dbo;
    $oIfx -> DSN = $DSN_Ifx;
    $oIfx -> Conectar();

    $oReturn   = new xajaxResponse();
    $idempresa = $_SESSION['U_EMPRESA'];
    $linea     = $aForm['linea'];
    $grupo     = $aForm['grupo'];
    $cate      = $aForm['cate'];
    $marca     = $aForm['marca'];        
    
    
    
    if(!empty($linea)){
        // GRUPO        
        $sql = "select grpr_cod_grpr, grpr_des_grpr from saegrpr where
                    grpr_cod_empr = $idempresa and
                    grpr_cod_linp = $linea order by 2 ";    
        $i = 0;    
        $msn = "...Seleccione una Opcion...";
        $txt = 'grupo';
        $oReturn->script('borrar_lista( \''.$txt.'\' )');
        if($oIfx->Query($sql)){        
            if ($oIfx->NumFilas() > 0){
                do{
                    $id   = $oIfx->f('grpr_cod_grpr');
                    $nom  = $oIfx->f('grpr_des_grpr');
                    $oReturn->script(('anadir_elemento('.$i.','.$id.', \''.$nom.'\', \''.$txt.'\' )'));
                    $i++;
                }while($oIfx->SiguienteRegistro());
                $oReturn->script(('anadir_elemento('.$i.',"", \''.$msn.'\', \''.$txt.'\' )'));
            }
        }
        $oIfx->Free();
        $oReturn->assign("linea","value",$linea);
        $oReturn->assign("grupo","value",'');
        $oReturn->assign("cate","value",'');
        $oReturn->assign("marca","value",'');
    }else{
        $oReturn->assign("linea","value",'');
    }
    
    if(!empty($grupo)){
        // CATEGORIA
        $sql = "select  cate_cod_cate, cate_nom_cate from saecate where
                    cate_cod_empr = $idempresa and
                    cate_cod_grpr = $grupo order by 2 ";    
        $i = 0;    
        $msn = "...Seleccione una Opcion...";
        $txt = 'cate';
        $oReturn->script('borrar_lista( \''.$txt.'\' )');
        if($oIfx->Query($sql)){        
            if ($oIfx->NumFilas() > 0){
                do{
                    $id   = $oIfx->f('cate_cod_cate');
                    $nom  = $oIfx->f('cate_nom_cate');
                    $oReturn->script(('anadir_elemento('.$i.','.$id.', \''.$nom.'\', \''.$txt.'\' )'));
                    $i++;
                }while($oIfx->SiguienteRegistro());
                $oReturn->script(('anadir_elemento('.$i.',"", \''.$msn.'\', \''.$txt.'\' )'));
            }
        }
        $oIfx->Free();
    
        $oReturn->assign("grupo","value",$grupo);
        $oReturn->assign("cate","value",'');
        $oReturn->assign("marca","value",'');
    }else{
        $oReturn->assign("grupo","value",'');
    }
    
    if(!empty($cate)){
        // MARCA
        $sql = "select   marc_cod_marc, marc_des_marc from saemarc where
                    marc_cod_empr = $idempresa and
                    marc_cod_cate = $cate order by 2 ";    
        $i = 0;    
        $msn = "...Seleccione una Opcion...";
        $txt = 'marca';
        $oReturn->script('borrar_lista( \''.$txt.'\' )');
        if($oIfx->Query($sql)){        
            if ($oIfx->NumFilas() > 0){
                do{
                    $id   = $oIfx->f('marc_cod_marc');
                    $nom  = $oIfx->f('marc_des_marc');
                    $oReturn->script(('anadir_elemento('.$i.','.$id.', \''.$nom.'\', \''.$txt.'\' )'));
                    $i++;
                }while($oIfx->SiguienteRegistro());
                $oReturn->script(('anadir_elemento('.$i.',"", \''.$msn.'\', \''.$txt.'\' )'));
            }
        }
        $oIfx->Free();
        $oReturn->assign("cate","value",$cate);
        $oReturn->assign("marca","value",'');
    }else{
        $oReturn->assign("cate","value",'');
    }
    
   
    return $oReturn;
}

function cargar_bode( $aForm='' ){
    if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
    global $DSN_Ifx;

    $oIfx = new Dbo;
    $oIfx -> DSN = $DSN_Ifx;
    $oIfx -> Conectar();

    $oReturn   = new xajaxResponse();

    $idempresa = $_SESSION['U_EMPRESA'];
    $idbodega = $_SESSION['U_BODE_COD_BODE_'];
    $idsucursal= $aForm['sucursal'];       
    
    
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
    $oReturn->script('borrar_lista( \''.$txt.'\' )');
    if($oIfx->Query($sql)){        
        if ($oIfx->NumFilas() > 0){
            do{
                $id   = $oIfx->f('bode_cod_bode');
                $nom  = $oIfx->f('bode_nom_bode');
                $oReturn->script(('anadir_elemento('.$i.','.$id.', \''.$nom.'\', \''.$txt.'\' )'));
                $i++;
            }while($oIfx->SiguienteRegistro());
            $oReturn->script(('anadir_elemento('.$i.',"", \''.$msn.'\', \''.$txt.'\' )'));
        }
    }
    $oIfx->Free();

    $oReturn->assign("sucursal","value",$idsucursal);    
    $oReturn->assign("bodega","value",$idbodega);    
   
    return $oReturn;
}

// GUARDAR
function reporte_kardex( $aForm='' ){
	//Definiciones
	global $DSN, $DSN_Ifx;

	if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}

    $oIfx = new Dbo;
	$oIfx -> DSN = $DSN_Ifx;
	$oIfx -> Conectar();
        
	$oIfxA = new Dbo;
	$oIfxA -> DSN = $DSN_Ifx;
	$oIfxA -> Conectar();

    $oReturn = new xajaxResponse();

	//      VARIABLES
	unset($_SESSION['EXCEL_KARDEX_WEB']);
    $idempresa   = $_SESSION['U_EMPRESA'];
	$cinventario   = $_SESSION['U_CINVENTARIO'];
	$array_precio= $_SESSION['ARRAY_PRECIO'];
	

	

    $idsucursal  = $aForm['sucursal'];
    $user_web    = $_SESSION['U_ID'];            
    $fecha_ini   = fecha_informix_func($aForm['fecha_ini']);        
    $fecha_fin   = fecha_informix_func($aForm['fecha_fin']);        
    $linea       = vacios($aForm['linea'],0);     
    $grupo       = vacios($aForm['grupo'],0);     
    $cate        = vacios($aForm['cate'],0);     
    $marca       = vacios($aForm['marca'],0);     
    $bode_cod    = $aForm['bodega'];
    $prod_cod    = trim($aForm['codigo_producto']);
    $prod_cod2   = trim($aForm['codigo_producto2']);

    $nom_prod    = trim($aForm['producto']);

    if( empty($nom_prod) ){
        $prod_cod  = '';
        $prod_cod2 = '';
    }

    
    $sql = "select tran_cod_tran, tran_des_tran from saetran where tran_cod_empr = $idempresa ";
    unset($array_tran);
    $array_tran = array_dato($oIfx, $sql, 'tran_cod_tran', 'tran_des_tran');

    try{

        $tabla_det .='<table class="table table-bordered table-hover table-striped table-condensed" style="width: 100%;">';    
       
		$sql = "delete from tmp_kardex_web ";
		$oIfx->QueryT($sql);
		if($prod_cod == ''){
			$prod_cod = "";
		}
		if($prod_cod2 == ''){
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
                        order by prod_cod_prod, minv_fmov ";
        $x = 1;
        if($oIfx->Query($sql_sp)){
            if($oIfx->NumFilas()>0){
                do{
                    $prod_cod  = $oIfx->f('prod_cod_prod');
                    $fecha_mov = $oIfx->f('minv_fmov');
                    $secu      = $oIfx->f('factura');
                    $tipo      = $oIfx->f('tipo');
                    $tran_nom  = $array_tran[$oIfx->f('tran_cod')];
                    $tran_cod  = $oIfx->f('tran_cod');
                    $cant      = $oIfx->f('cantidad');
                    $costo     = $oIfx->f('costo');
                    $prove     = vacios($oIfx->f('clpv_nom'),'_');
                    $deta      = vacios($oIfx->f('detalle'),'_');
                    $minv_num_comp  = $oIfx->f('minv_num_comp');
                	$array_prod [$x] = $prod_cod;

                	$cant_ingr = 0;  $costo_ingr = 0;
                	$cant_egre = 0;  $costo_egre = 0;

					

                    if( $x > 1 ){
                        if($array_prod[$x] != $array_prod[$x-1]){
                            $cant_saldo = 0;
                            $i = 1;
                        }    
                    }
                    

                	$classColor = '';
                	if($tipo==0){
                		// INGRESO
                		$classColor = 'bg-success';
                		$cant_ingr   = $cant;
                		$costo_ingr  = $costo;
                		$cant_saldo += $cant_ingr;
                	}else{
                		// EGRESO
                		$cant_egre   = $cant;
                		$costo_egre  = $costo;
                		$cant_saldo -= abs($cant_egre);
						
                	}

					

                	if($i>1){
                		$array [$i] = $array[$i-1] +  abs($cant_ingr*$costo_ingr) - abs($cant_egre*$costo_egre);
                	}else{
                		$array [$i] = abs($cant_ingr*$costo_ingr) - abs($cant_egre*$costo_egre);
                	}

	                // COSTO PROMEDO
	                $costo_prom = 0;
	                if($cant_saldo>0){
	                	$costo_prom = round(($array[$i] / $cant_saldo),6);
	                }
	                

	                if($i>1){
	                	if($array_prod[$x] == $array_prod[$x-1]){
                                                  
                        }elseif($array_prod[$x] != $array_prod[$x-1]){
                            $tabla_det .='<tr>';
		                	$tabla_det .='<td colspan="13">';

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
							if($oIfxA->Query($sql)){
								if($oIfxA->NumFilas()>0){
									$bode_nom = $oIfxA->f('bode_nom_bode');
									$prod_nom = $oIfxA->f('prod_nom_prod');
									$min      = $oIfxA->f('prbo_smi_prod');
									$max      = $oIfxA->f('prbo_sma_prod');
									$pedido   = $oIfxA->f('prbo_ped_prod');
									$stock    = $oIfxA->f('prbo_dis_prod');
									$ult_comp = $oIfxA->f('prbo_fec_ucom');
									$cost_uco = $oIfxA->f('prbo_pco_prod');
									$unidad   = $oIfxA->f('unid_sigl_unid');
									$ult_costo= $oIfxA->f('prbo_uco_prod');

										if($cinventario == 'S'){

											if($stock < $min){
												$oReturn->alert('Te estas quedando sin estock !!. PRODUCTO: '.$prod_nom);
											}
											// $oReturn->alert($sql);
											// echo('Tiene permiso de ver el kardex');
											// exit;
										}

											

                                   // if( $cant_ingr > 0 || $cant_egre < 0  ){
        									$tabla_det .='<table class="table table-bordered table-striped table-condensed" style="margin: 0px;">';  
                                            $tabla_det .='<tr>';
                                            $tabla_det .='<td class="alert alert-danger fecha_letra" align="center" colspan="8">INFORMACION PRODUCTO</td>';
                                            $tabla_det .='</tr>';  
        									$tabla_det .='<tr>';
        									$tabla_det .='<td class="bg-info" align="right">BODEGA:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$bode_nom.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">CODIGO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$prod_cod.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">PRODUCTO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right" colspan="2">'.$prod_nom.'</td>';
        									$tabla_det .='</tr>';

        									$tabla_det .='<tr>';
        									$tabla_det .='<td class="bg-info" align="right">EX. MINIMO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$min.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">EX. MAXIMO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$max.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">PEDIDO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$pedido.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">EXISTENCIA:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$stock.'</td>';
        									$tabla_det .='</tr>';

        									$tabla_det .='<tr>';
        									$tabla_det .='<td class="bg-info" align="right">ULT. COMPRA:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$ult_comp.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">COSTO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$cost_uco.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">UNIDAD:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$unidad.'</td>';
        									$tabla_det .='<td class="bg-info" align="right">ULTIMO COSTO:</td>';
        									$tabla_det .='<td class="fecha_letra" align="right">'.$ult_costo.'</td>';
        									$tabla_det .='</tr>';
        									$tabla_det .='</table>';   
                                    // }
								}
							}

		                	$tabla_det .='</td>';
		                	$tabla_det .='</tr>';                        
                        }
	                }else{
	                	$tabla_det .='<tr>';
	                	$tabla_det .='<td colspan="13">';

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
						if($oIfxA->Query($sql)){
							if($oIfxA->NumFilas()>0){
								$bode_nom = $oIfxA->f('bode_nom_bode');
								$prod_nom = $oIfxA->f('prod_nom_prod');
								$min      = $oIfxA->f('prbo_smi_prod');
								$max      = $oIfxA->f('prbo_sma_prod');
								$pedido   = $oIfxA->f('prbo_ped_prod');
								$stock    = $oIfxA->f('prbo_dis_prod');
								$ult_comp = $oIfxA->f('prbo_fec_ucom');
								$cost_uco = $oIfxA->f('prbo_pco_prod');
								$unidad   = $oIfxA->f('unid_sigl_unid');
								$ult_costo= $oIfxA->f('prbo_uco_prod');

								if($cinventario == 'S'){
									if($stock < $min){
										$oReturn->alert('Te estas quedando sin estock !!. PRODUCTO: '.$prod_nom);
									}
									// $oReturn->alert($sql);
									// echo('Tiene permiso de ver el kardex');
									// exit;
								}


                             //   if( $cant_ingr > 0 || $cant_egre < 0  ){
    								$tabla_det .='<table class="table table-striped table-condensed table-bordered table-hover" style="margin: 0px;">';   
                                    $tabla_det .='<tr>';
                                    $tabla_det .='<td class="alert alert-danger fecha_letra" align="center" colspan="8">INFORMACION PRODUCTO</td>';
                                    $tabla_det .='</tr>';

    								$tabla_det .='<tr>';
    								$tabla_det .='<td class="bg-info" align="right">BODEGA:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$bode_nom.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">CODIGO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$prod_cod.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">PRODUCTO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right" colspan="2">'.$prod_nom.'</td>';
    								$tabla_det .='</tr>';

    								$tabla_det .='<tr>';
    								$tabla_det .='<td class="bg-info" align="right">EX. MINIMO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$min.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">EX. MAXIMO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$max.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">PEDIDO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$pedido.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">EXISTENCIA:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$stock.'</td>';
    								$tabla_det .='</tr>';

    								$tabla_det .='<tr>';
    								$tabla_det .='<td class="bg-info" align="right">ULT. COMPRA:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$ult_comp.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">COSTO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$cost_uco.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">UNIDAD:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$unidad.'</td>';
    								$tabla_det .='<td class="bg-info" align="right">ULTIMO COSTO:</td>';
    								$tabla_det .='<td class="fecha_letra" align="right">'.$ult_costo.'</td>';
    								$tabla_det .='</tr>';
                               //  }

								$tabla_det .='</table>';   
							}
						}

	                	$tabla_det .='</td>';
	                	$tabla_det .='</tr>';

	                	$tabla_det .='<tr>
				                        <td colspan="4"></td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Ingreso</td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Egreso</td>
				                        <td colspan="3" class="bg-danger fecha_letra" align="center">Saldos</td>                        
					                    </tr>';     
				        $tabla_det .='<tr>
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

                    // }else{
                        $tabla_det .='<tr style="cursor: pointer;" onclick="verDetalleMovimiento('.$minv_num_comp.', \'' . $tran_cod . '\')">';
                        $tabla_det .='<td class="'.$classColor.'" align="right">'.$fecha_mov.'</td>               
                                            <td class="'.$classColor.'">'.$tran_cod.' - '.$tran_nom.'</td> 
                                            <td class="'.$classColor.'">'.$secu.'</td>   
                                            <td class="'.$classColor.'" align="left">'.$prove.'</td>
                                            <td class="'.$classColor.'" align="right">'.$cant_ingr.'</td>   
                                            <td class="'.$classColor.'" align="right">'.$costo_ingr.'</td>   
                                            <td class="'.$classColor.'" align="right">'.abs($cant_ingr*$costo_ingr).'</td>
                                            <td class="'.$classColor.'" align="right">'.$cant_egre.'</td>
                                            <td class="'.$classColor.'" align="right">'.$costo_egre.'</td>
                                            <td class="'.$classColor.'" align="right">'.abs($cant_egre*$costo_egre).'</td>
                                            <td class="'.$classColor.'" align="right">'.$cant_saldo.'</td>
                                            <td class="'.$classColor.'" align="right">'.$costo_prom.'</td>
                                            <td class="'.$classColor.'" align="right">'.$array[$i].'</td>';
                        $tabla_det .= '</tr>';
                    // }
                	

                    $i++;
                    $x++;
                    $total_cant_ingr += $cant_ingr;
			        $total_cant_egre += $cant_egre;
			        $total_cost_ingr += abs($cant_ingr*$costo_ingr);
			        $total_cost_egre += abs($cant_egre*$costo_egre);

                }while($oIfx->SiguienteRegistro());

                	$tabla_det .='<tr >';
                    $tabla_det .='<td class="bg-danger fecha_letra" colspan="4">TOTAL:</td> 
                                <td class="bg-danger fecha_letra" align="right">'.$total_cant_ingr.'</td>   
                                <td class="bg-danger fecha_letra" align="right"></td>   
                                <td class="bg-danger fecha_letra" align="right">'.$total_cost_ingr.'</td>
                                <td class="bg-danger fecha_letra" align="right">'.$total_cant_egre.'</td>
                                <td class="bg-danger fecha_letra" align="right"></td>
                                <td class="bg-danger fecha_letra" align="right">'.$total_cost_egre.'</td>
                                <td class="bg-danger fecha_letra" align="right">'.$cant_saldo.'</td>
                                <td class="bg-danger fecha_letra" align="right">'.round($costo_prom,4).'</td>
                                <td class="bg-danger fecha_letra" align="right">'.$array[$i-1].'</td>';
                    $tabla_det .= '</tr>';


            }else{
            	$tabla_det .= 'Sin Datos...';
            }// fin if
        }// fin if      

        $tabla_det .='</table>';

        $_SESSION['EXCEL_KARDEX_WEB'] = $tabla_det;

        //$oIfx->QueryT('COMMIT WORK;');
       
    }catch(Exception $e){
        // rollback
        //$oIfx->QueryT('ROLLBACK WORK;');
        $oReturn->alert($e->getMessage());
    }
        
    $oReturn->script("jsRemoveWindowLoad();");
    $oReturn->assign("divFormularioDetalle","innerHTML",$tabla_det);	
        
	return $oReturn;
}


function verDetalleMovimiento($aForm = '', $id = 0, $tran = '') {
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}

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
	
	try{

		$sql = "select minv_fmov, minv_fac_prov, minv_tot_minv,
				minv_usua_web, minv_usu_minv, minv_cod_clpv,
				minv_cod_sucu, minv_comp_cont, minv_cod_ejer
				from saeminv 
				where
				minv_cod_empr = $idempresa and 
				minv_num_comp = $id";
		//$oReturn->alert($sql);
		if($oIfx->Query($sql)){
			if($oIfx->NumFilas() > 0){
				$minv_fmov = $oIfx->f('minv_fmov');
				$minv_fac_prov = $oIfx->f('minv_fac_prov');
				$minv_tot_minv = $oIfx->f('minv_tot_minv');
				$minv_usua_web = $oIfx->f('minv_usua_web');
				$minv_usu_minv = $oIfx->f('minv_usu_minv');
				$minv_cod_clpv = $oIfx->f('minv_cod_clpv');
				$minv_cod_sucu = $oIfx->f('minv_cod_sucu');
				$minv_comp_cont = $oIfx->f('minv_comp_cont');
				$minv_cod_ejer = $oIfx->f('minv_cod_ejer');
			}
		}
		$oIfx->Free();

		if(empty($minv_cod_clpv)){
			$minv_cod_clpv = 0;
		}

		$userWeb = '';
		if(!empty($minv_usua_web)){
			$sql = "select concat(usuario_nombre, ' ', usuario_apellido) as user from usuario where usuario_id = $minv_usua_web";
			$userWeb = consulta_string_func($sql, 'user', $oCon, '');
		}else{
			$userWeb = $minv_usu_minv; 
		}

		//clpv
		$sql = "select clpv_nom_clpv, clpv_ruc_clpv 
				from saeclpv
				where clpv_cod_empr = $idempresa and
				clpv_cod_clpv = $minv_cod_clpv";
		if($oIfx->Query($sql)){
			if($oIfx->NumFilas() > 0){
				$clpv_nom_clpv = $oIfx->f('clpv_nom_clpv');
				$clpv_ruc_clpv = $oIfx->f('clpv_ruc_clpv');
			}
		}
		$oIfx->Free();

		//defi
		$sql = "select defi_tip_defi from saedefi where defi_cod_empr = $idempresa and defi_cod_tran = '$tran'";
		$defi_tip_defi = consulta_string_func($sql, 'defi_tip_defi', $oIfx, '');

		$img = '';
		if($defi_tip_defi == 1 && !empty($minv_fac_prov)){
			$sql = "select fact_cod_fact 
					from saefact 
					where fact_cod_empr = $idempresa and 
					fact_cod_clpv = $minv_cod_clpv and 
					fact_cod_sucu = $minv_cod_sucu and 
					fact_num_preimp = '$minv_fac_prov'";
			$fact_cod_fact = consulta_string_func($sql, 'fact_cod_fact', $oIfx, '');
			$fact_clav_sri = '';

			$img = '<div class="btn btn-primary btn-sm" onclick="genera_documento(1, '.$fact_cod_fact.', \''.$fact_clav_sri.'\', '.$campo.', '.$campo.', '.$campo.', '.$campo.', '.$campo.', '.$minv_cod_sucu.');">
						<span class="glyphicon glyphicon-print"></span>
					</div>';
		}elseif($defi_tip_defi == 0 && !empty($minv_fac_prov)){
			$minv_clav_sri = '';
			$img = '<div class="btn btn-primary btn-sm" onclick="genera_documento(6, \''.$id.'\', \''.$minv_clav_sri.'\',
												\''.$minv_cod_clpv.'\' , \''.$minv_fac_prov.'\', \''.$minv_cod_ejer.'\',
												\''.$minv_comp_cont.'\',  \''.$minv_fmov.'\', '.$minv_cod_sucu.');">
						<span class="glyphicon glyphicon-print"></span>
					</div>';
		}

		//transaccion
		$sql = "select tran_des_tran from saetran where tran_cod_tran = '$tran' and tran_cod_empr = $idempresa";
		$tran_des_tran = consulta_string_func($sql, 'tran_des_tran', $oIfx, '');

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
		$sHtml .= '<td colspan="4" class="bg-primary">MOVIMIENTO DE INVENTARIO '.$tran.' - '.$tran_des_tran.'</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>Codigo:</td>';
		$sHtml .= '<td>'.$id.'</td>';
		$sHtml .= '<td>Fecha:</td>';
		$sHtml .= '<td>'.$minv_fmov.'</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>Cliente/Proveedor:</td>';
		$sHtml .= '<td>'.$clpv_ruc_clpv.' - '.$clpv_nom_clpv.'</td>';
		$sHtml .= '<td>Factura:</td>';
		$sHtml .= '<td>'.$minv_fac_prov.' '.$img.'</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>Usuario:</td>';
		$sHtml .= '<td>'.$userWeb.'</td>';
		$sHtml .= '<td class="bg-danger fecha_letra">Total:</td>';
		$sHtml .= '<td class="bg-danger fecha_letra" align="right">'.number_format($minv_tot_minv, 6, '.', ',').'</td>';
		$sHtml .= '</tr>';
		$sHtml .= '</table>';
		
		//array bodega
		$sql = "select b.bode_cod_bode, b.bode_nom_bode 
				from saebode b, saesubo s where
                b.bode_cod_bode = s.subo_cod_bode and
                b.bode_cod_empr = $idempresa and
                s.subo_cod_empr = $idempresa and
                s.subo_cod_sucu = $minv_cod_sucu";
        if($oIfx->Query($sql)){
        	if($oIfx->NumFilas() > 0){
        		unset($arrayBodega);
        		do{
        			$arrayBodega[$oIfx->f('bode_cod_bode')] = $oIfx->f('bode_nom_bode');
        		}while($oIfx->SiguienteRegistro());
        	}
        }
        $oIfx->Free();

        //array unidad
		$sql = "select unid_cod_unid, unid_nom_unid
				from saeunid";
        if($oIfx->Query($sql)){
        	if($oIfx->NumFilas() > 0){
        		unset($arrayUnidad);
        		do{
        			$arrayUnidad[$oIfx->f('unid_cod_unid')] = $oIfx->f('unid_nom_unid');
        		}while($oIfx->SiguienteRegistro());
        	}
        }
        $oIfx->Free();


        $sHtml .= '<table class="table table-striped table-condensed table-bordered table-hover" style="width: 99%; margin-top: 10px;" align="center">';
		$sHtml .= '<tr>';
		$sHtml .= '<td colspan="10" class="bg-primary">DETALLE MOVIMIENTO DE INVENTARIO</td>';
		$sHtml .= '</tr>';
		$sHtml .= '<tr>';
		$sHtml .= '<td>BODEGA</td>';
		$sHtml .= '<td>CODIGO</td>';
		$sHtml .= '<td>PRODUCTO</td>';
		$sHtml .= '<td>OP</td>';
		$sHtml .= '<td>UNIDAD</td>';
		$sHtml .= '<td>CANTIDAD</td>';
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
		if($oIfx->Query($sql)){
			if($oIfx->NumFilas() > 0){
				$totalCan = 0;
				$granTotal = 0;
				do{
					$dmov_cod_dmov = $oIfx->f('dmov_cod_dmov');
					$dmov_cod_bode = $oIfx->f('dmov_cod_bode');
					$dmov_bode_envi = $oIfx->f('dmov_bode_envi');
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
					$sql = "select prod_nom_prod from saeprod where prod_cod_empr = $idempresa and prod_cod_sucu = $minv_cod_sucu and prod_cod_prod = '$dmov_cod_prod'";
					$prod_nom_prod = consulta_string_func($sql, 'prod_nom_prod', $oIfxA, '');

					$sHtml .= '<tr>';
					$sHtml .= '<td>'.$arrayBodega[$dmov_cod_bode].'</td>';
					$sHtml .= '<td>'.$dmov_cod_prod.'</td>';
					$sHtml .= '<td>'.$prod_nom_prod.'</td>';
					$sHtml .= '<td>'.$dmov_cod_lote.'</td>';
					
					$sHtml .= '<td>'.$arrayUnidad[$dmov_cod_unid].'</td>';
					$sHtml .= '<td align="right">'.number_format($dmov_can_dmov, 6, '.', ',').'</td>';
					$sHtml .= '<td align="right">'.number_format($dmov_pun_dmov, 6, '.', ',').'</td>';
					$sHtml .= '<td align="right">'.number_format($dmov_ds1_dmov, 6, '.', ',').'</td>';
					$sHtml .= '<td align="right">'.number_format($dmov_cto_dmov, 6, '.', ',').'</td>';
					$sHtml .= '</tr>';

					$totalCan += $dmov_can_dmov;
					$granTotal += $dmov_cto_dmov;
				}while($oIfx->SiguienteRegistro());
				$sHtml .= '<tr>';
				$sHtml .= '<td colspan="5" align="right" class="bg-danger fecha_letra">TOTAL:</td>';
				$sHtml .= '<td class="bg-danger fecha_letra" align="right">'.number_format($totalCan, 6, '.', ',').'</td>';
				$sHtml .= '<td colspan="2" class="bg-danger"></td>';
				$sHtml .= '<td class="bg-danger fecha_letra" align="right">'.number_format($granTotal, 6, '.', ',').'</td>';
				$sHtml .= '</tr>';
			}
		}
		$oIfx->Free();

		$sHtml .= '</table>';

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


function genera_documento($tipo_documento = 0, $id = '', $clavAcce = 'no_autorizado', $clpv = 0,  $num_fact = '',  $ejer = 0,  $asto = '',  $fec_emis = '', $sucu = 0) {
    if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
    global $DSN_Ifx;
    
    $oReturn = new xajaxResponse();

    switch ($tipo_documento){
        case 1:
            $_SESSION['pdf'] = reporte_factura($id, $clavAcce, $sucu);
        break;
        case 2:
            $_SESSION['pdf'] = reporte_notaDebito($id,$clavAcce);
        break;
        case 3:
            $_SESSION['pdf'] = reporte_notaCredito($id,$clavAcce, $sucu);
        break;
        case 4:
            $_SESSION['pdf'] = reporte_guiaRemision($id,$clavAcce);
        break;
        case 5:
            $id = $_SESSION['sqlId'][$id];
            $_SESSION['pdf'] = reporte_retencionGasto($id, $clavAcce, $rutapdf, $clpv,  $num_fact,  $ejer, $asto, $fec_emis, $sucu);
        break;
        case 6:
            $id = $_SESSION['sqlId'][$id];
            $_SESSION['pdf'] = reporte_retencionInve($id, $clavAcce,  $rutapdf, $clpv,  $num_fact,  $ejer, $asto, $fec_emis, $sucu);
        break;
        case 7:
            $_SESSION['pdf'] = reporte_factura_export($id,$clavAcce);
        break;
        case 8:
            $_SESSION['pdf'] = reporte_factura_flor($id,$clavAcce);
        break;
        case 9:
            $_SESSION['pdf'] = reporte_factura_flor_export($id,$clavAcce);
        break;
        case 10:
            $_SESSION['pdf'] = reporte_guiaRemisionFlor($id,$clavAcce);
        break;
    }
    
    $oReturn->script('generar_pdf()');
    
    return $oReturn;

}

// UTILIDADES
function cancelar_pedido(){
	if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
	$aDataGrid = $_SESSION['aDataGird'];
	$aDataPrueba = $_SESSION['aDataPrueba'];
	unset($_SESSION['aDataGird']);
	unset($_SESSION['aDataPrueba']);
	$sScript ="xajax_genera_formulario_pedido();";
	$oReturn = new xajaxResponse();
	$oReturn->clear("divFormularioDetalle","innerHTML");
	$oReturn->script($sScript);
	return $oReturn;
}


/*::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
/* PROCESO DE REQUEST DE LAS FUNCIONES MEDIANTE AJAX NO MODIFICAR */
$xajax->processRequest();
/*::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::::*/
