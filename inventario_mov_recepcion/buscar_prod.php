<?
include_once('../../Include/config.inc.php');
include_once(path(DIR_INCLUDE) . 'conexiones/db_conexion.php');
include_once(path(DIR_INCLUDE) . 'comun.lib.php');

if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>

	<!--CSS-->
	<link rel="stylesheet" type="text/css" href="<?=$_COOKIE["JIREH_INCLUDE"]?>css/bootstrap-3.3.7-dist/css/bootstrap.min.css" media="screen" />
	<link type="text/css" href="css/style.css" rel="stylesheet">
	</link>
	<link type="text/css" href="css/style.css" rel="stylesheet">
	</link>
	<link rel="stylesheet" href="media/css/bootstrap.css">
	<link rel="stylesheet" href="media/css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="media/font-awesome/css/font-awesome.css">

	<!--Javascript-->
	<script type="text/javascript" src="js/jquery.min.js"></script>
	<script type="text/javascript" src="js/jquery.js"></script>
	<script src="media/js/jquery-1.10.2.js"></script>
	<script src="media/js/jquery.dataTables.min.js"></script>
	<script src="media/js/dataTables.bootstrap.min.js"></script>
	<script src="media/js/bootstrap.js"></script>
	<script type="text/javascript" language="javascript" src="<?=$_COOKIE["JIREH_INCLUDE"]?>css/bootstrap-3.3.7-dist/js/bootstrap.min.js"></script>

	<link rel="stylesheet" type="text/css" href="<?=$_COOKIE["JIREH_INCLUDE"]?>css/general.css">
	<link href="<?=$_COOKIE["JIREH_INCLUDE"]?>Clases/Formulario/Css/Formulario.css" rel="stylesheet" type="text/css" />
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

	<link rel="stylesheet" type="text/css" href="<?=$_COOKIE["JIREH_INCLUDE"]?>css/general.css">
	<link href="<?=$_COOKIE["JIREH_INCLUDE"]?>Clases/Formulario/Css/Formulario.css" rel="stylesheet" type="text/css" />
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<title>LISTA DE PRODUCTOS</title>
	<style type="text/css">
		<!--
		.Estilo1 {
			font-size: 12px;
			font-family: Georgia, "Times New Roman", Times, serif;
			color: #000000;
		}
		-->
	</style>

	<script>
		function datos(a, b, c, d, e, lote, serie) {
			if(lote == "S"){
				window.opener.document.getElementById('lote_lbl').style.display = 'block'
				window.opener.document.getElementById('felaboracion_lbl').style.display = 'block'
				window.opener.document.getElementById('felaboracion_cad').style.display = 'block'

				window.opener.document.form1.lote.style.display = 'block';
				window.opener.document.form1.fecha_ela.style.display = 'block';
				window.opener.document.form1.fecha_cad.style.display = 'block';
			}else{
				window.opener.document.getElementById('lote_lbl').style.display = 'none'
				window.opener.document.getElementById('felaboracion_lbl').style.display = 'none'
				window.opener.document.getElementById('felaboracion_cad').style.display = 'none'

				window.opener.document.form1.lote.style.display = 'none';
				window.opener.document.form1.fecha_ela.style.display = 'none';
				window.opener.document.form1.fecha_cad.style.display = 'none';
			}

			if(serie == "S"){
				window.opener.document.getElementById('serie_lbl').style.display = 'block' 
				window.opener.document.form1.serie.style.display = 'block';
			}else{
				window.opener.document.getElementById('serie_lbl').style.display = 'none' 
				window.opener.document.form1.serie.style.display = 'none';
			}

			window.opener.document.form1.codigo_producto.value = a;
			window.opener.document.form1.producto.value = b;
			window.opener.document.form1.cuenta_inv.value = c;
			window.opener.document.form1.cuenta_iva.value = d;
			window.opener.document.form1.iva.value = e;
			close();
		}
	</script>
</head>

<body>

	<?
	if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}

	$oIfx = new Dbo;
	$oIfx->DSN = $DSN_Ifx;
	$oIfx->Conectar();

	$oIfxA = new Dbo;
	$oIfxA->DSN = $DSN_Ifx;
	$oIfxA->Conectar();

	$idempresa =  $_SESSION['U_EMPRESA'];
	$sucursal =  $_GET['sucursal'];
	$prod_nom = $_GET['producto'];
	$codigo_nom = $_GET['codigo'];
	$opcion = $_GET['opcion'];
	$bodega = $_GET['bodega'];

	//  LECTURA SUCIA
	//////////////

	/*
	if ($opcion == 1) {
		// producto
		$sql_tmp = " and p.prod_nom_prod like upper('%$prod_nom%') ";
	} elseif ($opcion == 2) {
		// codigo
		$sql_tmp = " and p.prod_cod_prod like upper('%$codigo_nom%') ";
	}
	*/

	/*
	$sql = "select un.unid_nom_unid, tp.tpro_des_tpro, b.bode_nom_bode, pr.prbo_cod_prod, p.prod_nom_prod, pr.prbo_dis_prod, pr.prbo_cta_inv, pr.prbo_cta_ideb,
                        pr.prbo_uco_prod, pr.prbo_iva_porc, prod_lot_sino, prod_ser_prod
                        from saeprbo pr, saeprod p, saebode b, saetpro tp, saeunid un
                        where
                        p.prod_cod_prod     = pr.prbo_cod_prod and
                        pr.prbo_cod_bode     = b.bode_cod_bode and
                        tp.tpro_cod_tpro     = p.prod_cod_tpro and
                        un.unid_cod_unid     = pr.prbo_cod_unid and
                        p.prod_cod_empr     = $idempresa and
                        p.prod_cod_sucu     = $sucursal and
                        pr.prbo_cod_empr    = $idempresa and
                        pr.prbo_cod_bode    = '$bodega'
                        $sql_tmp order by  2 limit 50";
						*/

	$sql = "select *from sp_obtener_todos_productos($idempresa , $sucursal,$bodega,500,'$prod_nom');";
	//   echo $sql;
	?>
