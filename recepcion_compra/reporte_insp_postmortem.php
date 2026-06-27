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

//DATOS DIRECCION VALIDAICON PRO EMPRESA
$medico='';


if($ruc_empr=='1705565933001'){
    $medico='Dra. GRACIELA ARIAS';
}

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


$ruta_gob=$enlace_actual.'/modulos/recepcion_compra/img_reportes/gobierno_de_todos_2.png';
$logo_gobierno  ='<img width="200px;"  src="'.$ruta_gob.'">';

$ruta_agro=$enlace_actual.'/modulos/recepcion_compra/img_reportes/agrocalidad2.png';
$logo_agrocalidad ='<img width="200px;"  src="'.$ruta_agro.'">';

$ruta_cali=$enlace_actual.'/modulos/recepcion_compra/img_reportes/ecuador_calidad.png';
$logo_ecuador ='<img width="200px;"  src="'.$ruta_cali.'">';


//REGISTRO DE MOVIMIENTOS 

    $query = "SELECT 
    * 
    from 
    saebalpc
    where 
    balpc_fec_comp::date BETWEEN '$fecha_ini' and '$fecha_fin'
    and balpc_cod_empr = $empresa
    and balpc_cod_sucu = $sucursal order by balpc_fec_comp;";
$machos=0;
$hembras=0;
$guias='';
$total_ani_ing=0;
    if ($oCon->Query($query)) {
        if ($oCon->NumFilas() > 0) {
            $i=1;
            do {
                    
                $balpc_peso_decom = $oCon->f('balpc_peso_decom');
                $balpc_fec_comp = intval(date('d',strtotime($oCon->f('balpc_fec_comp'))));
                $hora =   date('H:i',strtotime($oCon->f('balpc_fec_comp')));
                $balpc_lugar_proc = strtoupper($oCon->f('balpc_lugar_proc'));
                $balpc_lote_id = $oCon->f('emifa_cod_emifa');
                $balpc_guia_id = $oCon->f('balpc_guia_id');
                $balpc_num_comp = $oCon->f('balpc_num_comp');

                 $query2 = "SELECT  minv_est_minv
                                        from saeminv mi 
                                    where
                                        minv_num_comp = $balpc_num_comp  
                                        order by mi.minv_cod_tran ";
                    $minv_est_minv=consulta_string($query2,'minv_est_minv',$oConA,0);
                    if ($minv_est_minv != '0') {

                        if(!empty($balpc_guia_id)){
                            $guias.=$balpc_guia_id.' ';
                        }


                        $balpc_prod_pedido = intval($oCon->f('balpc_prod_pedido'));
                        $total_ani_ing+=$balpc_prod_pedido;
                        //VALIDAICON NUMERO PAR 
                        if (($balpc_prod_pedido % 2) == 0){
                            $machos += $balpc_prod_pedido/2;
                            $hembras+=$balpc_prod_pedido/2;
                        }
                        else{
                            $balpc_prod_pedido+=1;
                            $machos += $balpc_prod_pedido/2;
                            $hembras+=($balpc_prod_pedido/2)-1;
                        }
                        $balpc_prod_muert = $oCon->f('balpc_prod_muert');
                        $total=$balpc_prod_pedido-$balpc_prod_muert;
                    }

            }while ($oCon->SiguienteRegistro());
        }
    }
    $oCon->Free();



    $html='';

