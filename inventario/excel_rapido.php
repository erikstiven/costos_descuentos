<?php
if (session_status() !== PHP_SESSION_ACTIVE) {session_start();}

$sHtml_cab=$_SESSION['sHtml_cab'];
$sHtml_det=$_SESSION['sHtml_det'];

$file="excel.xls";
header("Content-type: application/vnd.ms-excel");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Disposition: attachment; filename=$file");

echo $sHtml_cab;
echo $sHtml_det;

?>
