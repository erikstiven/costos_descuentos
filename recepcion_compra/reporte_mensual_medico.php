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

    

    
//Utilizo este código para obtener la URL completa:

$enlace_actual = 'https://'.$_SERVER['HTTP_HOST'];



    $anio_reporte = date('Y', strtotime($fecha_ini));
    $mes_reporte = strtoupper(nomb_mes(date('m', strtotime($fecha_ini))));
    $rango_reporte= date('d-m-Y', strtotime($fecha_ini)).' al '.date('d-m-Y', strtotime($fecha_fin));;
    //ELABORADO POR - NOMBRE DE USUAIRO QUE IMPRIME

    $sqlu="select CONCAT(usuario_nombre, ' ', usuario_apellido) as nombre from comercial.usuario where usuario_id= $usuario_web";
    $nombre_usuario=consulta_string($sqlu,'nombre', $oCon, '');

    //DATOS DE LA EMPRESA
    $sql = "select empr_web_color, empr_cod_pais,empr_cm1_empr, empr_rimp_sn, empr_nom_empr, empr_ruc_empr , empr_dir_empr, empr_conta_sn, empr_num_resu, empr_path_logo, empr_img_rep, empr_iva_empr,empr_tel_resp, empr_ac1_empr, empr_ac2_empr, empr_mai_empr, empr_tip_empr
                                            from saeempr where empr_cod_empr = $empresa ";


    if ($oCon->Query($sql)) {
        if ($oCon->NumFilas() > 0) {
            $razonSocial = trim($oCon->f('empr_nom_empr'));
            $ruc_empr = $oCon->f('empr_ruc_empr');
            $dirMatriz = trim($oCon->f('empr_dir_empr'));
            $empr_path_logo = $oCon->f('empr_img_rep');
            $tel_empresa = $oCon->f('empr_tel_resp');
            $empr_mai_empr = $oCon->f('empr_mai_empr');
            if ($oCon->f('empr_conta_sn') == 'S')
                $empr_conta_sn = 'SI';
            else
                $empr_conta_sn = 'NO';
            $empr_web_color = $oCon->f('empr_web_color');
            $empr_rimp_sn = $oCon->f('empr_rimp_sn');
            $empr_num_resu = $oCon->f('empr_num_resu');
            $empr_iva_empr = $oCon->f('empr_iva_empr');
            $empr_ac1_empr = $oCon->f('empr_ac1_empr');
            $empr_ac2_empr = $oCon->f('empr_ac2_empr');
            $empr_cm1_empr = $oCon->f('empr_cm1_empr');
            $empr_cod_pais = $oCon->f('empr_cod_pais');
            $empr_tip_empr = $oCon->f('empr_tip_empr');
        }
    }
    $oCon->Free();

    //DATOS DIRECCION VALIDACION PRO EMPRESA
    $medico='';
    $especie='';
    $codigo_registro='17-058';

    if($ruc_empr=='1705565933001'){
        $medico='Dra. GRACIELA ARIAS';
        $especie='AVES/BROILER';
        $codigo_registro='';
    }

    //CARPETA
    $ruta_dir='img_reportes/';
    if (!file_exists($ruta_dir)){
        mkdir($ruta_dir,0777,true);
    }
    //IMAGENES
    $ruta_min=$enlace_actual.'/modulos/recepcion_compra/img_reportes/agricultura_ganaderia.png';
    $logo_ministerio  ='<img width="250px;"  src="'.$ruta_min.'">';
   
    $ruta_agro=$enlace_actual.'/modulos/recepcion_compra/img_reportes/agrocalidad.png';
    $logo_agrocalidad ='<img width="250px;"  src="'.$ruta_agro.'">';

    $html='';

    $html.='<table style="width: 100%; border: black 1px solid;"  cellspacing="0"';
    $html.='<tr >';
    $html.='<td  align="center"  colspan="3" height="200">'.$logo_ministerio.'</td>';
    $html.='<td valign="middle" style="font-size:40px;text-align:center" colspan="31" height="200"><b>FORMULARIO RESUMEN MENSUAL - MÉDICO VETERINARIO OFICIAL O AUTORIZADO</b></td>';
    $html.='<td  align="center" colspan="10" height="200">'.$logo_agrocalidad.'</td>';
    $html.='</tr>';
    //$html.='</table>';

    //$html.='<table style="width: 200%; border: black 1px solid;"  cellspacing="0"';
    $html.='<tr>';
    $html.='<td align="left"  style="border-top: black 1px  solid;" colspan="44"><b>Fecha de aprobación:</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  style="border-top: black 1px  solid;"  colspan="44">&nbsp;</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  style="font-size:12px;" colspan="3"><b>CÓDIGO DE REGISTRO DEL CENTRO</b></td>';
    $html.='<td  style="background:#fcd5b4;font-size:12px;" colspan="8"><b>'.$codigo_registro.'</b></td>';
    $html.='<td  style="font-size:25px;" align="center" colspan="6"><b>MES DE REPORTE</b></td>';
    $html.='<td  style="font-size:25px;" align="center" colspan="7"><b>AÑO DE REPORTE</b></td>';
    $html.='<td  rowspan="4" valign="middle" style="font-size:12px;" colspan="20"><b>TODA LA INFORMACIÓN CONTENIDA EN ESTE FORMULARIO ES COMPLETA RESPONSABILIDAD DE QUIEN LO REMITE POR MEDIO ELECTRÓNICO AL 
    ÓRGANO DESCONCENTRADO DE LA AGENCIA DE<br>REGULACIÓN Y CONTROL FITO Y ZOOSANITARIO - AGROCALIDAD</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  style="font-size:12px;" colspan="3"><b>NOMBRE DEL CENTRO DE FAENAMIENTO</b></td>';
    $html.='<td  style="background:#b7dee8;font-size:12px;" colspan="8">'.$razonSocial.'</td>';
    $html.='<td  align="center"  rowspan="3" style="font-size:40px;" colspan="6"><b>'.$mes_reporte.'</b></td>';
    $html.='<td   align="center"  rowspan="3" style="font-size:40px;" colspan="7"><b>'.$anio_reporte.'</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  style="font-size:12px;" colspan="3"><b>RANGO DE CORTE DE LA INFORMACION</b></td>';
    $html.='<td  style="background:#dce6f1;font-size:12px;"colspan="8" ><b>'.$rango_reporte.'</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td  style="font-size:12px;" colspan="3"><b>REPORTE ELABORADO POR</b></td>';
    $html.='<td  style="background:#eeece1;font-size:12px;" colspan="8" ><b>'.$nombre_usuario.'</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td    colspan="44">&nbsp;</td>';
    $html.='</tr>';

    //$html.='</table>';

    //$html.='<table style="font-size:10px; width: 200%; border: black 1px solid;"  cellspacing="0"';
    
    $html.='<tr>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" colspan="5"><b>INFORMACIÓN GENERAL</b></td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" rowspan="3">MACHOS<br>(Nro.)</td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" rowspan="3">HEMBRAS<br>(Nro.)</td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" rowspan="3">TOTAL<br>ANIMALES<br>INGRESADOS</td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" colspan="5"><b>DICTAMEN</b></td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" colspan="11"><b>HALLAZGOS ANTE Y POST - MORTEM</b></td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" colspan="8"><b>CARACTERÍSTICAS DE LA CARNE</b></td>';
    $html.='<td style="border-right:black 1px solid; border-top: black 1px  solid;" align="center" colspan="6"><b>ELIMINACIÓN DE ÓRGANOS DECOMISADOS</b></td>';
    $html.='<td  style="border-top: black 1px  solid;" align="center" colspan="6"><b>ELIMINACIÓN DE LA CARNE DECOMISADA</b></td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2" >FECHA DEL DÍA</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2" >DÍA DEL MES</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2" >TIPO DE FAENA</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2" >NOMBRE DEL MÉDICO VETERINARIO OFICIAL AUTORIZADO<br>RESPONSABLE EN ESE DÍA</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2" >ESPECIE FAENADA</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">MUERTES<br>PREVIO AL<br>ARRIBO(Nro.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">MATANZA<br>NORMAL(Nro.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">MATANZA BAJO<br>PRECAUCIONES<br>ESPECIALES<br>(Nro.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">MATANZA DE<br>EMERGENCIA<br>(Nro.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">APLAZAMIENTO DE<br>MATANZA<br>(Nro.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" colspan="11">NÚMERO DE ANIMALES POR PATOLOGÍAS ENCONTRADA</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">Nro. TOTAL DE CANALES</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid; background:#b1a0c7;" align="center" colspan="2"> CANALES APROBADAS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid; background:#da9694;" align="center" colspan="2" >CANALES DECOMISO TOTAL</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid; background:#8db4e2;" align="center" colspan="3" >CANALES DECOMISO PARCIAL</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">INCINERACIÓN<br>(Kg.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">LUGAR</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">RENDERIZACIÓN<br>(Kg.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">LUGAR</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">DESCOMPOSICIÓN<br>CONTROLADA(Kg.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">LUGAR</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">INCINERACIÓN<br>(Kg.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">LUGAR</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">RENDERIZACIÓN<br>(Kg.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">LUGAR</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">DESCOMPOSICIÓN<br>CONTROLADA(Kg.)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="2">LUGAR</td>';
    $html.='</tr>';

    $html.='<tr>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >AFECCIONES<br>RESPIRATORIOS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >AFECCIONES<br>NERVIOSAS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >AFECCIONES<br>DIGESTIVAS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >CABEZA HINCHADA</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >PLUMAS ERIZADAS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >COLIBACILOSIS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >PODODERMATITIS</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >LESIONES<br>DE PIEL</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >MAL SANGRADO</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >CONTUSIONES DE<br>EXTREMIDADES</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >ROTURA DE<br>EXTREMIDADES</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Nro. Total</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Peso total(kg)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Nro. Total</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Peso total(kg)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Nro. total mensual</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Peso total aprobado(kg)</td>';
    $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >Peso total decomisado(kg)</td>';

    $html.='</tr>';

  
    
    //SEPARACION DE DIAS EN BASE AL RANGO DE FECHAS

    $fecha_inicial = new DateTime($fecha_ini);
    $fecha_final = new DateTime($fecha_fin);
    // Necesitamos modificar la fecha final en 1 día para que aparezca en el bucle
    $fecha_final = $fecha_final ->modify('+1 day');

    $intervalo = DateInterval::createFromDateString('1 day');
    $periodo = new DatePeriod($fecha_inicial , $intervalo, $fecha_final);

   
     //CONTROL DE REGISTROS
     $existe_insert='N';
     $num=1;
     //varibles totales
     $total_machos=0;
     $total_hembras=0;
     $total_ani_ing=0;
     $total_ani_muert=0;
     $total_ani_proc=0;

     //CONTEO DE DIAS
    $num_filas=0;
     foreach ($periodo as $dt) {
        $num_filas++;
     }

     $fila=1;
    foreach ($periodo as $dt) {

        $fecha=$dt->format("Y-m-d");
        $dia=$dt->format("w");
        $dia_num=intval($dt->format("d"));

        switch($dia){
            case 0:
                $dia='DOMINGO';
            break;    
            case 1:
                $dia='LUNES';
            break;
            case 2:
                $dia='MARTES';
            break;
            case 3:
                $dia='MIÉRCOLES';
            break;
            case 4:
                $dia='JUEVES';
            break;
            case 5:
                $dia='VIERNES';
            break;
            case 6:
                $dia='SÁBADO';
            break;
        }
        

    //VARIABLES POR DIA
    $sub_machos=0;
    $sub_hembras=0;
    $sub_balpc_prod_pedido=0;
    $sub_balpc_prod_muert=0;
    $sub_balpc_prod_proces=0;


    ///CONSULTA LOS MOVIMIENTOS REALIZADOS CON BALANZA
    

        $query = "SELECT 
        * 
        from 
        saebalpc
        where 
        balpc_fec_comp::date ='$fecha'
        and balpc_cod_empr = $empresa
        and balpc_cod_sucu = $sucursal order by balpc_fec_comp;";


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


            //NUMERO DE POLLOS PROCESADOS SE DIVIDE MITAD MACHOS MITAD HEMBRAS
            $balpc_prod_procesa = intval($oCon->f('balpc_prod_procesa'));
           

            $balpc_prod_pedido = intval($oCon->f('balpc_prod_pedido'));
            $sub_balpc_prod_pedido+=$balpc_prod_pedido;
            $total_ani_ing+=$balpc_prod_pedido;

            $balpc_prod_muert = intval($oCon->f('balpc_prod_muert'));
            
            $total_ani_muert += $balpc_prod_muert;
            $sub_balpc_prod_muert+=$balpc_prod_muert;


            $sub_balpc_prod_proces+=$balpc_prod_pedido-$balpc_prod_muert;
            $total_ani_proc += $balpc_prod_procesa;
            //VALIDAICON NUMERO PAR 
            if (($balpc_prod_pedido % 2) == 0){
                $machos = $balpc_prod_pedido/2;
                $hembras=$balpc_prod_pedido/2;
            }
            else{
                $balpc_prod_pedido+=1;
                $machos = $balpc_prod_pedido/2;
                $hembras=($balpc_prod_pedido/2)-1;
            }
            $sub_machos+=$machos;
            $total_machos += $machos;

            
            $total_hembras+=$hembras;
            $sub_hembras+=$hembras;


        
            $existe_insert='S'; 
        }
     
            }while ($oCon->SiguienteRegistro());

            if($existe_insert='S'){

                $html.='<tr>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$dia_num.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$dia.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">FAENA NORMAL</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$medico.'</td>';
                if($fila==1){
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="'.$num_filas.'">'.$especie.'</td>';
                }
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_machos.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_hembras.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_balpc_prod_pedido.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_balpc_prod_muert.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_balpc_prod_proces.'</td>';
                
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_balpc_prod_pedido.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$sub_balpc_prod_pedido.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.($sub_balpc_prod_pedido*2.5).'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
    
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;" align="center"></td>';
                $html.='</tr>';

            }
        }
        else{

            $html.='<tr>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$dia_num.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$dia.'</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">SIN FAENA</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                if($fila==1){
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" rowspan="'.$num_filas.'">'.$especie.'</td>';
                }
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
    
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
    
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
                $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">0</td>';
                $html.='<td style="border-top:black 1px solid;" align="center"></td>';
                $html.='</tr>';


        }
    }
    $oCon->Free();
    $fila++;
    }//CIERRE FOR

    if($existe_insert=='S'){
        $html.='<tr>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" colspan="4">TOTAL</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center" >'.$especie.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_machos.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_hembras.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_ani_ing.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_ani_muert.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_ani_proc.'</td>';
            

            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';

            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_ani_ing.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.$total_ani_ing.'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center">'.($total_ani_ing*2.5).'</td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';


            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';

            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;border-right:black 1px solid;" align="center"></td>';
            $html.='<td style="border-top:black 1px solid;" align="center"></td>';
            $html.='</tr>';
    }

    $html.='</table>';
    if($existe_insert=='N'){
        $html='<span><font color="red">NO SE ENCONTRARON REGISTROS EN LAS FECHAS SELECCIONADAS</font></span>';
    }
  
    //GENERACION ARCHIVO EXCEL

  
$dochtml='<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
</head>
<body>
    '.$html.'
</body>
</html>';

    header("Pragma: public");
    header("Expires: 0");
    $filename = "FORMULARIO_RESUMEN_MENSUAL_MÉDICO_VETERINARIO.xls";
    header("Content-type: application/x-msdownload");
    header("Content-Disposition: attachment; filename=$filename");
    header("Pragma: no-cache");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

    echo $dochtml;

    
?>