///CAMBIAR TAMAÑO A 10PX 

    $html.='<table style="font-size:10px;width: 100%;"  cellspacing="0" align="left">';

    $html.='<tr>';
    $html.='<td colspan="19">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  colspan="5" >'.$logo_agrocalidad.'</td>';
    $html.='<td align="center" style="font-size:25px;" colspan="9" height="100" ><b>MINISTERIO DE AGRICULTURA Y GANADERIA<br>AGENCIA DE REGULACIÓN Y CONTROL FITO Y ZOOSANITARIO - AGROCALIDAD</b></td>';
    $html.='<td  colspan="5" >'.$logo_ecuador.'</td>';
    $html.='</tr>';
    
    $html.='<tr>';
    $html.='<td  style="font-size:25px;text-align:center" colspan="19" height="50"><b>FORMULARIO DE INSPECCIÓN POST-MORTEM: BOVINOS, PORCINOS, OVINOS/CAPRINOS/CAMÉLIDOS, CUYES, CONEJOS Y AVES</b></td>';
    $html.='</tr>';
    
    $html.='<tr>';
    $html.='<td style="background:#ffff66;border:1px solid;" colspan="19" align="center"><b>A. IDENTIFICACIÓN DEL MATADERO</b></td>';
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
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td align="right">1. Provincia:</td>';
    $html.='<td style="border:1px solid;" colspan="3" align="center">'.$provincia.'</td>';
    $html.='<td align="right" colspan="2">2. Nombre del Matadero:</td>';
    $html.='<td style="border:1px solid;" align="center" colspan="4">'.$razonSocial.'</td>';
    $html.='<td colspan="3">3. Médicos Veterinario Oficial o autorizado:</td>';
    $html.='<td style="border:1px solid;" align="center" colspan="3">'.$medico.'</td>';
    $html.='<td align="right" >4. Fecha:</td>';
    $html.='<td style="border:1px solid;" align="center" colspan="2">'.$fecha_ini.'</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';

    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;"></td>';
    $html.='<td style="border-bottom:1px solid;border-right:1px solid;"></td>';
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
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="background:#c9c9c9;"align="center" rowspan="18" class="verticalText"><b>AVES</b></td>';
    $html.='<td align="right">Nro. de CSMI:</td>';
    $html.='<td style="border:1px solid;" colspan="2" >'.$guias.'</td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td align="right">Nro. de Hembras:</td>';
    $html.='<td style="border:1px solid;"  align="center">50,00%</td>';
    $html.='<td align="right" colspan="2">Etapa Productiva:</td>';
    $html.='<td style="border-bottom:1px solid;"  >DE FAENA</td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;border-right:1px solid;"  ></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td align="right" colspan="2">No. Total de animales:</td>';
    $html.='<td style="border:1px solid;"  align="center">'.$total_ani_ing.'</td>';
    $html.='<td></td>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;" align="center">'.$hembras.'</td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td align="right">Hora:</td>';
    $html.='<td style="border:1px solid;" colspan="2" align="center">'.$hora.'</td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td align="right">Nro. de Machos:</td>';
    $html.='<td style="border:1px solid;"  align="center">50,00%</td>';
    $html.='<td align="right" colspan="2">Etapa Productiva:</td>';
    $html.='<td style="border-bottom:1px solid;"  >DE FAENA</td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;"  ></td>';
    $html.='<td style="border-bottom:1px solid;border-right:1px solid;"  ></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;" align="center">'.$machos.'</td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td></td>';
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="background:#f4b183;border:1px solid;" colspan="18" align="center"><b>B 5. HALLAZGOS DIAGNOSTICADOS AL EXAMEN POST MORTEM AVES</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center"><b>RETIRO TOTAL</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" align="center" colspan="9"><b>DEL ESTADO GENERAL DEL AVE</b></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="9"><b>DEL MANEJO AL FAENAMIENTO</b></td>';
    $html.='<td></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2">CAQUEXIA</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2">CIANOSIS</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2">ASCITIS</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2">LESIONES SUPURATIVAS</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="1">HÍGADO GRASO</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4">DESGARROS CON ABERTURA DE CAVIDAD</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="5">MAL SANGRADO</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2">&nbsp;</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="2"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="1"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="5"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center"><b>BREVE DESCRIPCIÓN DEL ESTADO DE LOS NÓDULOS  LINFÁTICOS</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center">Normales</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center"><b>RETIRO PARCIAL</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="18" align="center">DEL ESTADO GENERAL DEL AVE</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4">CONTUSIÓN DE PIERNA</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4">CONTUSIÓN DE ALA</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="3">ABCESO</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="3">HEMATOMA</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4">OTRO: PATAS CON PODODERMATITIS</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4">&nbsp;</td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="3"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="3"></td>';
    $html.='<td style="border-right:1px solid;border-bottom:1px solid;" align="center" colspan="4"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td>&nbsp;</td>';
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
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="background:#8faadc;border:1px solid;" colspan="19" align="center"><b>C. MEDICO VETERINARIO OFICIAL O AUTORIZADO, AUXILIAR DE INSPECCIÓN</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td>&nbsp;</td>';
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
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td align="right">Examen Visual:</td>';
    $html.='<td style="border:1px solid;" align="center"></td>';
    $html.='<td align="right">Palpación:</td>';
    $html.='<td style="border:1px solid;" align="center"></td>';
    $html.='<td align="right">Incisión:</td>';
    $html.='<td style="border:1px solid;" align="center"></td>';
    $html.='<td align="right" colspan="2">Descripción del proceso:</td>';
    $html.='<td style="border-bottom:1px solid;border-right:1px solid;"  colspan="11"></td>';    
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td>&nbsp;</td>';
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
    $html.='<td style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td align="right">Toma de muestra:</td>';
    $html.='<td style="border:1px solid;" align="center"></td>';
    $html.='<td align="right" colspan="3">Órgano o tejido que se tomó la muestra:</td>';
    $html.='<td style="border:1px solid;" align="center"></td>';
    $html.='<td align="right" colspan="2"></td>';
    $html.='<td style="border-bottom:1px solid;border-right:1px solid;"  colspan="11"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td colspan="19" style="border-right:1px solid;">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td colspan="19" style="border-right:1px solid;">Actividades realizadas por el Médico Veterinario Oficial o autorizado o por el Auxiliar de Inspección durante la inspección post-mortem en aves.</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="background:#a9d18e;border:1px solid;" colspan="19" align="center"><b>D. OBSERVACIONES:</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="19" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="19" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="19" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-left:1px solid;border-right:1px solid;border-bottom:1px solid;" colspan="19" align="center">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  style="border-top:1px solid;border-right:1px solid;" colspan="19" height="80">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td   colspan="19" align="center" style="border-right:1px solid;">____________________________________________</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  colspan="19" align="center" style="border-right:1px solid;">AGENCIA DE REGULACION Y CONTROL FITO Y ZOOSANITARIO -  AGROCALIDAD</td>';
    $html.='</tr>';
    $html.='<tr>';
    $html.='<td  colspan="19" align="center" style="border-right:1px solid;"></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td colspan="14" height="150">GOBIERNO DE <b>LA REPUBLICA DEL ECUADOR</b></td>';
    $html.='<td  style="border-right:1px solid;" colspan="5"   align="right" >'.$logo_gobierno.'</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  colspan="19" align="center" style="border-bottom:1px solid; border-right:1px solid;" ></td>';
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
     $filename = "FORMULARIO_DE_INSPECCIÓN_POST_MORTEM.xls";
     header("Content-type: application/x-msdownload");
     header("Content-Disposition: attachment; filename=$filename");
     header("Pragma: no-cache");
     header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

    echo $dochtml;
?>

