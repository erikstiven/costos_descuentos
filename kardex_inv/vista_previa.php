<?

include_once('../../Include/config.inc.php');
include_once(path(DIR_INCLUDE) . 'conexiones/db_conexion.php');
include_once(path(DIR_INCLUDE) . 'comun.lib.php');
require_once 'html2pdf_v4.03/html2pdf.class.php';

if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}

$sHtml_det .= '<page backcolor="#EBEBEB" footer="date;heure;page" style="font-size: 9px width: 100%">';
$sHtml_det .= $_SESSION['EXCEL_KARDEX_WEB'];
$sHtml_det .= '</page>';

$html2pdf = new HTML2PDF('L', 'A3', 'es', true, 'UTF-8');
$html2pdf->WriteHTML($sHtml_det);
//$html2pdf->createIndex('', 25, 12, false, true, 1);
$html2pdf->Output('recibo_template.pdf');


?>