</body>
<div id="contenido">
	<?
	$cont = 1;
	echo '<div style="text-align: center">
		<h4>
			LISTA DE PRODUCTOS
		</h4>
	</div>
	<div style="margin: 10px !important;">';
	echo '<table id="tbproductos" class="table table-condensed table-responsive"><thead>';
	echo '<tr>
				<th class="fecha_letra">No-</th>
				<th class="fecha_letra" align="center">Bodega</th>
				<th class="fecha_letra" align="center">Codigo</th>
				<th class="fecha_letra" align="center">Producto</th>
				<th class="fecha_letra" align="center">Referencia</th>
				<th class="fecha_letra" align="center">Tipo</th>
				<th class="fecha_letra" align="center">Unidad Medida</th>
				<th class="fecha_letra" align="center">lotes</th>
				<th class="fecha_letra" align="center">Series</th>
				<th class="fecha_letra" align="center">Stock</th> 
		  </tr>
		  </thead>
          <tbody>';

	if ($oIfx->Query($sql)) {
		if ($oIfx->NumFilas() > 0) {
			do {

				$codigo     = ($oIfx->f('prbo_cod_prod'));

				$sql_stock = "select  COALESCE( pr.prbo_dis_prod,'0' ) as stock
                    from saeprod p, saeprbo pr where
                    p.prod_cod_prod = pr.prbo_cod_prod and
                    p.prod_cod_empr = $idempresa and
                    p.prod_cod_sucu = $sucursal and
                    pr.prbo_cod_empr = $idempresa and
                    pr.prbo_cod_bode = $bodega and
                    p.prod_cod_prod = '$codigo'";
                $stockB = consulta_string_func($sql_stock, 'stock', $oIfxA, 0);


				
				$sql_bd = "SELECT bode_nom_bode from saebode where bode_cod_bode='$bodega'";
                $nom_bode_string = consulta_string_func($sql_bd, 'bode_nom_bode', $oIfxA, 0);



				
                $nom_bode     = ($oIfx->f('bode_nom_bode'));
                $tipo_prod     = ($oIfx->f('tpro_des_tpro'));
                $detalle_prod     = ($oIfx->f('prod_det_prod'));
                $nom_prod     = htmlentities($oIfx->f('prod_nom_prod'));
                $stock     = $stockB;
                $cuenta     = $oIfx->f('prbo_cta_inv');
                $cuenta_iva     = $oIfx->f('prbo_cta_ideb');
                $prbo_uco_prod     = $oIfx->f('prbo_uco_prod');
                $iva     = $oIfx->f('prbo_iva_porc');
                $unidad_prod     = $oIfx->f('unid_nom_unid');
                $lote             = $oIfx->f('prod_lot_sino');
                $serie             = $oIfx->f('prod_ser_prod'); 

				if ($lote == 1 || $lote == 'S') {
                    $lote = 'S';
                } else {
                    $lote = 'N';
                }

                if ($serie == 1 || $serie == 'S') {
                    $serie = 'S';
                } else {
                    $serie = 'N';
                }

				if ($sClass == 'off') $sClass = 'on';
				else $sClass = 'off';
				echo '<tr height="20" class="' . $sClass . '"
                                        onMouseOver="javascript:this.className=\'link\';"
                                        onMouseOut="javascript:this.className=\'' . $sClass . '\';">';
				echo '<td>' . $cont . '</td>';



				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>')">
					<? echo $nom_bode_string; ?></a>
				<?
				echo '</td>';

				echo '<td width="100">';
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $codigo; ?></a>
				<?
				echo '</td>';

				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $nom_prod; ?></a>
				<?
				echo '</td>';

				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $detalle_prod; ?></a>
				<?
				echo '</td>';

				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $tipo_prod; ?></a>
				<?
				echo '</td>';

				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $unidad_prod; ?></a>
				<?
				echo '</td>';

				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $lote; ?></a>
				<?
				echo '</td>';

				echo '<td>'
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $serie; ?></a>
				<?
				echo '</td>';

				echo '<td>';
				?>
				<a href="#" onclick="datos('<? echo $codigo; ?>','<? echo $nom_prod; ?>', '<? echo $cuenta; ?>', '<? echo $cuenta_iva; ?>', '<? echo $iva; ?>', '<? echo $lote; ?>', '<? echo $serie; ?>' )">
					<? echo $stock; ?></a>
				<?
				echo '</td>';

				?>
				<?
				echo '</tr>';
				$cont++;
			} while ($oIfx->SiguienteRegistro());
		}
	}
	$oIfx->Free();
	echo '</tbody>';
	echo '</table>';
	echo '</div>';
	//echo $cod_producto;
	?>


<script>
    init();
        function init() {

            var table = $('#tbproductos').DataTable({
                dom: 'Bfrtip',
                processing: "<i class='fa fa-spinner fa-spin' style='font-size:24px; color: #34495e;'></i>",
                "language": {
                    "search": "<i class='fa fa-search'></i>",
                    "searchPlaceholder": "Buscar",
                    'paginate': {
                        'previous': 'Anterior',
                        'next': 'Siguiente'
                    },
                    "zeroRecords": "No se encontro datos",
                    "info": "Mostrando _START_ a _END_ de  _TOTAL_ Total",
                    "infoEmpty": "",
                    "infoFiltered": "(Mostrando _MAX_ Registros Totales)",
                },
                "paging": true,
                "ordering": true,
                "info": true,
            });

            table.search().draw();
        }
    </script>
</div>

</html>