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
    $ruta_min='img_reportes/republica_ecuador.png';
    $logo_ecuador  ='<img width="180px;"  src="'.$ruta_min.'">';

    $ruta_gob='img_reportes/gobierno_encuentro.png';
    $logo_gobierno  ='<img width="225px;"  src="'.$ruta_gob.'">';

    $ruta_cuad='img_reportes/cuadro.png';
    $logo_cuadro  ='<img width="19px;"  src="'.$ruta_cuad.'">';

    //DATOS DIRECCION VALIDAICON PRO EMPRESA
    $recinto='';
    $especie_animal='';
    $producto='';
    $cantidad='';

    if($ruc_empr=='1705565933001'){
        $recinto='OTON DE VELEZ';
        $especie_animal='AVES/BROILER';
        $producto='CANALES';
        $cantidad='';
    }


    ///CONSULTA LOS MOVIMIENTOS REALIZADOS CON BALANZA
    
    
    $query = "SELECT 
                balpc_peso_decom, balpc_num_comp
            from 
                saebalpc
            where 
                balpc_fec_comp::date BETWEEN '$fecha_ini' and '$fecha_fin'
                and balpc_cod_empr = $empresa
                and balpc_cod_sucu = $sucursal;";
    $peso_decomisado=0;
    if ($oCon->Query($query)) {
        if ($oCon->NumFilas() > 0) {
            do {
                $balpc_num_comp = $oCon->f('balpc_num_comp');   
            $query2 = "SELECT  minv_est_minv
                                        from saeminv mi 
                                    where
                                        minv_num_comp = $balpc_num_comp  
                                        order by mi.minv_cod_tran ";
                    $minv_est_minv=consulta_string($query2,'minv_est_minv',$oConA,0);
                    if ($minv_est_minv != '0') { 
                        $balpc_peso_decom = $oCon->f('balpc_peso_decom');
                        if(empty($balpc_peso_decom)){
                            $balpc_peso_decom=0;
                        } 
                        $peso_decomisado+=$balpc_peso_decom;
                    }

            }while ($oCon->SiguienteRegistro());
        }
    }
    $oCon->Free();

    $html='';

   

    $html.='<div style="text-align:center; font-size:22px;width:100%;margin-top:100px;">';
    $html.='<b>ACTA DE DECOMISO DE PRODUCTOS Y<br>SUBPRODUCTOS CÁRNICOS NO PROCESADOS</b>';
    $html.='</div>';

    $html.='<div style="text-align:center; font-size:15px;width:95%;margin-top:50px;">';
    $html.='<p align="right"><b>Acta Nro...........................</b></p>
    <p align="left">
    En operativo relizado en la provincia de ...................'.$provincia.' ......................................................, cantón<br>
    ................'.$ciudad.'..................., parroquia ................'.$parroquia.'................., sector o recinto denominado<br>
    .................'.$recinto.'..................; a los................días del mes de......................del año......................,
    siendo las..............., se ejecutó el '.$logo_cuadro.'Operativo, '.$logo_cuadro.'Inspección, realizado en '.$logo_cuadro.'Carretera, '.$logo_cuadro.'Matadero, '.$logo_cuadro.'
    <br>Matadero Clandestino, '.$logo_cuadro.'Planta de depresado, '.$logo_cuadro.'Cámara Frigorífica. En el mismo que el '.$logo_cuadro.'Propietario, '.$logo_cuadro.'Representante legal,
    '.$logo_cuadro.'Administrador, '.$logo_cuadro.'Transportista; Sr/Sra................................................................, con Nro. de C.I....................................,
    persona objeto del control, se encontró la siguiente irregularidad:......<br>
    ...........................................................................................................................................................................<br>
    ...........................................................................................................................................................................<br>
    En virtud de infringir la Normativa: ....................................................................................................................<br>
    ...........................................................................................................................................................................<br>
    .........................................................................................................................................................................se<br>
    procede con el decomiso de: '.$logo_cuadro.'Productos Cárnicos, '.$logo_cuadro.'Subproductos cárnicos, no procesados.
    </p>
    </div>
    <p align="left" >
    <b>Detalle de los productos o subproductos decomisados</b>
    </p>
    <table style="width: 90%;"  cellspacing="0" align="left">
    <tr>
    <td style="width:20%; border-top:0.7px solid;border-right:0.7px solid;border-left:0.7px solid;" align="center" ><b>ESPECIE ANIMAL</b></td>
    <td style="width:20%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>PRODUCTO</b></td>
    <td style="width:19%; border-top:0.7px solid;border-right:0.7px solid;"align="center" ><b>SUB.PRODUCTO</b></td>
    <td style="width:11%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>CANTIDAD</b></td>
    <td style="width:18%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>OBSERVACIONES</b></td>
    <td style="width:12%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>DESTINO</b></td>
    </tr>
    <tr>
    <td style="width:20%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;border-left:0.7px solid;" align="center">'.$especie_animal.'</td>
    <td style="width:20%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;" align="center">'.$producto.'</td>
    <td style="width:19%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;"></td>
    <td style="width:11%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;" align="center">'.$peso_decomisado.'</td>
    <td style="width:18%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;"></td>
    <td style="width:12%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;" ></td>
    </tr>
    </table>
    <p align="left" >
    <b>Para constancia de lo actuado a continuación constan los testigos de la actividad de control:</b>
    </p>
    <table style="width: 90%;"  cellspacing="0" align="left">
    <tr>
    <td style="width:18%; border-top:0.7px solid;border-right:0.7px solid;border-left:0.7px solid;" align="center" ><b>NOMBRE</b></td>
    <td style="width:18%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>INSTITUCIÓN</b></td>
    <td style="width:18%; border-top:0.7px solid;border-right:0.7px solid;"align="center" ><b>CARGO</b></td>
    <td style="width:20%; border-top:0.7px solid;border-right:0.7px solid;" align="center"><b>PLACA VEHÍCULO</b></td>
    <td style="width:13%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>Nro. C.I.</b></td>
    <td style="width:13%; border-top:0.7px solid;border-right:0.7px solid;" align="center" ><b>FIRMA</b></td>
    </tr>
    <tr>
    <td style="width:18%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;border-left:0.7px solid;">&nbsp;</td>
    <td style="width:18%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;"></td>
    <td style="width:18%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;"></td>
    <td style="width:20%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;" align="center"></td>
    <td style="width:13%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;"></td>
    <td style="width:13%; border-bottom:0.7px solid; border-top:0.7px solid;border-right:0.7px solid;" ></td>
    </tr>
    </table>';


    $page='<page backimgw="100%" backtop="7mm" backbottom="7mm" backleft="7mm" backright="7mm" style="width:100%; ">
    <page_header style="width:100%;">';
    $page.='<table style="width: 100%;"  cellspacing="0" align="center">';
    $page.='<tr >';
    $page.='<td  align="left"   width="100">'.$logo_ecuador.'</td>';
    $page.='<td  align="right" style="font-size:18px;color:#20294a;" width="550"><b>Agencia de Regulación y Control<br>Fito y Zoosanitario</b></td>';
    $page.='</tr>';
    $page.='</table>';
    $page.='</page_header>
    
    <page_footer>
    <table style="width: 100%;"  cellspacing="0" align="right">
    <tr>
    <td  align="right" >'.$logo_gobierno.'</td>
    </tr>
    </table>
    </page_footer>
    '.$html.'
    </page>';


    $html2pdf = new HTML2PDF('P', 'A4', 'es');
    $html2pdf->WriteHTML($page);
    $html2pdf->Output('acta_productos_carnicos.pdf', '');

    
?>

