<?
include_once('../../Include/config.inc.php');
include_once(path(DIR_INCLUDE).'conexiones/db_conexion.php');
include_once(path(DIR_INCLUDE) . 'comun.lib.php');


    //Definiciones
    global $DSN_Ifx, $DSN;

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $oCon = new Dbo();
    $oCon->DSN = $DSN;
    $oCon->Conectar();

    $oConA = new Dbo();
    $oConA->DSN = $DSN;
    $oConA->Conectar();

    //VARIABLES DE CONSULTA
    $empresa     = $_GET['empresa'];
    $sucursal    = $_GET['sucursal'];
    $fecha_ini   = $_GET['fechaini'];
    $fecha_fin   = $_GET['fechafin'];

    $usuario_web = $_SESSION['U_ID'];
    $anio=date('y',strtotime($fecha_ini));
    $mes=intval(date('m',strtotime($fecha_ini)));

    switch($mes)
    {   
 
        case 1:
        $monthNameSpanish = "ene";
        break;

        case 2:
        $monthNameSpanish = "feb";
        break;

        case 3:
        $monthNameSpanish = "mar";
        break;

        case 4:
        $monthNameSpanish = "abr";
        break;

        case 5:
        $monthNameSpanish = "may";
        break;

        case 6:
        $monthNameSpanish = "jun";
        break;

        case 7:
        $monthNameSpanish = "jul";
        break;

        case 8:
        $monthNameSpanish = "ago";
        break;

        case 9:
        $monthNameSpanish = "sep";
        break;

        case 10:
        $monthNameSpanish = "oct";
        break;

        case 11:
        $monthNameSpanish = "nov";
        break;

        case 12:
        $monthNameSpanish = "dic";
        break;

    }


        //DATOS DE LA EMPRESA
    $sql = "select empr_web_color, empr_nom_empr, empr_ruc_empr , empr_dir_empr, empr_path_logo, empr_img_rep, empr_tel_resp,
            empr_cod_ciud, empr_cod_prov, empr_cod_parr
                                            from saeempr where empr_cod_empr = $empresa ";


    if ($oCon->Query($sql)) {
        if ($oCon->NumFilas() > 0) {
            $razonSocial = trim($oCon->f('empr_nom_empr'));
            $ruc_empr = $oCon->f('empr_ruc_empr');
            $dirMatriz = trim($oCon->f('empr_dir_empr'));
            $empr_path_logo = $oCon->f('empr_img_rep');
            $tel_empresa = $oCon->f('empr_tel_resp');
            $empr_cod_prov = $oCon->f('empr_cod_prov');
            if(empty($empr_cod_prov)){
                $empr_cod_prov='NULL';
            }
            $empr_cod_ciud = $oCon->f('empr_cod_ciud');
            if(empty($empr_cod_ciud)){
                $empr_cod_ciud='NULL';
            }
            $empr_cod_parr = $oCon->f('empr_cod_parr');
            if(empty($empr_cod_parr)){
                $empr_cod_parr='NULL';
            }

           
        }
    }
    $oCon->Free();

    //PROVINCIA
    $sql="select prov_des_prov from saeprov where prov_cod_prov=$empr_cod_prov";
    $provincia=consulta_string($sql,'prov_des_prov',$oConA,'');

    //CIUDAD
    $sql="select ciud_nom_ciud from saeciud where ciud_cod_ciud=$empr_cod_ciud";
    $ciudad=consulta_string($sql,'ciud_nom_ciud',$oConA,'');

    //PARROQUIA
    $sql="select parr_des_parr from saeparr where parr_cod_parr=$empr_cod_parr";
    $parroquia=consulta_string($sql,'parr_des_parr',$oConA,'');


   //IMAGENES
   $enlace_actual = 'https://'.$_SERVER['HTTP_HOST'];
   //CARPETA
   $ruta_dir='img_reportes/';
   if (!file_exists($ruta_dir)){
       mkdir($ruta_dir,0777,true);
   }
   $ruta_min=$enlace_actual.'/modulos/recepcion_compra/img_reportes/linea_ecuador.png';
   $linea  ='<img width="250px;"  src="'.$ruta_min.'">';

   $ruta_min=$enlace_actual.'/modulos/recepcion_compra/img_reportes/gobierno_de_todos.png';
   $gobierno_todos  ='<img width="250px;"  src="'.$ruta_min.'">';

   //varibels por empresa
   $veterinario='';
   $categoria='';
   if($ruc_empr=='1705565933001'){
    $veterinario='Carmen Graciela Arias Olalla';
    $categoria='AVES/BROILER';
   }

    //TOTAL REGISTROS

    $query = "SELECT 
    count(*) as totalreg
    from 
        saebalpc
    where 
    balpc_fec_comp::date BETWEEN '$fecha_ini' and '$fecha_fin'
    and balpc_cod_empr = $empresa
    and balpc_cod_sucu = $sucursal;";

    $total_reg=consulta_string($query,'totalreg',$oCon,0);

    $html='';

    $html.='<table style="width: 100%;"  cellspacing="0">';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td valign="middle" style="font-size:20px;text-align:left;color: #6B6565; background-color: transparent;"  colspan="12"><b>MINISTERIO DE AGRICULTURA Y GANADERÍA<br>AGENCIA DE REGULACIÓN  Y CONTROL FITO Y ZOOSANITARIO</b></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td  style="font-size:20px;color: #6B6565; background-color: transparent;"  colspan="4" align="right">'.$linea.'</td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td valign="middle" style="font-size:20px;text-align:center;"  colspan="24"><b>FORMULARIO DE INSPECCIÓN ANTE MORTEM EN MATADEROS - AVES</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px;" colspan="4"><b>A. IDENTIFICACIÓN DEL MATADERO</b></td>';

    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px;" colspan="4" ><b>1. PROVINCIA</td>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px;" colspan="4"><b>2. CANTÓN</b></td>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px;" colspan="10"><b>3. PARROQUIA</b></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px; border: 1px solid;" colspan="4" align="center">'.$provincia.'</td>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="4" align="center">'.$ciudad.'</td>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="10" align="center">'.$parroquia.'</td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';


    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px;" colspan="9" ><b>4. NOMBRE DEL MATADERO</td>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px;" colspan="10"><b>5. MÉDICO VETERINARIO OFICIAL AUTORIZADO</b></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px; border: 1px solid;" colspan="9" align="center">'.$razonSocial.'</td>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="10" align="center">'.$veterinario.'</td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px;" colspan="4"><b>B. INSPECCIÓN DE ANTEMORTEM</b></td>';


    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="7" align="center">GENERALIDADES</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="2" align="center">AVES MUERTAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="2" align="center">CARACTERÍSTICAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="3" align="center">PROBLEMAS SISTÉMICOS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="3" align="center">CARACTERÍSTICAS EXTERNAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" rowspan="2" align="center" class="verticalText">OTRA (DETALLAR)</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="4" align="center">DICTAMEN</td>';
    $html.='<td style="font-size:10px; border: 1px solid;" rowspan="2" align="center">OBSERVACIONES</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td style="font-size:10px; border: 1px solid;">FECHA</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">HORA</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">CATEGORIA</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">LUGAR DE PROCECENCIA</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. CSMI</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. LOTE</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. AVES</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. AVES<br>MUERTAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">CAUSA<br>PROBABLE</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES<br>DECAIDAS O MORIBUNDAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">TRAUMAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES CON<br>PROBLEMAS<br>RESPIRATORIOS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES CON<br>PROBLEMAS<br>NERVIOSOS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES CON<br>PROBLEMAS<br>DIGESTIVOS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES CON <br>CABEZA<br>HINCHADA</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES CON <br>PLUMAS<br>ERIZADAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">NRO. DE <br>AVES<br>CIANÓTICAS</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">MATANZA NORMAL</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">MATANZA BAJO<br>PRECAUCIONES <br>ESPECIALES</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">MATANZA <br>DE<br>EMERGENCIA</td>';
    $html.='<td style="font-size:10px; border: 1px solid;">APLAZAMIENTO<br>DE<br>MATANZA</td>';
    $html.='</tr>';

    //REGISTRO DE MOVIMIENTOS 

    $query = "SELECT 
        * 
    from 
        saebalpc
    where 
        balpc_fec_comp::date BETWEEN '$fecha_ini' and '$fecha_fin'
        and balpc_cod_empr = $empresa
        and balpc_cod_sucu = $sucursal order by balpc_fec_comp;";
        
        if ($oCon->Query($query)) {
            if ($oCon->NumFilas() > 0) {
                $i=1;
                do {
                    $balpc_num_comp = $oCon->f('balpc_num_comp');   
                    $balpc_peso_decom = $oCon->f('balpc_peso_decom');
                    $balpc_fec_comp = intval(date('d',strtotime($oCon->f('balpc_fec_comp'))));
                    $hora =   date('H:i',strtotime($oCon->f('balpc_fec_comp')));
                    $balpc_lugar_proc = strtoupper($oCon->f('balpc_lugar_proc'));
                    $balpc_lote_id = $oCon->f('emifa_cod_emifa');
                    $balpc_guia_id = $oCon->f('balpc_guia_id');
                    $balpc_prod_pedido = $oCon->f('balpc_prod_pedido');
                    $balpc_prod_muert = $oCon->f('balpc_prod_muert');
                    $total=$balpc_prod_pedido-$balpc_prod_muert;

                    $query2 = "SELECT  minv_est_minv
                                        from saeminv mi 
                                    where
                                        minv_num_comp = $balpc_num_comp  
                                        order by mi.minv_cod_tran ";
                    $minv_est_minv=consulta_string($query2,'minv_est_minv',$oConA,0);
                    if ($minv_est_minv != '0') {
                        $html.='<tr>';
                        if($i==1){
                            $html.='<td class="verticalText" rowspan="'.$total_reg.'" align="center"><b>'.$monthNameSpanish.'-'.$anio.'</b></td>';
                        }
                        $html.='<td style="font-size:10px; border: 1px solid;" align="right">'.$balpc_fec_comp.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;" align="right">'.$hora.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;">'.$categoria.'</td>';
                    
                        $html.='<td style="font-size:10px; border: 1px solid;">'.$balpc_lugar_proc.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;">'.$balpc_guia_id.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;">'.$balpc_lote_id.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;" align="right">'.$balpc_prod_pedido.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;" align="right">'.$balpc_prod_muert.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                    
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;" align="right">'.$total.'</td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='<td style="font-size:10px; border: 1px solid;"></td>';
                        $html.='</tr>';
                        $i++;
                    }
                }while ($oCon->SiguienteRegistro());
            }
        }
        $oCon->Free();




    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td  style="font-size:10px;" colspan="23"><b>C. OBSERVACIONES</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td ></td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="23">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td ></td>';
    $html.='<td style="font-size:10px; border: 1px solid;" colspan="23">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="24">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="24">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="24">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="24">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:14px;color: #6B6565; background-color: transparent;" colspan="24" align="center"><b>________________________________________________________</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="24">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:14px;color: #6B6565; background-color: transparent;" colspan="24" align="center">MÉDICO VETERINARIO OFICIAL O AUTORIZADO</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="24">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="font-size:10px;" colspan="20"></td>';
    $html.='<td style="font-size:10px;" colspan="4" align="right">'.$gobierno_todos.'</td>';
    $html.='</tr>';
    
    $html.='</table>';


    //GENERACION ARCHIVO EXCEL

    $dochtml='<!DOCTYPE html>
    <html>
    <head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <style>
        .verticalText {
        writing-mode: vertical-lr;
        transform: rotate(180deg);
        }
    </style>
    </head>
    <body>
        '.$html.'
    </body>
    </html>';
 
     header("Pragma: public");
     header("Expires: 0");
     $filename = "FORMULARIO_DE_INSPECCIÓN_ANTE_MORTEM.xls";
     header("Content-type: application/x-msdownload");
     header("Content-Disposition: attachment; filename=$filename");
     header("Pragma: no-cache");
     header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
 
     echo $dochtml;
 
     
 ?>

