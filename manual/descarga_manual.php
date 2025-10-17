<?php
$file = 'Manual Agente OMEGA CCS v21.12 v2.pdf';
header("Content-disposition: attachment; filename='Manual Agente OMEGA CCS v21.12.pdf'");
header("Content-type: application/pdf");
readfile('../manual/Manual Agente OMEGA CCS v21.12.pdf');
?>
